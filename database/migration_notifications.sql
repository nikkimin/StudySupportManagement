-- ============================================================
-- Migration: Tạo bảng notifications
-- Ngày: 2026-06-15
-- Mô tả: Hệ thống thông báo cho học sinh và giáo viên
-- ============================================================

CREATE TABLE IF NOT EXISTS `notifications` (
  `id`         INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`    INT(10) UNSIGNED NOT NULL COMMENT 'Người nhận thông báo',
  `type`       ENUM(
                 'new_lesson',
                 'new_quiz',
                 'new_assignment',
                 'assignment_submitted',
                 'quiz_submitted',
                 'quiz_graded'
               ) NOT NULL,
  `title`      VARCHAR(255) NOT NULL,
  `message`    TEXT DEFAULT NULL,
  `link`       VARCHAR(500) DEFAULT NULL COMMENT 'URL redirect khi click vào thông báo',
  `is_read`    TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_read`    (`user_id`, `is_read`),
  KEY `idx_user_created` (`user_id`, `created_at`),
  CONSTRAINT `notifications_user_fk`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
