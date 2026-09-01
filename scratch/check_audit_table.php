<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../core/Database.php';

$db = Database::getInstance();
$cols = $db->query("SHOW COLUMNS FROM `audit_logs`");
print_r($cols);
