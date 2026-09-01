<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../core/Database.php';

$db = Database::getInstance();

// Check columns
$cols = array_column($db->query("SHOW COLUMNS FROM `audit_logs`"), 'Field');

if (!in_array('target_type', $cols)) {
    if (in_array('entity_type', $cols)) {
        $db->execute("ALTER TABLE `audit_logs` CHANGE COLUMN `entity_type` `target_type` VARCHAR(100) NULL");
    } else {
        $db->execute("ALTER TABLE `audit_logs` ADD COLUMN `target_type` VARCHAR(100) NULL");
    }
    echo "target_type updated\n";
}

if (!in_array('target_id', $cols)) {
    if (in_array('entity_id', $cols)) {
        $db->execute("ALTER TABLE `audit_logs` CHANGE COLUMN `entity_id` `target_id` VARCHAR(100) NULL");
    } else {
        $db->execute("ALTER TABLE `audit_logs` ADD COLUMN `target_id` VARCHAR(100) NULL");
    }
    echo "target_id updated\n";
}

if (!in_array('old_data', $cols)) {
    if (in_array('old_values', $cols)) {
        $db->execute("ALTER TABLE `audit_logs` CHANGE COLUMN `old_values` `old_data` LONGTEXT NULL");
    } else {
        $db->execute("ALTER TABLE `audit_logs` ADD COLUMN `old_data` LONGTEXT NULL");
    }
    echo "old_data updated\n";
}

if (!in_array('new_data', $cols)) {
    if (in_array('new_values', $cols)) {
        $db->execute("ALTER TABLE `audit_logs` CHANGE COLUMN `new_values` `new_data` LONGTEXT NULL");
    } else {
        $db->execute("ALTER TABLE `audit_logs` ADD COLUMN `new_data` LONGTEXT NULL");
    }
    echo "new_data updated\n";
}

if (!in_array('device', $cols)) {
    $db->execute("ALTER TABLE `audit_logs` ADD COLUMN `device` VARCHAR(100) NULL AFTER `user_agent`");
    echo "device added\n";
}

echo "SCHEMA STANDARDIZED SUCCESSFULLY\n";
