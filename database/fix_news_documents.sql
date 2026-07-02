-- ============================================================
-- Fix: Thêm UNIQUE KEY cho slug trong bảng news
-- Fix: Đảm bảo bảng documents đầy đủ cột slug và dữ liệu mẫu
-- Chạy file này trong phpMyAdmin hoặc MySQL CLI
-- ============================================================

-- 1. Đảm bảo bảng news tồn tại với cấu trúc đúng
CREATE TABLE IF NOT EXISTS `news` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. Đảm bảo UNIQUE KEY tồn tại cho slug trong news (nếu bảng đã có nhưng thiếu key)
ALTER TABLE `news` 
    ADD UNIQUE KEY IF NOT EXISTS `slug` (`slug`);

-- 3. Đảm bảo bảng documents tồn tại với cấu trúc đúng (bao gồm cột slug)
CREATE TABLE IF NOT EXISTS `documents` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `category` enum('tai-lieu','video','game','listening-video') NOT NULL DEFAULT 'tai-lieu',
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('published','draft') DEFAULT 'published',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Thêm cột slug vào documents nếu chưa có
ALTER TABLE `documents`
    ADD COLUMN IF NOT EXISTS `slug` varchar(255) NOT NULL DEFAULT '' AFTER `title`;

ALTER TABLE `documents`
    ADD UNIQUE KEY IF NOT EXISTS `slug` (`slug`);

-- 5. Cập nhật slug cho các documents đã có nhưng chưa có slug
UPDATE `documents` SET `slug` = CONCAT('document-', `id`) 
WHERE `slug` = '' OR `slug` IS NULL;

-- 6. Thêm dữ liệu mẫu cho documents (chỉ nếu bảng trống)
INSERT INTO `documents` (`title`, `slug`, `summary`, `content`, `thumbnail`, `category`, `file_path`, `status`, `created_at`)
SELECT * FROM (SELECT 
    'Hướng dẫn học Tiếng Anh cơ bản' as title,
    'huong-dan-hoc-tieng-anh-co-ban' as slug,
    'Tài liệu tổng hợp các phương pháp học tiếng Anh hiệu quả cho người mới bắt đầu.' as summary,
    '<h2>Giới thiệu</h2><p>Tài liệu này cung cấp hướng dẫn toàn diện về cách học tiếng Anh từ đầu.</p><h3>Các kỹ năng cần học</h3><ul><li>Nghe - Listening</li><li>Nói - Speaking</li><li>Đọc - Reading</li><li>Viết - Writing</li></ul>' as content,
    '' as thumbnail,
    'tai-lieu' as category,
    '' as file_path,
    'published' as status,
    NOW() as created_at
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `documents` LIMIT 1);

INSERT INTO `documents` (`title`, `slug`, `summary`, `content`, `thumbnail`, `category`, `file_path`, `status`, `created_at`)
SELECT * FROM (SELECT 
    'Video bài học phát âm IELTS' as title,
    'video-bai-hoc-phat-am-ielts' as slug,
    'Video hướng dẫn phát âm chuẩn cho kỳ thi IELTS Speaking.' as summary,
    '<h2>Nội dung video</h2><p>Video này bao gồm các bài tập phát âm chuẩn British English.</p>' as content,
    '' as thumbnail,
    'video' as category,
    'https://www.youtube.com/watch?v=dQw4w9WgXcQ' as file_path,
    'published' as status,
    NOW() as created_at
) AS tmp
WHERE (SELECT COUNT(*) FROM `documents`) < 2;
