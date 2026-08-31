<?php
// Thiết lập môi trường
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');

require_once BASE_PATH . '/config/app.php';
require_once BASE_PATH . '/core/Database.php';

try {
    $db = Database::getInstance();
    
    echo "=== BẮT ĐẦU MIGRATION DỮ LIỆU BÀI HỌC ===\n";

    // Bước 1: Liên kết các bài học cũ có class_session_id đang NULL dựa trên ngày học (lesson_date)
    echo "1. Đang liên kết các bài học cũ với ca học dựa trên ngày dạy...\n";
    $affected = $db->execute(
        "UPDATE lessons l
         JOIN class_sessions cs ON l.class_id = cs.class_id AND l.lesson_date = cs.session_date
         SET l.class_session_id = cs.id
         WHERE l.class_session_id IS NULL AND l.lesson_date IS NOT NULL"
    );
    echo "   -> Đã liên kết thành công $affected bài học cũ với các ca học tương ứng.\n\n";

    // Bước 2: Tự động tạo các bản ghi lessons cho những class_sessions chưa có bài học liên kết
    echo "2. Đang tạo bài học cho các ca học chưa có bài học...\n";
    
    // Lấy danh sách tất cả các lớp học
    $classes = $db->query("SELECT id, course_id, name FROM classes");
    
    $lessonsCreated = 0;
    
    foreach ($classes as $class) {
        $classId = (int)$class['id'];
        $courseId = (int)$class['course_id'];
        
        // Lấy tất cả ca học của lớp này, sắp xếp theo thời gian tăng dần
        $sessions = $db->query(
            "SELECT id, session_date FROM class_sessions WHERE class_id = ? ORDER BY session_date ASC, start_time ASC",
            [$classId]
        );
        
        foreach ($sessions as $index => $session) {
            $sessionId = (int)$session['id'];
            $sessionDate = $session['session_date'];
            $orderNum = $index + 1;
            
            // Kiểm tra xem ca học này đã có bài học nào liên kết chưa
            $exists = $db->queryOne(
                "SELECT id FROM lessons WHERE class_id = ? AND (class_session_id = ? OR lesson_date = ?)",
                [$classId, $sessionId, $sessionDate]
            );
            
            if (!$exists) {
                // Tạo mới bài học tương ứng cho ca học này
                $db->execute(
                    "INSERT INTO lessons (course_id, class_id, title, order_num, lesson_date, class_session_id, status, is_public, created_at)
                     VALUES (?, ?, ?, ?, ?, ?, 'upcoming', 1, NOW())",
                    [
                        $courseId,
                        $classId,
                        "Lesson " . $orderNum,
                        $orderNum,
                        $sessionDate,
                        $sessionId
                    ]
                );
                $lessonsCreated++;
            }
        }
    }
    
    echo "   -> Đã tạo thành công $lessonsCreated bài học mới cho các ca học trống.\n\n";
    echo "=== HOÀN THÀNH MIGRATION THÀNH CÔNG ===\n";
    
} catch (Exception $e) {
    echo "LỖI MIGRATION: " . $e->getMessage() . "\n";
}
