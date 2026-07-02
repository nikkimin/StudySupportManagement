-- migration_writing.sql
-- Tính năng: Bài kiểm tra viết (Writing Test – IELTS style)
-- Chạy file này 1 lần trên phpMyAdmin hoặc MySQL client

-- 1. Thêm cột vào quiz_questions
ALTER TABLE `quiz_questions`
    ADD COLUMN IF NOT EXISTS `question_type` ENUM('mcq','writing') NOT NULL DEFAULT 'mcq' AFTER `question_text`,
    ADD COLUMN IF NOT EXISTS `image_url`     VARCHAR(500) DEFAULT NULL AFTER `question_type`,
    ADD COLUMN IF NOT EXISTS `min_words`     SMALLINT NOT NULL DEFAULT 0 AFTER `image_url`;

-- 2. Tạo bảng writing_submissions
CREATE TABLE IF NOT EXISTS `writing_submissions` (
    `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `attempt_id`   INT UNSIGNED NOT NULL,
    `question_id`  INT UNSIGNED NOT NULL,
    `answer_text`  LONGTEXT NOT NULL,
    `word_count`   SMALLINT NOT NULL DEFAULT 0,
    `score`        DECIMAL(4,2) DEFAULT NULL,
    `feedback`     TEXT DEFAULT NULL,
    `graded_at`    DATETIME DEFAULT NULL,
    `submitted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_attempt_question` (`attempt_id`, `question_id`),
    FOREIGN KEY (`attempt_id`)  REFERENCES `quiz_attempts`(`id`)  ON DELETE CASCADE,
    FOREIGN KEY (`question_id`) REFERENCES `quiz_questions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
