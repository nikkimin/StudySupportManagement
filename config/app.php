<?php
// ==========================================
// CẤU HÌNH ỨNG DỤNG
// ==========================================

// Tên ứng dụng
define('APP_NAME', 'Ielts Login');
define('APP_VERSION', '1.0.0');

// URL gốc (thay đổi theo môi trường)
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseDir = preg_replace('/\/public$/i', '', $script);
define('BASE_URL', $protocol . '://' . $host . ($baseDir === '/' ? '' : $baseDir));

// Môi trường: 'development' | 'production'
define('APP_ENV', 'development');

// Hiển thị lỗi (chỉ bật khi development)
if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// Múi giờ
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Ngôn ngữ mặc định
define('DEFAULT_LANG', 'vi');

// ==========================================
// CẤU HÌNH DATABASE
// ==========================================
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'englishcenter_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ==========================================
// CẤU HÌNH UPLOAD FILE
// ==========================================
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_DOC_TYPES', ['application/pdf', 'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-excel',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
define('ALLOWED_VIDEO_TYPES', ['video/mp4', 'video/webm', 'video/ogg']);

// ==========================================
// CẤU HÌNH SESSION & BẢO MẬT
// ==========================================
define('SESSION_LIFETIME', 3600); // 1 giờ (giây)
define('CSRF_TOKEN_NAME', '_csrf_token');

// Các vai trò người dùng
define('ROLE_ADMIN',   'admin');
define('ROLE_TEACHER', 'teacher');
define('ROLE_STUDENT', 'student');
define('ROLE_MANAGER', 'manager');
