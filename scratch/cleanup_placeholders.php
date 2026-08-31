<?php
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/app.php';
require_once BASE_PATH . '/core/Database.php';

try {
    $db = Database::getInstance();
    $affected = $db->execute("DELETE FROM lessons WHERE status = 'upcoming'");
    echo "=== DỌN DẸP BẢN GHI BÀI HỌC CHỜ ===\n";
    echo "-> Đã xóa thành công $affected bài học có trạng thái 'upcoming' (placeholder) ra khỏi CSDL.\n";
    echo "-> Kể từ bây giờ, bài học chỉ được tạo tự động khi giáo viên cập nhật nội dung hoặc lưu điểm danh cho buổi học đó.\n";
} catch (Exception $e) {
    echo "LỖI DỌN DẸP: " . $e->getMessage() . "\n";
}
