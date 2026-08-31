<?php
// Thiết lập môi trường
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');

require_once BASE_PATH . '/config/app.php';
require_once BASE_PATH . '/core/Database.php';
require_once BASE_PATH . '/core/Model.php';
require_once BASE_PATH . '/app/models/ClassModel.php';

try {
    $db = Database::getInstance();
    $classModel = new ClassModel();
    
    echo "=== BẮT ĐẦU TEST TỰ ĐỘNG TẠO SỐ BUỔI HỌC ===\n";
    
    $db->beginTransaction();
    
    // 1. Tạo một khóa học giả định để kiểm tra duration
    $courseId = 999;
    $db->execute("DELETE FROM courses WHERE id = ?", [$courseId]);
    $db->execute(
        "INSERT INTO courses (id, name, duration, start_date, status) VALUES (?, 'Test Course', 5, '2026-09-01', 'active')",
        [$courseId]
    );
    
    // 2. Tạo một lớp học giả định
    $classId = 999;
    $db->execute("DELETE FROM classes WHERE id = ?", [$classId]);
    $db->execute(
        "INSERT INTO classes (id, name, course_id, schedule, max_students, status) 
         VALUES (?, 'Test Class', ?, 'Thứ 2, 4, 6 | 18:00-21:00', 30, 'active')",
        [$classId, $courseId]
    );
    
    echo "Đang sinh ca học và bài học cho lớp ID: $classId...\n";
    $classModel->generateSessions($classId);
    
    // 3. Đếm số lượng ca học và bài học được sinh ra
    $sessionCount = (int)$db->queryOne("SELECT COUNT(*) as total FROM class_sessions WHERE class_id = ?", [$classId])['total'];
    $lessonCount = (int)$db->queryOne("SELECT COUNT(*) as total FROM lessons WHERE class_id = ?", [$classId])['total'];
    
    echo "Kết quả:\n";
    echo "   -> Số ca học (class_sessions): $sessionCount (Kỳ vọng: 5)\n";
    echo "   -> Số bài học (lessons): $lessonCount (Kỳ vọng: 5)\n";
    
    // In danh sách bài học đã tạo
    $lessons = $db->query("SELECT title, order_num, lesson_date, class_session_id FROM lessons WHERE class_id = ? ORDER BY order_num ASC", [$classId]);
    foreach ($lessons as $l) {
        echo "      * " . $l['title'] . " - Ngày: " . $l['lesson_date'] . " - Ca ID: " . $l['class_session_id'] . "\n";
    }
    
    if ($sessionCount === 5 && $lessonCount === 5) {
        echo "=> KIỂM THỬ THÀNH CÔNG!\n";
    } else {
        echo "=> KIỂM THỬ THẤT BẠI!\n";
    }
    
    $db->rollback();
    echo "Đã rollback giao dịch test.\n";
    
} catch (Exception $e) {
    echo "LỖI KIỂM THỬ: " . $e->getMessage() . "\n";
    if (isset($db)) {
        $db->rollback();
    }
}
