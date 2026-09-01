<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../core/Database.php';

$db = Database::getInstance();

$sql = "CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NULL COMMENT 'ID người thực hiện',
  `user_name` VARCHAR(100) NULL COMMENT 'Tên người thực hiện',
  `user_role` VARCHAR(50) NULL COMMENT 'Vai trò (admin, manager, teacher, student, guest)',
  `action` VARCHAR(100) NOT NULL COMMENT 'Mã hành động',
  `module` VARCHAR(100) NOT NULL COMMENT 'Phân hệ',
  `description` TEXT NOT NULL COMMENT 'Mô tả chi tiết hành động',
  `target_type` VARCHAR(100) NULL COMMENT 'Loại đối tượng',
  `target_id` VARCHAR(100) NULL COMMENT 'ID của đối tượng bị tác động',
  `old_data` LONGTEXT NULL COMMENT 'JSON dữ liệu trước khi thay đổi',
  `new_data` LONGTEXT NULL COMMENT 'JSON dữ liệu sau khi thay đổi',
  `ip_address` VARCHAR(45) NULL COMMENT 'Địa chỉ IP',
  `user_agent` TEXT NULL COMMENT 'User Agent',
  `device` VARCHAR(100) NULL COMMENT 'Thiết bị',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_user_id` (`user_id`),
  INDEX `idx_action` (`action`),
  INDEX `idx_module` (`module`),
  INDEX `idx_user_role` (`user_role`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

$db->execute($sql);
echo "TABLE audit_logs CREATED SUCCESSFULLY\n";
