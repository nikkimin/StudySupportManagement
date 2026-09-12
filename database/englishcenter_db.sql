-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 12, 2026 at 05:42 AM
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
(1, 3, 12, '', '', 'Quản Trị Viên', '20/40', '5.0', 'Tạm ổn', '25/40', '5.5', 'Tốt', '6.0', '6.0', 'tốt', '5.5', '5.5', 'Ổn', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5.5', 'Pass', '2026-08-29', 1, '2026-08-29 08:48:42', '{\"fluency\":{\"score\":\"5\",\"comment\":\"\"},\"lexical\":{\"score\":\"5\",\"comment\":\"\"},\"grammar\":{\"score\":\"5\",\"comment\":\"\"},\"pronunciation\":{\"score\":\"5\",\"comment\":\"\"}}', '{\"achievement\":{\"score\":\"7\",\"comment\":\"\"},\"coherence\":{\"score\":\"6\",\"comment\":\"\"},\"lexical\":{\"score\":\"4\",\"comment\":\"cải thiện thêm\"},\"grammar\":{\"score\":\"4\",\"comment\":\"cải thiện thêm\"}}', '{\"response\":{\"score\":\"5\",\"comment\":\"cải thiện thêm\"},\"coherence\":{\"score\":\"5\",\"comment\":\"cải thiện thêm\"},\"lexical\":{\"score\":\"5\",\"comment\":\"cải thiện thêm\"},\"grammar\":{\"score\":\"5\",\"comment\":\"cải thiện thêm\"}}', 'Automated Test: Excellent performance in speaking and writing', '1', '1'),
(2, 3, 10, 'IELTS BEGINNER', 'TRẦN THỊ KIM ANH', 'Quản Trị Viên', '24/40', '5.5', 'Nắm bắt tốt các thông tin cơ bản Part 1, cần chú ý chính tả tên riêng và số đếm. [SEED]', '26/40', '6.0', 'Kỹ năng Skimming tốt, làm đúng phần lớn câu hỏi True/False/Not Given. [SEED]', '5.5', '5.5', 'Phát âm tương đối rõ ràng, cần mở rộng câu trả lời bằng cách dùng liên từ nối. [SEED]', '5.5', '5.5', 'Bố cục bài viết 4 đoạn rõ ràng, cần chú ý chia động từ số ít/số nhiều. [SEED]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '5.5', 'Pass', '2026-08-26', 1, '2026-08-26 16:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(3, 4, 12, 'PRE-IELTS', 'Giảng Viên', 'Quản Trị Viên', '29/40', '6.5', 'Khả năng tập trung tốt trong Part 2 và 3, bắt được các từ khóa đồng nghĩa. [SEED]', '30/40', '7.0', 'Khả năng đọc hiểu xuất sắc, quản lý thời gian làm bài rất hợp lý. [SEED]', '6.5', '6.5', 'Giao tiếp tự tin, từ vựng theo chủ đề tốt, ngữ điệu tự nhiên. [SEED]', '6.0', '6.0', 'Task 1 phân tích số liệu sắc nét, Task 2 cần đào sâu thêm ví dụ thực tế. [SEED]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '6.5', 'Pass', '2026-08-28', 1, '2026-08-28 17:30:00', NULL, NULL, NULL, NULL, NULL, NULL),
(4, 5, 14, 'IELTS FRESHMAN', 'ANH CHI', 'Quản Trị Viên', '32/40', '7.5', 'Nghe hiểu vượt trội, làm đúng 9/10 câu hỏi phần khó nhất Section 4. [SEED]', '33/40', '7.5', 'Từ vựng học thuật phong phú, giải quyết bài Matching Headings nhanh chóng. [SEED]', '7.0', '7.0', 'Sử dụng thành thạo các cấu trúc thành ngữ (idiomatic expressions) và từ vựng band 7+. [SEED]', '7.0', '7.0', 'Bài viết mạch lạc, tính gắn kết cao, kiểm soát ngữ pháp rất tốt. [SEED]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '7.5', 'Pass', '2026-08-30', 1, '2026-08-30 11:20:00', NULL, NULL, NULL, NULL, NULL, NULL),
(5, 6, 12, 'PRE-IELTS', 'Giảng Viên', 'Quản Trị Viên', '22/40', '7.0', 'Cần luyện thêm khả năng nghe chính tả và nhận diện bẫy (distractors). [SEED]', '24/40', '5.5', 'Tốc độ đọc còn chậm, chưa hoàn thành kịp 5 câu cuối Passage 3. [SEED]', '6.0', '6.0', 'Ý tưởng tốt nhưng đôi lúc ngập ngừng khi gặp chủ đề trừu tượng Part 3. [SEED]', '6.0', '6.0', 'Cần chú ý liên kết giữa các câu bằng cohesive devices phong phú hơn. [SEED]', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '6.0', 'Pass', '2026-09-01', 1, '2026-09-01 15:00:00', '{\"fluency\":{\"score\":\"\",\"comment\":\"\"},\"lexical\":{\"score\":\"\",\"comment\":\"\"},\"grammar\":{\"score\":\"\",\"comment\":\"\"},\"pronunciation\":{\"score\":\"\",\"comment\":\"\"}}', '{\"achievement\":{\"score\":\"\",\"comment\":\"\"},\"coherence\":{\"score\":\"\",\"comment\":\"\"},\"lexical\":{\"score\":\"\",\"comment\":\"\"},\"grammar\":{\"score\":\"\",\"comment\":\"\"}}', '{\"response\":{\"score\":\"\",\"comment\":\"\"},\"coherence\":{\"score\":\"\",\"comment\":\"\"},\"lexical\":{\"score\":\"\",\"comment\":\"\"},\"grammar\":{\"score\":\"\",\"comment\":\"\"}}', 'hhhhhh', 'hhhhh', 'hhhhhhkkkk');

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
(4, 10, 20, 'Unit 3: Basic Academic Vocabulary & Sentence Structure Practice', 'Hoàn thành 20 câu bài tập luyện từ vựng chủ đề Education and Family, viết 5 câu phức sử dụng liên từ Although, Because, While. [SEED]', NULL, '2026-08-28 23:59:00', 10.00, '2026-08-25 09:30:00'),
(5, 12, 2, 'IELTS Writing Task 1: Line Graph Overview & Key Features', 'Viết đoạn Overview và Body 1 mô tả biểu đồ đường thể hiện lượng tiêu thụ năng lượng giai đoạn 2000-2020 (tối thiểu 120 từ). [SEED]', NULL, '2026-08-29 23:59:00', 10.00, '2026-08-26 10:15:00'),
(6, 14, 23, 'IELTS Writing Task 2: Opinion Essay on Online Education', 'Viết bài luận hoàn chỉnh (tối thiểu 250 từ) trả lời câu hỏi: To what extent do you agree or disagree with the idea that online learning will replace traditional classrooms? [SEED]', NULL, '2026-08-30 23:59:00', 10.00, '2026-08-27 14:00:00'),
(7, 12, 2, 'Listening Practice: Multiple Choice Section 3 Homework', 'Luyện nghe audio Section 3 và hoàn thành phiếu bài tập 10 câu hỏi trắc nghiệm kèm giải thích từ khóa bắt được. [SEED]', NULL, '2026-08-31 23:59:00', 10.00, '2026-08-28 11:00:00'),
(8, 10, 20, 'Reading Skills: True/False/Not Given Scanning Techniques', 'Đọc đoạn văn ngắn chủ đề Environment và xác định thông tin True/False/Not Given cho 6 nhận định. [SEED]', NULL, '2026-09-01 23:59:00', 10.00, '2026-08-29 16:20:00'),
(9, 14, 23, 'Speaking Part 2 Cue Card Audio Submission: Describe a Memorable Trip', 'Ghi âm bài nói Speaking Part 2 độ dài 1.5 - 2 phút nộp file ghi âm kèm bản dàn ý (bullet points) chuẩn bị. [SEED]', NULL, '2026-09-01 21:00:00', 10.00, '2026-08-30 09:00:00');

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
(243, 12, 398, 24, 'absent', '', 0, '2026-09-01 14:04:14'),
(283, 11, 419, 40, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-25 18:15:00'),
(284, 11, 419, 58, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-25 18:15:00'),
(285, 11, 419, 60, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-25 18:15:00'),
(286, 30, 420, 39, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-25 18:15:00'),
(287, 30, 420, 41, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-25 18:15:00'),
(288, 29, 421, 63, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-25 18:15:00'),
(289, 15, 422, 50, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-25 18:15:00'),
(290, 13, 423, 30, 'late', 'Đến muộn 10 phút do kẹt xe [SEED]', 1, '2026-08-25 18:15:00'),
(291, 13, 423, 28, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-25 18:15:00'),
(292, 13, 423, 29, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-25 18:15:00'),
(293, 26, 424, 10, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-26 08:15:00'),
(294, 26, 424, 61, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-26 08:15:00'),
(295, 26, 424, 62, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-26 08:15:00'),
(296, 28, 425, 53, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-26 08:15:00'),
(297, 27, 426, 35, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-26 14:15:00'),
(298, 10, 427, 32, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-26 18:15:00'),
(299, 10, 427, 45, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-26 18:15:00'),
(300, 10, 427, 4, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-26 18:15:00'),
(301, 10, 427, 5, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-26 18:15:00'),
(302, 10, 427, 3, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-26 18:15:00'),
(303, 29, 428, 63, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-26 18:15:00'),
(304, 14, 429, 7, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-26 18:15:00'),
(305, 14, 429, 12, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-26 18:15:00'),
(306, 14, 429, 34, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-26 18:15:00'),
(307, 14, 429, 42, 'late', 'Vào lớp trễ 15 phút có báo trước [SEED]', 1, '2026-08-26 18:15:00'),
(308, 14, 429, 64, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-26 18:15:00'),
(309, 12, 396, 59, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-26 18:15:00'),
(310, 12, 396, 3, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-26 18:15:00'),
(311, 12, 396, 8, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-26 18:15:00'),
(312, 12, 396, 11, 'late', 'Vào lớp trễ 15 phút có báo trước [SEED]', 1, '2026-08-26 18:15:00'),
(313, 12, 396, 33, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-26 18:15:00'),
(314, 12, 396, 38, 'late', 'Vào lớp trễ 15 phút có báo trước [SEED]', 1, '2026-08-26 18:15:00'),
(315, 12, 396, 43, 'late', 'Vào lớp trễ 15 phút có báo trước [SEED]', 1, '2026-08-26 18:15:00'),
(316, 12, 396, 49, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-26 18:15:00'),
(317, 12, 396, 24, 'late', 'Đến muộn 10 phút do kẹt xe [SEED]', 1, '2026-08-26 18:15:00'),
(318, 29, 430, 63, 'late', 'Đi muộn 15 phút [SEED]', 1, '2026-08-27 18:15:00'),
(319, 15, 431, 50, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-27 18:15:00'),
(320, 13, 432, 30, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-27 18:15:00'),
(321, 13, 432, 28, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-27 18:15:00'),
(322, 13, 432, 29, 'late', 'Đến muộn 20 phút do bận ca làm việc [SEED]', 1, '2026-08-27 18:15:00'),
(323, 11, 433, 40, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-27 18:15:00'),
(324, 11, 433, 58, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-27 18:15:00'),
(325, 11, 433, 60, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-27 18:15:00'),
(326, 26, 434, 10, 'late', 'Đến muộn 20 phút do bận ca làm việc [SEED]', 1, '2026-08-28 08:15:00'),
(327, 26, 434, 61, 'late', 'Vào lớp trễ 15 phút có báo trước [SEED]', 1, '2026-08-28 08:15:00'),
(328, 26, 434, 62, 'late', 'Đi muộn 15 phút [SEED]', 1, '2026-08-28 08:15:00'),
(329, 28, 435, 53, 'late', 'Đến muộn 10 phút do kẹt xe [SEED]', 1, '2026-08-28 08:15:00'),
(330, 27, 436, 35, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-28 14:15:00'),
(331, 30, 437, 39, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-28 18:15:00'),
(332, 30, 437, 41, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-28 18:15:00'),
(333, 14, 438, 7, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-28 18:15:00'),
(334, 14, 438, 12, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-28 18:15:00'),
(335, 14, 438, 34, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-28 18:15:00'),
(336, 14, 438, 42, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-28 18:15:00'),
(337, 14, 438, 64, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-28 18:15:00'),
(338, 12, 398, 59, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-28 18:15:00'),
(339, 10, 439, 32, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-28 18:15:00'),
(340, 10, 439, 45, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-28 18:15:00'),
(341, 10, 439, 4, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-28 18:15:00'),
(342, 10, 439, 5, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-28 18:15:00'),
(343, 10, 439, 3, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-28 18:15:00'),
(344, 15, 440, 50, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-29 18:15:00'),
(345, 13, 441, 30, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-29 18:15:00'),
(346, 13, 441, 28, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-29 18:15:00'),
(347, 13, 441, 29, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-29 18:15:00'),
(348, 11, 442, 40, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-29 18:15:00'),
(349, 11, 442, 58, 'late', 'Đến muộn 10 phút do kẹt xe [SEED]', 1, '2026-08-29 18:15:00'),
(350, 11, 442, 60, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-29 18:15:00'),
(351, 30, 443, 39, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-29 18:15:00'),
(352, 30, 443, 41, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-29 18:15:00'),
(353, 28, 444, 53, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-31 08:15:00'),
(354, 26, 445, 10, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-31 08:15:00'),
(355, 26, 445, 61, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-31 08:15:00'),
(356, 26, 445, 62, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-31 08:15:00'),
(357, 27, 446, 35, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-31 14:15:00'),
(358, 14, 447, 7, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-31 18:15:00'),
(359, 14, 447, 12, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-31 18:15:00'),
(360, 14, 447, 34, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-31 18:15:00'),
(361, 14, 447, 42, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-31 18:15:00'),
(362, 14, 447, 64, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-31 18:15:00'),
(363, 12, 448, 59, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-31 18:15:00'),
(364, 12, 448, 3, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-08-31 18:15:00'),
(365, 12, 448, 8, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-31 18:15:00'),
(366, 12, 448, 11, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-31 18:15:00'),
(367, 12, 448, 33, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-31 18:15:00'),
(368, 12, 448, 38, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-31 18:15:00'),
(369, 12, 448, 43, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-31 18:15:00'),
(370, 12, 448, 49, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-08-31 18:15:00'),
(371, 12, 448, 24, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-31 18:15:00'),
(372, 10, 449, 32, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-31 18:15:00'),
(373, 10, 449, 45, 'late', 'Đến muộn 10 phút do kẹt xe [SEED]', 1, '2026-08-31 18:15:00'),
(374, 10, 449, 4, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-31 18:15:00'),
(375, 10, 449, 5, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-08-31 18:15:00'),
(376, 10, 449, 3, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-08-31 18:15:00'),
(377, 13, 450, 30, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-09-01 18:15:00'),
(378, 13, 450, 28, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-09-01 18:15:00'),
(379, 13, 450, 29, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-09-01 18:15:00'),
(380, 11, 451, 40, 'present', 'Đúng giờ, hoàn thành bài tập trước lớp [SEED]', 1, '2026-09-01 18:15:00'),
(381, 11, 451, 58, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-09-01 18:15:00'),
(382, 11, 451, 60, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-09-01 18:15:00'),
(383, 30, 453, 39, 'present', 'Đi học đầy đủ [SEED]', 1, '2026-09-01 18:15:00'),
(384, 30, 453, 41, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-09-01 18:15:00'),
(385, 29, 454, 63, 'present', 'Có mặt đúng giờ [SEED]', 1, '2026-09-01 18:15:00'),
(386, 15, 455, 50, 'present', 'Chuyên cần, tham gia thảo luận sôi nổi [SEED]', 1, '2026-09-01 18:15:00'),
(459, 30, 494, 39, 'present', '', 0, '2026-09-11 16:43:13'),
(460, 30, 494, 41, 'present', '', 0, '2026-09-11 16:43:13');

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
(239, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 0.3, Chuyên cần: 0%)', 'Grade', '3', NULL, '{\"avg_score\":0.3,\"attendance_pct\":0,\"total_grades\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:04:03'),
(240, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:16:37'),
(241, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:16:42'),
(242, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:21:41'),
(243, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:21:45'),
(244, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:21:45'),
(245, 15, 'VŨ VĂN HÙNG THẮNG', 'student', 'TEACHER_GRADE_SUBMISSION', 'assignment', 'Giáo viên chấm điểm và gửi lời nhận xét bài tập - VŨ VĂN HÙNG THẮNG [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.87', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-25 08:01:56'),
(246, 35, 'Bui Kim Anh', 'student', 'LOGIN', 'auth', 'Đăng nhập hệ thống thành công - Bui Kim Anh [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.23', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-25 09:39:19'),
(247, 1, 'Quản Trị Viên', 'student', 'SUPPORT_REQUEST_RESOLVE', 'support', 'Quản lý duyệt và phản hồi yêu cầu hỗ trợ của học viên - Quản Trị Viên [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.75', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-25 11:17:07'),
(248, 20, 'TRẦN THỊ KIM ANH', 'student', 'TEACHER_GRADE_SUBMISSION', 'assignment', 'Giáo viên chấm điểm và gửi lời nhận xét bài tập - TRẦN THỊ KIM ANH [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.134', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-25 12:53:04'),
(250, 57, 'Do Phuong Nhi', 'student', 'LOGIN', 'auth', 'Đăng nhập hệ thống thành công - Do Phuong Nhi [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.104', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-25 16:11:25'),
(251, 26, 'Vu Thi Dung', 'student', 'LOGOUT', 'auth', 'Đăng xuất khỏi hệ thống - Vu Thi Dung [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.48', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-25 17:40:27'),
(252, 24, 'Lê Minh Đạt', 'student', 'VIEW_SCHEDULE', 'schedule', 'Xem thời khóa biểu và danh sách buổi học trong tuần - Lê Minh Đạt [SEED]', 'schedule', '[SEED]', NULL, NULL, '192.168.1.19', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-25 19:24:20'),
(253, 65, 'Quan Ly Trung Tam', 'student', 'SUPPORT_REQUEST_RESOLVE', 'support', 'Quản lý duyệt và phản hồi yêu cầu hỗ trợ của học viên - Quan Ly Trung Tam [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.105', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-25 20:59:27'),
(254, 45, 'Dang Mai Quan', 'student', 'SUBMIT_ASSIGNMENT', 'assignment', 'Nộp bài tập về nhà môn IELTS Writing - Dang Mai Quan [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.48', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-25 22:40:38'),
(255, 19, 'TRẦN THANH LONG', 'student', 'TEACHER_GRADE_SUBMISSION', 'assignment', 'Giáo viên chấm điểm và gửi lời nhận xét bài tập - TRẦN THANH LONG [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.97', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-26 00:14:09'),
(256, 38, 'Hoang Phuong Phong', 'student', 'TAKE_QUIZ', 'quiz', 'Bắt đầu làm bài thi trực tuyến IELTS Practice Test - Hoang Phuong Phong [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.115', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-26 01:51:10'),
(257, 53, 'Do Thi Trang', 'student', 'VIEW_SCHEDULE', 'schedule', 'Xem thời khóa biểu và danh sách buổi học trong tuần - Do Thi Trang [SEED]', 'schedule', '[SEED]', NULL, NULL, '192.168.1.40', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-26 03:24:32'),
(258, 35, 'Bui Kim Anh', 'student', 'VIEW_LESSON_DOCUMENT', 'document', 'Tải tài liệu học tập và slide bài giảng - Bui Kim Anh [SEED]', 'document', '[SEED]', NULL, NULL, '192.168.1.101', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-26 05:07:07'),
(260, 46, 'Vu Minh Huong', 'student', 'SUBMIT_ASSIGNMENT', 'assignment', 'Nộp bài tập về nhà môn IELTS Writing - Vu Minh Huong [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.47', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-26 08:22:53'),
(261, 23, 'ANH CHI', 'student', 'TEACHER_GRADE_SUBMISSION', 'assignment', 'Giáo viên chấm điểm và gửi lời nhận xét bài tập - ANH CHI [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.69', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-26 10:02:34'),
(262, 46, 'Vu Minh Huong', 'student', 'VIEW_SCHEDULE', 'schedule', 'Xem thời khóa biểu và danh sách buổi học trong tuần - Vu Minh Huong [SEED]', 'schedule', '[SEED]', NULL, NULL, '192.168.1.207', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-26 11:36:05'),
(263, 14, 'WOLFIE LACHTANE', 'student', 'TEACHER_ATTENDANCE', 'attendance', 'Giáo viên thực hiện điểm danh buổi học - WOLFIE LACHTANE [SEED]', 'attendance', '[SEED]', NULL, NULL, '192.168.1.103', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-26 13:09:55'),
(264, 48, 'Dang Hong Cuong', 'student', 'SUBMIT_QUIZ', 'quiz', 'Hoàn thành và nộp bài thi trắc nghiệm trực tuyến - Dang Hong Cuong [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.58', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-26 14:54:39'),
(265, 37, 'Ly Hong Dat', 'student', 'LOGIN', 'auth', 'Đăng nhập hệ thống thành công - Ly Hong Dat [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.217', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-26 16:23:58'),
(266, 24, 'Lê Minh Đạt', 'student', 'LOGOUT', 'auth', 'Đăng xuất khỏi hệ thống - Lê Minh Đạt [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.163', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-26 18:06:38'),
(267, 23, 'ANH CHI', 'student', 'TEACHER_GRADE_WRITING', 'quiz', 'Giáo viên chấm bài luận Writing theo chuẩn 4 tiêu chí IELTS - ANH CHI [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.161', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-26 19:42:26'),
(268, 22, 'THÀNH CÔNG', 'student', 'TEACHER_GRADE_SUBMISSION', 'assignment', 'Giáo viên chấm điểm và gửi lời nhận xét bài tập - THÀNH CÔNG [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.176', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-26 21:16:07'),
(269, 47, 'Tran Quang Uyen', 'student', 'VIEW_SCHEDULE', 'schedule', 'Xem thời khóa biểu và danh sách buổi học trong tuần - Tran Quang Uyen [SEED]', 'schedule', '[SEED]', NULL, NULL, '192.168.1.157', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-26 22:54:08'),
(270, 6, 'Bùi Hoàng Nam', 'student', 'SUBMIT_ASSIGNMENT', 'assignment', 'Nộp bài tập về nhà môn IELTS Writing - Bùi Hoàng Nam [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.205', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-27 00:31:30'),
(272, 45, 'Dang Mai Quan', 'student', 'VIEW_LESSON_DOCUMENT', 'document', 'Tải tài liệu học tập và slide bài giảng - Dang Mai Quan [SEED]', 'document', '[SEED]', NULL, NULL, '192.168.1.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-27 03:51:25'),
(273, 2, 'Giảng Viên', 'student', 'TEACHER_GRADE_SUBMISSION', 'assignment', 'Giáo viên chấm điểm và gửi lời nhận xét bài tập - Giảng Viên [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.192', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-27 05:28:42'),
(274, 35, 'Bui Kim Anh', 'student', 'VIEW_LESSON_DOCUMENT', 'document', 'Tải tài liệu học tập và slide bài giảng - Bui Kim Anh [SEED]', 'document', '[SEED]', NULL, NULL, '192.168.1.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-27 07:07:18'),
(275, 28, 'Le Hong Tuan', 'student', 'LOGOUT', 'auth', 'Đăng xuất khỏi hệ thống - Le Hong Tuan [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.132', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-27 08:40:17'),
(276, 16, 'TRẦN THANH THỤC HIỀN', 'student', 'TEACHER_ATTENDANCE', 'attendance', 'Giáo viên thực hiện điểm danh buổi học - TRẦN THANH THỤC HIỀN [SEED]', 'attendance', '[SEED]', NULL, NULL, '192.168.1.25', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-27 10:19:33'),
(277, 36, 'Dang Hong Anh', 'student', 'LOGOUT', 'auth', 'Đăng xuất khỏi hệ thống - Dang Hong Anh [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.154', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-27 11:56:19'),
(278, 27, 'Ngo Duc Trang', 'student', 'SUBMIT_QUIZ', 'quiz', 'Hoàn thành và nộp bài thi trắc nghiệm trực tuyến - Ngo Duc Trang [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.151', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-27 13:30:27'),
(279, 10, 'Ngô Thảo My', 'student', 'SUBMIT_QUIZ', 'quiz', 'Hoàn thành và nộp bài thi trắc nghiệm trực tuyến - Ngô Thảo My [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.187', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-27 15:05:33'),
(280, 41, 'Pham Duc Cuong', 'student', 'SUBMIT_ASSIGNMENT', 'assignment', 'Nộp bài tập về nhà môn IELTS Writing - Pham Duc Cuong [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.181', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-27 16:50:20'),
(282, 14, 'WOLFIE LACHTANE', 'student', 'TEACHER_GRADE_SUBMISSION', 'assignment', 'Giáo viên chấm điểm và gửi lời nhận xét bài tập - WOLFIE LACHTANE [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.192', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-27 20:00:01'),
(283, 20, 'TRẦN THỊ KIM ANH', 'student', 'TEACHER_GRADE_WRITING', 'quiz', 'Giáo viên chấm bài luận Writing theo chuẩn 4 tiêu chí IELTS - TRẦN THỊ KIM ANH [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.192', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-27 21:34:50'),
(284, 14, 'WOLFIE LACHTANE', 'student', 'TEACHER_GRADE_WRITING', 'quiz', 'Giáo viên chấm bài luận Writing theo chuẩn 4 tiêu chí IELTS - WOLFIE LACHTANE [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.106', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-27 23:16:34'),
(285, 24, 'Lê Minh Đạt', 'student', 'SUBMIT_QUIZ', 'quiz', 'Hoàn thành và nộp bài thi trắc nghiệm trực tuyến - Lê Minh Đạt [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.178', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-28 00:53:36'),
(286, 12, 'Trần Gia Bảo', 'student', 'SUPPORT_REQUEST_SUBMIT', 'support', 'Gửi yêu cầu hỗ trợ học vụ tới ban quản lý - Trần Gia Bảo [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.183', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-28 02:33:50'),
(287, 21, 'PHẠM HÙNG NHÂN', 'student', 'TEACHER_ATTENDANCE', 'attendance', 'Giáo viên thực hiện điểm danh buổi học - PHẠM HÙNG NHÂN [SEED]', 'attendance', '[SEED]', NULL, NULL, '192.168.1.133', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-28 04:10:32'),
(288, 1, 'Quản Trị Viên', 'student', 'SUPPORT_REQUEST_RESOLVE', 'support', 'Quản lý duyệt và phản hồi yêu cầu hỗ trợ của học viên - Quản Trị Viên [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.157', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-28 05:50:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `user_role`, `action`, `module`, `description`, `target_type`, `target_id`, `old_data`, `new_data`, `ip_address`, `user_agent`, `device`, `created_at`) VALUES
(289, 29, 'Vo Duc My', 'student', 'TAKE_QUIZ', 'quiz', 'Bắt đầu làm bài thi trực tuyến IELTS Practice Test - Vo Duc My [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.76', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-28 07:26:53'),
(291, 40, 'Phan Duc Cuong', 'student', 'VIEW_SCHEDULE', 'schedule', 'Xem thời khóa biểu và danh sách buổi học trong tuần - Phan Duc Cuong [SEED]', 'schedule', '[SEED]', NULL, NULL, '192.168.1.115', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-28 10:35:37'),
(292, 56, 'Hoang Dinh Tuan', 'student', 'VIEW_SCHEDULE', 'schedule', 'Xem thời khóa biểu và danh sách buổi học trong tuần - Hoang Dinh Tuan [SEED]', 'schedule', '[SEED]', NULL, NULL, '192.168.1.28', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-28 12:18:00'),
(293, 1, 'Quản Trị Viên', 'student', 'SUPPORT_REQUEST_RESOLVE', 'support', 'Quản lý duyệt và phản hồi yêu cầu hỗ trợ của học viên - Quản Trị Viên [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.154', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-28 13:54:31'),
(294, 17, 'HOÀNG KIM THANH', 'student', 'TEACHER_ATTENDANCE', 'attendance', 'Giáo viên thực hiện điểm danh buổi học - HOÀNG KIM THANH [SEED]', 'attendance', '[SEED]', NULL, NULL, '192.168.1.173', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-28 15:26:15'),
(295, 3, 'Học Viên', 'student', 'SUBMIT_QUIZ', 'quiz', 'Hoàn thành và nộp bài thi trắc nghiệm trực tuyến - Học Viên [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.76', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-28 17:04:36'),
(296, 34, 'Do Thu Tuan', 'student', 'SUPPORT_REQUEST_SUBMIT', 'support', 'Gửi yêu cầu hỗ trợ học vụ tới ban quản lý - Do Thu Tuan [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.119', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-28 18:41:29'),
(297, 29, 'Vo Duc My', 'student', 'LOGOUT', 'auth', 'Đăng xuất khỏi hệ thống - Vo Duc My [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-28 20:19:02'),
(298, 65, 'Quan Ly Trung Tam', 'student', 'VIEW_REPORT_DASHBOARD', 'report', 'Truy cập bảng thống kê KPI và báo cáo học vụ trung tâm - Quan Ly Trung Tam [SEED]', 'report', '[SEED]', NULL, NULL, '192.168.1.194', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-28 22:01:30'),
(299, 6, 'Bùi Hoàng Nam', 'student', 'SUPPORT_REQUEST_SUBMIT', 'support', 'Gửi yêu cầu hỗ trợ học vụ tới ban quản lý - Bùi Hoàng Nam [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.114', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-28 23:32:45'),
(300, 65, 'Quan Ly Trung Tam', 'student', 'SUPPORT_REQUEST_RESOLVE', 'support', 'Quản lý duyệt và phản hồi yêu cầu hỗ trợ của học viên - Quan Ly Trung Tam [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.21', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-29 01:12:58'),
(301, 1, 'Quản Trị Viên', 'student', 'VIEW_REPORT_DASHBOARD', 'report', 'Truy cập bảng thống kê KPI và báo cáo học vụ trung tâm - Quản Trị Viên [SEED]', 'report', '[SEED]', NULL, NULL, '192.168.1.192', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-29 02:50:25'),
(302, 23, 'ANH CHI', 'student', 'TEACHER_ATTENDANCE', 'attendance', 'Giáo viên thực hiện điểm danh buổi học - ANH CHI [SEED]', 'attendance', '[SEED]', NULL, NULL, '192.168.1.197', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-29 04:33:12'),
(303, 21, 'PHẠM HÙNG NHÂN', 'student', 'TEACHER_GRADE_WRITING', 'quiz', 'Giáo viên chấm bài luận Writing theo chuẩn 4 tiêu chí IELTS - PHẠM HÙNG NHÂN [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.66', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-29 06:06:58'),
(304, 65, 'Quan Ly Trung Tam', 'student', 'SUPPORT_REQUEST_RESOLVE', 'support', 'Quản lý duyệt và phản hồi yêu cầu hỗ trợ của học viên - Quan Ly Trung Tam [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.208', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-29 07:43:02'),
(305, 1, 'Quản Trị Viên', 'student', 'VIEW_REPORT_DASHBOARD', 'report', 'Truy cập bảng thống kê KPI và báo cáo học vụ trung tâm - Quản Trị Viên [SEED]', 'report', '[SEED]', NULL, NULL, '192.168.1.174', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-29 09:25:23'),
(306, 30, 'Nguyen Quang Quan', 'student', 'LOGOUT', 'auth', 'Đăng xuất khỏi hệ thống - Nguyen Quang Quan [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-29 10:57:35'),
(307, 16, 'TRẦN THANH THỤC HIỀN', 'student', 'TEACHER_GRADE_WRITING', 'quiz', 'Giáo viên chấm bài luận Writing theo chuẩn 4 tiêu chí IELTS - TRẦN THANH THỤC HIỀN [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.67', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-29 12:38:11'),
(308, 33, 'Vu Duc Kien', 'student', 'LOGOUT', 'auth', 'Đăng xuất khỏi hệ thống - Vu Duc Kien [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.184', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-29 14:15:10'),
(309, 65, 'Quan Ly Trung Tam', 'student', 'SUPPORT_REQUEST_RESOLVE', 'support', 'Quản lý duyệt và phản hồi yêu cầu hỗ trợ của học viên - Quan Ly Trung Tam [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.90', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-29 15:47:02'),
(310, 57, 'Do Phuong Nhi', 'student', 'SUPPORT_REQUEST_SUBMIT', 'support', 'Gửi yêu cầu hỗ trợ học vụ tới ban quản lý - Do Phuong Nhi [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.96', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-29 17:31:30'),
(311, 1, 'Quản Trị Viên', 'student', 'VIEW_REPORT_DASHBOARD', 'report', 'Truy cập bảng thống kê KPI và báo cáo học vụ trung tâm - Quản Trị Viên [SEED]', 'report', '[SEED]', NULL, NULL, '192.168.1.164', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-29 19:05:05'),
(312, 1, 'Quản Trị Viên', 'student', 'VIEW_REPORT_DASHBOARD', 'report', 'Truy cập bảng thống kê KPI và báo cáo học vụ trung tâm - Quản Trị Viên [SEED]', 'report', '[SEED]', NULL, NULL, '192.168.1.143', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-29 20:39:18'),
(313, 9, 'Lê Quỳnh Anh', 'student', 'VIEW_LESSON_DOCUMENT', 'document', 'Tải tài liệu học tập và slide bài giảng - Lê Quỳnh Anh [SEED]', 'document', '[SEED]', NULL, NULL, '192.168.1.106', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-29 22:16:06'),
(314, 62, 'Hoang Lan Tuan', 'student', 'LOGOUT', 'auth', 'Đăng xuất khỏi hệ thống - Hoang Lan Tuan [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.161', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-29 23:58:12'),
(315, 5, 'Student2', 'student', 'VIEW_LESSON_DOCUMENT', 'document', 'Tải tài liệu học tập và slide bài giảng - Student2 [SEED]', 'document', '[SEED]', NULL, NULL, '192.168.1.117', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-30 01:39:01'),
(316, 26, 'Vu Thi Dung', 'student', 'TAKE_QUIZ', 'quiz', 'Bắt đầu làm bài thi trực tuyến IELTS Practice Test - Vu Thi Dung [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.165', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-30 03:13:48'),
(318, 17, 'HOÀNG KIM THANH', 'student', 'TEACHER_ATTENDANCE', 'attendance', 'Giáo viên thực hiện điểm danh buổi học - HOÀNG KIM THANH [SEED]', 'attendance', '[SEED]', NULL, NULL, '192.168.1.172', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-30 06:23:56'),
(319, 51, 'Le Kim Kien', 'student', 'TAKE_QUIZ', 'quiz', 'Bắt đầu làm bài thi trực tuyến IELTS Practice Test - Le Kim Kien [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.163', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-30 08:01:40'),
(320, 17, 'HOÀNG KIM THANH', 'student', 'TEACHER_GRADE_SUBMISSION', 'assignment', 'Giáo viên chấm điểm và gửi lời nhận xét bài tập - HOÀNG KIM THANH [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.199', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-30 09:41:58'),
(321, 21, 'PHẠM HÙNG NHÂN', 'student', 'TEACHER_ATTENDANCE', 'attendance', 'Giáo viên thực hiện điểm danh buổi học - PHẠM HÙNG NHÂN [SEED]', 'attendance', '[SEED]', NULL, NULL, '192.168.1.13', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-30 11:16:36'),
(322, 17, 'HOÀNG KIM THANH', 'student', 'TEACHER_GRADE_WRITING', 'quiz', 'Giáo viên chấm bài luận Writing theo chuẩn 4 tiêu chí IELTS - HOÀNG KIM THANH [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.111', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-30 12:52:32'),
(323, 42, 'Phan Phuong Uyen', 'student', 'VIEW_LESSON_DOCUMENT', 'document', 'Tải tài liệu học tập và slide bài giảng - Phan Phuong Uyen [SEED]', 'document', '[SEED]', NULL, NULL, '192.168.1.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-30 14:38:07'),
(324, 41, 'Pham Duc Cuong', 'student', 'SUPPORT_REQUEST_SUBMIT', 'support', 'Gửi yêu cầu hỗ trợ học vụ tới ban quản lý - Pham Duc Cuong [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.156', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-30 16:07:58'),
(325, 42, 'Phan Phuong Uyen', 'student', 'SUBMIT_QUIZ', 'quiz', 'Hoàn thành và nộp bài thi trắc nghiệm trực tuyến - Phan Phuong Uyen [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.171', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-30 17:52:23'),
(326, 23, 'ANH CHI', 'student', 'TEACHER_ATTENDANCE', 'attendance', 'Giáo viên thực hiện điểm danh buổi học - ANH CHI [SEED]', 'attendance', '[SEED]', NULL, NULL, '192.168.1.67', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-30 19:27:37'),
(327, 36, 'Dang Hong Anh', 'student', 'TAKE_QUIZ', 'quiz', 'Bắt đầu làm bài thi trực tuyến IELTS Practice Test - Dang Hong Anh [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.192', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-30 21:02:38'),
(328, 10, 'Ngô Thảo My', 'student', 'LOGOUT', 'auth', 'Đăng xuất khỏi hệ thống - Ngô Thảo My [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.163', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-30 22:42:47'),
(330, 7, 'Đinh Lan Hương', 'student', 'LOGIN', 'auth', 'Đăng nhập hệ thống thành công - Đinh Lan Hương [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.202', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-31 01:50:37'),
(331, 43, 'Tran Thi My', 'student', 'SUBMIT_ASSIGNMENT', 'assignment', 'Nộp bài tập về nhà môn IELTS Writing - Tran Thi My [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.133', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-31 03:33:17'),
(332, 26, 'Vu Thi Dung', 'student', 'VIEW_LESSON_DOCUMENT', 'document', 'Tải tài liệu học tập và slide bài giảng - Vu Thi Dung [SEED]', 'document', '[SEED]', NULL, NULL, '192.168.1.98', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-31 05:05:29'),
(333, 58, 'Vu Thanh Linh', 'student', 'SUBMIT_ASSIGNMENT', 'assignment', 'Nộp bài tập về nhà môn IELTS Writing - Vu Thanh Linh [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.84', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-31 06:48:28'),
(334, 1, 'Quản Trị Viên', 'student', 'VIEW_REPORT_DASHBOARD', 'report', 'Truy cập bảng thống kê KPI và báo cáo học vụ trung tâm - Quản Trị Viên [SEED]', 'report', '[SEED]', NULL, NULL, '192.168.1.22', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-31 08:19:53'),
(335, 64, 'Phan Van Uyen', 'student', 'TAKE_QUIZ', 'quiz', 'Bắt đầu làm bài thi trực tuyến IELTS Practice Test - Phan Van Uyen [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.89', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-31 10:02:00'),
(336, 11, 'Phan Tuấn Kiệt', 'student', 'SUPPORT_REQUEST_SUBMIT', 'support', 'Gửi yêu cầu hỗ trợ học vụ tới ban quản lý - Phan Tuấn Kiệt [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.39', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-31 11:37:42'),
(337, 6, 'Bùi Hoàng Nam', 'student', 'SUBMIT_ASSIGNMENT', 'assignment', 'Nộp bài tập về nhà môn IELTS Writing - Bùi Hoàng Nam [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.151', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-31 13:11:32'),
(339, 16, 'TRẦN THANH THỤC HIỀN', 'student', 'TEACHER_ATTENDANCE', 'attendance', 'Giáo viên thực hiện điểm danh buổi học - TRẦN THANH THỤC HIỀN [SEED]', 'attendance', '[SEED]', NULL, NULL, '192.168.1.131', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-08-31 16:35:40'),
(340, 38, 'Hoang Phuong Phong', 'student', 'LOGOUT', 'auth', 'Đăng xuất khỏi hệ thống - Hoang Phuong Phong [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.24', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-31 18:07:42'),
(341, 55, 'Vu Van Linh', 'student', 'TAKE_QUIZ', 'quiz', 'Bắt đầu làm bài thi trực tuyến IELTS Practice Test - Vu Van Linh [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.178', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-31 19:50:33'),
(342, 54, 'Ly Thi Dat', 'student', 'SUBMIT_QUIZ', 'quiz', 'Hoàn thành và nộp bài thi trắc nghiệm trực tuyến - Ly Thi Dat [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.162', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-08-31 21:27:32'),
(343, 37, 'Ly Hong Dat', 'student', 'LOGOUT', 'auth', 'Đăng xuất khỏi hệ thống - Ly Hong Dat [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.77', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-08-31 23:03:58'),
(344, 23, 'ANH CHI', 'student', 'TEACHER_GRADE_SUBMISSION', 'assignment', 'Giáo viên chấm điểm và gửi lời nhận xét bài tập - ANH CHI [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.143', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-09-01 00:36:29'),
(345, 33, 'Vu Duc Kien', 'student', 'SUBMIT_ASSIGNMENT', 'assignment', 'Nộp bài tập về nhà môn IELTS Writing - Vu Duc Kien [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.132', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36', 'Chrome on Windows', '2026-09-01 02:19:28'),
(346, 56, 'Hoang Dinh Tuan', 'student', 'SUBMIT_ASSIGNMENT', 'assignment', 'Nộp bài tập về nhà môn IELTS Writing - Hoang Dinh Tuan [SEED]', 'assignment', '[SEED]', NULL, NULL, '192.168.1.213', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-09-01 03:48:56'),
(347, 29, 'Vo Duc My', 'student', 'LOGIN', 'auth', 'Đăng nhập hệ thống thành công - Vo Duc My [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.85', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-09-01 05:28:19'),
(348, 8, 'Đỗ Thùy Dương', 'student', 'SUBMIT_QUIZ', 'quiz', 'Hoàn thành và nộp bài thi trắc nghiệm trực tuyến - Đỗ Thùy Dương [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.87', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-09-01 07:04:59'),
(349, 65, 'Quan Ly Trung Tam', 'student', 'VIEW_REPORT_DASHBOARD', 'report', 'Truy cập bảng thống kê KPI và báo cáo học vụ trung tâm - Quan Ly Trung Tam [SEED]', 'report', '[SEED]', NULL, NULL, '192.168.1.93', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-09-01 08:39:31'),
(350, 1, 'Quản Trị Viên', 'student', 'SUPPORT_REQUEST_RESOLVE', 'support', 'Quản lý duyệt và phản hồi yêu cầu hỗ trợ của học viên - Quản Trị Viên [SEED]', 'support', '[SEED]', NULL, NULL, '192.168.1.49', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-09-01 10:20:33'),
(351, 48, 'Dang Hong Cuong', 'student', 'SUBMIT_QUIZ', 'quiz', 'Hoàn thành và nộp bài thi trắc nghiệm trực tuyến - Dang Hong Cuong [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.64', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-09-01 11:58:30'),
(352, 46, 'Vu Minh Huong', 'student', 'SUBMIT_QUIZ', 'quiz', 'Hoàn thành và nộp bài thi trắc nghiệm trực tuyến - Vu Minh Huong [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.184', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-09-01 13:40:55'),
(353, 39, 'Vu Gia Dung', 'student', 'TAKE_QUIZ', 'quiz', 'Bắt đầu làm bài thi trực tuyến IELTS Practice Test - Vu Gia Dung [SEED]', 'quiz', '[SEED]', NULL, NULL, '192.168.1.76', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'Safari on MacOS', '2026-09-01 15:11:42'),
(354, 11, 'Phan Tuấn Kiệt', 'student', 'LOGOUT', 'auth', 'Đăng xuất khỏi hệ thống - Phan Tuấn Kiệt [SEED]', 'auth', '[SEED]', NULL, NULL, '192.168.1.217', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'Safari on iPhone', '2026-09-01 16:53:06'),
(355, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:17'),
(356, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:17'),
(357, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:17'),
(358, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:17'),
(359, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:18'),
(360, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 4.7, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":4.7,\"attendance_pct\":83,\"total_grades\":3}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:19'),
(361, 3, 'Học Viên', 'student', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Học Viên', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:19'),
(362, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:21'),
(363, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:21'),
(364, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:22'),
(365, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:22'),
(366, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:23'),
(367, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:23'),
(368, 2, 'Giảng Viên', 'teacher', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Giảng Viên', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:24'),
(369, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:28'),
(370, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:29'),
(371, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:29'),
(372, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:29'),
(373, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:29'),
(374, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:29'),
(375, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:29'),
(376, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:29'),
(377, 65, 'Quan Ly Trung Tam', 'manager', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quan Ly Trung Tam', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:30'),
(378, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:30'),
(379, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:30'),
(380, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:30'),
(381, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:30'),
(382, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:30'),
(383, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:30'),
(384, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:30'),
(385, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:32'),
(386, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:32'),
(387, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:32'),
(388, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:32'),
(389, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:33'),
(390, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:33'),
(391, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:33'),
(392, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:33'),
(393, 1, 'Quản Trị Viên', 'admin', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quản Trị Viên', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:34'),
(394, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:34'),
(395, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:34'),
(396, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:34'),
(397, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:35'),
(398, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:24:36'),
(399, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:26:04'),
(400, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:26:07'),
(401, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:26:55'),
(402, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:26:57'),
(403, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:26:57'),
(404, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:27:17'),
(405, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:27:21'),
(406, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:27:21'),
(407, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:27:27'),
(408, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:39:58'),
(409, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:39:58'),
(410, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:39:58'),
(411, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:39:58'),
(412, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:39:59'),
(413, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 4.7, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":4.7,\"attendance_pct\":83,\"total_grades\":3}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:00'),
(414, 3, 'Học Viên', 'student', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Học Viên', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:00'),
(415, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:02'),
(416, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:02'),
(417, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:02'),
(418, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:02'),
(419, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:03'),
(420, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:03'),
(421, 2, 'Giảng Viên', 'teacher', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Giảng Viên', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:04'),
(422, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:08'),
(423, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:08'),
(424, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:08'),
(425, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:09'),
(426, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:09'),
(427, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:09'),
(428, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:09'),
(429, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:09'),
(430, 65, 'Quan Ly Trung Tam', 'manager', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quan Ly Trung Tam', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:09'),
(431, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:09'),
(432, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:10'),
(433, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:10'),
(434, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:10'),
(435, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:10'),
(436, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:10'),
(437, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:10'),
(438, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:12'),
(439, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:12');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `user_role`, `action`, `module`, `description`, `target_type`, `target_id`, `old_data`, `new_data`, `ip_address`, `user_agent`, `device`, `created_at`) VALUES
(440, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:12'),
(441, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:12'),
(442, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:13'),
(443, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:13'),
(444, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:13'),
(445, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:13'),
(446, 1, 'Quản Trị Viên', 'admin', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quản Trị Viên', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:14'),
(447, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:14'),
(448, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:14'),
(449, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:14'),
(450, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:14'),
(451, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:40:16'),
(452, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:44:09'),
(453, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:44:11'),
(454, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:44:11'),
(455, 1, 'Quản Trị Viên', 'admin', 'COURSE_DELETE', 'Course', 'Xóa khóa học: Regression Course (ID: 1006)', 'Course', '1006', '{\"name\":\"Regression Course\",\"price\":\"1000.00\",\"status\":\"active\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:44:32'),
(456, 1, 'Quản Trị Viên', 'admin', 'COURSE_DELETE', 'Course', 'Xóa khóa học: Regression Course (ID: 1000)', 'Course', '1000', '{\"name\":\"Regression Course\",\"price\":\"1000.00\",\"status\":\"active\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:44:36'),
(457, 1, 'Quản Trị Viên', 'admin', 'COURSE_DELETE', 'Course', 'Xóa khóa học: Att Course (ID: 1001)', 'Course', '1001', '{\"name\":\"Att Course\",\"price\":\"1000.00\",\"status\":\"active\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:44:43'),
(458, 1, 'Quản Trị Viên', 'admin', 'COURSE_DELETE', 'Course', 'Xóa khóa học: Conflict Course 6a968401de2ef (ID: 1003)', 'Course', '1003', '{\"name\":\"Conflict Course 6a968401de2ef\",\"price\":\"3000000.00\",\"status\":\"active\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:44:47'),
(459, 1, 'Quản Trị Viên', 'admin', 'COURSE_DELETE', 'Course', 'Xóa khóa học: Session Progress Course (ID: 1005)', 'Course', '1005', '{\"name\":\"Session Progress Course\",\"price\":\"1000.00\",\"status\":\"active\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:44:53'),
(460, 1, 'Quản Trị Viên', 'admin', 'ENROLLMENT_UPDATE', 'Enrollment', 'Cập nhật thông tin đăng ký học #249 (Học viên ID: 79)', 'Enrollment', '249', '{\"course_id\":1009,\"class_id\":1009}', '{\"course_id\":4,\"class_id\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:45:10'),
(461, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:12'),
(462, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:12'),
(463, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:12'),
(464, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:12'),
(465, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:13'),
(466, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 4.7, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":4.7,\"attendance_pct\":83,\"total_grades\":3}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:13'),
(467, 3, 'Học Viên', 'student', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Học Viên', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:14'),
(468, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:15'),
(469, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:15'),
(470, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:15'),
(471, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:15'),
(472, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:17'),
(473, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:17'),
(474, 2, 'Giảng Viên', 'teacher', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Giảng Viên', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:18'),
(475, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:22'),
(476, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:22'),
(477, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:22'),
(478, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:22'),
(479, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:22'),
(480, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":1,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:22'),
(481, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:22'),
(482, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:22'),
(483, 65, 'Quan Ly Trung Tam', 'manager', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quan Ly Trung Tam', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:23'),
(484, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:23'),
(485, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:23'),
(486, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:23'),
(487, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:23'),
(488, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":1,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:23'),
(489, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:23'),
(490, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:24'),
(491, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:26'),
(492, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:26'),
(493, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:26'),
(494, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:26'),
(495, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:27'),
(496, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":1,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:27'),
(497, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:27'),
(498, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:27'),
(499, 1, 'Quản Trị Viên', 'admin', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quản Trị Viên', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:28'),
(500, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:28'),
(501, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:28'),
(502, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:28'),
(503, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:28'),
(504, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 19:49:30'),
(505, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:50:42'),
(506, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:58:21'),
(507, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:58:37'),
(508, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":1,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:58:45'),
(509, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:58:46'),
(510, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:59:49'),
(511, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:59:52'),
(512, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:59:52'),
(513, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:00:09'),
(514, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:00:12'),
(515, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:00:12'),
(516, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:00:21'),
(517, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:00:25'),
(518, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:00:32'),
(519, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":1,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:00:35'),
(520, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":1,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:00:50'),
(521, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":1,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:00:57'),
(522, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:01:08'),
(523, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:01:15'),
(524, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:01:18'),
(525, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:05:38'),
(526, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:05:41'),
(527, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 4.7, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":4.7,\"attendance_pct\":83,\"total_grades\":3}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:05:51'),
(528, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 4.7, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":4.7,\"attendance_pct\":83,\"total_grades\":3}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:06:16'),
(529, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:08:55'),
(530, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:08:57'),
(531, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:09:04'),
(532, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:09:07'),
(533, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:09:07'),
(534, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:09:17'),
(535, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:09:23'),
(536, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:09:24'),
(537, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:18:05'),
(538, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:18:07'),
(539, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:27:49'),
(540, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"is_internal\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:28:09'),
(541, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"is_internal\":0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:28:15'),
(542, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:45:28'),
(543, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:46:27'),
(544, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:46:29'),
(545, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:46:29'),
(546, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:48:15'),
(547, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:51:20'),
(548, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":1,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:51:21'),
(549, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:53:15'),
(550, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:53:17'),
(551, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 20:56:24'),
(552, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 09:07:00'),
(553, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 10:52:32'),
(554, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 19:26:00'),
(555, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 20:20:58'),
(556, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 20:21:00'),
(557, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 20:21:00'),
(558, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 20:25:00'),
(559, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":1,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 20:25:08'),
(560, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 21:07:05'),
(561, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 21:07:18'),
(562, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 21:07:21'),
(563, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 21:08:40'),
(564, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 21:08:42'),
(565, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 21:20:05'),
(566, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 21:20:07'),
(567, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 21:20:13'),
(568, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-02 21:31:25'),
(569, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 15:43:09'),
(570, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 15:43:30'),
(571, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 15:43:32'),
(572, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 15:44:33'),
(573, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 15:44:35'),
(574, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 16:59:38'),
(575, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:02:39'),
(576, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:02:41'),
(577, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:02:58'),
(578, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:03:00');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `user_role`, `action`, `module`, `description`, `target_type`, `target_id`, `old_data`, `new_data`, `ip_address`, `user_agent`, `device`, `created_at`) VALUES
(579, 2, 'Giảng Viên', 'teacher', 'QUIZ_CREATE', 'Quiz', 'Tạo đề thi/bài tập mới: Writing ex (writing, 1 task(s))', 'Quiz', '90', NULL, '{\"title\":\"Writing ex\",\"category\":\"exercise\",\"skill_type\":\"writing\",\"duration_minutes\":\"45\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:05:05'),
(580, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:05:07'),
(581, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:05:10'),
(582, 3, 'Học Viên', 'student', 'QUIZ_START', 'Quiz', 'Học viên bắt đầu làm bài: Writing ex (Lần làm thứ: 1)', 'Quiz', '90', NULL, '{\"category\":\"exercise\",\"skill_type\":\"writing\",\"attempt_num\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:05:18'),
(583, 3, 'Học Viên', 'student', 'WRITING_SUBMIT', 'Quiz', 'Học viên nộp bài viết tự luận (Writing) cho bài \"Writing ex\" (Mã bài nộp: #106)', 'QuizAttempt', '106', NULL, '{\"quiz_id\":\"90\",\"quiz_title\":\"Writing ex\",\"task_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:06:20'),
(584, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:06:26'),
(585, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:06:28'),
(586, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:11:42'),
(587, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:11:45'),
(588, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:11:45'),
(589, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":2,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:13:15'),
(590, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:14:01'),
(591, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:14:04'),
(592, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-03 17:14:04'),
(593, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 08:24:15'),
(594, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 08:24:15'),
(595, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 08:41:45'),
(596, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 08:41:47'),
(597, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 09:17:54'),
(598, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 09:18:15'),
(599, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 09:18:15'),
(600, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 09:52:05'),
(601, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 09:52:07'),
(602, 2, 'Giảng Viên', 'teacher', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:07:36'),
(603, 2, 'Giảng Viên', 'teacher', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:07:51'),
(604, 2, 'Giảng Viên', 'teacher', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:08:02'),
(605, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:09:46'),
(606, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:10:18'),
(607, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:10:23'),
(608, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:11:06'),
(609, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:13:33'),
(610, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:13:33'),
(611, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:17:48'),
(612, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:17:50'),
(613, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:19:25'),
(614, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:19:28'),
(615, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:19:28'),
(616, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:20:27'),
(617, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":2,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:20:29'),
(618, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:27:11'),
(619, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:28:47'),
(620, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:29:09'),
(621, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:31:24'),
(622, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:31:24'),
(623, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":2,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:31:26'),
(624, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:31:33'),
(625, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:32:53'),
(626, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:32:55'),
(627, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:33:24'),
(628, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:33:28'),
(629, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:34:16'),
(630, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:35:08'),
(631, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:48:56'),
(632, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:48:56'),
(633, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:54:54'),
(634, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":2,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:54:56'),
(635, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:56:54'),
(636, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:56:58'),
(637, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:56:58'),
(638, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:58:24'),
(639, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 10:58:26'),
(640, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:01:34'),
(641, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:01:37'),
(642, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:04:03'),
(643, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:04:08'),
(644, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:04:08'),
(645, 1, 'Quản Trị Viên', 'admin', 'CONTRACT_CREATE', 'Contract', 'Tạo hợp đồng mới cho: Đỗ Thùy Dương - Loại: labor', 'Contract', '63', NULL, '{\"user_id\":8,\"note\":\"test\",\"type\":\"labor\",\"status\":\"signed\",\"content\":\"{\\\"training_program\\\":\\\"\\\",\\\"training_form\\\":\\\"Tập trung hoặc không tập trung (offline hoặc online)\\\",\\\"total_sessions\\\":\\\"\\\",\\\"study_goal\\\":\\\"\\\",\\\"contract_value\\\":\\\"\\\",\\\"contract_value_words\\\":\\\"\\\",\\\"payment_1_amount\\\":\\\"\\\",\\\"payment_1_words\\\":\\\"\\\",\\\"payment_1_date\\\":\\\"\\\",\\\"payment_2_amount\\\":\\\"\\\",\\\"payment_2_words\\\":\\\"\\\",\\\"payment_2_date\\\":\\\"\\\",\\\"labor_type\\\":\\\"Có thời hạn\\\",\\\"professional_title\\\":\\\"\\\",\\\"job_position\\\":\\\"Giáo viên\\\\\\/Trợ giảng\\\",\\\"responsibilities\\\":\\\"Các hoạt động dự giờ, đào tạo, giảng dạy và các hoạt động ngoại khóa theo sự phân công của Trung tâm.\\\",\\\"working_hours\\\":\\\"Theo yêu cầu công việc và sự thỏa thuận giữa hai bên.\\\",\\\"effective_date\\\":\\\"\\\",\\\"signing_date\\\":\\\"\\\"}\",\"created_at\":\"2026-09-04 11:04:34\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:04:34'),
(646, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:05:35'),
(647, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:05:37'),
(648, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:07:38'),
(649, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:07:40'),
(650, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:07:40'),
(651, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:11:56'),
(652, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:11:59'),
(653, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:11:59'),
(654, 2, NULL, 'manager', 'COURSE_CREATE', 'Course', 'Manager [Manager Tester] phê duyệt tạo khóa học mới: Khóa Học Test Approval 6a9a454645a51 (Đề xuất bởi Admin: Admin)', 'Course', '1201', NULL, '{\"name\":\"Khóa Học Test Approval 6a9a454645a51\",\"description\":\"Mô tả test approval workflow\",\"entry_score\":\"4.5\",\"target_score\":\"6.5\",\"price\":5000000,\"duration\":30,\"status\":\"active\",\"created_at\":\"2026-09-04 11:12:54\"}', '127.0.0.1', '', 'Không xác định', '2026-09-04 11:12:54'),
(655, 1, NULL, 'admin', 'APPROVAL_REJECT', 'Manager', 'Manager [Manager Tester] từ chối yêu cầu #3 [Cập nhật lớp học #1201: Lớp Test Approval 6a9a454648566 - ĐÃ ĐỀ XUẤT SỬA] từ Admin: Admin. Lý do: Phòng P999 đang sửa chữa, không đổi được', 'ChangeRequest', '3', '{\"status\":\"pending\"}', '{\"status\":\"rejected\",\"review_note\":\"Phòng P999 đang sửa chữa, không đổi được\"}', '127.0.0.1', '', 'Không xác định', '2026-09-04 11:12:54'),
(656, 1, NULL, 'admin', 'CONTRACT_DELETE', 'Contract', 'Manager [Manager Tester] phê duyệt xóa hợp đồng #64 (Đề xuất bởi Admin: Admin)', 'Contract', '64', '{\"id\":64,\"user_id\":1,\"note\":\"Hợp đồng thử nghiệm\",\"type\":\"service\",\"content\":\"{\\\"terms\\\":\\\"Test terms\\\"}\",\"file_path\":null,\"status\":\"draft\",\"created_at\":\"2026-09-04 11:12:54\",\"updated_at\":null}', NULL, '127.0.0.1', '', 'Không xác định', '2026-09-04 11:12:54'),
(657, 2, NULL, 'manager', 'COURSE_CREATE', 'Course', 'Tạo mới khóa học: Khóa Học Do Manager Tạo Trực Tiếp 6a9a45464c97f (Giá: 8.500.000 đ)', 'Course', '1202', NULL, '{\"name\":\"Khóa Học Do Manager Tạo Trực Tiếp 6a9a45464c97f\",\"description\":\"Khóa tạo trực tiếp bởi Manager\",\"entry_score\":\"5.0\",\"target_score\":\"7.0\",\"price\":8500000,\"duration\":40,\"status\":\"active\"}', '127.0.0.1', '', 'Không xác định', '2026-09-04 11:12:54'),
(658, 2, NULL, 'manager', 'COURSE_CREATE', 'Course', 'Manager [Manager Tester] phê duyệt tạo khóa học mới: Khóa Học Test Approval 6a9a45d266853 (Đề xuất bởi Admin: Admin)', 'Course', '1203', NULL, '{\"name\":\"Khóa Học Test Approval 6a9a45d266853\",\"description\":\"Mô tả test approval workflow\",\"entry_score\":\"4.5\",\"target_score\":\"6.5\",\"price\":5000000,\"duration\":30,\"status\":\"active\",\"created_at\":\"2026-09-04 11:15:14\"}', '127.0.0.1', '', 'Không xác định', '2026-09-04 11:15:14'),
(659, 1, NULL, 'admin', 'APPROVAL_REJECT', 'Manager', 'Manager [Manager Tester] từ chối yêu cầu #9 [Cập nhật lớp học #1202: Lớp Test Approval 6a9a45d268d66 - ĐÃ ĐỀ XUẤT SỬA] từ Admin: Admin. Lý do: Phòng P999 đang sửa chữa, không đổi được', 'ChangeRequest', '9', '{\"status\":\"pending\"}', '{\"status\":\"rejected\",\"review_note\":\"Phòng P999 đang sửa chữa, không đổi được\"}', '127.0.0.1', '', 'Không xác định', '2026-09-04 11:15:14'),
(660, 1, NULL, 'admin', 'CONTRACT_DELETE', 'Contract', 'Manager [Manager Tester] phê duyệt xóa hợp đồng #65 (Đề xuất bởi Admin: Admin)', 'Contract', '65', '{\"id\":65,\"user_id\":1,\"note\":\"Hợp đồng thử nghiệm\",\"type\":\"service\",\"content\":\"{\\\"terms\\\":\\\"Test terms\\\"}\",\"file_path\":null,\"status\":\"draft\",\"created_at\":\"2026-09-04 11:15:14\",\"updated_at\":null}', NULL, '127.0.0.1', '', 'Không xác định', '2026-09-04 11:15:14'),
(661, 2, NULL, 'manager', 'COURSE_CREATE', 'Course', 'Tạo mới khóa học: Khóa Học Do Manager Tạo Trực Tiếp 6a9a45d26d560 (Giá: 8.500.000 đ)', 'Course', '1204', NULL, '{\"name\":\"Khóa Học Do Manager Tạo Trực Tiếp 6a9a45d26d560\",\"description\":\"Khóa tạo trực tiếp bởi Manager\",\"entry_score\":\"5.0\",\"target_score\":\"7.0\",\"price\":8500000,\"duration\":40,\"status\":\"active\"}', '127.0.0.1', '', 'Không xác định', '2026-09-04 11:15:14'),
(662, 65, 'Quan Ly Trung Tam', 'manager', 'CONTRACT_DELETE', 'Contract', 'Manager [Quan Ly Trung Tam] phê duyệt xóa hợp đồng #63 (Đề xuất bởi Admin: Quản Trị Viên)', 'Contract', '63', '{\"id\":63,\"user_id\":8,\"note\":\"test\",\"type\":\"labor\",\"content\":\"{\\\"training_program\\\":\\\"\\\",\\\"training_form\\\":\\\"Tập trung hoặc không tập trung (offline hoặc online)\\\",\\\"total_sessions\\\":\\\"\\\",\\\"study_goal\\\":\\\"\\\",\\\"contract_value\\\":\\\"\\\",\\\"contract_value_words\\\":\\\"\\\",\\\"payment_1_amount\\\":\\\"\\\",\\\"payment_1_words\\\":\\\"\\\",\\\"payment_1_date\\\":\\\"\\\",\\\"payment_2_amount\\\":\\\"\\\",\\\"payment_2_words\\\":\\\"\\\",\\\"payment_2_date\\\":\\\"\\\",\\\"labor_type\\\":\\\"Có thời hạn\\\",\\\"professional_title\\\":\\\"\\\",\\\"job_position\\\":\\\"Giáo viên\\\\\\/Trợ giảng\\\",\\\"responsibilities\\\":\\\"Các hoạt động dự giờ, đào tạo, giảng dạy và các hoạt động ngoại khóa theo sự phân công của Trung tâm.\\\",\\\"working_hours\\\":\\\"Theo yêu cầu công việc và sự thỏa thuận giữa hai bên.\\\",\\\"effective_date\\\":\\\"\\\",\\\"signing_date\\\":\\\"\\\"}\",\"file_path\":null,\"status\":\"signed\",\"created_at\":\"2026-09-04 11:04:34\",\"updated_at\":null}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:17:29'),
(663, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:17:41'),
(664, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:17:44'),
(665, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:18:33'),
(666, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:18:36'),
(667, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:18:36'),
(668, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:18:58'),
(669, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:19:00'),
(670, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:19:05'),
(671, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:19:22'),
(672, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:19:22'),
(673, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:24:05'),
(674, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:24:31'),
(675, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:24:34'),
(676, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:24:34'),
(677, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:35:07'),
(678, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:35:08'),
(679, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:35:11'),
(680, 2, NULL, 'manager', 'COURSE_CREATE', 'Course', 'Manager [Manager Tester] phê duyệt tạo khóa học mới: Khóa Học Test Approval 6a9a4ff4e93a2 (Đề xuất bởi Admin: Admin)', 'Course', '1205', NULL, '{\"name\":\"Khóa Học Test Approval 6a9a4ff4e93a2\",\"description\":\"Mô tả test approval workflow\",\"entry_score\":\"4.5\",\"target_score\":\"6.5\",\"price\":5000000,\"duration\":30,\"status\":\"active\",\"created_at\":\"2026-09-04 11:58:28\"}', '127.0.0.1', '', 'Không xác định', '2026-09-04 11:58:28'),
(681, 1, NULL, 'admin', 'APPROVAL_REJECT', 'Manager', 'Manager [Manager Tester] từ chối yêu cầu #14 [Cập nhật lớp học #1203: Lớp Test Approval 6a9a4ff4eb401 - ĐÃ ĐỀ XUẤT SỬA] từ Admin: Admin. Lý do: Phòng P999 đang sửa chữa, không đổi được', 'ChangeRequest', '14', '{\"status\":\"pending\"}', '{\"status\":\"rejected\",\"review_note\":\"Phòng P999 đang sửa chữa, không đổi được\"}', '127.0.0.1', '', 'Không xác định', '2026-09-04 11:58:28'),
(682, 1, NULL, 'admin', 'CONTRACT_DELETE', 'Contract', 'Manager [Manager Tester] phê duyệt xóa hợp đồng #66 (Đề xuất bởi Admin: Admin)', 'Contract', '66', '{\"id\":66,\"user_id\":1,\"note\":\"Hợp đồng thử nghiệm\",\"type\":\"service\",\"content\":\"{\\\"terms\\\":\\\"Test terms\\\"}\",\"file_path\":null,\"status\":\"draft\",\"created_at\":\"2026-09-04 11:58:28\",\"updated_at\":null}', NULL, '127.0.0.1', '', 'Không xác định', '2026-09-04 11:58:28'),
(683, 2, NULL, 'manager', 'COURSE_CREATE', 'Course', 'Tạo mới khóa học: Khóa Học Do Manager Tạo Trực Tiếp 6a9a4ff4ef399 (Giá: 8.500.000 đ)', 'Course', '1206', NULL, '{\"name\":\"Khóa Học Do Manager Tạo Trực Tiếp 6a9a4ff4ef399\",\"description\":\"Khóa tạo trực tiếp bởi Manager\",\"entry_score\":\"5.0\",\"target_score\":\"7.0\",\"price\":8500000,\"duration\":40,\"status\":\"active\"}', '127.0.0.1', '', 'Không xác định', '2026-09-04 11:58:28'),
(684, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:59:14'),
(685, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 11:59:17'),
(686, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:03:30'),
(687, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:03:31'),
(688, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:05:14'),
(689, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:05:18'),
(690, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:05:18'),
(691, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:06:21'),
(692, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:06:27'),
(693, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:06:27'),
(694, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:08:34'),
(695, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:08:40'),
(696, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:12:34'),
(697, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:12:37'),
(698, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:12:37'),
(699, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:17:14'),
(700, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:17:16'),
(701, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:18:03');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `user_role`, `action`, `module`, `description`, `target_type`, `target_id`, `old_data`, `new_data`, `ip_address`, `user_agent`, `device`, `created_at`) VALUES
(702, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:18:06'),
(703, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:18:06'),
(704, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:34:08'),
(705, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:34:09'),
(706, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:34:11'),
(707, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:34:16'),
(708, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:39:47'),
(709, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:43:14'),
(710, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:43:14'),
(711, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:44:21'),
(712, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:44:39'),
(713, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:44:42'),
(714, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:44:42'),
(715, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:47:15'),
(716, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:47:27'),
(717, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:47:28'),
(718, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:54:44'),
(719, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 12:54:50'),
(720, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 13:11:06'),
(721, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Public Doc', 'Document', '81', NULL, '{\"slug\":\"qa-doc-public-6a9a5f7952eeb\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 13:11:43'),
(722, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Public Doc', 'Document', '79', NULL, '{\"slug\":\"qa-doc-public-6a9a5db73403e\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 13:11:43'),
(723, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 13:11:44'),
(724, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 13:11:44'),
(725, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 13:11:44'),
(726, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 13:11:44'),
(727, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 13:11:44'),
(728, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 13:11:44'),
(729, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 13:34:30'),
(730, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 13:34:33'),
(731, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:04:37'),
(732, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:04:50'),
(733, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:04:50'),
(734, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:05:04'),
(735, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:05:07'),
(736, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:05:07'),
(737, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:05:37'),
(738, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:05:39'),
(739, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:07:44'),
(740, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:07:48'),
(741, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:09:01'),
(742, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:09:03'),
(743, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:26:17'),
(744, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:26:19'),
(745, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:26:19'),
(746, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:27:32'),
(747, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:27:37'),
(748, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:27:37'),
(749, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:29:27'),
(750, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:29:32'),
(751, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:32:53'),
(752, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:32:56'),
(753, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:50:36'),
(754, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:50:38'),
(755, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:50:38'),
(756, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:50:41'),
(757, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:50:42'),
(758, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:52:45'),
(759, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:56:15'),
(760, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:56:20'),
(761, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:58:06'),
(762, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:58:57'),
(763, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 14:59:16'),
(764, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:00:47'),
(765, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:01:13'),
(766, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:01:58'),
(767, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:01:59'),
(768, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:02:41'),
(769, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:02:43'),
(770, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:03:46'),
(771, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:03:48'),
(772, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:04:38'),
(773, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:04:40'),
(774, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:04:40'),
(775, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:04:50'),
(776, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:04:51'),
(777, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:05:07'),
(778, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:05:15'),
(779, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:05:22'),
(780, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:19:18'),
(781, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:19:43'),
(782, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:20:48'),
(783, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:20:49'),
(784, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:20:51'),
(785, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:20:53'),
(786, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 15:35:59'),
(787, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:08:50'),
(788, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:08:50'),
(789, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:08:59'),
(790, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:09:07'),
(791, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:09:10'),
(792, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:16:03'),
(793, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:16:06'),
(794, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:18:07'),
(795, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:18:09'),
(796, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:23:54'),
(797, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:23:56'),
(798, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:27:14'),
(799, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:27:18'),
(800, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:27:18'),
(801, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:27:28'),
(802, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:27:32'),
(803, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:41:50'),
(804, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:41:52'),
(805, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:41:52'),
(806, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:44:28'),
(807, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:44:33'),
(808, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:47:21'),
(809, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:47:23'),
(810, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:47:37'),
(811, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:47:39'),
(812, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:55:50'),
(813, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:55:52'),
(814, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:55:52'),
(815, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:55:56'),
(816, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:55:59'),
(817, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:58:06'),
(818, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:58:08'),
(819, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 21:58:08'),
(820, NULL, NULL, 'guest', 'ASSESSMENT_UPDATE', 'Assessment', 'Manager [Manager Test Admin] phê duyệt cập nhật phiếu đánh giá #1 (Đề xuất bởi: Teacher Test User (Giáo viên))', 'AssessmentReport', '1', '{\"id\":1,\"student_id\":3,\"class_id\":12,\"level\":\"\",\"teacher_name\":\"\",\"examiner_name\":\"Quản Trị Viên\",\"listening_score\":\"20\\/40\",\"listening_ielts\":\"5.0\",\"listening_comment\":\"Tạm ổn\",\"reading_score\":\"25\\/40\",\"reading_ielts\":\"5.5\",\"reading_comment\":\"Tốt\",\"speaking_score\":\"6.0\",\"speaking_ielts\":\"6.0\",\"speaking_comment\":\"tốt\",\"writing_score\":\"5.5\",\"writing_ielts\":\"5.5\",\"writing_comment\":\"Ổn\",\"listening_link\":\"\",\"reading_link\":\"\",\"speaking_link\":\"\",\"writing_link\":\"\",\"listening_strength\":\"\",\"reading_strength\":\"\",\"speaking_strength\":\"\",\"writing_strength\":\"\",\"listening_weakness\":\"\",\"reading_weakness\":\"\",\"speaking_weakness\":\"\",\"writing_weakness\":\"\",\"listening_improve\":\"\",\"reading_improve\":\"\",\"speaking_improve\":\"\",\"writing_improve\":\"\",\"overall_band\":\"5.5\",\"rating_result\":\"Pass\",\"report_date\":\"2026-08-29\",\"created_by\":1,\"created_at\":\"2026-08-29 08:48:42\",\"speaking_details\":\"{\\\"fluency\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"pronunciation\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"}}\",\"writing_task1_details\":\"{\\\"achievement\\\":{\\\"score\\\":\\\"7\\\",\\\"comment\\\":\\\"\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"6\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"writing_task2_details\":\"{\\\"response\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"overall_strength\":\"1\",\"overall_weakness\":\"1\",\"overall_improve\":\"1\"}', '{\"id\":1,\"student_id\":3,\"class_id\":12,\"level\":\"\",\"teacher_name\":\"\",\"examiner_name\":\"Quản Trị Viên\",\"listening_score\":\"20\\/40\",\"listening_ielts\":\"5.0\",\"listening_comment\":\"Tạm ổn\",\"reading_score\":\"25\\/40\",\"reading_ielts\":\"5.5\",\"reading_comment\":\"Tốt\",\"speaking_score\":\"6.0\",\"speaking_ielts\":\"6.0\",\"speaking_comment\":\"tốt\",\"writing_score\":\"5.5\",\"writing_ielts\":\"5.5\",\"writing_comment\":\"Ổn\",\"listening_link\":\"\",\"reading_link\":\"\",\"speaking_link\":\"\",\"writing_link\":\"\",\"listening_strength\":\"\",\"reading_strength\":\"\",\"speaking_strength\":\"\",\"writing_strength\":\"\",\"listening_weakness\":\"\",\"reading_weakness\":\"\",\"speaking_weakness\":\"\",\"writing_weakness\":\"\",\"listening_improve\":\"\",\"reading_improve\":\"\",\"speaking_improve\":\"\",\"writing_improve\":\"\",\"overall_band\":\"8.5\",\"rating_result\":\"Pass\",\"report_date\":\"2026-08-29\",\"created_by\":1,\"created_at\":\"2026-08-29 08:48:42\",\"speaking_details\":\"{\\\"fluency\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"pronunciation\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"}}\",\"writing_task1_details\":\"{\\\"achievement\\\":{\\\"score\\\":\\\"7\\\",\\\"comment\\\":\\\"\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"6\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"writing_task2_details\":\"{\\\"response\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"overall_strength\":\"Automated Test: Excellent performance in speaking and writing\",\"overall_weakness\":\"1\",\"overall_improve\":\"1\"}', '127.0.0.1', '', 'Không xác định', '2026-09-04 22:00:38');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `user_role`, `action`, `module`, `description`, `target_type`, `target_id`, `old_data`, `new_data`, `ip_address`, `user_agent`, `device`, `created_at`) VALUES
(821, NULL, NULL, 'guest', 'ASSESSMENT_UPDATE', 'Assessment', 'Manager [Manager Test Admin] phê duyệt cập nhật phiếu đánh giá #1 (Đề xuất bởi: Teacher Test User (Giáo viên))', 'AssessmentReport', '1', '{\"id\":1,\"student_id\":3,\"class_id\":12,\"level\":\"\",\"teacher_name\":\"\",\"examiner_name\":\"Quản Trị Viên\",\"listening_score\":\"20\\/40\",\"listening_ielts\":\"5.0\",\"listening_comment\":\"Tạm ổn\",\"reading_score\":\"25\\/40\",\"reading_ielts\":\"5.5\",\"reading_comment\":\"Tốt\",\"speaking_score\":\"6.0\",\"speaking_ielts\":\"6.0\",\"speaking_comment\":\"tốt\",\"writing_score\":\"5.5\",\"writing_ielts\":\"5.5\",\"writing_comment\":\"Ổn\",\"listening_link\":\"\",\"reading_link\":\"\",\"speaking_link\":\"\",\"writing_link\":\"\",\"listening_strength\":\"\",\"reading_strength\":\"\",\"speaking_strength\":\"\",\"writing_strength\":\"\",\"listening_weakness\":\"\",\"reading_weakness\":\"\",\"speaking_weakness\":\"\",\"writing_weakness\":\"\",\"listening_improve\":\"\",\"reading_improve\":\"\",\"speaking_improve\":\"\",\"writing_improve\":\"\",\"overall_band\":\"5.5\",\"rating_result\":\"Pass\",\"report_date\":\"2026-08-29\",\"created_by\":1,\"created_at\":\"2026-08-29 08:48:42\",\"speaking_details\":\"{\\\"fluency\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"pronunciation\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"}}\",\"writing_task1_details\":\"{\\\"achievement\\\":{\\\"score\\\":\\\"7\\\",\\\"comment\\\":\\\"\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"6\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"writing_task2_details\":\"{\\\"response\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"overall_strength\":\"Automated Test: Excellent performance in speaking and writing\",\"overall_weakness\":\"1\",\"overall_improve\":\"1\"}', '{\"id\":1,\"student_id\":3,\"class_id\":12,\"level\":\"\",\"teacher_name\":\"\",\"examiner_name\":\"Quản Trị Viên\",\"listening_score\":\"20\\/40\",\"listening_ielts\":\"5.0\",\"listening_comment\":\"Tạm ổn\",\"reading_score\":\"25\\/40\",\"reading_ielts\":\"5.5\",\"reading_comment\":\"Tốt\",\"speaking_score\":\"6.0\",\"speaking_ielts\":\"6.0\",\"speaking_comment\":\"tốt\",\"writing_score\":\"5.5\",\"writing_ielts\":\"5.5\",\"writing_comment\":\"Ổn\",\"listening_link\":\"\",\"reading_link\":\"\",\"speaking_link\":\"\",\"writing_link\":\"\",\"listening_strength\":\"\",\"reading_strength\":\"\",\"speaking_strength\":\"\",\"writing_strength\":\"\",\"listening_weakness\":\"\",\"reading_weakness\":\"\",\"speaking_weakness\":\"\",\"writing_weakness\":\"\",\"listening_improve\":\"\",\"reading_improve\":\"\",\"speaking_improve\":\"\",\"writing_improve\":\"\",\"overall_band\":\"8.5\",\"rating_result\":\"Pass\",\"report_date\":\"2026-08-29\",\"created_by\":1,\"created_at\":\"2026-08-29 08:48:42\",\"speaking_details\":\"{\\\"fluency\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"pronunciation\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"}}\",\"writing_task1_details\":\"{\\\"achievement\\\":{\\\"score\\\":\\\"7\\\",\\\"comment\\\":\\\"\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"6\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"writing_task2_details\":\"{\\\"response\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"overall_strength\":\"Automated Test: Excellent performance in speaking and writing\",\"overall_weakness\":\"1\",\"overall_improve\":\"1\"}', '127.0.0.1', '', 'Không xác định', '2026-09-04 22:00:52'),
(822, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:00:52'),
(823, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:00:55'),
(824, NULL, NULL, 'guest', 'ASSESSMENT_DELETE', 'Assessment', 'Manager [Manager Test] phê duyệt xóa phiếu đánh giá #6 (Đề xuất bởi: Admin Test)', 'AssessmentReport', '6', '{\"id\":6,\"student_id\":3,\"class_id\":10,\"level\":\"intermediate\",\"teacher_name\":\"Delete Test Teacher\",\"examiner_name\":\"Delete Test Examiner\",\"listening_score\":null,\"listening_ielts\":null,\"listening_comment\":null,\"reading_score\":null,\"reading_ielts\":null,\"reading_comment\":null,\"speaking_score\":null,\"speaking_ielts\":null,\"speaking_comment\":null,\"writing_score\":null,\"writing_ielts\":null,\"writing_comment\":null,\"listening_link\":null,\"reading_link\":null,\"speaking_link\":null,\"writing_link\":null,\"listening_strength\":null,\"reading_strength\":null,\"speaking_strength\":null,\"writing_strength\":null,\"listening_weakness\":null,\"reading_weakness\":null,\"speaking_weakness\":null,\"writing_weakness\":null,\"listening_improve\":null,\"reading_improve\":null,\"speaking_improve\":null,\"writing_improve\":null,\"overall_band\":\"6.0\",\"rating_result\":\"Pass\",\"report_date\":null,\"created_by\":1,\"created_at\":\"2026-09-04 22:01:32\",\"speaking_details\":null,\"writing_task1_details\":null,\"writing_task2_details\":null,\"overall_strength\":null,\"overall_weakness\":null,\"overall_improve\":null,\"student_name\":\"Học Viên\",\"student_email\":\"student@educentre.vn\",\"class_name\":\"Lớp Chính - KHÓA HỌC BEGINNER\",\"course_id\":4}', NULL, '127.0.0.1', '', 'Không xác định', '2026-09-04 22:01:32'),
(825, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:03:01'),
(826, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:03:03'),
(827, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:03:03'),
(828, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:04:15'),
(829, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:04:17'),
(830, NULL, NULL, 'guest', 'ASSESSMENT_UPDATE', 'Assessment', 'Manager [Manager Test Admin] phê duyệt cập nhật phiếu đánh giá #1 (Đề xuất bởi: Teacher Test User (Giáo viên))', 'AssessmentReport', '1', '{\"id\":1,\"student_id\":3,\"class_id\":12,\"level\":\"\",\"teacher_name\":\"\",\"examiner_name\":\"Quản Trị Viên\",\"listening_score\":\"20\\/40\",\"listening_ielts\":\"5.0\",\"listening_comment\":\"Tạm ổn\",\"reading_score\":\"25\\/40\",\"reading_ielts\":\"5.5\",\"reading_comment\":\"Tốt\",\"speaking_score\":\"6.0\",\"speaking_ielts\":\"6.0\",\"speaking_comment\":\"tốt\",\"writing_score\":\"5.5\",\"writing_ielts\":\"5.5\",\"writing_comment\":\"Ổn\",\"listening_link\":\"\",\"reading_link\":\"\",\"speaking_link\":\"\",\"writing_link\":\"\",\"listening_strength\":\"\",\"reading_strength\":\"\",\"speaking_strength\":\"\",\"writing_strength\":\"\",\"listening_weakness\":\"\",\"reading_weakness\":\"\",\"speaking_weakness\":\"\",\"writing_weakness\":\"\",\"listening_improve\":\"\",\"reading_improve\":\"\",\"speaking_improve\":\"\",\"writing_improve\":\"\",\"overall_band\":\"5.5\",\"rating_result\":\"Pass\",\"report_date\":\"2026-08-29\",\"created_by\":1,\"created_at\":\"2026-08-29 08:48:42\",\"speaking_details\":\"{\\\"fluency\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"pronunciation\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"}}\",\"writing_task1_details\":\"{\\\"achievement\\\":{\\\"score\\\":\\\"7\\\",\\\"comment\\\":\\\"\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"6\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"writing_task2_details\":\"{\\\"response\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"overall_strength\":\"Automated Test: Excellent performance in speaking and writing\",\"overall_weakness\":\"1\",\"overall_improve\":\"1\"}', '{\"id\":1,\"student_id\":3,\"class_id\":12,\"level\":\"\",\"teacher_name\":\"\",\"examiner_name\":\"Quản Trị Viên\",\"listening_score\":\"20\\/40\",\"listening_ielts\":\"5.0\",\"listening_comment\":\"Tạm ổn\",\"reading_score\":\"25\\/40\",\"reading_ielts\":\"5.5\",\"reading_comment\":\"Tốt\",\"speaking_score\":\"6.0\",\"speaking_ielts\":\"6.0\",\"speaking_comment\":\"tốt\",\"writing_score\":\"5.5\",\"writing_ielts\":\"5.5\",\"writing_comment\":\"Ổn\",\"listening_link\":\"\",\"reading_link\":\"\",\"speaking_link\":\"\",\"writing_link\":\"\",\"listening_strength\":\"\",\"reading_strength\":\"\",\"speaking_strength\":\"\",\"writing_strength\":\"\",\"listening_weakness\":\"\",\"reading_weakness\":\"\",\"speaking_weakness\":\"\",\"writing_weakness\":\"\",\"listening_improve\":\"\",\"reading_improve\":\"\",\"speaking_improve\":\"\",\"writing_improve\":\"\",\"overall_band\":\"8.5\",\"rating_result\":\"Pass\",\"report_date\":\"2026-08-29\",\"created_by\":1,\"created_at\":\"2026-08-29 08:48:42\",\"speaking_details\":\"{\\\"fluency\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"pronunciation\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"}}\",\"writing_task1_details\":\"{\\\"achievement\\\":{\\\"score\\\":\\\"7\\\",\\\"comment\\\":\\\"\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"6\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"writing_task2_details\":\"{\\\"response\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"overall_strength\":\"Automated Test: Excellent performance in speaking and writing\",\"overall_weakness\":\"1\",\"overall_improve\":\"1\"}', '127.0.0.1', '', 'Không xác định', '2026-09-04 22:06:22'),
(831, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:09:47'),
(832, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:09:50'),
(833, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:09:50'),
(834, 1, 'Quản Trị Viên', 'admin', 'USER_CREATE', 'User', 'Thêm nhanh học viên: 111 (111@gmail.com)', 'User', '560', NULL, '{\"full_name\":\"111\",\"email\":\"111@gmail.com\",\"role\":\"student\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:16:54'),
(835, 1, 'Quản Trị Viên', 'admin', 'USER_CREATE', 'User', 'Thêm nhanh học viên: 222 (222@gmail.com)', 'User', '561', NULL, '{\"full_name\":\"222\",\"email\":\"222@gmail.com\",\"role\":\"student\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:16:54'),
(836, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:30:56'),
(837, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:30:58'),
(838, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:32:35'),
(839, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:32:37'),
(840, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:32:37'),
(841, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:32:59'),
(842, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:33:02'),
(843, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:33:02'),
(844, 65, 'Quan Ly Trung Tam', 'manager', 'ENROLLMENT_UPDATE', 'Enrollment', 'Manager [Quan Ly Trung Tam] phê duyệt cập nhật ghi danh #438 (Đề xuất bởi Admin: Quản Trị Viên)', 'Enrollment', '438', '{\"id\":438,\"student_id\":561,\"course_id\":null,\"class_id\":null,\"enrolled_at\":\"2026-09-04 22:16:54\",\"status\":\"active\"}', '{\"course_id\":4,\"class_id\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:33:24'),
(845, 65, 'Quan Ly Trung Tam', 'manager', 'ASSESSMENT_UPDATE', 'Assessment', 'Manager [Quan Ly Trung Tam] phê duyệt cập nhật phiếu đánh giá #5 (Đề xuất bởi: Quản Trị Viên (Admin))', 'AssessmentReport', '5', '{\"id\":5,\"student_id\":6,\"class_id\":12,\"level\":\"PRE-IELTS\",\"teacher_name\":\"Giảng Viên\",\"examiner_name\":\"Quản Trị Viên\",\"listening_score\":\"22\\/40\",\"listening_ielts\":\"5.5\",\"listening_comment\":\"Cần luyện thêm khả năng nghe chính tả và nhận diện bẫy (distractors). [SEED]\",\"reading_score\":\"24\\/40\",\"reading_ielts\":\"5.5\",\"reading_comment\":\"Tốc độ đọc còn chậm, chưa hoàn thành kịp 5 câu cuối Passage 3. [SEED]\",\"speaking_score\":\"6.0\",\"speaking_ielts\":\"6.0\",\"speaking_comment\":\"Ý tưởng tốt nhưng đôi lúc ngập ngừng khi gặp chủ đề trừu tượng Part 3. [SEED]\",\"writing_score\":\"6.0\",\"writing_ielts\":\"6.0\",\"writing_comment\":\"Cần chú ý liên kết giữa các câu bằng cohesive devices phong phú hơn. [SEED]\",\"listening_link\":null,\"reading_link\":null,\"speaking_link\":null,\"writing_link\":null,\"listening_strength\":null,\"reading_strength\":null,\"speaking_strength\":null,\"writing_strength\":null,\"listening_weakness\":null,\"reading_weakness\":null,\"speaking_weakness\":null,\"writing_weakness\":null,\"listening_improve\":null,\"reading_improve\":null,\"speaking_improve\":null,\"writing_improve\":null,\"overall_band\":\"6.0\",\"rating_result\":\"Pass\",\"report_date\":\"2026-09-01\",\"created_by\":1,\"created_at\":\"2026-09-01 15:00:00\",\"speaking_details\":null,\"writing_task1_details\":null,\"writing_task2_details\":null,\"overall_strength\":null,\"overall_weakness\":null,\"overall_improve\":null,\"student_name\":\"Bùi Hoàng Nam\",\"student_email\":\"hoangnam.bui@gmail.com\",\"class_name\":\"Lớp Chính - KHÓA HỌC PRE IELTS\",\"course_id\":5}', '{\"level\":\"PRE-IELTS\",\"teacher_name\":\"Giảng Viên\",\"examiner_name\":\"Quản Trị Viên\",\"listening_score\":\"22\\/40\",\"listening_ielts\":\"7.0\",\"listening_comment\":\"Cần luyện thêm khả năng nghe chính tả và nhận diện bẫy (distractors). [SEED]\",\"reading_score\":\"24\\/40\",\"reading_ielts\":\"5.5\",\"reading_comment\":\"Tốc độ đọc còn chậm, chưa hoàn thành kịp 5 câu cuối Passage 3. [SEED]\",\"speaking_score\":\"6.0\",\"speaking_ielts\":\"6.0\",\"speaking_comment\":\"Ý tưởng tốt nhưng đôi lúc ngập ngừng khi gặp chủ đề trừu tượng Part 3. [SEED]\",\"writing_score\":\"6.0\",\"writing_ielts\":\"6.0\",\"writing_comment\":\"Cần chú ý liên kết giữa các câu bằng cohesive devices phong phú hơn. [SEED]\",\"listening_link\":\"\",\"reading_link\":\"\",\"speaking_link\":\"\",\"writing_link\":\"\",\"listening_strength\":\"\",\"reading_strength\":\"\",\"speaking_strength\":\"\",\"writing_strength\":\"\",\"listening_weakness\":\"\",\"reading_weakness\":\"\",\"speaking_weakness\":\"\",\"writing_weakness\":\"\",\"listening_improve\":\"\",\"reading_improve\":\"\",\"speaking_improve\":\"\",\"writing_improve\":\"\",\"overall_strength\":\"hhhhhh\",\"overall_weakness\":\"hhhhh\",\"overall_improve\":\"hhhhhhkkkk\",\"speaking_details\":\"{\\\"fluency\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"pronunciation\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"}}\",\"writing_task1_details\":\"{\\\"achievement\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"}}\",\"writing_task2_details\":\"{\\\"response\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"}}\",\"overall_band\":\"6.0\",\"rating_result\":\"Pass\",\"report_date\":\"2026-09-01\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:48:54'),
(846, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:49:05'),
(847, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:49:07'),
(848, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:49:07'),
(849, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:51:23'),
(850, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:55:00'),
(851, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:55:00'),
(852, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:55:07'),
(853, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', 'Desktop - Chrome - Windows 10/11', '2026-09-04 22:57:47'),
(854, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', 'Desktop - Chrome - Windows 10/11', '2026-09-04 22:57:58'),
(855, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', 'Desktop - Chrome - Windows 10/11', '2026-09-04 22:58:25'),
(856, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', 'Desktop - Chrome - Windows 10/11', '2026-09-04 22:58:25'),
(857, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 22:59:41'),
(858, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:08'),
(859, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:08'),
(860, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:08'),
(861, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:08'),
(862, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:09'),
(863, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:09'),
(864, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:09'),
(865, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:09'),
(866, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:09'),
(867, 3, 'Học Viên', 'student', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Học Viên', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:10'),
(868, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:10'),
(869, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:10'),
(870, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Academic Reading Practice Test 1 - Full Test', 'Document', '77', NULL, '{\"slug\":\"ielts-academic-reading-practice-test-1-full-test\",\"access_type\":\"student\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:12'),
(871, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:12'),
(872, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:12'),
(873, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:12'),
(874, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:12'),
(875, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:13'),
(876, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:13'),
(877, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:13'),
(878, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:13'),
(879, 2, 'Giảng Viên', 'teacher', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Giảng Viên', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:14'),
(880, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:19'),
(881, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:19'),
(882, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:19'),
(883, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:19'),
(884, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:19'),
(885, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:19'),
(886, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:19'),
(887, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:19'),
(888, 65, 'Quan Ly Trung Tam', 'manager', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quan Ly Trung Tam', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:20'),
(889, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:20'),
(890, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:20'),
(891, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:20'),
(892, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:20'),
(893, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:21'),
(894, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:21'),
(895, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:23'),
(896, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:23'),
(897, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:23'),
(898, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:23'),
(899, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:24'),
(900, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:24'),
(901, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:24'),
(902, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:24'),
(903, 1, 'Quản Trị Viên', 'admin', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quản Trị Viên', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:25'),
(904, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:25'),
(905, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:25'),
(906, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:25'),
(907, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:25'),
(908, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:25'),
(909, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:25'),
(910, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:25'),
(911, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:25'),
(912, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:02:27'),
(913, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:11:59'),
(914, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:12:01'),
(915, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:12:01'),
(916, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:12:09'),
(917, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:12:15'),
(918, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:12:34'),
(919, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:12:36'),
(920, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:12:36'),
(921, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:13:11'),
(922, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:09');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `user_role`, `action`, `module`, `description`, `target_type`, `target_id`, `old_data`, `new_data`, `ip_address`, `user_agent`, `device`, `created_at`) VALUES
(923, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:09'),
(924, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:09'),
(925, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:09'),
(926, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:10'),
(927, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:10'),
(928, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:10'),
(929, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:10'),
(930, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:11'),
(931, 3, 'Học Viên', 'student', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Học Viên', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:11'),
(932, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:11'),
(933, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:11'),
(934, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Academic Reading Practice Test 1 - Full Test', 'Document', '77', NULL, '{\"slug\":\"ielts-academic-reading-practice-test-1-full-test\",\"access_type\":\"student\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:13'),
(935, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:13'),
(936, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:13'),
(937, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:13'),
(938, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:13'),
(939, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:13'),
(940, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:13'),
(941, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:14'),
(942, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:14'),
(943, 2, 'Giảng Viên', 'teacher', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Giảng Viên', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:15'),
(944, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:19'),
(945, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:19'),
(946, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:20'),
(947, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:20'),
(948, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:20'),
(949, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:20'),
(950, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:20'),
(951, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:20'),
(952, 65, 'Quan Ly Trung Tam', 'manager', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quan Ly Trung Tam', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:20'),
(953, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:21'),
(954, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:21'),
(955, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:21'),
(956, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:21'),
(957, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:21'),
(958, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:21'),
(959, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:23'),
(960, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:23'),
(961, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:23'),
(962, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:24'),
(963, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:24'),
(964, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:24'),
(965, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:24'),
(966, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:25'),
(967, 1, 'Quản Trị Viên', 'admin', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quản Trị Viên', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:25'),
(968, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:25'),
(969, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:25'),
(970, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:25'),
(971, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:25'),
(972, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:26'),
(973, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:26'),
(974, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:26'),
(975, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:26'),
(976, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:14:27'),
(977, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:15:30'),
(978, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:20:55'),
(979, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:20:56'),
(980, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:20:56'),
(981, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:20:56'),
(982, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:20:56'),
(983, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:20:56'),
(984, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:20:56'),
(985, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:20:57'),
(986, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:20:57'),
(987, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:20:57'),
(988, 3, 'Học Viên', 'student', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Học Viên', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:20:57'),
(989, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:20:58'),
(990, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:20:58'),
(991, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Academic Reading Practice Test 1 - Full Test', 'Document', '77', NULL, '{\"slug\":\"ielts-academic-reading-practice-test-1-full-test\",\"access_type\":\"student\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:00'),
(992, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:00'),
(993, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:00'),
(994, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:00'),
(995, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:01'),
(996, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:01'),
(997, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:01'),
(998, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:01'),
(999, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:01'),
(1000, 2, 'Giảng Viên', 'teacher', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Giảng Viên', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:02'),
(1001, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:07'),
(1002, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:08'),
(1003, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:08'),
(1004, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:08'),
(1005, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:08'),
(1006, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:08'),
(1007, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:08'),
(1008, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:08'),
(1009, 65, 'Quan Ly Trung Tam', 'manager', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quan Ly Trung Tam', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:09'),
(1010, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:09'),
(1011, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:09'),
(1012, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:09'),
(1013, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:10'),
(1014, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:10'),
(1015, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:10'),
(1016, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:12'),
(1017, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:13'),
(1018, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:13'),
(1019, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:13'),
(1020, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:14'),
(1021, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:14'),
(1022, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:14'),
(1023, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:14'),
(1024, 1, 'Quản Trị Viên', 'admin', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quản Trị Viên', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:14'),
(1025, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:15'),
(1026, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:15'),
(1027, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:15'),
(1028, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:15'),
(1029, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:15'),
(1030, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:15'),
(1031, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:15'),
(1032, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:15'),
(1033, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:21:17'),
(1034, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:13'),
(1035, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:13'),
(1036, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:13'),
(1037, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:13'),
(1038, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:13'),
(1039, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:13'),
(1040, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:14'),
(1041, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:14'),
(1042, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:14'),
(1043, 3, 'Học Viên', 'student', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Học Viên', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:14'),
(1044, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:14'),
(1045, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:15'),
(1046, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Academic Reading Practice Test 1 - Full Test', 'Document', '77', NULL, '{\"slug\":\"ielts-academic-reading-practice-test-1-full-test\",\"access_type\":\"student\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:16'),
(1047, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:16'),
(1048, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:16'),
(1049, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:16'),
(1050, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:17'),
(1051, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:17'),
(1052, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:17'),
(1053, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:17'),
(1054, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:17'),
(1055, 2, 'Giảng Viên', 'teacher', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Giảng Viên', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:18'),
(1056, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:22'),
(1057, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:22'),
(1058, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:22'),
(1059, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:22'),
(1060, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:23'),
(1061, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:23'),
(1062, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:23'),
(1063, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:23'),
(1064, 65, 'Quan Ly Trung Tam', 'manager', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quan Ly Trung Tam', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:23'),
(1065, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:23'),
(1066, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:23'),
(1067, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:24'),
(1068, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:24'),
(1069, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:24');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `user_role`, `action`, `module`, `description`, `target_type`, `target_id`, `old_data`, `new_data`, `ip_address`, `user_agent`, `device`, `created_at`) VALUES
(1070, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:24'),
(1071, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:26'),
(1072, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:26'),
(1073, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:26'),
(1074, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:26'),
(1075, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:27'),
(1076, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:27'),
(1077, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:27'),
(1078, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:27'),
(1079, 1, 'Quản Trị Viên', 'admin', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quản Trị Viên', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:28'),
(1080, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:28'),
(1081, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:28'),
(1082, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:28'),
(1083, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:28'),
(1084, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:28'),
(1085, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:29'),
(1086, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:29'),
(1087, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:29'),
(1088, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:24:30'),
(1089, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:25:24'),
(1090, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:20'),
(1091, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:20'),
(1092, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:20'),
(1093, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:20'),
(1094, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:21'),
(1095, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:21'),
(1096, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:21'),
(1097, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:22'),
(1098, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:22'),
(1099, 3, 'Học Viên', 'student', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Học Viên', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:22'),
(1100, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:22'),
(1101, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:22'),
(1102, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Academic Reading Practice Test 1 - Full Test', 'Document', '77', NULL, '{\"slug\":\"ielts-academic-reading-practice-test-1-full-test\",\"access_type\":\"student\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:25'),
(1103, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:25'),
(1104, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:25'),
(1105, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:25'),
(1106, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:25'),
(1107, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:25'),
(1108, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:25'),
(1109, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:26'),
(1110, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:26'),
(1111, 2, 'Giảng Viên', 'teacher', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Giảng Viên', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:27'),
(1112, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:32'),
(1113, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:32'),
(1114, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:32'),
(1115, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:32'),
(1116, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:32'),
(1117, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:32'),
(1118, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:33'),
(1119, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:33'),
(1120, 65, 'Quan Ly Trung Tam', 'manager', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quan Ly Trung Tam', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:33'),
(1121, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:34'),
(1122, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:34'),
(1123, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:34'),
(1124, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:34'),
(1125, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:34'),
(1126, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:34'),
(1127, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:37'),
(1128, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:37'),
(1129, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:37'),
(1130, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:37'),
(1131, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:38'),
(1132, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:38'),
(1133, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:38'),
(1134, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:38'),
(1135, 1, 'Quản Trị Viên', 'admin', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quản Trị Viên', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:39'),
(1136, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:39'),
(1137, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:39'),
(1138, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:39'),
(1139, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:39'),
(1140, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:40'),
(1141, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:40'),
(1142, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:40'),
(1143, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:40'),
(1144, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:29:42'),
(1145, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:15'),
(1146, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:15'),
(1147, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:15'),
(1148, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:15'),
(1149, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:15'),
(1150, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:16'),
(1151, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:16'),
(1152, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:16'),
(1153, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:16'),
(1154, 3, 'Học Viên', 'student', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Học Viên', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:17'),
(1155, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:17'),
(1156, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 6.2, Chuyên cần: 83%)', 'Grade', '3', NULL, '{\"avg_score\":6.2,\"attendance_pct\":83,\"total_grades\":8}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:17'),
(1157, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Academic Reading Practice Test 1 - Full Test', 'Document', '77', NULL, '{\"slug\":\"ielts-academic-reading-practice-test-1-full-test\",\"access_type\":\"student\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:19'),
(1158, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Listening Practice Test 1 - Academic & General', 'Document', '76', NULL, '{\"slug\":\"ielts-listening-practice-test-1-academic-general\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:19'),
(1159, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: IELTS Reading Practice Test 1 (Academic)', 'Document', '75', NULL, '{\"slug\":\"ielts-reading-practice-test-1-academic\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:20'),
(1160, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:20'),
(1161, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:20'),
(1162, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:20'),
(1163, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"access_type\":\"public\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:20'),
(1164, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:20'),
(1165, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:21'),
(1166, 2, 'Giảng Viên', 'teacher', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Giảng Viên', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:22'),
(1167, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:27'),
(1168, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:27'),
(1169, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:27'),
(1170, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:27'),
(1171, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:27'),
(1172, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:27'),
(1173, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:28'),
(1174, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:28'),
(1175, 65, 'Quan Ly Trung Tam', 'manager', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quan Ly Trung Tam', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:28'),
(1176, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:28'),
(1177, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:29'),
(1178, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:29'),
(1179, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:29'),
(1180, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:29'),
(1181, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:29'),
(1182, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:32'),
(1183, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:32'),
(1184, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:32'),
(1185, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:32'),
(1186, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:33'),
(1187, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:33'),
(1188, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:33'),
(1189, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:33'),
(1190, 1, 'Quản Trị Viên', 'admin', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quản Trị Viên', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:34'),
(1191, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:34'),
(1192, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:34'),
(1193, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:34'),
(1194, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:34'),
(1195, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:35'),
(1196, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:35'),
(1197, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:35'),
(1198, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:35'),
(1199, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-04 23:30:37'),
(1200, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:41:07'),
(1201, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:41:10'),
(1202, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:41:13'),
(1203, 2, 'Giảng Viên', 'teacher', 'QUIZ_CREATE', 'Quiz', 'Tạo đề thi/bài tập mới: tesssst (writing, 1 task(s))', 'Quiz', '176', NULL, '{\"title\":\"tesssst\",\"category\":\"exercise\",\"skill_type\":\"writing\",\"duration_minutes\":\"45\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:41:46'),
(1204, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:41:49'),
(1205, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:41:53'),
(1206, 3, 'Học Viên', 'student', 'QUIZ_START', 'Quiz', 'Học viên bắt đầu làm bài: tesssst (Lần làm thứ: 1)', 'Quiz', '176', NULL, '{\"category\":\"exercise\",\"skill_type\":\"writing\",\"attempt_num\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-04 23:41:59'),
(1207, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:12:47'),
(1208, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:18:27'),
(1209, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:18:29'),
(1210, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:18:29'),
(1211, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:18:35'),
(1212, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:18:46'),
(1213, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:19:00'),
(1214, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:20:14'),
(1215, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:20:16');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `user_role`, `action`, `module`, `description`, `target_type`, `target_id`, `old_data`, `new_data`, `ip_address`, `user_agent`, `device`, `created_at`) VALUES
(1216, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:20:28'),
(1217, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:20:31'),
(1218, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:20:31'),
(1219, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:20:56'),
(1220, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:20:59'),
(1221, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:29:15'),
(1222, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:29:18'),
(1223, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:29:18'),
(1224, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:29:54'),
(1225, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:29:58'),
(1226, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:30:24'),
(1227, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:30:25'),
(1228, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:30:28'),
(1229, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:30:31'),
(1230, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:31:56'),
(1231, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:31:57'),
(1232, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:32:35'),
(1233, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:33:05'),
(1234, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:33:06'),
(1235, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:33:10'),
(1236, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:33:13'),
(1237, 2, 'Giảng Viên', 'teacher', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Giảng Viên', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:44:15'),
(1238, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:48:02'),
(1239, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:48:10'),
(1240, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:48:10'),
(1241, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:50:01'),
(1242, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:50:13'),
(1243, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:50:30'),
(1244, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:50:32'),
(1245, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:51:50'),
(1246, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:51:53'),
(1247, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:51:53'),
(1248, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:52:01'),
(1249, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 15:52:03'),
(1250, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:18:41'),
(1251, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:18:44'),
(1252, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:18:44'),
(1253, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:21:45'),
(1254, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:23:14'),
(1255, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:23:15'),
(1256, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:23:18'),
(1257, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:23:20'),
(1258, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:23:20'),
(1259, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:23:35'),
(1260, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:23:40'),
(1261, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:24:27'),
(1262, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:24:29'),
(1263, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:24:35'),
(1264, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:24:35'),
(1265, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:26:10'),
(1266, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:26:28'),
(1267, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:26:30'),
(1268, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:26:30'),
(1269, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:26:49'),
(1270, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:26:51'),
(1271, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 16:26:51'),
(1272, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:00:38'),
(1273, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:00:38'),
(1274, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:10:28'),
(1275, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:10:31'),
(1276, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:16:54'),
(1277, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:16:56'),
(1278, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:16:57'),
(1279, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:18:41'),
(1280, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:21:06'),
(1281, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:21:09'),
(1282, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:21:09'),
(1283, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:22:13'),
(1284, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:22:28'),
(1285, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:22:35'),
(1286, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:23:17'),
(1287, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:23:19'),
(1288, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:23:19'),
(1289, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:25:50'),
(1290, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:25:52'),
(1291, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:25:52'),
(1292, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:38:59'),
(1293, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:42:34'),
(1294, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:42:36'),
(1295, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:44:36'),
(1296, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:44:37'),
(1297, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:45:42'),
(1298, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:45:45'),
(1299, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:45:50'),
(1300, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:45:58'),
(1301, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:48:48'),
(1302, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:53:23'),
(1303, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:55:50'),
(1304, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:55:52'),
(1305, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 19:57:07'),
(1306, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:01:23'),
(1307, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:01:24'),
(1308, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:05:18'),
(1309, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:11:19'),
(1310, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:12:26'),
(1311, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:12:28'),
(1312, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:12:28'),
(1313, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:13:30'),
(1314, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:13:32'),
(1315, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:43:11'),
(1316, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:43:13'),
(1317, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:43:13'),
(1318, 1, 'Quản Trị Viên', 'admin', 'QUIZ_UPDATE', 'Quiz', 'Cập nhật đề thi/bài tập: tesssst (ID: 176)', 'Quiz', '176', '{\"id\":176,\"title\":\"tesssst\",\"description\":\"\",\"category\":\"exercise\",\"skill_type\":\"writing\",\"score_scale\":\"10\",\"pdf_url\":\"uploads\\/quiz\\/pdf\\/quiz_pdf_6a9af4cae87f52.29583896.pdf\",\"audio_url\":null,\"max_attempts\":1,\"show_result\":1,\"pass_score\":\"5.0\",\"due_date\":null,\"access_code\":null,\"duration_minutes\":0,\"audio_max_plays\":0,\"writing_task_count\":1,\"is_active\":1,\"created_by\":2,\"created_at\":\"2026-09-04 23:41:46\",\"updated_at\":null}', '{\"title\":\"tesssst\",\"category\":\"exercise\",\"skill_type\":\"writing\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:46:48'),
(1319, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:52:56'),
(1320, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:52:57'),
(1321, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:53:01'),
(1322, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:53:01'),
(1323, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:54:38'),
(1324, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:54:40'),
(1325, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:54:40'),
(1326, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:58:05'),
(1327, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 20:58:12'),
(1328, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:18:42'),
(1329, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:18:44'),
(1330, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:27:59'),
(1331, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:28:04'),
(1332, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:28:14'),
(1333, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:32:15'),
(1334, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:32:15'),
(1335, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:32:29'),
(1336, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:48:20'),
(1337, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:48:23'),
(1338, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:52:46'),
(1339, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:52:48'),
(1340, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:52:48'),
(1341, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-05 21:52:59'),
(1342, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-10 16:06:01'),
(1343, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-10 16:06:01');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `user_role`, `action`, `module`, `description`, `target_type`, `target_id`, `old_data`, `new_data`, `ip_address`, `user_agent`, `device`, `created_at`) VALUES
(1344, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-10 16:06:11'),
(1345, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-10 16:06:35'),
(1346, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-10 16:06:38'),
(1347, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-10 16:06:44'),
(1348, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-10 16:06:47'),
(1349, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-10 16:07:08'),
(1350, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-10 16:07:13'),
(1351, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-10 16:07:13'),
(1352, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 12:54:46'),
(1353, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 12:54:46'),
(1354, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 12:54:52'),
(1355, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 12:54:55'),
(1356, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 12:54:55'),
(1357, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 13:13:53'),
(1358, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 13:42:24'),
(1359, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 14:29:50'),
(1360, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 14:29:50'),
(1361, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 14:29:54'),
(1362, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:19:19'),
(1363, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:19:19'),
(1364, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:27:40'),
(1365, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:28:26'),
(1366, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:29:37'),
(1367, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:30:57'),
(1368, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:31:15'),
(1369, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:31:27'),
(1370, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:32:28'),
(1371, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":0,\"late_recorded_count\":6}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:32:40'),
(1372, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:33:20'),
(1373, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:33:40'),
(1374, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:34:48'),
(1375, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:36:20'),
(1376, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:37:10'),
(1377, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:38:18'),
(1378, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:38:48'),
(1379, 2, 'Giảng Viên', 'teacher', 'ATTENDANCE_RECORD', 'Attendance', 'Thực hiện điểm danh lớp PRE-IELTS - Lớp chiều, buổi \"Lesson 7\": 2/2 có mặt, 0 vắng, 0 trễ', 'Class', '30', NULL, '{\"present\":2,\"absent\":0,\"late\":0,\"total\":2}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:40:43'),
(1380, 2, 'Giảng Viên', 'teacher', 'ATTENDANCE_UPDATE', 'Attendance', 'Sửa kết quả điểm danh lớp PRE-IELTS - Lớp chiều, buổi \"Lesson 7\": Có mặt 2, Vắng 0, Trễ 0', 'Class', '30', '{\"41\":\"present\",\"39\":\"present\"}', '{\"39\":\"present\",\"41\":\"present\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:40:58'),
(1381, 2, 'Giảng Viên', 'teacher', 'ATTENDANCE_UPDATE', 'Attendance', 'Sửa kết quả điểm danh lớp PRE-IELTS - Lớp chiều, buổi \"Lesson 7\": Có mặt 2, Vắng 0, Trễ 0', 'Class', '30', '{\"41\":\"present\",\"39\":\"present\"}', '{\"39\":\"present\",\"41\":\"present\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:41:12'),
(1382, 2, 'Giảng Viên', 'teacher', 'ATTENDANCE_UPDATE', 'Attendance', 'Sửa kết quả điểm danh lớp PRE-IELTS - Lớp chiều, buổi \"Lesson 7\": Có mặt 2, Vắng 0, Trễ 0', 'Class', '30', '{\"41\":\"present\",\"39\":\"present\"}', '{\"39\":\"present\",\"41\":\"present\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:43:13'),
(1383, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:43:41'),
(1384, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:44:55'),
(1385, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:44:55'),
(1386, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:51:18'),
(1387, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:52:48'),
(1388, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 16:52:48'),
(1389, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:37:42'),
(1390, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:38:34'),
(1391, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:38:36'),
(1392, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:38:37'),
(1393, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:40:23'),
(1394, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:42:22'),
(1395, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:42:25'),
(1396, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:42:25'),
(1397, 1, 'Quản Trị Viên', 'admin', 'CLASS_SESSION_ADD', 'ClassSession', 'Thêm ca học mới (#399) ngày 2026-09-11 (08:00-10:00) cho lớp Lớp Chính - KHÓA HỌC PRE IELTS', 'Class', '12', NULL, '{\"session_id\":\"399\",\"class_id\":\"12\",\"date\":\"2026-09-11\",\"reason\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:43:12'),
(1398, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:44:30'),
(1399, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:44:33'),
(1400, 3, 'Học Viên', 'student', 'QUIZ_START', 'Quiz', 'Học viên bắt đầu làm bài: tesssst (Lần làm thứ: 1)', 'Quiz', '176', NULL, '{\"category\":\"exercise\",\"skill_type\":\"writing\",\"attempt_num\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:48:07'),
(1401, 3, 'Học Viên', 'student', 'WRITING_SUBMIT', 'Quiz', 'Học viên nộp bài viết tự luận (Writing) cho bài \"tesssst\" (Mã bài nộp: #188)', 'QuizAttempt', '188', NULL, '{\"quiz_id\":\"176\",\"quiz_title\":\"tesssst\",\"task_count\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:48:21'),
(1402, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:48:51'),
(1403, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:48:55'),
(1404, 2, 'Giảng Viên', 'teacher', 'WRITING_GRADE', 'Grade', 'Chấm bài tự luận (Writing) của học viên Học Viên: Điểm 5.3/9', 'WritingSubmission', '12', NULL, '{\"scores\":{\"task_achievement\":4.5,\"coherence\":4.5,\"lexical\":5.5,\"grammar\":6.5},\"avg_score\":5.3,\"feedback\":\"phaanf 1 looix\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-11 17:51:03'),
(1405, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-12 10:39:42');

-- --------------------------------------------------------

--
-- Table structure for table `change_requests`
--

CREATE TABLE `change_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `entity_type` enum('contract','course','class','enrollment','assessment') NOT NULL COMMENT 'Phan he doi tuong',
  `action_type` enum('create','update','delete','add_student','remove_student') NOT NULL COMMENT 'Loai hanh dong',
  `target_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'ID cua ban ghi muc tieu (NULL neu create)',
  `title` varchar(255) NOT NULL COMMENT 'Tieu de mo ta hanh dong',
  `description` text DEFAULT NULL COMMENT 'Ghi chu them cua Admin de xuat',
  `before_data` longtext DEFAULT NULL COMMENT 'JSON snapshot du lieu truoc thay doi',
  `after_data` longtext DEFAULT NULL COMMENT 'JSON du lieu de xuat sau thay doi',
  `extra_data` longtext DEFAULT NULL COMMENT 'JSON metadata phu tro',
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending' COMMENT 'Trang thai phe duyet',
  `requested_by` int(10) UNSIGNED NOT NULL COMMENT 'ID cua Admin de xuat',
  `requested_by_name` varchar(100) DEFAULT NULL COMMENT 'Ten hien thi Admin de xuat',
  `reviewed_by` int(10) UNSIGNED DEFAULT NULL COMMENT 'ID cua Manager duyet/tu choi',
  `reviewed_by_name` varchar(100) DEFAULT NULL COMMENT 'Ten hien thi Manager',
  `reviewed_at` datetime DEFAULT NULL COMMENT 'Thoi gian xu ly duyet/tu choi',
  `review_note` text DEFAULT NULL COMMENT 'Ly do tu choi hoac ghi chu cua Manager',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `change_requests`
--

INSERT INTO `change_requests` (`id`, `entity_type`, `action_type`, `target_id`, `title`, `description`, `before_data`, `after_data`, `extra_data`, `status`, `requested_by`, `requested_by_name`, `reviewed_by`, `reviewed_by_name`, `reviewed_at`, `review_note`, `created_at`, `updated_at`) VALUES
(1, 'contract', 'delete', 63, 'Xóa hợp đồng #63 của Đỗ Thùy Dương', NULL, '{\"id\":63,\"user_id\":8,\"note\":\"test\",\"type\":\"labor\",\"content\":\"{\\\"training_program\\\":\\\"\\\",\\\"training_form\\\":\\\"Tập trung hoặc không tập trung (offline hoặc online)\\\",\\\"total_sessions\\\":\\\"\\\",\\\"study_goal\\\":\\\"\\\",\\\"contract_value\\\":\\\"\\\",\\\"contract_value_words\\\":\\\"\\\",\\\"payment_1_amount\\\":\\\"\\\",\\\"payment_1_words\\\":\\\"\\\",\\\"payment_1_date\\\":\\\"\\\",\\\"payment_2_amount\\\":\\\"\\\",\\\"payment_2_words\\\":\\\"\\\",\\\"payment_2_date\\\":\\\"\\\",\\\"labor_type\\\":\\\"Có thời hạn\\\",\\\"professional_title\\\":\\\"\\\",\\\"job_position\\\":\\\"Giáo viên\\\\\\/Trợ giảng\\\",\\\"responsibilities\\\":\\\"Các hoạt động dự giờ, đào tạo, giảng dạy và các hoạt động ngoại khóa theo sự phân công của Trung tâm.\\\",\\\"working_hours\\\":\\\"Theo yêu cầu công việc và sự thỏa thuận giữa hai bên.\\\",\\\"effective_date\\\":\\\"\\\",\\\"signing_date\\\":\\\"\\\"}\",\"file_path\":null,\"status\":\"signed\",\"created_at\":\"2026-09-04 11:04:34\",\"updated_at\":null}', NULL, '{\"user_name\":\"Đỗ Thùy Dương\"}', 'approved', 1, 'Quản Trị Viên', 65, 'Quan Ly Trung Tam', '2026-09-04 11:17:29', 'ok', '2026-09-04 11:11:50', '2026-09-04 11:17:29'),
(4, 'contract', 'delete', 64, 'Xóa hợp đồng #64 của Quản Trị Viên', NULL, '{\"id\":64,\"user_id\":1,\"note\":\"Hợp đồng thử nghiệm\",\"type\":\"service\",\"content\":\"{\\\"terms\\\":\\\"Test terms\\\"}\",\"file_path\":null,\"status\":\"draft\",\"created_at\":\"2026-09-04 11:12:54\",\"updated_at\":null}', NULL, '{\"user_name\":\"Quản Trị Viên\"}', 'approved', 1, 'Admin', 2, 'Manager Tester', '2026-09-04 11:12:54', NULL, '2026-09-04 11:12:54', '2026-09-04 11:12:54'),
(5, 'course', 'update', 1, 'Khóa học Test Render View', NULL, '{\"name\":\"Tên cũ\",\"price\":3000000,\"duration\":\"20 buổi\"}', '{\"name\":\"Tên mới\",\"price\":4500000,\"duration\":\"25 buổi\"}', '{\"extra\":\"info\"}', 'pending', 1, 'Admin Test', NULL, NULL, NULL, NULL, '2026-09-04 11:13:26', NULL),
(6, 'course', 'update', 1, 'Khóa học Test Render View', NULL, '{\"name\":\"Tên cũ\",\"price\":3000000,\"duration\":\"20 buổi\"}', '{\"name\":\"Tên mới\",\"price\":4500000,\"duration\":\"25 buổi\"}', '{\"extra\":\"info\"}', 'pending', 1, 'Admin Test', NULL, NULL, NULL, NULL, '2026-09-04 11:13:51', NULL),
(10, 'contract', 'delete', 65, 'Xóa hợp đồng #65 của Quản Trị Viên', NULL, '{\"id\":65,\"user_id\":1,\"note\":\"Hợp đồng thử nghiệm\",\"type\":\"service\",\"content\":\"{\\\"terms\\\":\\\"Test terms\\\"}\",\"file_path\":null,\"status\":\"draft\",\"created_at\":\"2026-09-04 11:15:14\",\"updated_at\":null}', NULL, '{\"user_name\":\"Quản Trị Viên\"}', 'approved', 1, 'Admin', 2, 'Manager Tester', '2026-09-04 11:15:14', NULL, '2026-09-04 11:15:14', '2026-09-04 11:15:14'),
(15, 'contract', 'delete', 66, 'Xóa hợp đồng #66 của Quản Trị Viên', NULL, '{\"id\":66,\"user_id\":1,\"note\":\"Hợp đồng thử nghiệm\",\"type\":\"service\",\"content\":\"{\\\"terms\\\":\\\"Test terms\\\"}\",\"file_path\":null,\"status\":\"draft\",\"created_at\":\"2026-09-04 11:58:28\",\"updated_at\":null}', NULL, '{\"user_name\":\"Quản Trị Viên\"}', 'approved', 1, 'Admin', 2, 'Manager Tester', '2026-09-04 11:58:28', NULL, '2026-09-04 11:58:28', '2026-09-04 11:58:28'),
(16, 'assessment', 'update', 1, 'Test Cập nhật phiếu đánh giá #1', 'Test update from teacher', '{\"id\":1,\"student_id\":3,\"class_id\":12,\"level\":\"\",\"teacher_name\":\"\",\"examiner_name\":\"Quản Trị Viên\",\"listening_score\":\"20\\/40\",\"listening_ielts\":\"5.0\",\"listening_comment\":\"Tạm ổn\",\"reading_score\":\"25\\/40\",\"reading_ielts\":\"5.5\",\"reading_comment\":\"Tốt\",\"speaking_score\":\"6.0\",\"speaking_ielts\":\"6.0\",\"speaking_comment\":\"tốt\",\"writing_score\":\"5.5\",\"writing_ielts\":\"5.5\",\"writing_comment\":\"Ổn\",\"listening_link\":\"\",\"reading_link\":\"\",\"speaking_link\":\"\",\"writing_link\":\"\",\"listening_strength\":\"\",\"reading_strength\":\"\",\"speaking_strength\":\"\",\"writing_strength\":\"\",\"listening_weakness\":\"\",\"reading_weakness\":\"\",\"speaking_weakness\":\"\",\"writing_weakness\":\"\",\"listening_improve\":\"\",\"reading_improve\":\"\",\"speaking_improve\":\"\",\"writing_improve\":\"\",\"overall_band\":\"5.5\",\"rating_result\":\"Pass\",\"report_date\":\"2026-08-29\",\"created_by\":1,\"created_at\":\"2026-08-29 08:48:42\",\"speaking_details\":\"{\\\"fluency\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"pronunciation\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"}}\",\"writing_task1_details\":\"{\\\"achievement\\\":{\\\"score\\\":\\\"7\\\",\\\"comment\\\":\\\"\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"6\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"writing_task2_details\":\"{\\\"response\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"overall_strength\":\"1\",\"overall_weakness\":\"1\",\"overall_improve\":\"1\"}', '{\"id\":1,\"student_id\":3,\"class_id\":12,\"level\":\"\",\"teacher_name\":\"\",\"examiner_name\":\"Quản Trị Viên\",\"listening_score\":\"20\\/40\",\"listening_ielts\":\"5.0\",\"listening_comment\":\"Tạm ổn\",\"reading_score\":\"25\\/40\",\"reading_ielts\":\"5.5\",\"reading_comment\":\"Tốt\",\"speaking_score\":\"6.0\",\"speaking_ielts\":\"6.0\",\"speaking_comment\":\"tốt\",\"writing_score\":\"5.5\",\"writing_ielts\":\"5.5\",\"writing_comment\":\"Ổn\",\"listening_link\":\"\",\"reading_link\":\"\",\"speaking_link\":\"\",\"writing_link\":\"\",\"listening_strength\":\"\",\"reading_strength\":\"\",\"speaking_strength\":\"\",\"writing_strength\":\"\",\"listening_weakness\":\"\",\"reading_weakness\":\"\",\"speaking_weakness\":\"\",\"writing_weakness\":\"\",\"listening_improve\":\"\",\"reading_improve\":\"\",\"speaking_improve\":\"\",\"writing_improve\":\"\",\"overall_band\":\"8.5\",\"rating_result\":\"Pass\",\"report_date\":\"2026-08-29\",\"created_by\":1,\"created_at\":\"2026-08-29 08:48:42\",\"speaking_details\":\"{\\\"fluency\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"},\\\"pronunciation\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"\\\"}}\",\"writing_task1_details\":\"{\\\"achievement\\\":{\\\"score\\\":\\\"7\\\",\\\"comment\\\":\\\"\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"6\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"4\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"writing_task2_details\":\"{\\\"response\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"5\\\",\\\"comment\\\":\\\"cải thiện thêm\\\"}}\",\"overall_strength\":\"Automated Test: Excellent performance in speaking and writing\",\"overall_weakness\":\"1\",\"overall_improve\":\"1\"}', '{\"student_name\":\"Test Student\",\"class_name\":\"Test Class\",\"role\":\"teacher\",\"sender_title\":\"Giáo viên\"}', 'approved', 999, 'Teacher Test User (Giáo viên)', 1, 'Manager Test Admin', '2026-09-04 22:00:38', 'Approved by automated test', '2026-09-04 22:00:38', '2026-09-04 22:00:38'),
(20, 'assessment', 'update', 5, 'Cập nhật phiếu đánh giá #5: Bùi Hoàng Nam (Lớp Chính - KHÓA HỌC PRE IELTS)', 'Đề xuất chỉnh sửa phiếu đánh giá học viên Bùi Hoàng Nam từ Admin Quản Trị Viên', '{\"id\":5,\"student_id\":6,\"class_id\":12,\"level\":\"PRE-IELTS\",\"teacher_name\":\"Giảng Viên\",\"examiner_name\":\"Quản Trị Viên\",\"listening_score\":\"22\\/40\",\"listening_ielts\":\"5.5\",\"listening_comment\":\"Cần luyện thêm khả năng nghe chính tả và nhận diện bẫy (distractors). [SEED]\",\"reading_score\":\"24\\/40\",\"reading_ielts\":\"5.5\",\"reading_comment\":\"Tốc độ đọc còn chậm, chưa hoàn thành kịp 5 câu cuối Passage 3. [SEED]\",\"speaking_score\":\"6.0\",\"speaking_ielts\":\"6.0\",\"speaking_comment\":\"Ý tưởng tốt nhưng đôi lúc ngập ngừng khi gặp chủ đề trừu tượng Part 3. [SEED]\",\"writing_score\":\"6.0\",\"writing_ielts\":\"6.0\",\"writing_comment\":\"Cần chú ý liên kết giữa các câu bằng cohesive devices phong phú hơn. [SEED]\",\"listening_link\":null,\"reading_link\":null,\"speaking_link\":null,\"writing_link\":null,\"listening_strength\":null,\"reading_strength\":null,\"speaking_strength\":null,\"writing_strength\":null,\"listening_weakness\":null,\"reading_weakness\":null,\"speaking_weakness\":null,\"writing_weakness\":null,\"listening_improve\":null,\"reading_improve\":null,\"speaking_improve\":null,\"writing_improve\":null,\"overall_band\":\"6.0\",\"rating_result\":\"Pass\",\"report_date\":\"2026-09-01\",\"created_by\":1,\"created_at\":\"2026-09-01 15:00:00\",\"speaking_details\":null,\"writing_task1_details\":null,\"writing_task2_details\":null,\"overall_strength\":null,\"overall_weakness\":null,\"overall_improve\":null,\"student_name\":\"Bùi Hoàng Nam\",\"student_email\":\"hoangnam.bui@gmail.com\",\"class_name\":\"Lớp Chính - KHÓA HỌC PRE IELTS\",\"course_id\":5}', '{\"level\":\"PRE-IELTS\",\"teacher_name\":\"Giảng Viên\",\"examiner_name\":\"Quản Trị Viên\",\"listening_score\":\"22\\/40\",\"listening_ielts\":\"7.0\",\"listening_comment\":\"Cần luyện thêm khả năng nghe chính tả và nhận diện bẫy (distractors). [SEED]\",\"reading_score\":\"24\\/40\",\"reading_ielts\":\"5.5\",\"reading_comment\":\"Tốc độ đọc còn chậm, chưa hoàn thành kịp 5 câu cuối Passage 3. [SEED]\",\"speaking_score\":\"6.0\",\"speaking_ielts\":\"6.0\",\"speaking_comment\":\"Ý tưởng tốt nhưng đôi lúc ngập ngừng khi gặp chủ đề trừu tượng Part 3. [SEED]\",\"writing_score\":\"6.0\",\"writing_ielts\":\"6.0\",\"writing_comment\":\"Cần chú ý liên kết giữa các câu bằng cohesive devices phong phú hơn. [SEED]\",\"listening_link\":\"\",\"reading_link\":\"\",\"speaking_link\":\"\",\"writing_link\":\"\",\"listening_strength\":\"\",\"reading_strength\":\"\",\"speaking_strength\":\"\",\"writing_strength\":\"\",\"listening_weakness\":\"\",\"reading_weakness\":\"\",\"speaking_weakness\":\"\",\"writing_weakness\":\"\",\"listening_improve\":\"\",\"reading_improve\":\"\",\"speaking_improve\":\"\",\"writing_improve\":\"\",\"overall_strength\":\"hhhhhh\",\"overall_weakness\":\"hhhhh\",\"overall_improve\":\"hhhhhhkkkk\",\"speaking_details\":\"{\\\"fluency\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"pronunciation\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"}}\",\"writing_task1_details\":\"{\\\"achievement\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"}}\",\"writing_task2_details\":\"{\\\"response\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"coherence\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"lexical\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"},\\\"grammar\\\":{\\\"score\\\":\\\"\\\",\\\"comment\\\":\\\"\\\"}}\",\"overall_band\":\"6.0\",\"rating_result\":\"Pass\",\"report_date\":\"2026-09-01\"}', '{\"student_name\":\"Bùi Hoàng Nam\",\"class_name\":\"Lớp Chính - KHÓA HỌC PRE IELTS\",\"role\":\"admin\",\"sender_title\":\"Admin\"}', 'approved', 1, 'Quản Trị Viên (Admin)', 65, 'Quan Ly Trung Tam', '2026-09-04 22:48:54', 'ok', '2026-09-04 22:10:30', '2026-09-04 22:48:54'),
(21, 'contract', 'create', NULL, 'Thêm hợp đồng mới cho Bùi Hoàng Nam (Loại: labor)', NULL, NULL, '{\"user_id\":6,\"note\":\"\",\"type\":\"labor\",\"status\":\"draft\",\"content\":\"{\\\"training_program\\\":\\\"\\\",\\\"training_form\\\":\\\"Tập trung hoặc không tập trung (offline hoặc online)\\\",\\\"total_sessions\\\":\\\"\\\",\\\"study_goal\\\":\\\"\\\",\\\"contract_value\\\":\\\"\\\",\\\"contract_value_words\\\":\\\"\\\",\\\"payment_1_amount\\\":\\\"\\\",\\\"payment_1_words\\\":\\\"\\\",\\\"payment_1_date\\\":\\\"\\\",\\\"payment_2_amount\\\":\\\"\\\",\\\"payment_2_words\\\":\\\"\\\",\\\"payment_2_date\\\":\\\"\\\",\\\"labor_type\\\":\\\"Có thời hạn\\\",\\\"professional_title\\\":\\\"\\\",\\\"job_position\\\":\\\"Giáo viên\\\\\\/Trợ giảng\\\",\\\"responsibilities\\\":\\\"Các hoạt động dự giờ, đào tạo, giảng dạy và các hoạt động ngoại khóa theo sự phân công của Trung tâm.\\\",\\\"working_hours\\\":\\\"Theo yêu cầu công việc và sự thỏa thuận giữa hai bên.\\\",\\\"effective_date\\\":\\\"\\\",\\\"signing_date\\\":\\\"\\\"}\",\"created_at\":\"2026-09-04 22:15:20\"}', '{\"user_name\":\"Bùi Hoàng Nam\"}', 'pending', 1, 'Quản Trị Viên', NULL, NULL, NULL, NULL, '2026-09-04 22:15:20', NULL),
(22, 'enrollment', 'update', 438, 'Cập nhật đăng ký học #438 của 222', NULL, '{\"id\":438,\"student_id\":561,\"course_id\":null,\"class_id\":null,\"enrolled_at\":\"2026-09-04 22:16:54\",\"status\":\"active\"}', '{\"course_id\":4,\"class_id\":null}', '{\"student_name\":\"222\",\"course_name\":\"IELTS BEGINNER\",\"class_name\":\"Chưa xếp lớp\",\"old_course_name\":\"Chưa xếp khóa học\",\"old_class_name\":\"Chưa xếp lớp\"}', 'approved', 1, 'Quản Trị Viên', 65, 'Quan Ly Trung Tam', '2026-09-04 22:33:24', 'đồng ý', '2026-09-04 22:32:55', '2026-09-04 22:33:24');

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
(30, 'PRE-IELTS - Lớp chiều', 5, 2, 'Phòng 2', 'Thứ 3, 6, 7 | 18:00 - 21:00', 30, 'active', '2026-08-23 15:22:35');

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
  `status` enum('upcoming','taught','completed','cancelled') NOT NULL DEFAULT 'upcoming',
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_sessions`
--

INSERT INTO `class_sessions` (`id`, `class_id`, `session_date`, `start_time`, `end_time`, `topic`, `room`, `status`, `note`) VALUES
(4, 10, '2026-08-24', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'cancelled', NULL),
(5, 10, '2026-08-26', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'taught', NULL),
(6, 10, '2026-08-28', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'taught', NULL),
(7, 10, '2026-08-31', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'taught', NULL),
(8, 10, '2026-09-02', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'cancelled', NULL),
(9, 10, '2026-09-04', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'cancelled', NULL),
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
(21, 11, '2026-08-22', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'cancelled', NULL),
(22, 11, '2026-08-25', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'taught', NULL),
(23, 11, '2026-08-27', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'taught', NULL),
(24, 11, '2026-08-29', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'taught', NULL),
(25, 11, '2026-09-01', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'taught', NULL),
(26, 11, '2026-09-03', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'cancelled', NULL),
(27, 11, '2026-09-05', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'taught', NULL),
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
(38, 12, '2026-08-24', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'cancelled', NULL),
(39, 12, '2026-08-26', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'cancelled', NULL),
(40, 12, '2026-08-28', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'cancelled', NULL),
(41, 12, '2026-08-31', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'taught', NULL),
(42, 12, '2026-09-02', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'cancelled', NULL),
(43, 12, '2026-09-04', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'cancelled', NULL),
(44, 12, '2026-09-07', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'taught', NULL),
(45, 12, '2026-09-09', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'taught', NULL),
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
(65, 13, '2026-08-22', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'cancelled', NULL),
(66, 13, '2026-08-25', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'taught', NULL),
(67, 13, '2026-08-27', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'taught', NULL),
(68, 13, '2026-08-29', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'taught', NULL),
(69, 13, '2026-09-01', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'taught', NULL),
(70, 13, '2026-09-03', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'cancelled', NULL),
(71, 13, '2026-09-05', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'taught', NULL),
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
(92, 14, '2026-08-24', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'cancelled', NULL),
(93, 14, '2026-08-26', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'taught', NULL),
(94, 14, '2026-08-28', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'taught', NULL),
(95, 14, '2026-08-31', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'taught', NULL),
(96, 14, '2026-09-02', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'cancelled', NULL),
(97, 14, '2026-09-04', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'cancelled', NULL),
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
(112, 15, '2026-08-22', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'cancelled', NULL),
(113, 15, '2026-08-25', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'taught', NULL),
(114, 15, '2026-08-27', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'taught', NULL),
(115, 15, '2026-08-29', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'taught', NULL),
(116, 15, '2026-09-01', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'taught', NULL),
(117, 15, '2026-09-03', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'cancelled', NULL),
(118, 15, '2026-09-05', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'taught', NULL),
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
(132, 26, '2026-08-24', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'cancelled', NULL),
(133, 26, '2026-08-26', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'taught', NULL),
(134, 26, '2026-08-28', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'taught', NULL),
(135, 26, '2026-08-31', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'taught', NULL),
(136, 26, '2026-09-02', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'cancelled', NULL),
(137, 26, '2026-09-04', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'cancelled', NULL),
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
(149, 27, '2026-08-24', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'cancelled', NULL),
(150, 27, '2026-08-26', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'taught', NULL),
(151, 27, '2026-08-28', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'taught', NULL),
(152, 27, '2026-08-31', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'taught', NULL),
(153, 27, '2026-09-02', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'cancelled', NULL),
(154, 27, '2026-09-04', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'cancelled', NULL),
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
(176, 28, '2026-08-24', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'cancelled', NULL),
(177, 28, '2026-08-26', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'taught', NULL),
(178, 28, '2026-08-28', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'taught', NULL),
(179, 28, '2026-08-31', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'taught', NULL),
(180, 28, '2026-09-02', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'cancelled', NULL),
(181, 28, '2026-09-04', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'cancelled', NULL),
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
(196, 29, '2026-08-25', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'taught', NULL),
(197, 29, '2026-08-26', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'taught', NULL),
(198, 29, '2026-08-27', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'taught', NULL),
(199, 29, '2026-09-01', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'taught', NULL),
(200, 29, '2026-09-02', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'cancelled', NULL),
(201, 29, '2026-09-03', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'cancelled', NULL),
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
(223, 30, '2026-08-22', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'cancelled', NULL),
(224, 30, '2026-08-25', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'taught', NULL),
(225, 30, '2026-08-28', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'taught', NULL),
(226, 30, '2026-08-29', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'taught', NULL),
(227, 30, '2026-09-01', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'taught', NULL),
(228, 30, '2026-09-04', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'cancelled', NULL),
(229, 30, '2026-09-05', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'taught', NULL),
(230, 30, '2026-09-08', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'taught', NULL),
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
(399, 12, '2026-09-11', '08:00:00', '10:00:00', NULL, 'Phòng 2', 'taught', NULL);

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
(11, 'IELTS MASTER', '<h4>Giới thiệu khóa học</h4>\n<p>Khóa học cung cấp cho các bạn học viên phương pháp, bí quyết làm bài ưu việt cho từng dạng bài thi cụ thể. Đồng thời, phát triển khả năng Anh ngữ vượt trội giúp học viên tự tin đi du học, tham gia giảng dạy hoặc phục vụ công việc.</p>\n<h4>A. Lợi ích khóa học</h4>\n<ul>\n<li>Ôn luyện kỹ chiến dịch làm từng dạng bài trong đề thi IELTS, tập trung chuyên sâu vào 2 kỹ năng Speaking & Writing.</li>\n<li>Chú trọng phân tích các lỗi hay mắc phải ở band 6.5-7.0 IELTS để có hướng cải thiện để đạt được 7.5+ IELTS.</li>\n<li>Tăng ít nhất 700 từ vựng và cấu trúc ngữ pháp học thuật để đạt band 7.5+ IELTS.</li>\n<li>Thực hành luyện tập cả 4 kỹ năng ngay trên lớp.</li>\n<li>Áp dụng chiến lược, chiến thuật để đạt band 7.5+.</li>\n<li>Học viên được hoàn thiện ngữ âm, được giáo viên bản ngữ hướng dẫn các cách diễn đạt với ngôn ngữ và thành ngữ phong phú, nâng cao và tự nhiên.</li>\n</ul>\n<h4>B. Giáo trình & Nội dung</h4>\n<p><strong>Giáo trình:</strong> Mindset for IELTS (Cambridge), Complete IELTS, Cambridge 10-17, McMillan Direct to IELTS,…</p>\n<p><strong>Thời lượng:</strong> 20 buổi (18 buổi học + 1 buổi midterm test + 1 buổi final test)</p>\n<ul>\n<li><strong>Từ vựng:</strong> Nâng cấp 300 từ vựng theo chủ đề.</li>\n<li><strong>Ngữ pháp:</strong> Bổ sung những điểm ngữ pháp nâng cao.</li>\n<li><strong>Phát âm:</strong> Nhấn mạnh vào những phần học viên hay mắc lỗi. Tham gia mock-test liên tục.</li>\n<li><strong>Kỹ năng:</strong> Toàn bộ các dạng câu hỏi trong bài thi Listening và Reading đều được luyện tập theo các chủ đề với độ dài và độ khó như bài thi thật. Học viên sẽ được thực hành 8 bài viết Task 1 và 8 bài viết Task 2 do giảng viên trực tiếp chấm điểm và nhận xét.</li>\n</ul>\n<h4>C. Bài tập và Bổ trợ</h4>\n<p><strong>Tests:</strong> Mini skill test (online and offline): 15 tests, Midterm test + Final test (offline): 2 tests</p>\n<p><strong>Bổ trợ:</strong> Bổ trợ: 1 buổi/tuần</p>\n<p><strong>Tài liệu:</strong> The official Cambridge Guide to IELTS, Road to IELTS</p>\n<h4>D. Mô hình lớp học</h4>\n<p><strong>Mô hình:</strong> 1 giảng viên - (5-6) học viên</p>\n<ul>\n<li>Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.</li>\n<li>Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.</li>\n</ul>\n', NULL, 'advanced', '7.0', '7.5', 7000000.00, 20, '2026-08-22', '2029-08-22', 'active', '2026-08-19 15:14:55', '2026-08-21 23:31:42');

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
  `category` varchar(50) NOT NULL DEFAULT 'tai-lieu',
  `file_path` varchar(255) DEFAULT NULL,
  `duration_minutes` int(11) NOT NULL DEFAULT 0,
  `audio_url` varchar(500) DEFAULT NULL,
  `total_questions` int(11) NOT NULL DEFAULT 0,
  `answer_keys` longtext DEFAULT NULL,
  `writing_guide` longtext DEFAULT NULL,
  `quiz_id` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('published','draft') DEFAULT 'published',
  `access_type` enum('public','student','internal') NOT NULL DEFAULT 'public',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `is_internal` tinyint(1) DEFAULT 0,
  `author` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `title`, `slug`, `summary`, `content`, `thumbnail`, `category`, `file_path`, `duration_minutes`, `audio_url`, `total_questions`, `answer_keys`, `writing_guide`, `quiz_id`, `status`, `access_type`, `created_by`, `created_at`, `updated_at`, `is_internal`, `author`) VALUES
(1, 'Tài liệu IELTS', 'tai-lieu-ielts', 'Tài liệu IELTS cơ bản', 'Nội dung chi tiết', 'uploads/images/doc1.jpg', 'tai-lieu', NULL, 0, NULL, 0, NULL, NULL, NULL, 'published', 'public', NULL, '2026-05-15 10:00:00', NULL, 0, NULL),
(2, 'Video Luyện Nghe', 'video-luyen-nghe', 'Video luyện nghe tiếng Anh', 'Nội dung chi tiết', 'uploads/images/doc2.jpg', 'tai-lieu', NULL, 0, NULL, 0, NULL, NULL, NULL, 'published', 'public', NULL, '2026-05-15 10:00:00', '2026-09-04 08:55:39', 0, NULL),
(3, 'Trò Chơi Tiếng Anh', 'tro-choi-tieng-anh', 'Game học từ vựng', 'Nội dung chi tiết', 'uploads/images/doc3.jpg', 'tai-lieu', NULL, 0, NULL, 0, NULL, NULL, NULL, 'published', 'public', NULL, '2026-05-15 10:00:00', '2026-09-04 08:55:39', 0, NULL),
(14, 'Nội quy lớp học', 'noi-quy-lop-hoc', 'Nội quy', '<p><img alt=\"image\" src=\"http://localhost/EnglishDoAn/uploads/documents/editor/doc_editor_6a85666e0108d.jpg\" style=\"max-width:100%; height:auto; display:block; margin:10px 0;\" /></p>', '', 'tai-lieu', '', 0, NULL, 0, NULL, NULL, NULL, 'published', 'public', NULL, '2026-08-19 15:17:06', NULL, 0, NULL),
(75, 'IELTS Reading Practice Test 1 (Academic)', 'ielts-reading-practice-test-1-academic', 'Đề thi thử Reading mẫu Academic với 5 câu hỏi mô phỏng', '<p>Đoạn văn mẫu kiểm tra kỹ năng đọc hiểu.</p>', NULL, 'bo-de-r', NULL, 60, NULL, 5, '1. A\n2. B\n3. TRUE / T\n4. FALSE\n5. heading i', NULL, NULL, 'published', 'public', NULL, '2026-09-04 09:38:58', NULL, 0, NULL),
(76, 'IELTS Listening Practice Test 1 - Academic & General', 'ielts-listening-practice-test-1-academic-general', 'Bộ đề chuẩn phục vụ kiểm tra và đánh giá năng lực học viên.', '<p>Bộ đề tự luyện mô phỏng kỹ năng LISTENING được đồng bộ tự động từ đề thi: <strong>IELTS Listening Practice Test 1 - Academic &amp; General</strong>.</p>', NULL, 'bo-de-l', 'uploads/quiz/pdf/quiz_pdf_6a9276fc0a37d6.71133522.pdf', 40, 'uploads/quiz/audio/quiz_audio_6a927771a66879.26255708.mp3', 40, '1. Clarke\n2. 0412345678\n3. 15 October\n4. post office\n5. airport\n6. B\n7. A\n8. C\n9. B\n10. A\n11. F\n12. H\n13. A\n14. D\n15. C\n16. A\n17. C\n18. E\n19. F\n20. H\n21. C\n22. B\n23. A\n24. C\n25. B\n26. B\n27. D\n28. A\n29. C\n30. E\n31. agriculture\n32. soil erosion\n33. wind\n34. nutrients\n35. production\n36. insects\n37. predators\n38. diversity\n39. chemicals\n40. policy', '', 1, 'published', 'public', 2, '2026-09-04 09:52:29', '2026-09-04 10:18:29', 0, NULL),
(77, 'IELTS Academic Reading Practice Test 1 - Full Test', 'ielts-academic-reading-practice-test-1-full-test', 'Bộ đề chuẩn phục vụ kiểm tra và đánh giá năng lực học viên.', '<p>Bộ đề tự luyện mô phỏng kỹ năng READING được đồng bộ tự động từ đề thi: <strong>IELTS Academic Reading Practice Test 1 - Full Test</strong>.</p>', NULL, 'bo-de-r', 'uploads/quiz/pdf/placeholder.pdf', 60, NULL, 40, '1. TRUE\n2. FALSE\n3. NOT GIVEN\n4. TRUE\n5. FALSE\n6. TRUE\n7. NOT GIVEN\n8. clay\n9. wood\n10. temperatures\n11. glazing\n12. decoration\n13. export\n14. vi\n15. iii\n16. viii\n17. i\n18. v\n19. vii\n20. iv\n21. YES\n22. NO\n23. YES\n24. NOT GIVEN\n25. NO\n26. YES\n27. A\n28. C\n29. D\n30. B\n31. A\n32. C\n33. B\n34. D\n35. F\n36. fossil fuels\n37. greenhouse gas\n38. global warming\n39. solar radiation\n40. renewable energy', '', 2, 'published', 'student', 2, '2026-09-04 10:11:36', '2026-09-04 10:18:29', 0, NULL),
(78, 'IELTS Academic Writing Practice Test 1 - Tasks 1 & 2', 'ielts-academic-writing-practice-test-1-tasks-1-2', 'Bộ đề chuẩn phục vụ kiểm tra và đánh giá năng lực học viên.', '<p>Bộ đề tự luyện mô phỏng kỹ năng WRITING được đồng bộ tự động từ đề thi: <strong>IELTS Academic Writing Practice Test 1 - Tasks 1 &amp; 2</strong>.</p>', NULL, 'bo-de-w', 'uploads/quiz/pdf/placeholder.pdf', 60, NULL, 0, '', 'Bài mẫu IELTS Writing Task 1 & 2 Band 8.5 chi tiết...', 3, 'published', 'internal', 2, '2026-09-04 10:11:36', '2026-09-04 10:18:29', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `document_practice_attempts`
--

CREATE TABLE `document_practice_attempts` (
  `id` int(10) UNSIGNED NOT NULL,
  `document_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `guest_name` varchar(100) DEFAULT NULL,
  `guest_phone` varchar(20) DEFAULT NULL,
  `guest_email` varchar(100) DEFAULT NULL,
  `score` decimal(4,1) DEFAULT NULL,
  `correct_count` int(11) DEFAULT 0,
  `total_questions` int(11) DEFAULT 0,
  `answers_json` longtext DEFAULT NULL,
  `writing_content` longtext DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `document_practice_attempts`
--

INSERT INTO `document_practice_attempts` (`id`, `document_id`, `user_id`, `guest_name`, `guest_phone`, `guest_email`, `score`, `correct_count`, `total_questions`, `answers_json`, `writing_content`, `created_at`) VALUES
(1, 75, NULL, 'Nguyen Van Test', '0987654321', 'test@example.com', 6.0, 3, 5, '{\"1\":{\"question_num\":1,\"user_answer\":\"A\",\"correct_answer\":\"A\",\"is_correct\":true},\"2\":{\"question_num\":2,\"user_answer\":\"C\",\"correct_answer\":\"B\",\"is_correct\":false},\"3\":{\"question_num\":3,\"user_answer\":\"T\",\"correct_answer\":\"TRUE \\/ T\",\"is_correct\":true},\"4\":{\"question_num\":4,\"user_answer\":\"FALSE\",\"correct_answer\":\"FALSE\",\"is_correct\":true},\"5\":{\"question_num\":5,\"user_answer\":\"heading ii\",\"correct_answer\":\"heading i\",\"is_correct\":false}}', NULL, '2026-09-04 09:38:58'),
(2, 75, NULL, 'Tran Van Essay', '0912345678', 'essay@example.com', NULL, 0, 0, NULL, 'This is a sample essay about technology in education. Modern tools empower students to learn independently.', '2026-09-04 09:38:58'),
(3, 76, NULL, NULL, NULL, NULL, 0.0, 0, 40, '{\"1\":{\"question_num\":1,\"user_answer\":\"\",\"correct_answer\":\"Clarke\",\"is_correct\":false},\"2\":{\"question_num\":2,\"user_answer\":\"\",\"correct_answer\":\"0412345678\",\"is_correct\":false},\"3\":{\"question_num\":3,\"user_answer\":\"\",\"correct_answer\":\"15 October\",\"is_correct\":false},\"4\":{\"question_num\":4,\"user_answer\":\"\",\"correct_answer\":\"post office\",\"is_correct\":false},\"5\":{\"question_num\":5,\"user_answer\":\"\",\"correct_answer\":\"airport\",\"is_correct\":false},\"6\":{\"question_num\":6,\"user_answer\":\"\",\"correct_answer\":\"B\",\"is_correct\":false},\"7\":{\"question_num\":7,\"user_answer\":\"\",\"correct_answer\":\"A\",\"is_correct\":false},\"8\":{\"question_num\":8,\"user_answer\":\"\",\"correct_answer\":\"C\",\"is_correct\":false},\"9\":{\"question_num\":9,\"user_answer\":\"\",\"correct_answer\":\"B\",\"is_correct\":false},\"10\":{\"question_num\":10,\"user_answer\":\"\",\"correct_answer\":\"A\",\"is_correct\":false},\"11\":{\"question_num\":11,\"user_answer\":\"\",\"correct_answer\":\"F\",\"is_correct\":false},\"12\":{\"question_num\":12,\"user_answer\":\"\",\"correct_answer\":\"H\",\"is_correct\":false},\"13\":{\"question_num\":13,\"user_answer\":\"\",\"correct_answer\":\"A\",\"is_correct\":false},\"14\":{\"question_num\":14,\"user_answer\":\"\",\"correct_answer\":\"D\",\"is_correct\":false},\"15\":{\"question_num\":15,\"user_answer\":\"\",\"correct_answer\":\"C\",\"is_correct\":false},\"16\":{\"question_num\":16,\"user_answer\":\"\",\"correct_answer\":\"A\",\"is_correct\":false},\"17\":{\"question_num\":17,\"user_answer\":\"\",\"correct_answer\":\"C\",\"is_correct\":false},\"18\":{\"question_num\":18,\"user_answer\":\"\",\"correct_answer\":\"E\",\"is_correct\":false},\"19\":{\"question_num\":19,\"user_answer\":\"\",\"correct_answer\":\"F\",\"is_correct\":false},\"20\":{\"question_num\":20,\"user_answer\":\"\",\"correct_answer\":\"H\",\"is_correct\":false},\"21\":{\"question_num\":21,\"user_answer\":\"\",\"correct_answer\":\"C\",\"is_correct\":false},\"22\":{\"question_num\":22,\"user_answer\":\"\",\"correct_answer\":\"B\",\"is_correct\":false},\"23\":{\"question_num\":23,\"user_answer\":\"\",\"correct_answer\":\"A\",\"is_correct\":false},\"24\":{\"question_num\":24,\"user_answer\":\"\",\"correct_answer\":\"C\",\"is_correct\":false},\"25\":{\"question_num\":25,\"user_answer\":\"\",\"correct_answer\":\"B\",\"is_correct\":false},\"26\":{\"question_num\":26,\"user_answer\":\"\",\"correct_answer\":\"B\",\"is_correct\":false},\"27\":{\"question_num\":27,\"user_answer\":\"\",\"correct_answer\":\"D\",\"is_correct\":false},\"28\":{\"question_num\":28,\"user_answer\":\"\",\"correct_answer\":\"A\",\"is_correct\":false},\"29\":{\"question_num\":29,\"user_answer\":\"\",\"correct_answer\":\"C\",\"is_correct\":false},\"30\":{\"question_num\":30,\"user_answer\":\"\",\"correct_answer\":\"E\",\"is_correct\":false},\"31\":{\"question_num\":31,\"user_answer\":\"\",\"correct_answer\":\"agriculture\",\"is_correct\":false},\"32\":{\"question_num\":32,\"user_answer\":\"\",\"correct_answer\":\"soil erosion\",\"is_correct\":false},\"33\":{\"question_num\":33,\"user_answer\":\"\",\"correct_answer\":\"wind\",\"is_correct\":false},\"34\":{\"question_num\":34,\"user_answer\":\"\",\"correct_answer\":\"nutrients\",\"is_correct\":false},\"35\":{\"question_num\":35,\"user_answer\":\"\",\"correct_answer\":\"production\",\"is_correct\":false},\"36\":{\"question_num\":36,\"user_answer\":\"\",\"correct_answer\":\"insects\",\"is_correct\":false},\"37\":{\"question_num\":37,\"user_answer\":\"\",\"correct_answer\":\"predators\",\"is_correct\":false},\"38\":{\"question_num\":38,\"user_answer\":\"\",\"correct_answer\":\"diversity\",\"is_correct\":false},\"39\":{\"question_num\":39,\"user_answer\":\"\",\"correct_answer\":\"chemicals\",\"is_correct\":false},\"40\":{\"question_num\":40,\"user_answer\":\"\",\"correct_answer\":\"policy\",\"is_correct\":false}}', NULL, '2026-09-11 16:44:35');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED DEFAULT NULL,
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
(437, 560, NULL, NULL, '2026-09-04 22:16:54', 'active'),
(438, 561, 4, NULL, '2026-09-04 22:16:54', 'active');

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
(396, 5, 12, 'Lesson 2', NULL, NULL, 2, '2026-08-26', 39, 'cancelled', 1, '2026-08-31 15:36:50', '2026-09-04 11:35:13'),
(397, 5, 12, 'Lesson 1', NULL, NULL, 1, '2026-08-24', 38, 'cancelled', 1, '2026-08-31 15:39:59', '2026-09-04 12:03:53'),
(398, 5, 12, 'Lesson 3', NULL, NULL, 3, '2026-08-28', 40, 'cancelled', 1, '2026-09-01 14:04:14', '2026-09-04 11:35:13'),
(419, 4, 11, 'Lesson 2: IELTS Reading: Skimming and Scanning for True/False/Not Given', 'Nội dung bài học buổi thứ 2 theo giáo trình chuẩn IELTS. [SEED]', NULL, 2, '2026-08-25', 22, 'taught', 1, '2026-08-25 18:00:00', NULL),
(420, 5, 30, 'Lesson 2: IELTS Reading: Skimming and Scanning for True/False/Not Given', 'Nội dung bài học buổi thứ 2 theo giáo trình chuẩn IELTS. [SEED]', NULL, 2, '2026-08-25', 224, 'taught', 1, '2026-08-25 18:00:00', NULL),
(421, 5, 29, 'Lesson 1: IELTS Listening: Strategy for Form Completion and Note Taking', 'Nội dung bài học buổi thứ 1 theo giáo trình chuẩn IELTS. [SEED]', NULL, 1, '2026-08-25', 196, 'taught', 1, '2026-08-25 18:00:00', NULL),
(422, 6, 15, 'Lesson 2: IELTS Reading: Skimming and Scanning for True/False/Not Given', 'Nội dung bài học buổi thứ 2 theo giáo trình chuẩn IELTS. [SEED]', NULL, 2, '2026-08-25', 113, 'taught', 1, '2026-08-25 18:00:00', NULL),
(423, 5, 13, 'Lesson 2: IELTS Reading: Skimming and Scanning for True/False/Not Given', 'Nội dung bài học buổi thứ 2 theo giáo trình chuẩn IELTS. [SEED]', NULL, 2, '2026-08-25', 66, 'taught', 1, '2026-08-25 18:00:00', NULL),
(424, 4, 26, 'Lesson 2: IELTS Reading: Skimming and Scanning for True/False/Not Given', 'Nội dung bài học buổi thứ 2 theo giáo trình chuẩn IELTS. [SEED]', NULL, 2, '2026-08-26', 133, 'taught', 1, '2026-08-26 08:00:00', NULL),
(425, 6, 28, 'Lesson 2: IELTS Reading: Skimming and Scanning for True/False/Not Given', 'Nội dung bài học buổi thứ 2 theo giáo trình chuẩn IELTS. [SEED]', NULL, 2, '2026-08-26', 177, 'taught', 1, '2026-08-26 08:00:00', NULL),
(426, 5, 27, 'Lesson 2: IELTS Reading: Skimming and Scanning for True/False/Not Given', 'Nội dung bài học buổi thứ 2 theo giáo trình chuẩn IELTS. [SEED]', NULL, 2, '2026-08-26', 150, 'taught', 1, '2026-08-26 14:00:00', NULL),
(427, 4, 10, 'Lesson 2: IELTS Reading: Skimming and Scanning for True/False/Not Given', 'Nội dung bài học buổi thứ 2 theo giáo trình chuẩn IELTS. [SEED]', NULL, 2, '2026-08-26', 5, 'taught', 1, '2026-08-26 18:00:00', NULL),
(428, 5, 29, 'Lesson 2: IELTS Reading: Skimming and Scanning for True/False/Not Given', 'Nội dung bài học buổi thứ 2 theo giáo trình chuẩn IELTS. [SEED]', NULL, 2, '2026-08-26', 197, 'taught', 1, '2026-08-26 18:00:00', NULL),
(429, 6, 14, 'Lesson 2: IELTS Reading: Skimming and Scanning for True/False/Not Given', 'Nội dung bài học buổi thứ 2 theo giáo trình chuẩn IELTS. [SEED]', NULL, 2, '2026-08-26', 93, 'taught', 1, '2026-08-26 18:00:00', NULL),
(430, 5, 29, 'Lesson 3: IELTS Writing Task 1: Describing Trends and Comparative Data', 'Nội dung bài học buổi thứ 3 theo giáo trình chuẩn IELTS. [SEED]', NULL, 3, '2026-08-27', 198, 'taught', 1, '2026-08-27 18:00:00', NULL),
(431, 6, 15, 'Lesson 3: IELTS Writing Task 1: Describing Trends and Comparative Data', 'Nội dung bài học buổi thứ 3 theo giáo trình chuẩn IELTS. [SEED]', NULL, 3, '2026-08-27', 114, 'taught', 1, '2026-08-27 18:00:00', NULL),
(432, 5, 13, 'Lesson 3: IELTS Writing Task 1: Describing Trends and Comparative Data', 'Nội dung bài học buổi thứ 3 theo giáo trình chuẩn IELTS. [SEED]', NULL, 3, '2026-08-27', 67, 'taught', 1, '2026-08-27 18:00:00', NULL),
(433, 4, 11, 'Lesson 3: IELTS Writing Task 1: Describing Trends and Comparative Data', 'Nội dung bài học buổi thứ 3 theo giáo trình chuẩn IELTS. [SEED]', NULL, 3, '2026-08-27', 23, 'taught', 1, '2026-08-27 18:00:00', NULL),
(434, 4, 26, 'Lesson 3: IELTS Writing Task 1: Describing Trends and Comparative Data', 'Nội dung bài học buổi thứ 3 theo giáo trình chuẩn IELTS. [SEED]', NULL, 3, '2026-08-28', 134, 'taught', 1, '2026-08-28 08:00:00', NULL),
(435, 6, 28, 'Lesson 3: IELTS Writing Task 1: Describing Trends and Comparative Data', 'Nội dung bài học buổi thứ 3 theo giáo trình chuẩn IELTS. [SEED]', NULL, 3, '2026-08-28', 178, 'taught', 1, '2026-08-28 08:00:00', NULL),
(436, 5, 27, 'Lesson 3: IELTS Writing Task 1: Describing Trends and Comparative Data', 'Nội dung bài học buổi thứ 3 theo giáo trình chuẩn IELTS. [SEED]', NULL, 3, '2026-08-28', 151, 'taught', 1, '2026-08-28 14:00:00', NULL),
(437, 5, 30, 'Lesson 3: IELTS Writing Task 1: Describing Trends and Comparative Data', 'Nội dung bài học buổi thứ 3 theo giáo trình chuẩn IELTS. [SEED]', NULL, 3, '2026-08-28', 225, 'taught', 1, '2026-08-28 18:00:00', NULL),
(438, 6, 14, 'Lesson 3: IELTS Writing Task 1: Describing Trends and Comparative Data', 'Nội dung bài học buổi thứ 3 theo giáo trình chuẩn IELTS. [SEED]', NULL, 3, '2026-08-28', 94, 'taught', 1, '2026-08-28 18:00:00', NULL),
(439, 4, 10, 'Lesson 3: IELTS Writing Task 1: Describing Trends and Comparative Data', 'Nội dung bài học buổi thứ 3 theo giáo trình chuẩn IELTS. [SEED]', NULL, 3, '2026-08-28', 6, 'taught', 1, '2026-08-28 18:00:00', NULL),
(440, 6, 15, 'Lesson 4: IELTS Speaking: Developing Fluency and Topic Vocabulary in Part 1 & 2', 'Nội dung bài học buổi thứ 4 theo giáo trình chuẩn IELTS. [SEED]', NULL, 4, '2026-08-29', 115, 'taught', 1, '2026-08-29 18:00:00', NULL),
(441, 5, 13, 'Lesson 4: IELTS Speaking: Developing Fluency and Topic Vocabulary in Part 1 & 2', 'Nội dung bài học buổi thứ 4 theo giáo trình chuẩn IELTS. [SEED]', NULL, 4, '2026-08-29', 68, 'taught', 1, '2026-08-29 18:00:00', NULL),
(442, 4, 11, 'Lesson 4: IELTS Speaking: Developing Fluency and Topic Vocabulary in Part 1 & 2', 'Nội dung bài học buổi thứ 4 theo giáo trình chuẩn IELTS. [SEED]', NULL, 4, '2026-08-29', 24, 'taught', 1, '2026-08-29 18:00:00', NULL),
(443, 5, 30, 'Lesson 4: IELTS Speaking: Developing Fluency and Topic Vocabulary in Part 1 & 2', 'Nội dung bài học buổi thứ 4 theo giáo trình chuẩn IELTS. [SEED]', NULL, 4, '2026-08-29', 226, 'taught', 1, '2026-08-29 18:00:00', NULL),
(444, 6, 28, 'Lesson 4: IELTS Speaking: Developing Fluency and Topic Vocabulary in Part 1 & 2', 'Nội dung bài học buổi thứ 4 theo giáo trình chuẩn IELTS. [SEED]', NULL, 4, '2026-08-31', 179, 'taught', 1, '2026-08-31 08:00:00', NULL),
(445, 4, 26, 'Lesson 4: IELTS Speaking: Developing Fluency and Topic Vocabulary in Part 1 & 2', 'Nội dung bài học buổi thứ 4 theo giáo trình chuẩn IELTS. [SEED]', NULL, 4, '2026-08-31', 135, 'taught', 1, '2026-08-31 08:00:00', NULL),
(446, 5, 27, 'Lesson 4: IELTS Speaking: Developing Fluency and Topic Vocabulary in Part 1 & 2', 'Nội dung bài học buổi thứ 4 theo giáo trình chuẩn IELTS. [SEED]', NULL, 4, '2026-08-31', 152, 'taught', 1, '2026-08-31 14:00:00', NULL),
(447, 6, 14, 'Lesson 4: IELTS Speaking: Developing Fluency and Topic Vocabulary in Part 1 & 2', 'Nội dung bài học buổi thứ 4 theo giáo trình chuẩn IELTS. [SEED]', NULL, 4, '2026-08-31', 95, 'taught', 1, '2026-08-31 18:00:00', NULL),
(448, 5, 12, 'Lesson 4: IELTS Speaking: Developing Fluency and Topic Vocabulary in Part 1 & 2', 'Nội dung bài học buổi thứ 4 theo giáo trình chuẩn IELTS. [SEED]', NULL, 4, '2026-08-31', 41, 'taught', 1, '2026-08-31 18:00:00', NULL),
(449, 4, 10, 'Lesson 4: IELTS Speaking: Developing Fluency and Topic Vocabulary in Part 1 & 2', 'Nội dung bài học buổi thứ 4 theo giáo trình chuẩn IELTS. [SEED]', NULL, 4, '2026-08-31', 7, 'taught', 1, '2026-08-31 18:00:00', NULL),
(450, 5, 13, 'Lesson 5: Grammar & Sentence Structures: Complex Sentences and Subordinate Clauses', 'Nội dung bài học buổi thứ 5 theo giáo trình chuẩn IELTS. [SEED]', NULL, 5, '2026-09-01', 69, 'taught', 1, '2026-09-01 18:00:00', NULL),
(451, 4, 11, 'Lesson 5: Grammar & Sentence Structures: Complex Sentences and Subordinate Clauses', 'Nội dung bài học buổi thứ 5 theo giáo trình chuẩn IELTS. [SEED]', NULL, 5, '2026-09-01', 25, 'taught', 1, '2026-09-01 18:00:00', NULL),
(453, 5, 30, 'Lesson 5: Grammar & Sentence Structures: Complex Sentences and Subordinate Clauses', 'Nội dung bài học buổi thứ 5 theo giáo trình chuẩn IELTS. [SEED]', NULL, 5, '2026-09-01', 227, 'taught', 1, '2026-09-01 18:00:00', NULL),
(454, 5, 29, 'Lesson 4: IELTS Speaking: Developing Fluency and Topic Vocabulary in Part 1 & 2', 'Nội dung bài học buổi thứ 4 theo giáo trình chuẩn IELTS. [SEED]', NULL, 4, '2026-09-01', 199, 'taught', 1, '2026-09-01 18:00:00', NULL),
(455, 6, 15, 'Lesson 5: Grammar & Sentence Structures: Complex Sentences and Subordinate Clauses', 'Nội dung bài học buổi thứ 5 theo giáo trình chuẩn IELTS. [SEED]', NULL, 5, '2026-09-01', 116, 'taught', 1, '2026-09-01 18:00:00', NULL),
(465, 5, 12, 'Lesson 5', NULL, NULL, 5, '2026-09-02', 42, 'cancelled', 1, '2026-09-03 15:44:21', '2026-09-04 11:35:13'),
(493, 5, 30, 'Lesson 9', NULL, NULL, 9, '2026-09-11', 231, 'taught', 1, '2026-09-11 16:40:11', NULL),
(494, 5, 30, 'Lesson 7', NULL, NULL, 7, '2026-09-05', 229, 'upcoming', 1, '2026-09-11 16:40:43', '2026-09-11 16:40:43');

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
  `access_type` enum('public','student','internal') NOT NULL DEFAULT 'public',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `is_internal` tinyint(1) DEFAULT 0,
  `author` varchar(100) DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `slug`, `summary`, `content`, `thumbnail`, `category`, `status`, `access_type`, `created_at`, `updated_at`, `is_internal`, `author`, `created_by`) VALUES
(1, 'Khai giảng khóa mới', 'khai-giang-khoa-moi', 'Thông báo khai giảng', 'Nội dung chi tiết', 'uploads/news/news1.jpg', 'Tin tức', 'published', 'public', '2026-05-15 10:00:00', NULL, 0, NULL, NULL),
(2, 'Sự kiện hội thảo IELTS', 'su-kien-hoi-thao', 'Sự kiện chia sẻ kinh nghiệm IELTS', 'Nội dung chi tiết', 'uploads/news/news2.jpg', 'Sự kiện', 'published', 'public', '2026-05-16 10:00:00', NULL, 0, NULL, NULL),
(3, 'Thông báo tự động', 'thong-bao-tu-dong', 'Mô tả: Hệ thống đã đăng news lên.', 'Nội dung chi tiết', 'uploads/news/news3.jpg', 'Tin tức', 'published', 'public', '2026-05-17 10:00:00', NULL, 0, NULL, NULL);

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
  `score_scale` enum('10','ielts') NOT NULL DEFAULT '10',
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

INSERT INTO `quizzes` (`id`, `title`, `description`, `category`, `skill_type`, `score_scale`, `pdf_url`, `audio_url`, `max_attempts`, `show_result`, `pass_score`, `due_date`, `access_code`, `duration_minutes`, `audio_max_plays`, `writing_task_count`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'IELTS Listening Practice Test 1 - Academic & General', 'Bộ đề chuẩn phục vụ kiểm tra và đánh giá năng lực học viên.', 'test', 'listening', 'ielts', 'uploads/quiz/pdf/quiz_pdf_6a9276fc0a37d6.71133522.pdf', 'uploads/quiz/audio/quiz_audio_6a927771a66879.26255708.mp3', 1, 1, 5.5, '2026-09-30 23:59:00', '12345', 40, 1, NULL, 1, 2, '2026-08-29 12:52:10', '2026-09-02 21:16:48'),
(2, 'IELTS Academic Reading Practice Test 1 - Full Test', 'Bộ đề chuẩn phục vụ kiểm tra và đánh giá năng lực học viên.', 'test', 'reading', 'ielts', 'uploads/quiz/pdf/placeholder.pdf', NULL, 1, 1, 6.0, '2026-10-05 23:59:00', '12345', 60, 0, NULL, 1, 2, '2026-08-29 12:52:10', '2026-09-02 21:16:48'),
(3, 'IELTS Academic Writing Practice Test 1 - Tasks 1 & 2', 'Bộ đề chuẩn phục vụ kiểm tra và đánh giá năng lực học viên.', 'test', 'writing', 'ielts', 'uploads/quiz/pdf/placeholder.pdf', NULL, 1, 0, 5.0, '2026-10-10 23:59:00', '12345', 60, 0, 2, 1, 2, '2026-08-29 12:52:10', '2026-09-02 21:16:48'),
(90, 'Writing ex', '', 'exercise', 'writing', '10', 'uploads/quiz/pdf/quiz_pdf_6a994651cd0145.24417640.pdf', NULL, 1, 1, 5.0, NULL, NULL, 0, 0, 1, 1, 2, '2026-09-03 17:05:05', NULL),
(176, 'tesssst', '', 'exercise', 'writing', '10', 'uploads/quiz/pdf/quiz_pdf_6a9c1d48d9c648.34139344.pdf', NULL, 1, 1, 5.0, NULL, NULL, 0, 0, 1, 1, 2, '2026-09-04 23:41:46', '2026-09-05 20:46:48');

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
(1, 2, 3, 40, 1, 0.3, '2026-08-29 12:54:10', '2026-08-29 12:54:10'),
(58, 1, 3, 40, 29, 7.3, '2026-08-25 14:00:00', '2026-08-25 14:36:54'),
(59, 1, 4, 40, 25, 6.3, '2026-08-26 08:00:00', '2026-08-26 08:38:06'),
(60, 1, 5, 40, 26, 6.5, '2026-08-27 02:00:00', '2026-08-27 02:38:52'),
(61, 1, 6, 40, 36, 9.0, '2026-08-27 20:00:00', '2026-08-27 20:40:10'),
(62, 1, 7, 40, 26, 6.5, '2026-08-28 14:00:00', '2026-08-28 14:37:50'),
(63, 1, 8, 40, 30, 7.5, '2026-08-29 08:00:00', '2026-08-29 08:36:11'),
(64, 1, 9, 40, 25, 6.3, '2026-08-30 02:00:00', '2026-08-30 02:40:31'),
(65, 1, 10, 40, 30, 7.5, '2026-08-30 20:00:00', '2026-08-30 20:39:22'),
(66, 2, 9, 40, 29, 7.3, '2026-08-26 09:30:00', '2026-08-26 10:28:18'),
(67, 2, 10, 40, 28, 7.0, '2026-08-27 01:30:00', '2026-08-27 02:23:46'),
(68, 2, 11, 40, 26, 6.5, '2026-08-27 17:30:00', '2026-08-27 18:26:29'),
(69, 2, 12, 40, 34, 8.5, '2026-08-28 09:30:00', '2026-08-28 10:26:36'),
(70, 2, 13, 40, 36, 9.0, '2026-08-29 01:30:00', '2026-08-29 02:26:03'),
(71, 2, 24, 40, 29, 7.3, '2026-08-29 17:30:00', '2026-08-29 18:22:48'),
(72, 2, 26, 40, 30, 7.5, '2026-08-30 09:30:00', '2026-08-30 10:22:50'),
(73, 2, 27, 40, 30, 7.5, '2026-08-31 01:30:00', '2026-08-31 02:27:38'),
(74, 3, 3, 2, 2, 6.6, '2026-08-27 10:00:00', '2026-08-27 11:00:00'),
(75, 3, 4, 2, 2, 6.9, '2026-08-28 08:00:00', '2026-08-28 09:00:00'),
(76, 3, 5, 2, 2, 6.7, '2026-08-29 06:00:00', '2026-08-29 07:00:00'),
(77, 3, 6, 2, 2, 6.4, '2026-08-30 04:00:00', '2026-08-30 05:00:00'),
(78, 3, 7, 2, 2, 7.2, '2026-08-31 02:00:00', '2026-08-31 03:00:00'),
(106, 90, 3, 0, NULL, NULL, '2026-09-03 17:06:20', '2026-09-03 17:06:20'),
(188, 176, 3, 0, NULL, 5.9, '2026-09-11 17:48:21', '2026-09-11 17:48:21');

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
(40, 1, 14, 5, NULL, 0),
(41, 58, 29, 1, 'STUDENT_CHOICE', 0),
(42, 58, 29, 2, 'CORRECT_ANSWER', 1),
(43, 58, 29, 3, 'STUDENT_CHOICE', 0),
(44, 58, 29, 4, 'CORRECT_ANSWER', 1),
(45, 58, 29, 5, 'CORRECT_ANSWER', 1),
(46, 58, 30, 1, 'CORRECT_ANSWER', 1),
(47, 58, 30, 2, 'CORRECT_ANSWER', 1),
(48, 58, 30, 3, 'STUDENT_CHOICE', 0),
(49, 58, 30, 4, 'CORRECT_ANSWER', 1),
(50, 58, 30, 5, 'CORRECT_ANSWER', 1),
(51, 58, 31, 1, 'CORRECT_ANSWER', 1),
(52, 58, 31, 2, 'STUDENT_CHOICE', 0),
(53, 58, 31, 3, 'CORRECT_ANSWER', 1),
(54, 58, 31, 4, 'CORRECT_ANSWER', 1),
(55, 58, 31, 5, 'STUDENT_CHOICE', 0),
(56, 58, 32, 1, 'CORRECT_ANSWER', 1),
(57, 58, 32, 2, 'CORRECT_ANSWER', 1),
(58, 58, 32, 3, 'STUDENT_CHOICE', 0),
(59, 58, 32, 4, 'CORRECT_ANSWER', 1),
(60, 58, 32, 5, 'CORRECT_ANSWER', 1),
(61, 58, 33, 1, 'CORRECT_ANSWER', 1),
(62, 58, 33, 2, 'STUDENT_CHOICE', 0),
(63, 58, 33, 3, 'CORRECT_ANSWER', 1),
(64, 58, 33, 4, 'CORRECT_ANSWER', 1),
(65, 58, 33, 5, 'CORRECT_ANSWER', 1),
(66, 58, 34, 1, 'CORRECT_ANSWER', 1),
(67, 58, 34, 2, 'CORRECT_ANSWER', 1),
(68, 58, 34, 3, 'CORRECT_ANSWER', 1),
(69, 58, 34, 4, 'CORRECT_ANSWER', 1),
(70, 58, 34, 5, 'CORRECT_ANSWER', 1),
(71, 58, 35, 1, 'STUDENT_CHOICE', 0),
(72, 58, 35, 2, 'STUDENT_CHOICE', 0),
(73, 58, 35, 3, 'CORRECT_ANSWER', 1),
(74, 58, 35, 4, 'CORRECT_ANSWER', 1),
(75, 58, 35, 5, 'CORRECT_ANSWER', 1),
(76, 58, 35, 6, 'STUDENT_CHOICE', 0),
(77, 58, 35, 7, 'CORRECT_ANSWER', 1),
(78, 58, 35, 8, 'CORRECT_ANSWER', 1),
(79, 58, 35, 9, 'STUDENT_CHOICE', 0),
(80, 58, 35, 10, 'CORRECT_ANSWER', 1),
(81, 59, 29, 1, 'STUDENT_CHOICE', 0),
(82, 59, 29, 2, 'CORRECT_ANSWER', 1),
(83, 59, 29, 3, 'CORRECT_ANSWER', 1),
(84, 59, 29, 4, 'CORRECT_ANSWER', 1),
(85, 59, 29, 5, 'CORRECT_ANSWER', 1),
(86, 59, 30, 1, 'CORRECT_ANSWER', 1),
(87, 59, 30, 2, 'STUDENT_CHOICE', 0),
(88, 59, 30, 3, 'CORRECT_ANSWER', 1),
(89, 59, 30, 4, 'CORRECT_ANSWER', 1),
(90, 59, 30, 5, 'CORRECT_ANSWER', 1),
(91, 59, 31, 1, 'CORRECT_ANSWER', 1),
(92, 59, 31, 2, 'CORRECT_ANSWER', 1),
(93, 59, 31, 3, 'CORRECT_ANSWER', 1),
(94, 59, 31, 4, 'CORRECT_ANSWER', 1),
(95, 59, 31, 5, 'CORRECT_ANSWER', 1),
(96, 59, 32, 1, 'CORRECT_ANSWER', 1),
(97, 59, 32, 2, 'CORRECT_ANSWER', 1),
(98, 59, 32, 3, 'STUDENT_CHOICE', 0),
(99, 59, 32, 4, 'CORRECT_ANSWER', 1),
(100, 59, 32, 5, 'STUDENT_CHOICE', 0),
(101, 59, 33, 1, 'CORRECT_ANSWER', 1),
(102, 59, 33, 2, 'CORRECT_ANSWER', 1),
(103, 59, 33, 3, 'CORRECT_ANSWER', 1),
(104, 59, 33, 4, 'CORRECT_ANSWER', 1),
(105, 59, 33, 5, 'STUDENT_CHOICE', 0),
(106, 59, 34, 1, 'STUDENT_CHOICE', 0),
(107, 59, 34, 2, 'STUDENT_CHOICE', 0),
(108, 59, 34, 3, 'CORRECT_ANSWER', 1),
(109, 59, 34, 4, 'STUDENT_CHOICE', 0),
(110, 59, 34, 5, 'STUDENT_CHOICE', 0),
(111, 59, 35, 1, 'CORRECT_ANSWER', 1),
(112, 59, 35, 2, 'STUDENT_CHOICE', 0),
(113, 59, 35, 3, 'STUDENT_CHOICE', 0),
(114, 59, 35, 4, 'CORRECT_ANSWER', 1),
(115, 59, 35, 5, 'STUDENT_CHOICE', 0),
(116, 59, 35, 6, 'STUDENT_CHOICE', 0),
(117, 59, 35, 7, 'STUDENT_CHOICE', 0),
(118, 59, 35, 8, 'CORRECT_ANSWER', 1),
(119, 59, 35, 9, 'CORRECT_ANSWER', 1),
(120, 59, 35, 10, 'STUDENT_CHOICE', 0),
(121, 60, 29, 1, 'CORRECT_ANSWER', 1),
(122, 60, 29, 2, 'CORRECT_ANSWER', 1),
(123, 60, 29, 3, 'CORRECT_ANSWER', 1),
(124, 60, 29, 4, 'CORRECT_ANSWER', 1),
(125, 60, 29, 5, 'CORRECT_ANSWER', 1),
(126, 60, 30, 1, 'CORRECT_ANSWER', 1),
(127, 60, 30, 2, 'CORRECT_ANSWER', 1),
(128, 60, 30, 3, 'CORRECT_ANSWER', 1),
(129, 60, 30, 4, 'CORRECT_ANSWER', 1),
(130, 60, 30, 5, 'STUDENT_CHOICE', 0),
(131, 60, 31, 1, 'CORRECT_ANSWER', 1),
(132, 60, 31, 2, 'CORRECT_ANSWER', 1),
(133, 60, 31, 3, 'CORRECT_ANSWER', 1),
(134, 60, 31, 4, 'CORRECT_ANSWER', 1),
(135, 60, 31, 5, 'STUDENT_CHOICE', 0),
(136, 60, 32, 1, 'CORRECT_ANSWER', 1),
(137, 60, 32, 2, 'STUDENT_CHOICE', 0),
(138, 60, 32, 3, 'CORRECT_ANSWER', 1),
(139, 60, 32, 4, 'STUDENT_CHOICE', 0),
(140, 60, 32, 5, 'CORRECT_ANSWER', 1),
(141, 60, 33, 1, 'CORRECT_ANSWER', 1),
(142, 60, 33, 2, 'CORRECT_ANSWER', 1),
(143, 60, 33, 3, 'STUDENT_CHOICE', 0),
(144, 60, 33, 4, 'STUDENT_CHOICE', 0),
(145, 60, 33, 5, 'CORRECT_ANSWER', 1),
(146, 60, 34, 1, 'STUDENT_CHOICE', 0),
(147, 60, 34, 2, 'STUDENT_CHOICE', 0),
(148, 60, 34, 3, 'STUDENT_CHOICE', 0),
(149, 60, 34, 4, 'CORRECT_ANSWER', 1),
(150, 60, 34, 5, 'CORRECT_ANSWER', 1),
(151, 60, 35, 1, 'STUDENT_CHOICE', 0),
(152, 60, 35, 2, 'STUDENT_CHOICE', 0),
(153, 60, 35, 3, 'CORRECT_ANSWER', 1),
(154, 60, 35, 4, 'STUDENT_CHOICE', 0),
(155, 60, 35, 5, 'CORRECT_ANSWER', 1),
(156, 60, 35, 6, 'CORRECT_ANSWER', 1),
(157, 60, 35, 7, 'STUDENT_CHOICE', 0),
(158, 60, 35, 8, 'STUDENT_CHOICE', 0),
(159, 60, 35, 9, 'CORRECT_ANSWER', 1),
(160, 60, 35, 10, 'CORRECT_ANSWER', 1),
(161, 61, 29, 1, 'CORRECT_ANSWER', 1),
(162, 61, 29, 2, 'CORRECT_ANSWER', 1),
(163, 61, 29, 3, 'CORRECT_ANSWER', 1),
(164, 61, 29, 4, 'CORRECT_ANSWER', 1),
(165, 61, 29, 5, 'CORRECT_ANSWER', 1),
(166, 61, 30, 1, 'CORRECT_ANSWER', 1),
(167, 61, 30, 2, 'STUDENT_CHOICE', 0),
(168, 61, 30, 3, 'CORRECT_ANSWER', 1),
(169, 61, 30, 4, 'CORRECT_ANSWER', 1),
(170, 61, 30, 5, 'CORRECT_ANSWER', 1),
(171, 61, 31, 1, 'CORRECT_ANSWER', 1),
(172, 61, 31, 2, 'CORRECT_ANSWER', 1),
(173, 61, 31, 3, 'STUDENT_CHOICE', 0),
(174, 61, 31, 4, 'CORRECT_ANSWER', 1),
(175, 61, 31, 5, 'CORRECT_ANSWER', 1),
(176, 61, 32, 1, 'CORRECT_ANSWER', 1),
(177, 61, 32, 2, 'CORRECT_ANSWER', 1),
(178, 61, 32, 3, 'CORRECT_ANSWER', 1),
(179, 61, 32, 4, 'CORRECT_ANSWER', 1),
(180, 61, 32, 5, 'CORRECT_ANSWER', 1),
(181, 61, 33, 1, 'CORRECT_ANSWER', 1),
(182, 61, 33, 2, 'CORRECT_ANSWER', 1),
(183, 61, 33, 3, 'CORRECT_ANSWER', 1),
(184, 61, 33, 4, 'CORRECT_ANSWER', 1),
(185, 61, 33, 5, 'STUDENT_CHOICE', 0),
(186, 61, 34, 1, 'CORRECT_ANSWER', 1),
(187, 61, 34, 2, 'STUDENT_CHOICE', 0),
(188, 61, 34, 3, 'CORRECT_ANSWER', 1),
(189, 61, 34, 4, 'CORRECT_ANSWER', 1),
(190, 61, 34, 5, 'CORRECT_ANSWER', 1),
(191, 61, 35, 1, 'CORRECT_ANSWER', 1),
(192, 61, 35, 2, 'CORRECT_ANSWER', 1),
(193, 61, 35, 3, 'CORRECT_ANSWER', 1),
(194, 61, 35, 4, 'CORRECT_ANSWER', 1),
(195, 61, 35, 5, 'CORRECT_ANSWER', 1),
(196, 61, 35, 6, 'CORRECT_ANSWER', 1),
(197, 61, 35, 7, 'CORRECT_ANSWER', 1),
(198, 61, 35, 8, 'CORRECT_ANSWER', 1),
(199, 61, 35, 9, 'CORRECT_ANSWER', 1),
(200, 61, 35, 10, 'CORRECT_ANSWER', 1),
(201, 62, 29, 1, 'CORRECT_ANSWER', 1),
(202, 62, 29, 2, 'STUDENT_CHOICE', 0),
(203, 62, 29, 3, 'CORRECT_ANSWER', 1),
(204, 62, 29, 4, 'CORRECT_ANSWER', 1),
(205, 62, 29, 5, 'STUDENT_CHOICE', 0),
(206, 62, 30, 1, 'STUDENT_CHOICE', 0),
(207, 62, 30, 2, 'STUDENT_CHOICE', 0),
(208, 62, 30, 3, 'CORRECT_ANSWER', 1),
(209, 62, 30, 4, 'STUDENT_CHOICE', 0),
(210, 62, 30, 5, 'CORRECT_ANSWER', 1),
(211, 62, 31, 1, 'CORRECT_ANSWER', 1),
(212, 62, 31, 2, 'CORRECT_ANSWER', 1),
(213, 62, 31, 3, 'CORRECT_ANSWER', 1),
(214, 62, 31, 4, 'STUDENT_CHOICE', 0),
(215, 62, 31, 5, 'CORRECT_ANSWER', 1),
(216, 62, 32, 1, 'CORRECT_ANSWER', 1),
(217, 62, 32, 2, 'STUDENT_CHOICE', 0),
(218, 62, 32, 3, 'STUDENT_CHOICE', 0),
(219, 62, 32, 4, 'STUDENT_CHOICE', 0),
(220, 62, 32, 5, 'CORRECT_ANSWER', 1),
(221, 62, 33, 1, 'CORRECT_ANSWER', 1),
(222, 62, 33, 2, 'CORRECT_ANSWER', 1),
(223, 62, 33, 3, 'CORRECT_ANSWER', 1),
(224, 62, 33, 4, 'STUDENT_CHOICE', 0),
(225, 62, 33, 5, 'CORRECT_ANSWER', 1),
(226, 62, 34, 1, 'CORRECT_ANSWER', 1),
(227, 62, 34, 2, 'CORRECT_ANSWER', 1),
(228, 62, 34, 3, 'CORRECT_ANSWER', 1),
(229, 62, 34, 4, 'CORRECT_ANSWER', 1),
(230, 62, 34, 5, 'CORRECT_ANSWER', 1),
(231, 62, 35, 1, 'CORRECT_ANSWER', 1),
(232, 62, 35, 2, 'STUDENT_CHOICE', 0),
(233, 62, 35, 3, 'CORRECT_ANSWER', 1),
(234, 62, 35, 4, 'STUDENT_CHOICE', 0),
(235, 62, 35, 5, 'STUDENT_CHOICE', 0),
(236, 62, 35, 6, 'CORRECT_ANSWER', 1),
(237, 62, 35, 7, 'CORRECT_ANSWER', 1),
(238, 62, 35, 8, 'CORRECT_ANSWER', 1),
(239, 62, 35, 9, 'CORRECT_ANSWER', 1),
(240, 62, 35, 10, 'STUDENT_CHOICE', 0),
(241, 63, 29, 1, 'CORRECT_ANSWER', 1),
(242, 63, 29, 2, 'CORRECT_ANSWER', 1),
(243, 63, 29, 3, 'CORRECT_ANSWER', 1),
(244, 63, 29, 4, 'CORRECT_ANSWER', 1),
(245, 63, 29, 5, 'CORRECT_ANSWER', 1),
(246, 63, 30, 1, 'STUDENT_CHOICE', 0),
(247, 63, 30, 2, 'CORRECT_ANSWER', 1),
(248, 63, 30, 3, 'CORRECT_ANSWER', 1),
(249, 63, 30, 4, 'STUDENT_CHOICE', 0),
(250, 63, 30, 5, 'CORRECT_ANSWER', 1),
(251, 63, 31, 1, 'CORRECT_ANSWER', 1),
(252, 63, 31, 2, 'CORRECT_ANSWER', 1),
(253, 63, 31, 3, 'CORRECT_ANSWER', 1),
(254, 63, 31, 4, 'CORRECT_ANSWER', 1),
(255, 63, 31, 5, 'CORRECT_ANSWER', 1),
(256, 63, 32, 1, 'CORRECT_ANSWER', 1),
(257, 63, 32, 2, 'CORRECT_ANSWER', 1),
(258, 63, 32, 3, 'CORRECT_ANSWER', 1),
(259, 63, 32, 4, 'STUDENT_CHOICE', 0),
(260, 63, 32, 5, 'CORRECT_ANSWER', 1),
(261, 63, 33, 1, 'CORRECT_ANSWER', 1),
(262, 63, 33, 2, 'CORRECT_ANSWER', 1),
(263, 63, 33, 3, 'CORRECT_ANSWER', 1),
(264, 63, 33, 4, 'STUDENT_CHOICE', 0),
(265, 63, 33, 5, 'CORRECT_ANSWER', 1),
(266, 63, 34, 1, 'STUDENT_CHOICE', 0),
(267, 63, 34, 2, 'STUDENT_CHOICE', 0),
(268, 63, 34, 3, 'STUDENT_CHOICE', 0),
(269, 63, 34, 4, 'CORRECT_ANSWER', 1),
(270, 63, 34, 5, 'STUDENT_CHOICE', 0),
(271, 63, 35, 1, 'CORRECT_ANSWER', 1),
(272, 63, 35, 2, 'CORRECT_ANSWER', 1),
(273, 63, 35, 3, 'STUDENT_CHOICE', 0),
(274, 63, 35, 4, 'CORRECT_ANSWER', 1),
(275, 63, 35, 5, 'CORRECT_ANSWER', 1),
(276, 63, 35, 6, 'CORRECT_ANSWER', 1),
(277, 63, 35, 7, 'STUDENT_CHOICE', 0),
(278, 63, 35, 8, 'CORRECT_ANSWER', 1),
(279, 63, 35, 9, 'CORRECT_ANSWER', 1),
(280, 63, 35, 10, 'CORRECT_ANSWER', 1),
(281, 64, 29, 1, 'CORRECT_ANSWER', 1),
(282, 64, 29, 2, 'CORRECT_ANSWER', 1),
(283, 64, 29, 3, 'STUDENT_CHOICE', 0),
(284, 64, 29, 4, 'STUDENT_CHOICE', 0),
(285, 64, 29, 5, 'CORRECT_ANSWER', 1),
(286, 64, 30, 1, 'CORRECT_ANSWER', 1),
(287, 64, 30, 2, 'CORRECT_ANSWER', 1),
(288, 64, 30, 3, 'CORRECT_ANSWER', 1),
(289, 64, 30, 4, 'STUDENT_CHOICE', 0),
(290, 64, 30, 5, 'STUDENT_CHOICE', 0),
(291, 64, 31, 1, 'STUDENT_CHOICE', 0),
(292, 64, 31, 2, 'CORRECT_ANSWER', 1),
(293, 64, 31, 3, 'CORRECT_ANSWER', 1),
(294, 64, 31, 4, 'CORRECT_ANSWER', 1),
(295, 64, 31, 5, 'STUDENT_CHOICE', 0),
(296, 64, 32, 1, 'CORRECT_ANSWER', 1),
(297, 64, 32, 2, 'STUDENT_CHOICE', 0),
(298, 64, 32, 3, 'STUDENT_CHOICE', 0),
(299, 64, 32, 4, 'STUDENT_CHOICE', 0),
(300, 64, 32, 5, 'CORRECT_ANSWER', 1),
(301, 64, 33, 1, 'CORRECT_ANSWER', 1),
(302, 64, 33, 2, 'CORRECT_ANSWER', 1),
(303, 64, 33, 3, 'STUDENT_CHOICE', 0),
(304, 64, 33, 4, 'CORRECT_ANSWER', 1),
(305, 64, 33, 5, 'STUDENT_CHOICE', 0),
(306, 64, 34, 1, 'STUDENT_CHOICE', 0),
(307, 64, 34, 2, 'CORRECT_ANSWER', 1),
(308, 64, 34, 3, 'CORRECT_ANSWER', 1),
(309, 64, 34, 4, 'STUDENT_CHOICE', 0),
(310, 64, 34, 5, 'CORRECT_ANSWER', 1),
(311, 64, 35, 1, 'STUDENT_CHOICE', 0),
(312, 64, 35, 2, 'CORRECT_ANSWER', 1),
(313, 64, 35, 3, 'CORRECT_ANSWER', 1),
(314, 64, 35, 4, 'CORRECT_ANSWER', 1),
(315, 64, 35, 5, 'STUDENT_CHOICE', 0),
(316, 64, 35, 6, 'CORRECT_ANSWER', 1),
(317, 64, 35, 7, 'CORRECT_ANSWER', 1),
(318, 64, 35, 8, 'CORRECT_ANSWER', 1),
(319, 64, 35, 9, 'CORRECT_ANSWER', 1),
(320, 64, 35, 10, 'CORRECT_ANSWER', 1),
(321, 65, 29, 1, 'CORRECT_ANSWER', 1),
(322, 65, 29, 2, 'STUDENT_CHOICE', 0),
(323, 65, 29, 3, 'CORRECT_ANSWER', 1),
(324, 65, 29, 4, 'STUDENT_CHOICE', 0),
(325, 65, 29, 5, 'CORRECT_ANSWER', 1),
(326, 65, 30, 1, 'CORRECT_ANSWER', 1),
(327, 65, 30, 2, 'CORRECT_ANSWER', 1),
(328, 65, 30, 3, 'STUDENT_CHOICE', 0),
(329, 65, 30, 4, 'CORRECT_ANSWER', 1),
(330, 65, 30, 5, 'CORRECT_ANSWER', 1),
(331, 65, 31, 1, 'STUDENT_CHOICE', 0),
(332, 65, 31, 2, 'CORRECT_ANSWER', 1),
(333, 65, 31, 3, 'STUDENT_CHOICE', 0),
(334, 65, 31, 4, 'CORRECT_ANSWER', 1),
(335, 65, 31, 5, 'CORRECT_ANSWER', 1),
(336, 65, 32, 1, 'CORRECT_ANSWER', 1),
(337, 65, 32, 2, 'CORRECT_ANSWER', 1),
(338, 65, 32, 3, 'STUDENT_CHOICE', 0),
(339, 65, 32, 4, 'CORRECT_ANSWER', 1),
(340, 65, 32, 5, 'CORRECT_ANSWER', 1),
(341, 65, 33, 1, 'STUDENT_CHOICE', 0),
(342, 65, 33, 2, 'CORRECT_ANSWER', 1),
(343, 65, 33, 3, 'CORRECT_ANSWER', 1),
(344, 65, 33, 4, 'CORRECT_ANSWER', 1),
(345, 65, 33, 5, 'CORRECT_ANSWER', 1),
(346, 65, 34, 1, 'CORRECT_ANSWER', 1),
(347, 65, 34, 2, 'CORRECT_ANSWER', 1),
(348, 65, 34, 3, 'CORRECT_ANSWER', 1),
(349, 65, 34, 4, 'STUDENT_CHOICE', 0),
(350, 65, 34, 5, 'CORRECT_ANSWER', 1),
(351, 65, 35, 1, 'STUDENT_CHOICE', 0),
(352, 65, 35, 2, 'CORRECT_ANSWER', 1),
(353, 65, 35, 3, 'CORRECT_ANSWER', 1),
(354, 65, 35, 4, 'CORRECT_ANSWER', 1),
(355, 65, 35, 5, 'STUDENT_CHOICE', 0),
(356, 65, 35, 6, 'CORRECT_ANSWER', 1),
(357, 65, 35, 7, 'CORRECT_ANSWER', 1),
(358, 65, 35, 8, 'CORRECT_ANSWER', 1),
(359, 65, 35, 9, 'CORRECT_ANSWER', 1),
(360, 65, 35, 10, 'CORRECT_ANSWER', 1),
(361, 66, 8, 1, 'TRUE', 1),
(362, 66, 8, 2, 'TRUE', 1),
(363, 66, 8, 3, 'TRUE', 1),
(364, 66, 8, 4, 'FALSE', 0),
(365, 66, 8, 5, 'TRUE', 1),
(366, 66, 8, 6, 'TRUE', 1),
(367, 66, 8, 7, 'FALSE', 0),
(368, 66, 9, 1, 'FALSE', 0),
(369, 66, 9, 2, 'TRUE', 1),
(370, 66, 9, 3, 'TRUE', 1),
(371, 66, 9, 4, 'FALSE', 0),
(372, 66, 9, 5, 'TRUE', 1),
(373, 66, 9, 6, 'TRUE', 1),
(374, 66, 10, 1, 'TRUE', 1),
(375, 66, 10, 2, 'TRUE', 1),
(376, 66, 10, 3, 'TRUE', 1),
(377, 66, 10, 4, 'TRUE', 1),
(378, 66, 10, 5, 'TRUE', 1),
(379, 66, 10, 6, 'FALSE', 0),
(380, 66, 10, 7, 'TRUE', 1),
(381, 66, 11, 1, 'TRUE', 1),
(382, 66, 11, 2, 'TRUE', 1),
(383, 66, 11, 3, 'FALSE', 0),
(384, 66, 11, 4, 'TRUE', 1),
(385, 66, 11, 5, 'FALSE', 0),
(386, 66, 11, 6, 'FALSE', 0),
(387, 66, 12, 1, 'TRUE', 1),
(388, 66, 12, 2, 'FALSE', 0),
(389, 66, 12, 3, 'TRUE', 1),
(390, 66, 12, 4, 'TRUE', 1),
(391, 66, 12, 5, 'TRUE', 1),
(392, 66, 12, 6, 'TRUE', 1),
(393, 66, 13, 1, 'FALSE', 0),
(394, 66, 13, 2, 'TRUE', 1),
(395, 66, 13, 3, 'TRUE', 1),
(396, 66, 14, 1, 'TRUE', 1),
(397, 66, 14, 2, 'TRUE', 1),
(398, 66, 14, 3, 'TRUE', 1),
(399, 66, 14, 4, 'TRUE', 1),
(400, 66, 14, 5, 'FALSE', 0),
(401, 67, 8, 1, 'FALSE', 0),
(402, 67, 8, 2, 'FALSE', 0),
(403, 67, 8, 3, 'TRUE', 1),
(404, 67, 8, 4, 'FALSE', 0),
(405, 67, 8, 5, 'TRUE', 1),
(406, 67, 8, 6, 'FALSE', 0),
(407, 67, 8, 7, 'FALSE', 0),
(408, 67, 9, 1, 'TRUE', 1),
(409, 67, 9, 2, 'FALSE', 0),
(410, 67, 9, 3, 'TRUE', 1),
(411, 67, 9, 4, 'TRUE', 1),
(412, 67, 9, 5, 'FALSE', 0),
(413, 67, 9, 6, 'TRUE', 1),
(414, 67, 10, 1, 'TRUE', 1),
(415, 67, 10, 2, 'TRUE', 1),
(416, 67, 10, 3, 'TRUE', 1),
(417, 67, 10, 4, 'TRUE', 1),
(418, 67, 10, 5, 'TRUE', 1),
(419, 67, 10, 6, 'FALSE', 0),
(420, 67, 10, 7, 'TRUE', 1),
(421, 67, 11, 1, 'TRUE', 1),
(422, 67, 11, 2, 'FALSE', 0),
(423, 67, 11, 3, 'TRUE', 1),
(424, 67, 11, 4, 'TRUE', 1),
(425, 67, 11, 5, 'TRUE', 1),
(426, 67, 11, 6, 'TRUE', 1),
(427, 67, 12, 1, 'TRUE', 1),
(428, 67, 12, 2, 'TRUE', 1),
(429, 67, 12, 3, 'FALSE', 0),
(430, 67, 12, 4, 'TRUE', 1),
(431, 67, 12, 5, 'FALSE', 0),
(432, 67, 12, 6, 'TRUE', 1),
(433, 67, 13, 1, 'TRUE', 1),
(434, 67, 13, 2, 'TRUE', 1),
(435, 67, 13, 3, 'TRUE', 1),
(436, 67, 14, 1, 'TRUE', 1),
(437, 67, 14, 2, 'TRUE', 1),
(438, 67, 14, 3, 'TRUE', 1),
(439, 67, 14, 4, 'TRUE', 1),
(440, 67, 14, 5, 'FALSE', 0),
(441, 68, 8, 1, 'FALSE', 0),
(442, 68, 8, 2, 'TRUE', 1),
(443, 68, 8, 3, 'TRUE', 1),
(444, 68, 8, 4, 'FALSE', 0),
(445, 68, 8, 5, 'TRUE', 1),
(446, 68, 8, 6, 'FALSE', 0),
(447, 68, 8, 7, 'TRUE', 1),
(448, 68, 9, 1, 'TRUE', 1),
(449, 68, 9, 2, 'TRUE', 1),
(450, 68, 9, 3, 'FALSE', 0),
(451, 68, 9, 4, 'TRUE', 1),
(452, 68, 9, 5, 'TRUE', 1),
(453, 68, 9, 6, 'TRUE', 1),
(454, 68, 10, 1, 'TRUE', 1),
(455, 68, 10, 2, 'TRUE', 1),
(456, 68, 10, 3, 'TRUE', 1),
(457, 68, 10, 4, 'FALSE', 0),
(458, 68, 10, 5, 'FALSE', 0),
(459, 68, 10, 6, 'FALSE', 0),
(460, 68, 10, 7, 'TRUE', 1),
(461, 68, 11, 1, 'TRUE', 1),
(462, 68, 11, 2, 'FALSE', 0),
(463, 68, 11, 3, 'FALSE', 0),
(464, 68, 11, 4, 'TRUE', 1),
(465, 68, 11, 5, 'FALSE', 0),
(466, 68, 11, 6, 'TRUE', 1),
(467, 68, 12, 1, 'TRUE', 1),
(468, 68, 12, 2, 'TRUE', 1),
(469, 68, 12, 3, 'TRUE', 1),
(470, 68, 12, 4, 'TRUE', 1),
(471, 68, 12, 5, 'FALSE', 0),
(472, 68, 12, 6, 'TRUE', 1),
(473, 68, 13, 1, 'TRUE', 1),
(474, 68, 13, 2, 'FALSE', 0),
(475, 68, 13, 3, 'FALSE', 0),
(476, 68, 14, 1, 'TRUE', 1),
(477, 68, 14, 2, 'TRUE', 1),
(478, 68, 14, 3, 'TRUE', 1),
(479, 68, 14, 4, 'TRUE', 1),
(480, 68, 14, 5, 'FALSE', 0),
(481, 69, 8, 1, 'TRUE', 1),
(482, 69, 8, 2, 'TRUE', 1),
(483, 69, 8, 3, 'FALSE', 0),
(484, 69, 8, 4, 'TRUE', 1),
(485, 69, 8, 5, 'TRUE', 1),
(486, 69, 8, 6, 'FALSE', 0),
(487, 69, 8, 7, 'TRUE', 1),
(488, 69, 9, 1, 'TRUE', 1),
(489, 69, 9, 2, 'TRUE', 1),
(490, 69, 9, 3, 'TRUE', 1),
(491, 69, 9, 4, 'TRUE', 1),
(492, 69, 9, 5, 'TRUE', 1),
(493, 69, 9, 6, 'TRUE', 1),
(494, 69, 10, 1, 'TRUE', 1),
(495, 69, 10, 2, 'TRUE', 1),
(496, 69, 10, 3, 'FALSE', 0),
(497, 69, 10, 4, 'TRUE', 1),
(498, 69, 10, 5, 'TRUE', 1),
(499, 69, 10, 6, 'FALSE', 0),
(500, 69, 10, 7, 'TRUE', 1),
(501, 69, 11, 1, 'TRUE', 1),
(502, 69, 11, 2, 'TRUE', 1),
(503, 69, 11, 3, 'TRUE', 1),
(504, 69, 11, 4, 'TRUE', 1),
(505, 69, 11, 5, 'TRUE', 1),
(506, 69, 11, 6, 'TRUE', 1),
(507, 69, 12, 1, 'TRUE', 1),
(508, 69, 12, 2, 'TRUE', 1),
(509, 69, 12, 3, 'TRUE', 1),
(510, 69, 12, 4, 'TRUE', 1),
(511, 69, 12, 5, 'TRUE', 1),
(512, 69, 12, 6, 'TRUE', 1),
(513, 69, 13, 1, 'FALSE', 0),
(514, 69, 13, 2, 'FALSE', 0),
(515, 69, 13, 3, 'TRUE', 1),
(516, 69, 14, 1, 'TRUE', 1),
(517, 69, 14, 2, 'TRUE', 1),
(518, 69, 14, 3, 'TRUE', 1),
(519, 69, 14, 4, 'TRUE', 1),
(520, 69, 14, 5, 'TRUE', 1),
(521, 70, 8, 1, 'TRUE', 1),
(522, 70, 8, 2, 'TRUE', 1),
(523, 70, 8, 3, 'TRUE', 1),
(524, 70, 8, 4, 'TRUE', 1),
(525, 70, 8, 5, 'TRUE', 1),
(526, 70, 8, 6, 'TRUE', 1),
(527, 70, 8, 7, 'TRUE', 1),
(528, 70, 9, 1, 'TRUE', 1),
(529, 70, 9, 2, 'TRUE', 1),
(530, 70, 9, 3, 'TRUE', 1),
(531, 70, 9, 4, 'FALSE', 0),
(532, 70, 9, 5, 'TRUE', 1),
(533, 70, 9, 6, 'TRUE', 1),
(534, 70, 10, 1, 'TRUE', 1),
(535, 70, 10, 2, 'TRUE', 1),
(536, 70, 10, 3, 'TRUE', 1),
(537, 70, 10, 4, 'TRUE', 1),
(538, 70, 10, 5, 'TRUE', 1),
(539, 70, 10, 6, 'TRUE', 1),
(540, 70, 10, 7, 'TRUE', 1),
(541, 70, 11, 1, 'TRUE', 1),
(542, 70, 11, 2, 'TRUE', 1),
(543, 70, 11, 3, 'TRUE', 1),
(544, 70, 11, 4, 'TRUE', 1),
(545, 70, 11, 5, 'TRUE', 1),
(546, 70, 11, 6, 'TRUE', 1),
(547, 70, 12, 1, 'TRUE', 1),
(548, 70, 12, 2, 'TRUE', 1),
(549, 70, 12, 3, 'TRUE', 1),
(550, 70, 12, 4, 'TRUE', 1),
(551, 70, 12, 5, 'TRUE', 1),
(552, 70, 12, 6, 'TRUE', 1),
(553, 70, 13, 1, 'FALSE', 0),
(554, 70, 13, 2, 'TRUE', 1),
(555, 70, 13, 3, 'TRUE', 1),
(556, 70, 14, 1, 'TRUE', 1),
(557, 70, 14, 2, 'FALSE', 0),
(558, 70, 14, 3, 'TRUE', 1),
(559, 70, 14, 4, 'FALSE', 0),
(560, 70, 14, 5, 'TRUE', 1),
(561, 71, 8, 1, 'TRUE', 1),
(562, 71, 8, 2, 'TRUE', 1),
(563, 71, 8, 3, 'TRUE', 1),
(564, 71, 8, 4, 'TRUE', 1),
(565, 71, 8, 5, 'FALSE', 0),
(566, 71, 8, 6, 'FALSE', 0),
(567, 71, 8, 7, 'TRUE', 1),
(568, 71, 9, 1, 'FALSE', 0),
(569, 71, 9, 2, 'TRUE', 1),
(570, 71, 9, 3, 'TRUE', 1),
(571, 71, 9, 4, 'TRUE', 1),
(572, 71, 9, 5, 'TRUE', 1),
(573, 71, 9, 6, 'TRUE', 1),
(574, 71, 10, 1, 'FALSE', 0),
(575, 71, 10, 2, 'TRUE', 1),
(576, 71, 10, 3, 'TRUE', 1),
(577, 71, 10, 4, 'TRUE', 1),
(578, 71, 10, 5, 'TRUE', 1),
(579, 71, 10, 6, 'TRUE', 1),
(580, 71, 10, 7, 'TRUE', 1),
(581, 71, 11, 1, 'TRUE', 1),
(582, 71, 11, 2, 'TRUE', 1),
(583, 71, 11, 3, 'FALSE', 0),
(584, 71, 11, 4, 'TRUE', 1),
(585, 71, 11, 5, 'TRUE', 1),
(586, 71, 11, 6, 'FALSE', 0),
(587, 71, 12, 1, 'TRUE', 1),
(588, 71, 12, 2, 'FALSE', 0),
(589, 71, 12, 3, 'TRUE', 1),
(590, 71, 12, 4, 'FALSE', 0),
(591, 71, 12, 5, 'TRUE', 1),
(592, 71, 12, 6, 'FALSE', 0),
(593, 71, 13, 1, 'FALSE', 0),
(594, 71, 13, 2, 'TRUE', 1),
(595, 71, 13, 3, 'TRUE', 1),
(596, 71, 14, 1, 'TRUE', 1),
(597, 71, 14, 2, 'TRUE', 1),
(598, 71, 14, 3, 'FALSE', 0),
(599, 71, 14, 4, 'TRUE', 1),
(600, 71, 14, 5, 'TRUE', 1),
(601, 72, 8, 1, 'FALSE', 0),
(602, 72, 8, 2, 'FALSE', 0),
(603, 72, 8, 3, 'TRUE', 1),
(604, 72, 8, 4, 'TRUE', 1),
(605, 72, 8, 5, 'TRUE', 1),
(606, 72, 8, 6, 'TRUE', 1),
(607, 72, 8, 7, 'TRUE', 1),
(608, 72, 9, 1, 'FALSE', 0),
(609, 72, 9, 2, 'TRUE', 1),
(610, 72, 9, 3, 'FALSE', 0),
(611, 72, 9, 4, 'FALSE', 0),
(612, 72, 9, 5, 'TRUE', 1),
(613, 72, 9, 6, 'TRUE', 1),
(614, 72, 10, 1, 'TRUE', 1),
(615, 72, 10, 2, 'TRUE', 1),
(616, 72, 10, 3, 'TRUE', 1),
(617, 72, 10, 4, 'TRUE', 1),
(618, 72, 10, 5, 'TRUE', 1),
(619, 72, 10, 6, 'FALSE', 0),
(620, 72, 10, 7, 'TRUE', 1),
(621, 72, 11, 1, 'TRUE', 1),
(622, 72, 11, 2, 'TRUE', 1),
(623, 72, 11, 3, 'TRUE', 1),
(624, 72, 11, 4, 'TRUE', 1),
(625, 72, 11, 5, 'TRUE', 1),
(626, 72, 11, 6, 'FALSE', 0),
(627, 72, 12, 1, 'TRUE', 1),
(628, 72, 12, 2, 'FALSE', 0),
(629, 72, 12, 3, 'FALSE', 0),
(630, 72, 12, 4, 'TRUE', 1),
(631, 72, 12, 5, 'TRUE', 1),
(632, 72, 12, 6, 'FALSE', 0),
(633, 72, 13, 1, 'TRUE', 1),
(634, 72, 13, 2, 'TRUE', 1),
(635, 72, 13, 3, 'TRUE', 1),
(636, 72, 14, 1, 'TRUE', 1),
(637, 72, 14, 2, 'TRUE', 1),
(638, 72, 14, 3, 'TRUE', 1),
(639, 72, 14, 4, 'TRUE', 1),
(640, 72, 14, 5, 'TRUE', 1),
(641, 73, 8, 1, 'TRUE', 1),
(642, 73, 8, 2, 'FALSE', 0),
(643, 73, 8, 3, 'TRUE', 1),
(644, 73, 8, 4, 'TRUE', 1),
(645, 73, 8, 5, 'TRUE', 1),
(646, 73, 8, 6, 'TRUE', 1),
(647, 73, 8, 7, 'TRUE', 1),
(648, 73, 9, 1, 'TRUE', 1),
(649, 73, 9, 2, 'TRUE', 1),
(650, 73, 9, 3, 'FALSE', 0),
(651, 73, 9, 4, 'TRUE', 1),
(652, 73, 9, 5, 'FALSE', 0),
(653, 73, 9, 6, 'TRUE', 1),
(654, 73, 10, 1, 'TRUE', 1),
(655, 73, 10, 2, 'TRUE', 1),
(656, 73, 10, 3, 'TRUE', 1),
(657, 73, 10, 4, 'FALSE', 0),
(658, 73, 10, 5, 'FALSE', 0),
(659, 73, 10, 6, 'FALSE', 0),
(660, 73, 10, 7, 'TRUE', 1),
(661, 73, 11, 1, 'TRUE', 1),
(662, 73, 11, 2, 'FALSE', 0),
(663, 73, 11, 3, 'FALSE', 0),
(664, 73, 11, 4, 'TRUE', 1),
(665, 73, 11, 5, 'FALSE', 0),
(666, 73, 11, 6, 'TRUE', 1),
(667, 73, 12, 1, 'TRUE', 1),
(668, 73, 12, 2, 'TRUE', 1),
(669, 73, 12, 3, 'TRUE', 1),
(670, 73, 12, 4, 'FALSE', 0),
(671, 73, 12, 5, 'TRUE', 1),
(672, 73, 12, 6, 'TRUE', 1),
(673, 73, 13, 1, 'TRUE', 1),
(674, 73, 13, 2, 'TRUE', 1),
(675, 73, 13, 3, 'TRUE', 1),
(676, 73, 14, 1, 'TRUE', 1),
(677, 73, 14, 2, 'TRUE', 1),
(678, 73, 14, 3, 'TRUE', 1),
(679, 73, 14, 4, 'TRUE', 1),
(680, 73, 14, 5, 'TRUE', 1);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_classes`
--

CREATE TABLE `quiz_classes` (
  `id` int(10) UNSIGNED NOT NULL,
  `quiz_id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL,
  `lesson_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_classes`
--

INSERT INTO `quiz_classes` (`id`, `quiz_id`, `class_id`, `lesson_id`) VALUES
(1, 1, 12, NULL),
(5, 1, 12, 396),
(7, 1, 12, 465),
(2, 2, 10, NULL),
(3, 2, 12, NULL),
(8, 2, 12, 465),
(4, 3, 10, NULL),
(6, 3, 12, 465),
(10, 90, 12, NULL),
(9, 90, 27, NULL),
(12, 90, 29, NULL),
(11, 90, 30, NULL),
(72, 90, 30, 493),
(68, 176, 12, NULL),
(69, 176, 27, NULL),
(70, 176, 29, NULL),
(71, 176, 30, NULL);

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

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`id`, `assignment_id`, `student_id`, `file_path`, `note`, `score`, `feedback`, `submitted_at`, `graded_at`) VALUES
(6, 4, 32, '/uploads/assignments/submission_student_32_as4.pdf', 'Em gửi bài làm bài tập Unit 3: Basic Academic Vocabulary & Sentence Structure Practice ạ. [SEED]', 7.40, 'Đáp ứng tốt yêu cầu đề bài. Chú ý tốc độ nói và kéo dài câu trả lời bằng cách bổ sung thêm ví dụ cụ thể.', '2026-08-26 18:59:02', '2026-08-27 07:11:00'),
(7, 4, 45, '/uploads/assignments/submission_student_45_as4.pdf', 'Em gửi bài làm bài tập Unit 3: Basic Academic Vocabulary & Sentence Structure Practice ạ. [SEED]', 9.20, 'Tuyệt vời! Bố cục chuẩn mực, phân tích số liệu sắc sảo và dùng từ nối (linking words) rất tự nhiên.', '2026-08-27 07:35:11', '2026-08-27 20:45:04'),
(8, 4, 4, '/uploads/assignments/submission_student_4_as4.pdf', 'Em gửi bài làm bài tập Unit 3: Basic Academic Vocabulary & Sentence Structure Practice ạ. [SEED]', 7.50, 'Đáp ứng tốt yêu cầu đề bài. Chú ý tốc độ nói và kéo dài câu trả lời bằng cách bổ sung thêm ví dụ cụ thể.', '2026-08-27 01:59:49', '2026-08-27 23:10:12'),
(9, 4, 5, '/uploads/assignments/submission_student_5_as4.pdf', 'Em gửi bài làm bài tập Unit 3: Basic Academic Vocabulary & Sentence Structure Practice ạ. [SEED]', 6.90, 'Đáp ứng tốt yêu cầu đề bài. Chú ý tốc độ nói và kéo dài câu trả lời bằng cách bổ sung thêm ví dụ cụ thể.', '2026-08-27 08:17:03', '2026-08-27 19:23:26'),
(10, 4, 3, '/uploads/assignments/submission_student_3_as4.pdf', 'Em gửi bài làm bài tập Unit 3: Basic Academic Vocabulary & Sentence Structure Practice ạ. [SEED]', 6.80, 'Ý tưởng phát triển tốt, bố cục rõ ràng. Tuy nhiên một số đoạn diễn đạt còn hơi lặp từ, nên dùng từ đồng nghĩa.', '2026-08-26 07:18:53', '2026-08-27 02:54:53'),
(11, 5, 59, '/uploads/assignments/submission_student_59_as5.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 1: Line Graph Overview & Key Features ạ. [SEED]', 7.10, 'Bài làm khá tốt, nắm được phương pháp làm bài. Cần chú ý kiểm tra lại chia thì quá khứ và mạo từ.', '2026-08-27 02:05:57', '2026-08-27 22:11:09'),
(12, 5, 3, '/uploads/assignments/submission_student_3_as5.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 1: Line Graph Overview & Key Features ạ. [SEED]', 7.70, 'Đáp ứng tốt yêu cầu đề bài. Chú ý tốc độ nói và kéo dài câu trả lời bằng cách bổ sung thêm ví dụ cụ thể.', '2026-08-27 19:14:24', '2026-08-28 16:27:44'),
(13, 5, 8, '/uploads/assignments/submission_student_8_as5.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 1: Line Graph Overview & Key Features ạ. [SEED]', 9.20, 'Tuyệt vời! Bố cục chuẩn mực, phân tích số liệu sắc sảo và dùng từ nối (linking words) rất tự nhiên.', '2026-08-28 07:02:09', '2026-08-29 04:59:37'),
(14, 5, 11, '/uploads/assignments/submission_student_11_as5.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 1: Line Graph Overview & Key Features ạ. [SEED]', 7.00, 'Bài làm khá tốt, nắm được phương pháp làm bài. Cần chú ý kiểm tra lại chia thì quá khứ và mạo từ.', '2026-08-27 19:36:52', '2026-08-28 05:26:47'),
(15, 5, 33, '/uploads/assignments/submission_student_33_as5.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 1: Line Graph Overview & Key Features ạ. [SEED]', 5.80, 'Đã nộp bài đầy đủ nhưng còn nhiều lỗi ngữ pháp cơ bản (Subject-Verb agreement). Cần ôn lại bài giảng buổi 3.', '2026-08-27 21:25:50', '2026-08-28 07:36:13'),
(16, 5, 38, '/uploads/assignments/submission_student_38_as5.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 1: Line Graph Overview & Key Features ạ. [SEED]', 7.10, 'Đáp ứng tốt yêu cầu đề bài. Chú ý tốc độ nói và kéo dài câu trả lời bằng cách bổ sung thêm ví dụ cụ thể.', '2026-08-27 00:17:44', '2026-08-27 12:49:50'),
(17, 5, 43, '/uploads/assignments/submission_student_43_as5.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 1: Line Graph Overview & Key Features ạ. [SEED]', 7.70, 'Bài làm khá tốt, nắm được phương pháp làm bài. Cần chú ý kiểm tra lại chia thì quá khứ và mạo từ.', '2026-08-27 17:29:36', '2026-08-28 07:16:18'),
(18, 5, 49, '/uploads/assignments/submission_student_49_as5.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 1: Line Graph Overview & Key Features ạ. [SEED]', 9.20, 'Phát âm chuẩn xác, ngữ điệu tự nhiên, phản xạ tốt và khai thác đầy đủ các cue points trong đề bài.', '2026-08-26 23:12:58', '2026-08-27 18:08:00'),
(19, 5, 24, '/uploads/assignments/submission_student_24_as5.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 1: Line Graph Overview & Key Features ạ. [SEED]', 8.10, 'Bài làm rất tốt, lập luận rõ ràng và vốn từ phong phú. Cấu trúc câu linh hoạt, ít lỗi ngữ pháp nhỏ.', '2026-08-27 17:04:50', '2026-08-28 07:20:44'),
(20, 6, 7, '/uploads/assignments/submission_student_7_as6.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 2: Opinion Essay on Online Education ạ. [SEED]', 7.00, 'Ý tưởng phát triển tốt, bố cục rõ ràng. Tuy nhiên một số đoạn diễn đạt còn hơi lặp từ, nên dùng từ đồng nghĩa.', '2026-08-28 19:44:09', '2026-08-29 19:00:52'),
(21, 6, 12, '/uploads/assignments/submission_student_12_as6.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 2: Opinion Essay on Online Education ạ. [SEED]', 9.40, 'Bài làm rất tốt, lập luận rõ ràng và vốn từ phong phú. Cấu trúc câu linh hoạt, ít lỗi ngữ pháp nhỏ.', '2026-08-29 00:21:45', '2026-08-29 13:38:56'),
(22, 6, 34, '/uploads/assignments/submission_student_34_as6.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 2: Opinion Essay on Online Education ạ. [SEED]', 9.40, 'Phát âm chuẩn xác, ngữ điệu tự nhiên, phản xạ tốt và khai thác đầy đủ các cue points trong đề bài.', '2026-08-29 11:13:13', '2026-08-29 19:25:26'),
(23, 6, 42, '/uploads/assignments/submission_student_42_as6.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 2: Opinion Essay on Online Education ạ. [SEED]', 8.20, 'Phát âm chuẩn xác, ngữ điệu tự nhiên, phản xạ tốt và khai thác đầy đủ các cue points trong đề bài.', '2026-08-28 05:12:49', '2026-08-28 11:18:29'),
(24, 6, 64, '/uploads/assignments/submission_student_64_as6.pdf', 'Em gửi bài làm bài tập IELTS Writing Task 2: Opinion Essay on Online Education ạ. [SEED]', 8.60, 'Bài làm rất tốt, lập luận rõ ràng và vốn từ phong phú. Cấu trúc câu linh hoạt, ít lỗi ngữ pháp nhỏ.', '2026-08-29 05:38:24', '2026-08-29 15:06:31'),
(25, 7, 59, '/uploads/assignments/submission_student_59_as7.pdf', 'Em gửi bài làm bài tập Listening Practice: Multiple Choice Section 3 Homework ạ. [SEED]', 9.10, 'Bài làm rất tốt, lập luận rõ ràng và vốn từ phong phú. Cấu trúc câu linh hoạt, ít lỗi ngữ pháp nhỏ.', '2026-08-30 09:06:29', '2026-08-30 18:19:10'),
(26, 7, 3, '/uploads/assignments/submission_student_3_as7.pdf', 'Em gửi bài làm bài tập Listening Practice: Multiple Choice Section 3 Homework ạ. [SEED]', 6.90, 'Bài làm khá tốt, nắm được phương pháp làm bài. Cần chú ý kiểm tra lại chia thì quá khứ và mạo từ.', '2026-08-30 10:27:09', '2026-08-31 04:01:34'),
(27, 7, 8, '/uploads/assignments/submission_student_8_as7.pdf', 'Em gửi bài làm bài tập Listening Practice: Multiple Choice Section 3 Homework ạ. [SEED]', 7.10, 'Bài làm khá tốt, nắm được phương pháp làm bài. Cần chú ý kiểm tra lại chia thì quá khứ và mạo từ.', '2026-08-30 04:53:28', '2026-08-31 04:47:34'),
(28, 7, 11, '/uploads/assignments/submission_student_11_as7.pdf', 'Em gửi bài làm bài tập Listening Practice: Multiple Choice Section 3 Homework ạ. [SEED]', 7.20, 'Bài làm khá tốt, nắm được phương pháp làm bài. Cần chú ý kiểm tra lại chia thì quá khứ và mạo từ.', '2026-08-30 00:10:48', '2026-08-30 23:18:02'),
(29, 7, 33, '/uploads/assignments/submission_student_33_as7.pdf', 'Em gửi bài làm bài tập Listening Practice: Multiple Choice Section 3 Homework ạ. [SEED]', 8.40, 'Tuyệt vời! Bố cục chuẩn mực, phân tích số liệu sắc sảo và dùng từ nối (linking words) rất tự nhiên.', '2026-08-29 18:48:12', '2026-08-30 02:03:44'),
(30, 7, 38, '/uploads/assignments/submission_student_38_as7.pdf', 'Em gửi bài làm bài tập Listening Practice: Multiple Choice Section 3 Homework ạ. [SEED]', 9.20, 'Bài làm rất tốt, lập luận rõ ràng và vốn từ phong phú. Cấu trúc câu linh hoạt, ít lỗi ngữ pháp nhỏ.', '2026-08-29 00:47:36', '2026-08-29 09:00:51'),
(31, 7, 43, '/uploads/assignments/submission_student_43_as7.pdf', 'Em gửi bài làm bài tập Listening Practice: Multiple Choice Section 3 Homework ạ. [SEED]', 9.30, 'Bài làm rất tốt, lập luận rõ ràng và vốn từ phong phú. Cấu trúc câu linh hoạt, ít lỗi ngữ pháp nhỏ.', '2026-08-29 00:15:48', '2026-08-29 17:21:27'),
(32, 7, 49, '/uploads/assignments/submission_student_49_as7.pdf', 'Em gửi bài làm bài tập Listening Practice: Multiple Choice Section 3 Homework ạ. [SEED]', 5.40, 'Chưa đạt đủ số lượng từ quy định, đoạn Body 2 phân tích còn sơ sài. Cần làm lại và nộp bổ sung.', '2026-08-29 03:40:22', '2026-08-29 12:53:28'),
(33, 7, 24, '/uploads/assignments/submission_student_24_as7.pdf', 'Em gửi bài làm bài tập Listening Practice: Multiple Choice Section 3 Homework ạ. [SEED]', 6.60, 'Đáp ứng tốt yêu cầu đề bài. Chú ý tốc độ nói và kéo dài câu trả lời bằng cách bổ sung thêm ví dụ cụ thể.', '2026-08-29 16:46:54', '2026-08-30 06:52:44'),
(34, 8, 32, '/uploads/assignments/submission_student_32_as8.pdf', 'Em gửi bài làm bài tập Reading Skills: True/False/Not Given Scanning Techniques ạ. [SEED]', 7.70, 'Bài làm khá tốt, nắm được phương pháp làm bài. Cần chú ý kiểm tra lại chia thì quá khứ và mạo từ.', '2026-08-31 11:41:19', '2026-08-31 21:44:36'),
(35, 8, 45, '/uploads/assignments/submission_student_45_as8.pdf', 'Em gửi bài làm bài tập Reading Skills: True/False/Not Given Scanning Techniques ạ. [SEED]', 6.60, 'Đáp ứng tốt yêu cầu đề bài. Chú ý tốc độ nói và kéo dài câu trả lời bằng cách bổ sung thêm ví dụ cụ thể.', '2026-08-31 03:09:17', '2026-08-31 18:37:52'),
(36, 8, 4, '/uploads/assignments/submission_student_4_as8.pdf', 'Em gửi bài làm bài tập Reading Skills: True/False/Not Given Scanning Techniques ạ. [SEED]', 7.60, 'Đáp ứng tốt yêu cầu đề bài. Chú ý tốc độ nói và kéo dài câu trả lời bằng cách bổ sung thêm ví dụ cụ thể.', '2026-08-31 08:32:53', '2026-08-31 16:43:06'),
(37, 8, 5, '/uploads/assignments/submission_student_5_as8.pdf', 'Em gửi bài làm bài tập Reading Skills: True/False/Not Given Scanning Techniques ạ. [SEED]', 7.00, 'Bài làm khá tốt, nắm được phương pháp làm bài. Cần chú ý kiểm tra lại chia thì quá khứ và mạo từ.', '2026-08-30 09:59:34', '2026-08-31 07:53:03'),
(38, 8, 3, '/uploads/assignments/submission_student_3_as8.pdf', 'Em gửi bài làm bài tập Reading Skills: True/False/Not Given Scanning Techniques ạ. [SEED]', 7.50, 'Ý tưởng phát triển tốt, bố cục rõ ràng. Tuy nhiên một số đoạn diễn đạt còn hơi lặp từ, nên dùng từ đồng nghĩa.', '2026-08-31 14:22:04', '2026-09-01 08:13:57'),
(39, 9, 7, '/uploads/assignments/submission_student_7_as9.pdf', 'Em gửi bài làm bài tập Speaking Part 2 Cue Card Audio Submission: Describe a Memorable Trip ạ. [SEED]', 6.90, 'Ý tưởng phát triển tốt, bố cục rõ ràng. Tuy nhiên một số đoạn diễn đạt còn hơi lặp từ, nên dùng từ đồng nghĩa.', '2026-08-31 01:55:32', '2026-09-01 01:39:43'),
(40, 9, 12, '/uploads/assignments/submission_student_12_as9.pdf', 'Em gửi bài làm bài tập Speaking Part 2 Cue Card Audio Submission: Describe a Memorable Trip ạ. [SEED]', 5.40, 'Đã nộp bài đầy đủ nhưng còn nhiều lỗi ngữ pháp cơ bản (Subject-Verb agreement). Cần ôn lại bài giảng buổi 3.', '2026-08-31 08:20:53', '2026-08-31 23:08:39'),
(41, 9, 34, '/uploads/assignments/submission_student_34_as9.pdf', 'Em gửi bài làm bài tập Speaking Part 2 Cue Card Audio Submission: Describe a Memorable Trip ạ. [SEED]', 5.50, 'Đã nộp bài đầy đủ nhưng còn nhiều lỗi ngữ pháp cơ bản (Subject-Verb agreement). Cần ôn lại bài giảng buổi 3.', '2026-08-30 21:32:39', '2026-08-31 05:30:03'),
(42, 9, 42, '/uploads/assignments/submission_student_42_as9.pdf', 'Em gửi bài làm bài tập Speaking Part 2 Cue Card Audio Submission: Describe a Memorable Trip ạ. [SEED]', 7.40, 'Đáp ứng tốt yêu cầu đề bài. Chú ý tốc độ nói và kéo dài câu trả lời bằng cách bổ sung thêm ví dụ cụ thể.', '2026-09-01 06:43:24', '2026-09-01 18:00:00'),
(43, 9, 64, '/uploads/assignments/submission_student_64_as9.pdf', 'Em gửi bài làm bài tập Speaking Part 2 Cue Card Audio Submission: Describe a Memorable Trip ạ. [SEED]', 7.20, 'Bài làm khá tốt, nắm được phương pháp làm bài. Cần chú ý kiểm tra lại chia thì quá khứ và mạo từ.', '2026-08-31 22:46:54', '2026-09-01 18:00:00');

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
(103, 2, 'teacher', 'Báo lỗi', 'khôn mở được', 'processing', 'error_report', NULL, NULL, NULL, NULL, NULL, '', 'khôn mở được', NULL, NULL, NULL, NULL, NULL, NULL, 'upport/create', 'Máy tính', '', '[]', '2026-08-25 20:09:20'),
(124, 3, 'student', 'Xin chuyển ca học lớp IELTS Beginner từ ca tối sang ca sáng', 'Do lịch làm việc tại cơ quan có sự thay đổi vào các buổi tối thứ 2-4-6, em xin phép ban quản lý cho em chuyển sang lớp Beginner ca sáng 3-5-7. [SEED]', 'completed', 'class_transfer', NULL, NULL, NULL, NULL, 10, '3-5-7 (08:00 - 11:00)', 'Thay đổi lịch công tác', 'Đã tiếp nhận và hỗ trợ hoàn tất thủ tục chuyển lớp sang Lớp sáng theo nguyện vọng của học viên. [SEED]', NULL, 65, '2026-08-25 14:20:00', NULL, '2026-08-26 09:00:00', NULL, NULL, NULL, NULL, '2026-08-25 10:30:00'),
(125, 4, 'student', 'Xin phép bảo lưu khóa học 2 tuần do điều trị y tế', 'Em xin phép trung tâm cho bảo lưu 2 tuần học từ 28/08 đến 10/09 do cần điều trị y tế theo chỉ định của bác sĩ. [SEED]', 'completed', 'other', NULL, NULL, NULL, NULL, 12, NULL, 'Lý do sức khỏe', 'Đã duyệt bảo lưu học tập và cập nhật thời hạn kích hoạt lại khóa học. [SEED]', NULL, 65, '2026-08-26 16:30:00', NULL, '2026-08-27 10:15:00', NULL, NULL, NULL, NULL, '2026-08-26 15:45:00'),
(126, 5, 'student', 'Thắc mắc chi tiết điểm chấm bài IELTS Writing Practice Test 1', 'Em muốn xin thêm nhận xét cụ thể từ giảng viên về tiêu chí Coherence & Cohesion trong bài Task 2 của em để cải thiện bài thi thật. [SEED]', 'completed', 'feedback', NULL, NULL, NULL, NULL, 14, NULL, 'Tư vấn học thuật chuyên sâu', 'ok r đó', NULL, 65, '2026-08-28 11:30:00', 1, '2026-09-02 20:24:10', NULL, NULL, NULL, NULL, '2026-08-28 09:15:00'),
(127, 6, 'student', 'Đề nghị cấp lại tài liệu và slide bài giảng Unit 4 & 5', 'Do máy tính của em vừa cài lại hệ điều hành nên bị mất các file bài giảng Unit 4 và 5, nhờ ban quản lý gửi lại giúp em qua email. [SEED]', 'completed', 'account_support', NULL, NULL, NULL, NULL, 10, NULL, 'Mất dữ liệu cá nhân', 'Đã gửi toàn bộ tài liệu và link Google Drive lưu trữ qua email học viên. [SEED]', NULL, 65, '2026-08-29 13:00:00', NULL, '2026-08-29 14:00:00', NULL, NULL, NULL, NULL, '2026-08-29 11:00:00'),
(128, 7, 'student', 'Báo lỗi không tải được audio bài tập Listening trên trình duyệt Safari', 'Khi em làm bài kiểm tra Listening trên iPhone Safari thì trình phát audio bị đứng ở giây thứ 30. [SEED]', 'completed', 'error_report', NULL, NULL, NULL, NULL, NULL, NULL, 'Lỗi tương thích trình duyệt', 'Bộ phận kỹ thuật đã chuyển đổi định dạng audio sang MP3 chuẩn và tối ưu hóa bộ đệm phát trực tuyến. [SEED]', NULL, 65, '2026-08-30 15:00:00', NULL, '2026-08-30 16:30:00', NULL, NULL, NULL, NULL, '2026-08-30 14:20:00'),
(129, 8, 'student', 'Đăng ký tham gia Câu lạc bộ IELTS Speaking cuối tuần', 'Em muốn đăng ký tham gia CLB Speaking Chủ nhật tuần này chủ đề Environment & Technology. [SEED]', 'pending_approval', 'class_opening', NULL, NULL, NULL, NULL, NULL, NULL, 'Rèn luyện kỹ năng Nói', 'Đang chờ tổng hợp danh sách chốt số lượng trước thứ 6. [SEED]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-31 16:00:00'),
(130, 9, 'student', 'Xin gia hạn nộp bài tập lớn Writing Task 1 thêm 24 giờ', 'Em bị trùng lịch thi cuối kỳ tại trường đại học vào ngày 31/08, em xin phép thầy cô cho em nộp bài tập vào tối 01/09. [SEED]', 'completed', 'other', NULL, NULL, NULL, NULL, 12, NULL, 'Trùng lịch thi trường ĐH', 'Giáo viên bộ môn đã đồng ý gia hạn thời gian nộp bài trên hệ thống. [SEED]', NULL, 65, '2026-09-01 08:30:00', NULL, '2026-09-01 09:15:00', NULL, NULL, NULL, NULL, '2026-08-31 20:00:00');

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
(1, 'Quản Trị Viên', 'admin@educentre.vn', '$2y$10$h.1gRd6/QCRMTQ91G8By7OxUwA8GM3gDC3H8AKBOTCzdqrttmaz/K', '0900000001', 'Hai Phong', NULL, NULL, NULL, 'admin', 'active', '2026-09-11 17:42:25', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-01 00:00:00', '2026-09-11 17:42:25'),
(2, 'Giảng Viên', 'teacher@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000002', 'Cầu Giấy, Hà Nội', 'Nữ', '2004-05-27', 'https://ui-avatars.com/api/?name=Gi%E1%BA%A3ng+Vi%C3%AAn&background=random', 'teacher', 'active', '2026-09-12 10:39:42', '031045804297', NULL, NULL, NULL, NULL, NULL, 1, 'IELTS 7.5, TESOL', 'IELTS Reading', '2026-05-14 21:00:00', '2026-09-12 10:39:42'),
(3, 'Học Viên', 'student@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000003', 'Lê Chân, Hải Phòng', 'Nữ', '2009-08-15', 'https://ui-avatars.com/api/?name=H%E1%BB%8Dc+Vi%C3%AAn&background=random', 'student', 'active', '2026-09-11 17:44:33', '031024183923', '0934640031', '5.5', '6.0', 'THPT Thái Phiên', 'TOEIC 800+', NULL, NULL, NULL, '2026-05-14 21:00:00', '2026-09-11 17:44:33'),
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
(65, 'Quan Ly Trung Tam', 'manager@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000005', 'Hong Bang, Hai Phong', NULL, NULL, NULL, 'manager', 'active', '2026-09-11 17:38:36', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-22 00:00:00', '2026-09-11 17:38:36'),
(560, '111', '111@gmail.com', '$2y$10$qdZ4.rxTXgNhUtrZW3NAcuCKm2zIwd9IvK6KqbWcI8DhNpA4eHPnS', NULL, NULL, NULL, NULL, NULL, 'student', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-04 22:16:54', NULL),
(561, '222', '222@gmail.com', '$2y$10$B5SZ.ohokLd7Y/TqARJhOuc9xMxaEpOeRvqmVs2VR1siZuPL/5oE2', NULL, NULL, NULL, NULL, NULL, 'student', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-04 22:16:54', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_notifications`
--

CREATE TABLE `user_notifications` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `sender_id` int(10) UNSIGNED DEFAULT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'general',
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `link_url` varchar(500) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Dumping data for table `writing_submissions`
--

INSERT INTO `writing_submissions` (`id`, `attempt_id`, `task_num`, `answer_text`, `word_count`, `score_task_achievement`, `score_coherence`, `score_lexical`, `score_grammar`, `score`, `feedback`, `graded_at`, `submitted_at`) VALUES
(1, 74, 1, 'The provided line graph illustrates changes in energy consumption across three sectors over a twenty-year period from 2000 to 2020. Overall, it is evident that industrial energy usage experienced a significant upward trend, while domestic consumption remained relatively stable throughout the surveyed timeframe. In 2000, industrial consumption started at approximately 150 gigawatt-hours and rose steadily to reach a peak of 280 gigawatt-hours by 2020. In contrast, transportation energy demand witnessed minor fluctuations between 90 and 110 gigawatt-hours. [SEED]', 175, 6.8, 6.8, 6.8, 6.8, 6.8, 'Task 1: Overview rõ ràng, chọn lọc số liệu tiêu biểu tốt. Cần bổ sung thêm một số cấu trúc câu phức để nâng điểm Grammatical Range. [SEED]', '2026-08-27 20:54:30', '2026-08-27 11:00:00'),
(2, 74, 2, 'In the contemporary era, the proliferation of digital technology has transformed traditional pedagogical paradigms. While some educators argue that artificial intelligence and online platforms might ultimately supplant face-to-face classroom instruction, I firmly contend that conventional teachers remain irreplaceable. First and foremost, human instructors provide emotional intelligence, pastoral care, and interpersonal guidance that algorithms cannot replicate. Furthermore, physical classrooms foster collaborative socialization and essential soft skills. Therefore, blended learning represents the optimal pedagogical future rather than outright replacement. [SEED]', 268, 6.5, 6.5, 6.5, 6.5, 6.5, 'Task 2: Luận điểm sâu sắc, phát triển ý chặt chẽ và có ví dụ thuyết phục. Vốn từ học thuật phong phú và dùng collocation chính xác. [SEED]', '2026-08-27 20:54:30', '2026-08-27 11:00:00'),
(3, 75, 1, 'The bar chart compares the percentage of male and female students participating in four different extracurricular activities in 2023. In general, sports was the most popular activity among males, whereas cultural clubs attracted a substantially higher proportion of females. Specifically, nearly 65% of boys engaged in athletic competitions compared to just 35% of girls. Conversely, drama and musical ensembles accounted for 55% female participation. [SEED]', 175, 7.4, 7.4, 7.4, 7.4, 7.4, 'Task 1: Overview rõ ràng, chọn lọc số liệu tiêu biểu tốt. Cần bổ sung thêm một số cấu trúc câu phức để nâng điểm Grammatical Range. [SEED]', '2026-08-29 06:36:25', '2026-08-28 09:00:00'),
(4, 75, 2, 'Whether governments should invest primarily in public healthcare or advanced scientific research remains a subject of intense debate. While scientific innovation undeniably drives long-term economic growth, I believe that safeguarding public health is the foundational prerequisite for any prosperous society. A healthy workforce ensures productivity and alleviates strain on social welfare systems. Consequently, state budgets should prioritize accessible healthcare infrastructure while maintaining targeted allocations for vital technological research. [SEED]', 268, 6.6, 6.6, 6.6, 6.6, 6.6, 'Task 2: Luận điểm sâu sắc, phát triển ý chặt chẽ và có ví dụ thuyết phục. Vốn từ học thuật phong phú và dùng collocation chính xác. [SEED]', '2026-08-29 06:36:25', '2026-08-28 09:00:00'),
(5, 76, 1, 'The provided line graph illustrates changes in energy consumption across three sectors over a twenty-year period from 2000 to 2020. Overall, it is evident that industrial energy usage experienced a significant upward trend, while domestic consumption remained relatively stable throughout the surveyed timeframe. In 2000, industrial consumption started at approximately 150 gigawatt-hours and rose steadily to reach a peak of 280 gigawatt-hours by 2020. In contrast, transportation energy demand witnessed minor fluctuations between 90 and 110 gigawatt-hours. [SEED]', 175, 6.8, 6.8, 6.8, 6.8, 6.8, 'Task 1: Overview rõ ràng, chọn lọc số liệu tiêu biểu tốt. Cần bổ sung thêm một số cấu trúc câu phức để nâng điểm Grammatical Range. [SEED]', '2026-08-30 00:19:27', '2026-08-29 07:00:00'),
(6, 76, 2, 'In the contemporary era, the proliferation of digital technology has transformed traditional pedagogical paradigms. While some educators argue that artificial intelligence and online platforms might ultimately supplant face-to-face classroom instruction, I firmly contend that conventional teachers remain irreplaceable. First and foremost, human instructors provide emotional intelligence, pastoral care, and interpersonal guidance that algorithms cannot replicate. Furthermore, physical classrooms foster collaborative socialization and essential soft skills. Therefore, blended learning represents the optimal pedagogical future rather than outright replacement. [SEED]', 268, 6.7, 6.7, 6.7, 6.7, 6.7, 'Task 2: Luận điểm sâu sắc, phát triển ý chặt chẽ và có ví dụ thuyết phục. Vốn từ học thuật phong phú và dùng collocation chính xác. [SEED]', '2026-08-30 00:19:27', '2026-08-29 07:00:00'),
(7, 77, 1, 'The bar chart compares the percentage of male and female students participating in four different extracurricular activities in 2023. In general, sports was the most popular activity among males, whereas cultural clubs attracted a substantially higher proportion of females. Specifically, nearly 65% of boys engaged in athletic competitions compared to just 35% of girls. Conversely, drama and musical ensembles accounted for 55% female participation. [SEED]', 175, 6.1, 6.1, 6.1, 6.1, 6.1, 'Task 1: Overview rõ ràng, chọn lọc số liệu tiêu biểu tốt. Cần bổ sung thêm một số cấu trúc câu phức để nâng điểm Grammatical Range. [SEED]', '2026-08-31 00:51:13', '2026-08-30 05:00:00'),
(8, 77, 2, 'Whether governments should invest primarily in public healthcare or advanced scientific research remains a subject of intense debate. While scientific innovation undeniably drives long-term economic growth, I believe that safeguarding public health is the foundational prerequisite for any prosperous society. A healthy workforce ensures productivity and alleviates strain on social welfare systems. Consequently, state budgets should prioritize accessible healthcare infrastructure while maintaining targeted allocations for vital technological research. [SEED]', 268, 6.5, 6.5, 6.5, 6.5, 6.5, 'Task 2: Luận điểm sâu sắc, phát triển ý chặt chẽ và có ví dụ thuyết phục. Vốn từ học thuật phong phú và dùng collocation chính xác. [SEED]', '2026-08-31 00:51:13', '2026-08-30 05:00:00'),
(9, 78, 1, 'The provided line graph illustrates changes in energy consumption across three sectors over a twenty-year period from 2000 to 2020. Overall, it is evident that industrial energy usage experienced a significant upward trend, while domestic consumption remained relatively stable throughout the surveyed timeframe. In 2000, industrial consumption started at approximately 150 gigawatt-hours and rose steadily to reach a peak of 280 gigawatt-hours by 2020. In contrast, transportation energy demand witnessed minor fluctuations between 90 and 110 gigawatt-hours. [SEED]', 175, 7.0, 7.0, 7.0, 7.0, 7.0, 'Task 1: Overview rõ ràng, chọn lọc số liệu tiêu biểu tốt. Cần bổ sung thêm một số cấu trúc câu phức để nâng điểm Grammatical Range. [SEED]', '2026-09-01 01:42:23', '2026-08-31 03:00:00'),
(10, 78, 2, 'In the contemporary era, the proliferation of digital technology has transformed traditional pedagogical paradigms. While some educators argue that artificial intelligence and online platforms might ultimately supplant face-to-face classroom instruction, I firmly contend that conventional teachers remain irreplaceable. First and foremost, human instructors provide emotional intelligence, pastoral care, and interpersonal guidance that algorithms cannot replicate. Furthermore, physical classrooms foster collaborative socialization and essential soft skills. Therefore, blended learning represents the optimal pedagogical future rather than outright replacement. [SEED]', 268, 7.3, 7.3, 7.3, 7.3, 7.3, 'Task 2: Luận điểm sâu sắc, phát triển ý chặt chẽ và có ví dụ thuyết phục. Vốn từ học thuật phong phú và dùng collocation chính xác. [SEED]', '2026-09-01 01:42:23', '2026-08-31 03:00:00'),
(11, 106, 1, 'The maps illustrate the transformation of the town of Willington across three separate years: 1780, 1860, and 2000.\r\n\r\nOverall, Willington underwent significant urbanization and modernization over the 220-year period. The town transitioned from a sparsely populated rural settlement into a developed urban area, marked by a substantial rise in housing, expanded transport links, and the introduction of educational, recreational, and commercial amenities, all at the expense of agricultural land and woodland. Throughout this timeframe, the river was the only geographical feature that remained unaltered.\r\n\r\nIn 1780, the settlement was predominantly rural, containing just 100 homes in the northeast alongside a large expanse of woods to the southeast. The river flowed from north to south along the western side of the town, with four farm plots situated on its eastern bank.\r\n\r\nBy 1860, residential capacity had doubled to 200 homes. To accommodate this growth, a new road was constructed, extending eastwards from a newly built bridge across the river. This development, along with town expansion, resulted in the clearance of half of the farms and a reduction in the forested area.\r\n\r\nBy 2000, dramatic changes were evident. The number of residences reached 500, and the remaining farms and woods were completely eradicated. In their place, a road network connected two schools, three sports fields, and a series of shops built along the road near the river. Additionally, a wetland area dedicated to birds was established in the south, providing a protected habitat amidst the urban expansion.', 236, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-03 17:06:20'),
(12, 188, 1, 'hello', 1, 4.5, 4.5, 5.5, 6.5, 5.3, 'phaanf 1 looix', '2026-09-11 17:51:03', '2026-09-11 17:48:21');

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
-- Indexes for table `change_requests`
--
ALTER TABLE `change_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_entity` (`entity_type`,`target_id`),
  ADD KEY `idx_requested_by` (`requested_by`);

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
-- Indexes for table `document_practice_attempts`
--
ALTER TABLE `document_practice_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_doc` (`document_id`),
  ADD KEY `idx_user` (`user_id`);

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
  ADD PRIMARY KEY (`id`),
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
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_read` (`user_id`,`is_read`);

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=467;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1406;

--
-- AUTO_INCREMENT for table `change_requests`
--
ALTER TABLE `change_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1408;

--
-- AUTO_INCREMENT for table `class_sessions`
--
ALTER TABLE `class_sessions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=400;

--
-- AUTO_INCREMENT for table `contracts`
--
ALTER TABLE `contracts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1411;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

--
-- AUTO_INCREMENT for table `document_practice_attempts`
--
ALTER TABLE `document_practice_attempts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=523;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=495;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=177;

--
-- AUTO_INCREMENT for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=211;

--
-- AUTO_INCREMENT for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=189;

--
-- AUTO_INCREMENT for table `quiz_attempt_answers`
--
ALTER TABLE `quiz_attempt_answers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=681;

--
-- AUTO_INCREMENT for table `quiz_classes`
--
ALTER TABLE `quiz_classes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `quiz_parts`
--
ALTER TABLE `quiz_parts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `quiz_sections`
--
ALTER TABLE `quiz_sections`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `support_requests`
--
ALTER TABLE `support_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=167;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=639;

--
-- AUTO_INCREMENT for table `user_notifications`
--
ALTER TABLE `user_notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `writing_submissions`
--
ALTER TABLE `writing_submissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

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
