<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../core/AuditLogger.php';
require_once __DIR__ . '/../app/models/AuditLogModel.php';

$id = AuditLogger::log(
    'TEST_INIT',
    'System',
    'Khởi tạo thử nghiệm hệ thống Audit Log',
    'System',
    '1',
    ['status' => 'inactive'],
    ['status' => 'active'],
    1,
    'Administrator',
    'admin'
);

echo "LOG ID: " . $id . "\n";
$m = new AuditLogModel();
$stats = $m->getStats();
print_r($stats);
$logs = $m->paginate([], 1, 5);
print_r($logs);
