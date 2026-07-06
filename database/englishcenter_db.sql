-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: englishcenter_db
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `assignments`
--

DROP TABLE IF EXISTS `assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assignments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `class_id` int(10) unsigned NOT NULL,
  `teacher_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `due_date` datetime DEFAULT NULL,
  `max_score` decimal(5,2) NOT NULL DEFAULT 10.00,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `class_id` (`class_id`),
  KEY `teacher_id` (`teacher_id`),
  CONSTRAINT `assignments_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `assignments_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assignments`
--

LOCK TABLES `assignments` WRITE;
/*!40000 ALTER TABLE `assignments` DISABLE KEYS */;
/*!40000 ALTER TABLE `assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance`
--

DROP TABLE IF EXISTS `attendance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attendance` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `class_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `date` date NOT NULL,
  `status` enum('present','absent','late','excused') NOT NULL DEFAULT 'present',
  `note` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_attendance` (`class_id`,`student_id`,`date`),
  KEY `student_id` (`student_id`),
  CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance`
--

LOCK TABLES `attendance` WRITE;
/*!40000 ALTER TABLE `attendance` DISABLE KEYS */;
/*!40000 ALTER TABLE `attendance` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendances`
--

DROP TABLE IF EXISTS `attendances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attendances` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `class_id` int(10) unsigned NOT NULL,
  `lesson_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `status` enum('present','absent','late') NOT NULL DEFAULT 'present' COMMENT 'present=Có mặt, absent=Vắng, late=Muộn',
  `note` varchar(255) DEFAULT NULL,
  `recorded_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_attendance` (`lesson_id`,`student_id`),
  KEY `idx_class_lesson` (`class_id`,`lesson_id`),
  KEY `idx_student` (`student_id`),
  CONSTRAINT `attendances_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendances_ibfk_2` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendances_ibfk_3` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendances`
--

LOCK TABLES `attendances` WRITE;
/*!40000 ALTER TABLE `attendances` DISABLE KEYS */;
/*!40000 ALTER TABLE `attendances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `billboards`
--

DROP TABLE IF EXISTS `billboards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `billboards` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `image_path` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `position` enum('left','right') NOT NULL DEFAULT 'left',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `billboards`
--

LOCK TABLES `billboards` WRITE;
/*!40000 ALTER TABLE `billboards` DISABLE KEYS */;
/*!40000 ALTER TABLE `billboards` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `class_sessions`
--

DROP TABLE IF EXISTS `class_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `class_sessions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `class_id` int(10) unsigned NOT NULL,
  `session_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `topic` varchar(255) DEFAULT NULL,
  `room` varchar(50) DEFAULT NULL,
  `status` enum('upcoming','completed','cancelled') NOT NULL DEFAULT 'upcoming',
  `note` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `class_id` (`class_id`),
  CONSTRAINT `class_sessions_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `class_sessions`
--

LOCK TABLES `class_sessions` WRITE;
/*!40000 ALTER TABLE `class_sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `class_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `classes`
--

DROP TABLE IF EXISTS `classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `classes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `course_id` int(10) unsigned NOT NULL,
  `teacher_id` int(10) unsigned DEFAULT NULL,
  `room` varchar(50) DEFAULT NULL,
  `schedule` varchar(200) DEFAULT NULL COMMENT 'Ví dụ: Thứ 2, 4, 6 | 18:00-20:00',
  `max_students` smallint(6) DEFAULT 30,
  `status` enum('active','inactive','completed') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `teacher_id` (`teacher_id`),
  KEY `idx_course_id` (`course_id`),
  CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `classes_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `classes`
--

LOCK TABLES `classes` WRITE;
/*!40000 ALTER TABLE `classes` DISABLE KEYS */;
INSERT INTO `classes` VALUES (1,'A1',2,3,'Phòng 269','Thứ 3,5,7 18:00 - 19:30',100,'active','2026-05-15 15:06:20');
/*!40000 ALTER TABLE `classes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `courses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `teacher_id` int(10) unsigned DEFAULT NULL,
  `level` enum('beginner','intermediate','advanced') DEFAULT 'beginner',
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `duration` int(11) DEFAULT NULL COMMENT 'Số buổi học',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','inactive','draft') NOT NULL DEFAULT 'draft',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_teacher_id` (`teacher_id`),
  CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES (1,'Tiếng Anh Giao tiếp A1','Khóa học dành cho người mới bắt đầu',NULL,2,'beginner',2500000.00,30,'2026-04-10','2026-07-10','active','2026-05-14 21:18:48',NULL),(2,'Luyện thi IELTS 6.5+','Ôn luyện toàn diện 4 kỹ năng IELTS',NULL,3,'advanced',5000000.00,60,'2026-04-15','2026-10-15','active','2026-05-14 21:18:48',NULL),(3,'Business English','Tiếng Anh thương mại cho dân văn phòng',NULL,2,'intermediate',3500000.00,40,'2026-05-01','2026-08-31','draft','2026-05-14 21:18:48',NULL);
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documents`
--

DROP TABLE IF EXISTS `documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `documents` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL COMMENT 'Mô tả ngắn hiển thị ở trang danh sách',
  `content` longtext DEFAULT NULL COMMENT 'Nội dung chi tiết bài viết',
  `thumbnail` varchar(255) DEFAULT NULL COMMENT 'Ảnh đại diện',
  `category` enum('tai-lieu','video','game','listening-video') NOT NULL DEFAULT 'tai-lieu',
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('published','draft') DEFAULT 'published',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documents`
--

LOCK TABLES `documents` WRITE;
/*!40000 ALTER TABLE `documents` DISABLE KEYS */;
INSERT INTO `documents` VALUES (1,'Space exploration','space-exploration','Listening video about space',NULL,'uploads/images/space.jpg','listening-video','https://www.youtube.com/embed/space-video-id','published','2026-03-29 18:32:00',NULL),(4,'Thử nghiệm 1','thu-nghiem-1','Video youtube','<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/uQVFa1TESPM\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>','uploads/documents/images/doc_thumb_6a0b1f0f7a4c3.png','video','','published','2026-05-18 21:15:43',NULL),(5,'Thử nghiệm 2','thu-nghiem-2','131313131313131313131313','<p>&nbsp;</p>\r\n\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/uQVFa1TESPM\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<p>&nbsp;</p>\r\n\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<p>&nbsp;</p>\r\n\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">&nbsp;</div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n</div>\r\n\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><img alt=\"image\" src=\"http://localhost/EnglishDoAn/public/uploads/documents/editor/doc_editor_6a0b24d6b5fa9.png\" style=\"max-width:100%; height:auto; display:block; margin:10px 0;\" /></div>\r\n\r\n<p>&nbsp;</p>','uploads/documents/images/doc_thumb_6a0b24da8c685.png','video','','published','2026-05-18 21:40:26','2026-05-18 21:59:50'),(6,'Thử nghiệm 3','thu-nghiem-3','1313131313131313','<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/uQVFa1TESPM\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>','uploads/documents/images/doc_thumb_6a0b29ec7e735.png','video','','published','2026-05-18 22:02:04','2026-05-18 22:09:15'),(7,'Thử nghiệm 4','thu-nghiem-4','141144414141414141414114','<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/oF80vOvbSUQ\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>','uploads/documents/images/doc_thumb_6a0b2f2c10e62.png','video','https://www.youtube.com/embed/oF80vOvbSUQ','published','2026-05-18 22:24:28','2026-05-18 22:30:11'),(8,'Thử nghiệm 5','thu-nghiem-5','555555555555555555555555555555555555555','<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/NEr7BAF5D5Y\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>','uploads/documents/images/doc_thumb_6a0b31cfa8ea0.png','video','https://www.youtube.com/embed/NEr7BAF5D5Y','published','2026-05-18 22:35:43',NULL),(9,'Thử nghiệm 6','thu-nghiem-6','6666666666666666666666666666666666666666','<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/NEr7BAF5D5Y\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>','uploads/documents/images/doc_thumb_6a0b32dfd0db0.png','video','https://www.youtube.com/embed/NEr7BAF5D5Y','published','2026-05-18 22:40:15',NULL),(10,'Thử nghiệm 7','thu-nghiem-7','777777777777777777777777777777777777777777777','<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/bDpLII2EMgU\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>','uploads/documents/images/doc_thumb_6a0c195d7edda.png','video','','published','2026-05-19 15:03:41','2026-05-19 15:06:41'),(12,'DMMMMMMMMMMMMMMMMMMMMMMMMMMMMM','dmmmmmmmmmmmmmmmmmmmmmmmmmmmmm','àudojrbwahguifdhkjaguidft','<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/2zj1EulSIYI\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>','uploads/documents/images/doc_thumb_6a11af1e47ddd.png','video','https://www.youtube.com/embed/2zj1EulSIYI','published','2026-05-23 20:43:58','2026-05-23 20:44:04'),(13,'DHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHH','dhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhh','kfjiodhaedbuifdxgwaf','<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/VfW9z_-fV0Q\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p><img alt=\"image\" src=\"http://localhost/EnglishDoAn/public/uploads/documents/editor/doc_editor_6a11b41a5db7c.png\" style=\"max-width:100%; height:auto; display:block; margin:10px 0;\" /></p>','uploads/documents/images/doc_thumb_6a11b4217e3e3.png','video','https://www.youtube.com/embed/VfW9z_-fV0Q','published','2026-05-23 21:05:21','2026-05-23 21:06:08');
/*!40000 ALTER TABLE `documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enrollments`
--

DROP TABLE IF EXISTS `enrollments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `enrollments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `course_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned DEFAULT NULL,
  `enrolled_at` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','pending','cancelled') NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_student_class` (`student_id`,`class_id`),
  KEY `course_id` (`course_id`),
  KEY `class_id` (`class_id`),
  CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enrollments_ibfk_3` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enrollments`
--

LOCK TABLES `enrollments` WRITE;
/*!40000 ALTER TABLE `enrollments` DISABLE KEYS */;
/*!40000 ALTER TABLE `enrollments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `grades`
--

DROP TABLE IF EXISTS `grades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `grades` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `midterm_score` decimal(5,2) DEFAULT NULL COMMENT 'Điểm giữa kỳ',
  `final_score` decimal(5,2) DEFAULT NULL COMMENT 'Điểm cuối kỳ',
  `avg_score` decimal(5,2) DEFAULT NULL COMMENT 'Điểm trung bình',
  `grade_letter` varchar(5) DEFAULT NULL COMMENT 'A, B, C...',
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_grade` (`student_id`,`class_id`),
  KEY `class_id` (`class_id`),
  CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `grades_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grades`
--

LOCK TABLES `grades` WRITE;
/*!40000 ALTER TABLE `grades` DISABLE KEYS */;
/*!40000 ALTER TABLE `grades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lessons`
--

DROP TABLE IF EXISTS `lessons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lessons` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned DEFAULT NULL COMMENT 'Lớp học cụ thể (NULL = thuộc khóa học chung)',
  `title` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `video_url` varchar(500) DEFAULT NULL,
  `order_num` smallint(6) NOT NULL DEFAULT 1,
  `lesson_date` date DEFAULT NULL COMMENT 'Ngày dạy buổi học này',
  `status` enum('upcoming','taught','cancelled') NOT NULL DEFAULT 'upcoming' COMMENT 'Trạng thái buổi học',
  `is_public` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_course_order` (`course_id`,`order_num`),
  KEY `idx_class_id` (`class_id`),
  CONSTRAINT `fk_lessons_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `lessons_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lessons`
--

LOCK TABLES `lessons` WRITE;
/*!40000 ALTER TABLE `lessons` DISABLE KEYS */;
/*!40000 ALTER TABLE `lessons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `materials`
--

DROP TABLE IF EXISTS `materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `materials` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `lesson_id` int(10) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` int(10) unsigned DEFAULT NULL COMMENT 'bytes',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `lesson_id` (`lesson_id`),
  CONSTRAINT `materials_ibfk_1` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `materials`
--

LOCK TABLES `materials` WRITE;
/*!40000 ALTER TABLE `materials` DISABLE KEYS */;
/*!40000 ALTER TABLE `materials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `news` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT 'Tin tức',
  `status` enum('published','draft') DEFAULT 'published',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news`
--

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;
INSERT INTO `news` VALUES (7,'Uma musume','uma-musume','Top 1 server','<p>T rất đỉnh</p><p><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a08897b810fe.png\"></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a08895b2572f.png\"></p>','storage/uploads/news/img_6a006f73b6d7a4.88065401.png','Tin tức','published','2026-05-10 18:43:47','2026-05-17 16:01:36'),(8,'Umapyoi','umapyoi','12300000000000000000000000000','<p>123mmvvizscuizdhauiddafdgdxgfg</p>','storage/uploads/news/img_6a00af2241ff76.86087562.png','Sự kiện','published','2026-05-10 23:15:30','2026-05-17 16:01:29'),(9,'Bản thử nghiệm 2','ban-thu-nghiem-2','12345678910','<p><strong><em><s><u>MMMMMMMMM</u></s></em></strong></p><p class=\"ql-align-right\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a0983c23abd9.png\"></p>','storage/uploads/news/img_6a01ad50172fb4.92483910.png','IELTS','published','2026-05-11 17:20:00','2026-05-17 16:01:06'),(10,'Bản thử nghiệm 3','ban-thu-nghiem-3','Đăng nhiều ảnh cho máu','<h1 class=\"ql-align-center\"><strong><em><s><u>MMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMM</u></s></em></strong></h1><p class=\"ql-align-center\"><br></p><p class=\"ql-align-center\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a09837fd2dce.png\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a09837fd5604.png\"></p>','storage/uploads/news/img_6a01b4c0e4d4f0.68908574.png','Khác','published','2026-05-11 17:51:44','2026-05-17 16:00:02'),(11,'Bản thử nghiệm XSMAX','ban-thu-nghiem-xsmax','111122223333','<h1 class=\"ql-align-center\"><strong><em>MMMMMMMMMMMMMMMMMMMMMMMMMMM</em></strong></h1><p><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a098334ab899.png\"></p><p><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a098334af517.png\"></p>','storage/uploads/news/img_6a01b7666e1195.91128673.png','Khác','published','2026-05-11 18:03:02','2026-05-17 15:58:57'),(12,'VCL','vcl','MMMMVCVC','<h1 class=\"ql-align-center\"><strong><em><u>TTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTT</u></em></strong></h1><p class=\"ql-align-center\"><img src=\"http://localhost/EnglishDoAn/public/storage/uploads/news/img_6a01b9471dcb54.70656122.png\"></p><p>1234</p><p class=\"ql-align-right\">5689</p>','storage/uploads/news/img_6a01b96db45823.05312469.png','Tin tức','published','2026-05-11 18:11:41',NULL),(13,'Bản thử nghiệm ngoài lề','dcmm-chung-may','QƯEERTTTTYYYY','<h1 class=\"ql-align-right\"><strong><em><s><u>fbjkakeswr3bmhguiawebjhiosehkurj</u></s></em></strong></h1>\r\n\r\n<p><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a0982fd81bbd.png\" /></p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a0889a9ee42b.png\" /></p>','storage/uploads/news/img_6a05d2e4821087.36372647.png','Sự kiện','published','2026-05-14 20:49:24','2026-05-17 21:31:08'),(14,'Bản thử nghiệm 5','ban-thu-nghiem-5','ĐỊT MẸ MÀY 10 ký tự cái mả bố mày','<p class=\"ql-align-right\"><strong><em><s><u>1234 </u></s></em></strong></p><p><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a06d0e6b5cdc.jpg\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a06d0e6b7984.jpg\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a06d0e6b9c27.jpg\"></p><h1 class=\"ql-align-right\"><strong><em><s><u>123456789</u></s></em></strong></h1><p><br></p>','uploads/news/news_6a06cf2a2dfb3.jpg','Tin tức','published','2026-05-15 14:45:46','2026-05-15 14:56:13'),(16,'Dảk Bủh Lmao','dak-buh-lamo','12121212121212121212121212','<h1><s><u><em><strong><span style=\"font-size:36px;\"><span style=\"font-family:Times New Roman,Times,serif;\">MKSFNUSDBACGSDBAJHYIODA</span></span></strong></em></u></s></h1>\r\n\r\n<p><img alt=\"image\" src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a09ccbab16ac.png\" style=\"max-width:100%; height:auto; display:block; margin:10px 0;\" /><img alt=\"image\" src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a09ccbab707c.png\" style=\"max-width:100%; height:auto; display:block; margin:10px 0;\" /><img alt=\"image\" src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a09ccbab9993.png\" style=\"max-width: 100%; height: auto; display: block; margin: 10px 0px; float: right;\" /></p>','uploads/news/news_6a09ccd0b729d.png','Tin tức','published','2026-05-17 21:12:32','2026-05-17 21:25:55');
/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL COMMENT 'Người nhận thông báo',
  `type` enum('new_lesson','new_quiz','new_assignment','assignment_submitted','quiz_submitted','quiz_graded') NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `link` varchar(500) DEFAULT NULL COMMENT 'URL redirect khi click vào thông báo',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user_read` (`user_id`,`is_read`),
  KEY `idx_user_created` (`user_id`,`created_at`),
  CONSTRAINT `notifications_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quiz_attempt_answers`
--

DROP TABLE IF EXISTS `quiz_attempt_answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quiz_attempt_answers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `attempt_id` int(10) unsigned NOT NULL,
  `question_id` int(10) unsigned NOT NULL,
  `selected_option_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_attempt_question` (`attempt_id`,`question_id`),
  KEY `question_id` (`question_id`),
  KEY `selected_option_id` (`selected_option_id`),
  CONSTRAINT `quiz_attempt_answers_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `quiz_attempt_answers_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `quiz_attempt_answers_ibfk_3` FOREIGN KEY (`selected_option_id`) REFERENCES `quiz_options` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quiz_attempt_answers`
--

LOCK TABLES `quiz_attempt_answers` WRITE;
/*!40000 ALTER TABLE `quiz_attempt_answers` DISABLE KEYS */;
/*!40000 ALTER TABLE `quiz_attempt_answers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quiz_attempts`
--

DROP TABLE IF EXISTS `quiz_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quiz_attempts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `quiz_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `total_questions` smallint(5) unsigned NOT NULL DEFAULT 0,
  `correct_count` smallint(5) unsigned DEFAULT NULL,
  `score` decimal(4,1) DEFAULT NULL COMMENT 'Thang 10',
  `started_at` datetime NOT NULL DEFAULT current_timestamp(),
  `submitted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_quiz_student` (`quiz_id`,`student_id`),
  KEY `quiz_attempts_ibfk_2` (`student_id`),
  CONSTRAINT `quiz_attempts_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `quiz_attempts_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quiz_attempts`
--

LOCK TABLES `quiz_attempts` WRITE;
/*!40000 ALTER TABLE `quiz_attempts` DISABLE KEYS */;
/*!40000 ALTER TABLE `quiz_attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quiz_classes`
--

DROP TABLE IF EXISTS `quiz_classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quiz_classes` (
  `quiz_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`quiz_id`,`class_id`),
  KEY `fk_quiz_classes_class` (`class_id`),
  CONSTRAINT `fk_quiz_classes_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_quiz_classes_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quiz_classes`
--

LOCK TABLES `quiz_classes` WRITE;
/*!40000 ALTER TABLE `quiz_classes` DISABLE KEYS */;
/*!40000 ALTER TABLE `quiz_classes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quiz_options`
--

DROP TABLE IF EXISTS `quiz_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quiz_options` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `question_id` int(10) unsigned NOT NULL,
  `option_text` text NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `order_num` smallint(5) unsigned NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_question` (`question_id`),
  CONSTRAINT `quiz_options_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quiz_options`
--

LOCK TABLES `quiz_options` WRITE;
/*!40000 ALTER TABLE `quiz_options` DISABLE KEYS */;
/*!40000 ALTER TABLE `quiz_options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quiz_questions`
--

DROP TABLE IF EXISTS `quiz_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quiz_questions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `quiz_id` int(10) unsigned NOT NULL,
  `question_text` text NOT NULL,
  `question_type` enum('mcq','writing') NOT NULL DEFAULT 'mcq',
  `image_url` varchar(500) DEFAULT NULL,
  `min_words` smallint(6) NOT NULL DEFAULT 0,
  `order_num` smallint(5) unsigned NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_quiz` (`quiz_id`),
  CONSTRAINT `quiz_questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quiz_questions`
--

LOCK TABLES `quiz_questions` WRITE;
/*!40000 ALTER TABLE `quiz_questions` DISABLE KEYS */;
/*!40000 ALTER TABLE `quiz_questions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quizzes`
--

DROP TABLE IF EXISTS `quizzes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quizzes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `class_id` int(10) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `pass_score` decimal(4,1) NOT NULL DEFAULT 5.0 COMMENT 'Điểm đạt, thang 10',
  `time_limit` smallint(5) unsigned DEFAULT NULL COMMENT 'Phút làm bài, NULL = không giới hạn',
  `max_attempts` tinyint(3) unsigned NOT NULL DEFAULT 1 COMMENT '0 = không giới hạn',
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `due_date` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_class` (`class_id`),
  CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quizzes`
--

LOCK TABLES `quizzes` WRITE;
/*!40000 ALTER TABLE `quizzes` DISABLE KEYS */;
/*!40000 ALTER TABLE `quizzes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `submissions`
--

DROP TABLE IF EXISTS `submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `submissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `assignment_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `score` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `graded_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_student_assignment` (`student_id`,`assignment_id`),
  KEY `assignment_id` (`assignment_id`),
  CONSTRAINT `submissions_ibfk_1` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `submissions_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `submissions`
--

LOCK TABLES `submissions` WRITE;
/*!40000 ALTER TABLE `submissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `submissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_role` (`role`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Quản trị viên','admin@educentre.vn','$2y$10$UBgJMZxb.00e0ZqXOkjeqO/iWBYDk1voBd/MoJgR58qw/xaH2sb6G',NULL,NULL,'admin','active',NULL,NULL,NULL,'2026-05-14 21:18:48','2026-05-14 21:56:34'),(2,'Nguyễn Thị Lan','lan.nguyen@educentre.vn','$2y$10$UBgJMZxb.00e0ZqXOkjeqO/iWBYDk1voBd/MoJgR58qw/xaH2sb6G','0901234567',NULL,'teacher','active',NULL,NULL,NULL,'2026-05-14 21:18:48','2026-05-14 21:56:34'),(3,'Trần Văn Minh','minh.tran@educentre.vn','$2y$10$UBgJMZxb.00e0ZqXOkjeqO/iWBYDk1voBd/MoJgR58qw/xaH2sb6G','0907654321',NULL,'teacher','active',NULL,NULL,NULL,'2026-05-14 21:18:48','2026-05-14 21:56:34'),(4,'Trần Thị Bích','bich.tran@student.com','$2y$10$UBgJMZxb.00e0ZqXOkjeqO/iWBYDk1voBd/MoJgR58qw/xaH2sb6G','0912345678',NULL,'student','active',NULL,NULL,NULL,'2026-05-14 21:18:48','2026-05-14 21:56:34'),(5,'Trần Minh Quân','1@2.com','$2y$10$JfkzKAYqYsHiLqoOeDoVFO98Zh5S7nqic2ibUJiYJ5ObHGydiwdA6','0934325259',NULL,'admin','active','2026-05-27 14:11:25',NULL,NULL,'2026-05-14 21:44:17','2026-05-27 14:11:25');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `writing_submissions`
--

DROP TABLE IF EXISTS `writing_submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `writing_submissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `attempt_id` int(10) unsigned NOT NULL,
  `question_id` int(10) unsigned NOT NULL,
  `answer_text` longtext NOT NULL,
  `word_count` smallint(6) NOT NULL DEFAULT 0,
  `score` decimal(4,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `graded_at` datetime DEFAULT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_writing_attempt_question` (`attempt_id`,`question_id`),
  KEY `question_id` (`question_id`),
  CONSTRAINT `writing_submissions_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `writing_submissions_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `writing_submissions`
--

LOCK TABLES `writing_submissions` WRITE;
/*!40000 ALTER TABLE `writing_submissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `writing_submissions` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-06 15:55:51
