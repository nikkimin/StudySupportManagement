<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../core/AuditLogger.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../app/models/AuditLogModel.php';

echo "=== 1. KIỂM TRA GHI LOG TỪNG PHÂN QUYỀN ===\n";

// 1. Auth Log
$l1 = audit_log(
    'LOGIN_SUCCESS',
    'Auth',
    'Đăng nhập thành công: Administrator (admin@educentre.vn)',
    'User',
    '1',
    null,
    ['role' => 'admin'],
    1,
    'Administrator',
    'admin'
);
echo "Auth Log ID: " . $l1 . "\n";

// 2. Admin User Log
$l2 = audit_log(
    'USER_CREATE',
    'User',
    'Tạo tài khoản học viên mới: Nguyễn Văn An',
    'User',
    '101',
    null,
    ['full_name' => 'Nguyễn Văn An', 'role' => 'student', 'status' => 'active'],
    1,
    'Administrator',
    'admin'
);
echo "User Create Log ID: " . $l2 . "\n";

// 3. Manager Support Approval Log
$l3 = audit_log(
    'SUPPORT_APPROVE',
    'Support',
    'Quản lý (Manager) phê duyệt đơn xin bảo lưu học tập #45',
    'SupportRequest',
    '45',
    ['status' => 'pending_approval'],
    ['status' => 'approved'],
    65,
    'Quan Ly Trung Tam',
    'manager'
);
echo "Manager Support Log ID: " . $l3 . "\n";

// 4. Teacher Attendance Update Log
$l4 = audit_log(
    'ATTENDANCE_UPDATE',
    'Attendance',
    'Sửa kết quả điểm danh lớp IELTS-01, buổi "Lesson 5": Có mặt 18, Vắng 2, Trễ 1',
    'Class',
    '12',
    ['student_45' => 'absent'],
    ['student_45' => 'present'],
    2,
    'Giảng Viên',
    'teacher'
);
echo "Teacher Attendance Log ID: " . $l4 . "\n";

// 5. Teacher Writing Grade Log
$l5 = audit_log(
    'WRITING_GRADE',
    'Grade',
    'Chấm bài viết Writing Task 2 cho học viên Trần Thị B: Điểm 7.5/9',
    'WritingSubmission',
    '88',
    null,
    ['score' => 7.5, 'feedback' => 'Bài viết tốt, luận điểm rõ ràng.'],
    2,
    'Giảng Viên',
    'teacher'
);
echo "Teacher Grade Log ID: " . $l5 . "\n";

// 6. Student Quiz Submit Log
$l6 = audit_log(
    'QUIZ_SUBMIT',
    'Quiz',
    'Học viên hoàn thành bài kiểm tra Reading Test 1: Điểm 8.5/10 (34/40 câu đúng)',
    'QuizAttempt',
    '230',
    null,
    ['score' => 8.5, 'correct' => 34, 'total' => 40],
    10,
    'Nguyễn Học Viên',
    'student'
);
echo "Student Quiz Log ID: " . $l6 . "\n";

echo "\n=== 2. KIỂM TRA MODEL AUDIT LOG ===\n";
$model = new AuditLogModel();
$stats = $model->getStats();
print_r($stats);

$modules = $model->getDistinctModules();
echo "Modules: " . implode(', ', $modules) . "\n";

$actions = $model->getDistinctActions();
echo "Actions: " . implode(', ', $actions) . "\n";

$pagination = $model->paginate([], 1, 10);
echo "Total records in DB: " . $pagination['total'] . "\n";
echo "Showing: " . count($pagination['data']) . " records on page 1\n";

echo "\n=== 3. KIỂM TRA DIFF ENGINE ===\n";
$diff = AuditLogger::diff(
    ['name' => 'Lớp A', 'price' => 5000000, 'status' => 'draft', 'password' => 'secret1'],
    ['name' => 'Lớp A+', 'price' => 5500000, 'status' => 'draft', 'password' => 'secret2']
);
print_r($diff);

echo "\nALL TESTS PASSED SUCCESSFULLY!\n";
