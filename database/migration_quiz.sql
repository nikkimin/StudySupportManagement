-- ============================================================
-- MIGRATION: Quiz module
-- File: database/migration_quiz.sql
-- ============================================================
USE `englishcenter_db`;

CREATE TABLE IF NOT EXISTS `quizzes` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `class_id`    INT UNSIGNED NOT NULL,
    `title`       VARCHAR(255) NOT NULL,
    `description` TEXT         DEFAULT NULL,
    `pass_score`  DECIMAL(4,1) NOT NULL DEFAULT 5.0 COMMENT 'Điểm đạt, thang 10',
    `time_limit`  SMALLINT UNSIGNED DEFAULT NULL COMMENT 'Phút làm bài, NULL = không giới hạn',
    `max_attempts`TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '0 = không giới hạn',
    `is_active`   TINYINT(1)   NOT NULL DEFAULT 0,
    `due_date`    DATETIME     DEFAULT NULL,
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME     DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE,
    INDEX `idx_class` (`class_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `quiz_questions` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `quiz_id`       INT UNSIGNED NOT NULL,
    `question_text` TEXT         NOT NULL,
    `order_num`     SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    FOREIGN KEY (`quiz_id`) REFERENCES `quizzes`(`id`) ON DELETE CASCADE,
    INDEX `idx_quiz` (`quiz_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `quiz_options` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `question_id` INT UNSIGNED NOT NULL,
    `option_text` TEXT         NOT NULL,
    `is_correct`  TINYINT(1)   NOT NULL DEFAULT 0,
    `order_num`   SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    FOREIGN KEY (`question_id`) REFERENCES `quiz_questions`(`id`) ON DELETE CASCADE,
    INDEX `idx_question` (`question_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `quiz_attempts` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `quiz_id`         INT UNSIGNED NOT NULL,
    `student_id`      INT UNSIGNED NOT NULL,
    `total_questions` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `correct_count`   SMALLINT UNSIGNED DEFAULT NULL,
    `score`           DECIMAL(4,1)      DEFAULT NULL COMMENT 'Thang 10',
    `started_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `submitted_at`    DATETIME DEFAULT NULL,
    FOREIGN KEY (`quiz_id`)    REFERENCES `quizzes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`student_id`) REFERENCES `users`(`id`)   ON DELETE CASCADE,
    INDEX `idx_quiz_student` (`quiz_id`, `student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `quiz_attempt_answers` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `attempt_id`        INT UNSIGNED NOT NULL,
    `question_id`       INT UNSIGNED NOT NULL,
    `selected_option_id`INT UNSIGNED DEFAULT NULL,
    FOREIGN KEY (`attempt_id`)         REFERENCES `quiz_attempts`(`id`)   ON DELETE CASCADE,
    FOREIGN KEY (`question_id`)        REFERENCES `quiz_questions`(`id`)  ON DELETE CASCADE,
    FOREIGN KEY (`selected_option_id`) REFERENCES `quiz_options`(`id`)    ON DELETE SET NULL,
    UNIQUE KEY `uq_attempt_question` (`attempt_id`, `question_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
