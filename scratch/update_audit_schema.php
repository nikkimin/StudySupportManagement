<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../core/Database.php';

$db = Database::getInstance();

// Check if device column exists
$cols = $db->query("SHOW COLUMNS FROM `audit_logs` LIKE 'device'");
if (empty($cols)) {
    $db->execute("ALTER TABLE `audit_logs` ADD COLUMN `device` VARCHAR(100) NULL AFTER `user_agent`");
    echo "Added column device\n";
}

// Ensure description is TEXT
$db->execute("ALTER TABLE `audit_logs` MODIFY COLUMN `description` TEXT NOT NULL");
echo "Modified column description to TEXT\n";
