<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../core/Database.php';

$db  = Database::getInstance();
$pdo = $db->getConnection();

$statements = [

// 1. Bảng class_sessions
"CREATE TABLE IF NOT EXISTS `class_sessions` (
    `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `class_id`     INT UNSIGNED NOT NULL,
    `session_date` DATE         NOT NULL,
    `start_time`   TIME         NOT NULL,
    `end_time`     TIME         NOT NULL,
    `topic`        VARCHAR(255) DEFAULT NULL,
    `room`         VARCHAR(50)  DEFAULT NULL,
    `status`       ENUM('upcoming','completed','cancelled') NOT NULL DEFAULT 'upcoming',
    `note`         TEXT         DEFAULT NULL,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

// 2. Bảng quizzes
"CREATE TABLE IF NOT EXISTS `quizzes` (
    `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `class_id`         INT UNSIGNED  NOT NULL,
    `title`            VARCHAR(255)  NOT NULL,
    `description`      TEXT          DEFAULT NULL,
    `duration_minutes` SMALLINT      NOT NULL DEFAULT 30,
    `max_attempts`     TINYINT       NOT NULL DEFAULT 1,
    `pass_score`       DECIMAL(4,1)  NOT NULL DEFAULT 5.0,
    `is_active`        TINYINT(1)    NOT NULL DEFAULT 1,
    `due_date`         DATETIME      DEFAULT NULL,
    `created_at`       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

// 3. Bảng quiz_questions
"CREATE TABLE IF NOT EXISTS `quiz_questions` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `quiz_id`       INT UNSIGNED NOT NULL,
    `question_text` TEXT         NOT NULL,
    `order_num`     SMALLINT     NOT NULL DEFAULT 1,
    FOREIGN KEY (`quiz_id`) REFERENCES `quizzes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

// 4. Bảng quiz_options
"CREATE TABLE IF NOT EXISTS `quiz_options` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `question_id` INT UNSIGNED NOT NULL,
    `option_text` VARCHAR(500) NOT NULL,
    `is_correct`  TINYINT(1)   NOT NULL DEFAULT 0,
    `order_num`   TINYINT      NOT NULL DEFAULT 1,
    FOREIGN KEY (`question_id`) REFERENCES `quiz_questions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

// 5. Bảng quiz_attempts
"CREATE TABLE IF NOT EXISTS `quiz_attempts` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `quiz_id`         INT UNSIGNED  NOT NULL,
    `student_id`      INT UNSIGNED  NOT NULL,
    `started_at`      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `submitted_at`    DATETIME      DEFAULT NULL,
    `score`           DECIMAL(4,1)  DEFAULT NULL,
    `correct_count`   TINYINT       DEFAULT 0,
    `total_questions` TINYINT       DEFAULT 0,
    FOREIGN KEY (`quiz_id`)    REFERENCES `quizzes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`student_id`) REFERENCES `users`(`id`)   ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

// 6. Bảng quiz_attempt_answers
"CREATE TABLE IF NOT EXISTS `quiz_attempt_answers` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `attempt_id`        INT UNSIGNED NOT NULL,
    `question_id`       INT UNSIGNED NOT NULL,
    `selected_option_id` INT UNSIGNED DEFAULT NULL,
    FOREIGN KEY (`attempt_id`)        REFERENCES `quiz_attempts`(`id`)  ON DELETE CASCADE,
    FOREIGN KEY (`question_id`)       REFERENCES `quiz_questions`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`selected_option_id`) REFERENCES `quiz_options`(`id`)  ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

// 7. Bảng quiz_sections
"CREATE TABLE IF NOT EXISTS `quiz_sections` (
    `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `quiz_id`        INT UNSIGNED NOT NULL,
    `order_num`      SMALLINT     NOT NULL DEFAULT 1,
    `title`          VARCHAR(255) DEFAULT NULL,
    `instruction`    TEXT         DEFAULT NULL,
    `content_type`   ENUM('none','audio','text') NOT NULL DEFAULT 'none',
    `content_text`   LONGTEXT     DEFAULT NULL,
    `audio_url`      VARCHAR(500) DEFAULT NULL,
    `audio_max_plays` TINYINT     NOT NULL DEFAULT 0,
    FOREIGN KEY (`quiz_id`) REFERENCES `quizzes`(`id`) ON DELETE CASCADE,
    INDEX idx_quiz (`quiz_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

// 8. Bảng quiz_classes (giao quiz cho nhiều lớp)
"CREATE TABLE IF NOT EXISTS `quiz_classes` (
    `quiz_id`  INT UNSIGNED NOT NULL,
    `class_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`quiz_id`, `class_id`),
    FOREIGN KEY (`quiz_id`)  REFERENCES `quizzes`(`id`)  ON DELETE CASCADE,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`)  ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

// 9. Thêm cột quiz_type, max_plays, show_result vào quizzes (nếu chưa có)
"ALTER TABLE `quizzes`
    ADD COLUMN IF NOT EXISTS `quiz_type`  ENUM('standard','listening','reading','mixed') NOT NULL DEFAULT 'standard' AFTER `description`,
    ADD COLUMN IF NOT EXISTS `max_plays`  TINYINT NOT NULL DEFAULT 0 AFTER `quiz_type`,
    ADD COLUMN IF NOT EXISTS `show_result` TINYINT(1) NOT NULL DEFAULT 1 AFTER `max_plays`",

// 10. Thêm cột section_id vào quiz_questions (nếu chưa có)
"ALTER TABLE `quiz_questions`
    ADD COLUMN IF NOT EXISTS `section_id` INT UNSIGNED DEFAULT NULL AFTER `quiz_id`",

// 11. Dữ liệu mẫu
"INSERT IGNORE INTO `classes` (`id`, `name`, `course_id`, `teacher_id`, `room`, `schedule`, `max_students`, `status`) VALUES
(1, 'A1-01 (Chiều T2-T4-T6)', 1, 2, 'Phòng 101', 'Thứ 2, 4, 6 | 15:00 - 17:00', 25, 'active')",

"INSERT IGNORE INTO `enrollments` (`student_id`, `course_id`, `class_id`, `status`) VALUES
(4, 1, 1, 'active')",

"INSERT IGNORE INTO `class_sessions` (`class_id`, `session_date`, `start_time`, `end_time`, `topic`, `room`, `status`) VALUES
(1, DATE_ADD(CURDATE(), INTERVAL -7 DAY),  '15:00', '17:00', 'Unit 1: Giới thiệu bản thân', 'Phòng 101', 'completed'),
(1, DATE_ADD(CURDATE(), INTERVAL  0 DAY),  '15:00', '17:00', 'Unit 4: Sở thích & Thời gian rảnh', 'Phòng 101', 'upcoming'),
(1, DATE_ADD(CURDATE(), INTERVAL  2 DAY),  '15:00', '17:00', 'Unit 5: Du lịch',              'Phòng 101', 'upcoming')",

"INSERT IGNORE INTO `quizzes` (`id`, `class_id`, `title`, `description`, `duration_minutes`, `max_attempts`, `pass_score`, `is_active`, `due_date`) VALUES
(1, 1, 'Kiểm tra Ngữ pháp Unit 1-3', 'Bài kiểm tra kiến thức từ vựng và ngữ pháp Unit 1 đến 3. Thời gian: 30 phút.', 30, 2, 6.0, 1, DATE_ADD(NOW(), INTERVAL 30 DAY))",

];

$success = 0;
$errors  = [];

foreach ($statements as $i => $sql) {
    try {
        $pdo->exec($sql);
        $success++;
    } catch (PDOException $e) {
        $errors[] = "Lệnh " . ($i + 1) . ": " . $e->getMessage();
    }
}

echo "<h3>Seed completed!</h3>";
echo "<p>Thành công: <strong>{$success}/" . count($statements) . "</strong> lệnh.</p>";

if (!empty($errors)) {
    echo "<h4 style='color:red;'>Lỗi:</h4><ul>";
    foreach ($errors as $err) {
        echo "<li>{$err}</li>";
    }
    echo "</ul>";
}

echo "<br><a href='" . BASE_URL . "teacher/quizzes'>→ Vào trang Trắc nghiệm (GV)</a>";
echo "<br><a href='" . BASE_URL . "student/quizzes'>→ Vào trang Trắc nghiệm (HS)</a>";
