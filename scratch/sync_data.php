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
    
    echo "=== BẮT ĐẦU ĐỐI CHIẾU & ĐỒNG BỘ DỮ LIỆU ===\n";
    
    $db->beginTransaction();
    
    // 1. Đồng bộ course_id cho toàn bộ lessons theo classes
    echo "1. Đồng bộ course_id của bài học theo khóa học hiện tại của lớp...\n";
    $affected1 = $db->execute(
        "UPDATE lessons l
         JOIN classes c ON l.class_id = c.id
         SET l.course_id = c.course_id
         WHERE l.course_id <> c.course_id"
    );
    echo "   -> Đã cập nhật $affected1 bài học bị lệch course_id.\n\n";

    // 2. Đồng bộ lesson_date cho lessons theo class_sessions
    echo "2. Đồng bộ ngày học (lesson_date) theo ca học liên kết (class_sessions)...\n";
    $affected2 = $db->execute(
        "UPDATE lessons l
         JOIN class_sessions cs ON l.class_session_id = cs.id
         SET l.lesson_date = cs.session_date
         WHERE l.lesson_date <> cs.session_date"
    );
    echo "   -> Đã cập nhật $affected2 bài học bị lệch ngày học.\n\n";

    // 3. Quét các ca học chưa có bài học liên kết
    echo "3. Kiểm tra các ca học chưa có bài học liên kết...\n";
    $classes = $db->query("SELECT id, course_id FROM classes");
    $lessonsCreated = 0;
    
    foreach ($classes as $class) {
        $classId = (int)$class['id'];
        $courseId = (int)$class['course_id'];
        
        $sessions = $db->query(
            "SELECT id, session_date FROM class_sessions WHERE class_id = ? ORDER BY session_date ASC, start_time ASC",
            [$classId]
        );
        
        foreach ($sessions as $index => $session) {
            $sessionId = (int)$session['id'];
            $sessionDate = $session['session_date'];
            $orderNum = $index + 1;
            
            // Tìm bài học tương ứng
            $exists = $db->queryOne(
                "SELECT id FROM lessons WHERE class_id = ? AND class_session_id = ?",
                [$classId, $sessionId]
            );
            
            if (!$exists) {
                $db->execute(
                    "INSERT INTO lessons (course_id, class_id, title, order_num, lesson_date, class_session_id, status, is_public, created_at)
                     VALUES (?, ?, ?, ?, ?, ?, 'upcoming', 1, NOW())",
                    [$courseId, $classId, "Lesson " . $orderNum, $orderNum, $sessionDate, $sessionId]
                );
                $lessonsCreated++;
            }
        }
    }
    echo "   -> Đã tạo mới $lessonsCreated bài học cho các ca học trống.\n\n";

    // 4. Đồng bộ hóa số thứ tự (order_num) của bài học theo trình tự thời gian của ca học
    echo "4. Cập nhật số thứ tự (order_num) và tiêu đề mặc định của bài học theo trình tự ca học...\n";
    $affectedOrder = 0;
    
    foreach ($classes as $class) {
        $classId = (int)$class['id'];
        
        // Lấy tất cả bài học có liên kết ca học của lớp này, sắp xếp theo trình tự ca học
        $lessons = $db->query(
            "SELECT l.id, l.title, l.order_num, cs.session_date 
             FROM lessons l
             JOIN class_sessions cs ON l.class_session_id = cs.id
             WHERE l.class_id = ?
             ORDER BY cs.session_date ASC, cs.start_time ASC",
            [$classId]
        );
        
        foreach ($lessons as $index => $lesson) {
            $expectedOrder = $index + 1;
            $lessonId = (int)$lesson['id'];
            $currentTitle = $lesson['title'];
            $currentOrder = (int)$lesson['order_num'];
            
            $needsUpdate = false;
            $newTitle = $currentTitle;
            
            // Nếu thứ tự bị lệch
            if ($currentOrder !== $expectedOrder) {
                $needsUpdate = true;
            }
            
            // Nếu tiêu đề là mặc định (Lesson X) nhưng số thứ tự thay đổi
            if (preg_match('/^Lesson \d+$/i', $currentTitle)) {
                $expectedTitle = "Lesson " . $expectedOrder;
                if ($currentTitle !== $expectedTitle) {
                    $newTitle = $expectedTitle;
                    $needsUpdate = true;
                }
            }
            
            if ($needsUpdate) {
                $db->execute(
                    "UPDATE lessons SET order_num = ?, title = ? WHERE id = ?",
                    [$expectedOrder, $newTitle, $lessonId]
                );
                $affectedOrder++;
            }
        }
    }
    echo "   -> Đã sắp xếp và đồng bộ lại thứ tự cho $affectedOrder bài học.\n\n";

    $db->commit();
    echo "=== HOÀN THÀNH ĐỒNG BỘ DỮ LIỆU THÀNH CÔNG ===\n";
    
} catch (Exception $e) {
    if (isset($db)) {
        $db->rollback();
    }
    echo "LỖI ĐỒNG BỘ: " . $e->getMessage() . "\n";
}
