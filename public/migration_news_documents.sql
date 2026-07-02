-- migration_news_documents.sql
-- Thêm bảng tin tức và tài liệu học tập (merge từ nhánh khác)
-- Chạy 1 lần trên phpMyAdmin. Dùng IF NOT EXISTS → an toàn chạy lại.

-- ─────────────────────────────────────────────
-- 1. Bảng TIN TỨC
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `news` (
    `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `title`      VARCHAR(255)    NOT NULL,
    `slug`       VARCHAR(255)    NOT NULL,
    `summary`    TEXT            DEFAULT NULL,
    `content`    LONGTEXT        DEFAULT NULL,
    `thumbnail`  VARCHAR(255)    DEFAULT NULL,
    `category`   VARCHAR(100)    DEFAULT 'Tin tức',
    `status`     ENUM('published','draft') DEFAULT 'published',
    `created_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME        DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_news_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- 2. Bảng TÀI LIỆU HỌC TẬP
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `documents` (
    `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `title`      VARCHAR(255)    NOT NULL,
    `slug`       VARCHAR(255)    NOT NULL,
    `summary`    TEXT            DEFAULT NULL COMMENT 'Mô tả ngắn hiển thị ở trang danh sách',
    `content`    LONGTEXT        DEFAULT NULL COMMENT 'Nội dung chi tiết bài viết',
    `thumbnail`  VARCHAR(255)    DEFAULT NULL COMMENT 'Ảnh đại diện',
    `category`   ENUM('tai-lieu','video','game','listening-video') NOT NULL DEFAULT 'tai-lieu',
    `file_path`  VARCHAR(255)    DEFAULT NULL,
    `status`     ENUM('published','draft') DEFAULT 'published',
    `created_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME        DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_document_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
