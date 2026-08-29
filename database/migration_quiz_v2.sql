-- ============================================================
-- MIGRATION: Quiz System v2
-- Thiết kế lại hệ thống Quiz với:
--   - 2 loại bài: exercise (Bài tập) / test (Bài kiểm tra)
--   - 3 kỹ năng: listening / reading / writing
--   - Cấu trúc: Part > Section > Questions (đáp án PDF)
--   - Mã truy cập 5 số cho bài kiểm tra
--   - Rubric IELTS Writing 4 tiêu chí
-- ============================================================

-- Bảng chính: Thông tin bài quiz
CREATE TABLE IF NOT EXISTS `quizzes_v2` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title`             VARCHAR(255) NOT NULL,
    `description`       TEXT DEFAULT NULL,

    -- Loại bài
    `category`          ENUM('exercise', 'test') NOT NULL DEFAULT 'exercise',

    -- Kỹ năng
    `skill_type`        ENUM('listening', 'reading', 'writing') NOT NULL,

    -- File đề bài
    `pdf_url`           VARCHAR(500) NOT NULL,
    `audio_url`         VARCHAR(500) DEFAULT NULL,

    -- Cấu hình chung
    `max_attempts`      TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `show_result`       TINYINT(1) NOT NULL DEFAULT 1,
    `pass_score`        DECIMAL(4,1) NOT NULL DEFAULT 5.0,
    `due_date`          DATETIME DEFAULT NULL,

    -- Cấu hình bài kiểm tra (test)
    `access_code`       CHAR(5) DEFAULT NULL,
    `duration_minutes`  INT NOT NULL DEFAULT 0,

    -- Listening: giới hạn lượt nghe
    `audio_max_plays`   TINYINT UNSIGNED NOT NULL DEFAULT 0,

    -- Writing: số tasks (1 hoặc 2)
    `writing_task_count` TINYINT UNSIGNED DEFAULT NULL,

    `is_active`         TINYINT(1) NOT NULL DEFAULT 0,
    `created_by`        INT UNSIGNED DEFAULT NULL,
    `created_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,

    INDEX `idx_category` (`category`),
    INDEX `idx_skill_type` (`skill_type`),
    INDEX `idx_is_active` (`is_active`),
    INDEX `idx_access_code` (`access_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Giao quiz cho nhiều lớp
CREATE TABLE IF NOT EXISTS `quiz_classes_v2` (
    `quiz_id`   INT UNSIGNED NOT NULL,
    `class_id`  INT UNSIGNED NOT NULL,
    PRIMARY KEY (`quiz_id`, `class_id`),
    FOREIGN KEY (`quiz_id`) REFERENCES `quizzes_v2`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Part (phần lớn: Part 1, Part 2...) — chỉ cho Listening/Reading
CREATE TABLE IF NOT EXISTS `quiz_parts_v2` (
    `id`        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `quiz_id`   INT UNSIGNED NOT NULL,
    `order_num` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    `title`     VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (`quiz_id`) REFERENCES `quizzes_v2`(`id`) ON DELETE CASCADE,
    INDEX `idx_quiz_order` (`quiz_id`, `order_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Section (nhóm câu trong Part, mỗi section 1 dạng câu hỏi)
CREATE TABLE IF NOT EXISTS `quiz_sections_v2` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `part_id`         INT UNSIGNED NOT NULL,
    `quiz_id`         INT UNSIGNED NOT NULL,
    `order_num`       SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    `title`           VARCHAR(255) DEFAULT NULL,

    -- Dạng câu hỏi
    `question_type`   ENUM(
        'mcq_single',
        'mcq_multiple',
        'fill_in',
        'true_false_ng',
        'yes_no_ng',
        'matching',
        'short_answer',
        'map_labeling'
    ) NOT NULL,

    `question_count`  SMALLINT UNSIGNED NOT NULL DEFAULT 1,

    -- MCQ: số lượng options (4 = A-D, 6 = A-F...)
    `option_count`    TINYINT UNSIGNED DEFAULT 4,

    FOREIGN KEY (`part_id`) REFERENCES `quiz_parts_v2`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`quiz_id`) REFERENCES `quizzes_v2`(`id`) ON DELETE CASCADE,
    INDEX `idx_part_order` (`part_id`, `order_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Đáp án đúng do giáo viên nhập
CREATE TABLE IF NOT EXISTS `quiz_answers_v2` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `section_id`    INT UNSIGNED NOT NULL,
    `question_num`  SMALLINT UNSIGNED NOT NULL,
    `answer_text`   VARCHAR(500) DEFAULT NULL,
    FOREIGN KEY (`section_id`) REFERENCES `quiz_sections_v2`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uk_section_qnum` (`section_id`, `question_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Lượt làm bài
CREATE TABLE IF NOT EXISTS `quiz_attempts_v2` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `quiz_id`         INT UNSIGNED NOT NULL,
    `student_id`      INT UNSIGNED NOT NULL,
    `total_questions` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `correct_count`   SMALLINT UNSIGNED DEFAULT NULL,
    `score`           DECIMAL(4,1) DEFAULT NULL,
    `started_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `submitted_at`    DATETIME DEFAULT NULL,
    FOREIGN KEY (`quiz_id`) REFERENCES `quizzes_v2`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_quiz_student` (`quiz_id`, `student_id`),
    INDEX `idx_submitted` (`submitted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Câu trả lời của học sinh (Listening/Reading)
CREATE TABLE IF NOT EXISTS `quiz_attempt_answers_v2` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `attempt_id`    INT UNSIGNED NOT NULL,
    `section_id`    INT UNSIGNED NOT NULL,
    `question_num`  SMALLINT UNSIGNED NOT NULL,
    `answer_text`   VARCHAR(500) DEFAULT NULL,
    `is_correct`    TINYINT(1) DEFAULT NULL,
    FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts_v2`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`section_id`) REFERENCES `quiz_sections_v2`(`id`) ON DELETE CASCADE,
    INDEX `idx_attempt_section` (`attempt_id`, `section_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bài viết Writing
CREATE TABLE IF NOT EXISTS `writing_submissions_v2` (
    `id`                        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `attempt_id`                INT UNSIGNED NOT NULL,
    `task_num`                  TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `answer_text`               LONGTEXT NOT NULL,
    `word_count`                SMALLINT UNSIGNED NOT NULL DEFAULT 0,

    -- Rubric IELTS 4 tiêu chí (thang 9, bước 0.5)
    `score_task_achievement`    DECIMAL(3,1) DEFAULT NULL,
    `score_coherence`           DECIMAL(3,1) DEFAULT NULL,
    `score_lexical`             DECIMAL(3,1) DEFAULT NULL,
    `score_grammar`             DECIMAL(3,1) DEFAULT NULL,
    `score`                     DECIMAL(3,1) DEFAULT NULL,

    `feedback`                  TEXT DEFAULT NULL,
    `graded_at`                 DATETIME DEFAULT NULL,
    `submitted_at`              DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts_v2`(`id`) ON DELETE CASCADE,
    INDEX `idx_attempt_task` (`attempt_id`, `task_num`),
    INDEX `idx_graded` (`graded_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tạo thư mục upload
-- (Chạy trên server: mkdir -p public/uploads/quiz/pdf public/uploads/quiz/audio)
-- ============================================================
