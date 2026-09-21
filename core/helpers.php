<?php
function active(string $path, string $class = 'active'): string
{
    $current = trim($_GET['url'] ?? '', '/');
    return ($current === trim($path, '/')) ? $class : '';
}

function activeGroup(string $prefix, string $class = 'active'): string
{
    $current = trim($_GET['url'] ?? '', '/');
    return str_starts_with($current, trim($prefix, '/')) ? $class : '';
}

function old(string $key, string $default = ''): string
{
    $value = $_SESSION['_old_input'][$key] ?? $default;
    unset($_SESSION['_old_input'][$key]);
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
        return $path;
    }
    $cleanPath = ltrim($path, '/');
    return BASE_URL . '/' . $cleanPath;
}

function asset(string $path): string
{
    $encodedPath = str_replace(' ', '%20', $path);
    if (str_starts_with($encodedPath, 'http://') || str_starts_with($encodedPath, 'https://') || str_starts_with($encodedPath, '//')) {
        return $encodedPath;
    }
    return BASE_URL . '/' . ltrim($encodedPath, '/');
}

function get_image(?string $path, string $default = 'default_images/default.jpg'): string
{
    if (empty($path)) {
        return asset($default);
    }
    $cleanPath = ltrim(urldecode((string)$path), '/');
    if (str_starts_with($cleanPath, 'http')) {
        if (str_contains($cleanPath, 'ui-avatars.com')) {
            return asset($default);
        }
        return $path;
    }
    $base = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__);
    $realPath = $base . '/public/' . $cleanPath;
    if (file_exists($realPath) && !is_dir($realPath)) {
        return asset($cleanPath);
    }
    return asset($default);
}

function has_valid_pdf(?string $path): bool
{
    if (empty($path)) {
        return false;
    }
    $cleanPath = ltrim(trim($path), '/');
    if (str_starts_with($cleanPath, 'http://') || str_starts_with($cleanPath, 'https://')) {
        return str_ends_with(strtolower((string)parse_url($cleanPath, PHP_URL_PATH)), '.pdf');
    }
    $base = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__);
    $realPath = $base . '/public/' . $cleanPath;
    return file_exists($realPath) && !is_dir($realPath) && strtolower(pathinfo($realPath, PATHINFO_EXTENSION)) === 'pdf';
}

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}


function formatDate(?string $date, string $format = 'd/m/Y'): string
{
    if (empty($date)) return '';
    return date($format, strtotime($date));
}


function formatDateTime(?string $datetime): string
{
    if (empty($datetime)) return '';
    return date('H:i - d/m/Y', strtotime($datetime));
}

function timeAgo(?string $datetime): string
{
    if (empty($datetime)) return '';
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;

    if ($diff < 60) {
        return 'Vừa xong';
    }
    if ($diff < 3600) {
        return floor($diff / 60) . ' phút trước';
    }
    if ($diff < 86400) {
        return floor($diff / 3600) . ' giờ trước';
    }
    if ($diff < 2592000) {
        return floor($diff / 86400) . ' ngày trước';
    }
    return date('d/m/Y', $timestamp);
}

function csrf_field(): string
{
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        Session::generateCsrf();
    }
    $token = $_SESSION[CSRF_TOKEN_NAME] ?? '';
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . htmlspecialchars((string)$token, ENT_QUOTES, 'UTF-8') . '">';
}

function formatCurrency(int|float $amount): string
{
    return number_format($amount, 0, ',', '.') . ' đ';
}

function truncate(string $text, int $length = 100, string $suffix = '...'): string
{
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . $suffix;
}


function slugify(string $text): string
{
    $text = mb_strtolower($text, 'UTF-8');
    $map  = [
        'à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ' => 'a',
        'è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ'               => 'e',
        'ì|í|ị|ỉ|ĩ'                             => 'i',
        'ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ' => 'o',
        'ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ'               => 'u',
        'ỳ|ý|ỵ|ỷ|ỹ'                             => 'y',
        'đ'                                      => 'd',
    ];
    foreach ($map as $pattern => $replace) {
        $text = preg_replace("/{$pattern}/u", $replace, $text);
    }
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', trim($text));
    return $text;
}

function default_avatar(?string $role = null): string
{
    return match (strtolower((string)$role)) {
        'admin'   => 'default_images/avatar-admin.jpg',
        'teacher' => 'default_images/avatar-teacher.jpg',
        'student' => 'default_images/avatar-student.jpg',
        'manager' => 'default_images/avatar-manager.jpg',
        default   => 'default_images/default.jpg',
    };
}

function avatar(?string $path, ?string $role = null): string
{
    $default = default_avatar($role);
    return get_image($path, $default);
}

/** Render avatar theo role */
function renderAvatar(?string $avatar, string $fullName, int $size = 36, string $fontSize = '0.75rem', string $extraClass = '', ?string $role = null): string
{
    $default = default_avatar($role);
    $src = get_image($avatar, $default);
    $defaultSrc = asset($default);
    return sprintf(
        '<img src="%s" alt="%s" class="rounded-circle object-fit-cover flex-shrink-0 %s" style="width:%dpx;height:%dpx;border:1px solid var(--outline-variant);" onerror="this.onerror=null;this.src=\'%s\';" />',
        e($src),
        e($fullName),
        e($extraClass),
        $size,
        $size,
        e($defaultSrc)
    );
}

function default_course_image(): string
{
    return asset('default_images/course-default.jpg');
}

function default_document_image(): string
{
    return asset('default_images/document-default.jpg');
}

function default_news_image(): string
{
    return asset('default_images/news-default.jpg');
}

function resolve_media_image(?string $path, string $default, array $subDirs = []): string
{
    if (empty($path) || strtolower(trim((string)$path)) === 'null') {
        return asset($default);
    }
    $cleanPath = ltrim(urldecode(trim((string)$path)), '/\\');
    if (preg_match('~^(https?://|data:)~i', $cleanPath)) {
        if (str_contains($cleanPath, 'ui-avatars.com')) {
            return asset($default);
        }
        return $cleanPath;
    }
    $base = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__);

    // 1. Kiểm tra trực tiếp tại public/$cleanPath
    $realPath = $base . '/public/' . $cleanPath;
    if (file_exists($realPath) && !is_dir($realPath)) {
        return asset($cleanPath);
    }

    // 2. Kiểm tra các thư mục con tiềm năng
    foreach ($subDirs as $dir) {
        $candidate = trim($dir, '/\\') . '/' . $cleanPath;
        $candidatePath = $base . '/public/' . $candidate;
        if (file_exists($candidatePath) && !is_dir($candidatePath)) {
            return asset($candidate);
        }
    }

    return asset($default);
}

function course_image(?string $path): string
{
    return resolve_media_image($path, 'default_images/course-default.jpg', [
        'uploads/courses',
        'library_images/courses'
    ]);
}

function document_image(?string $path): string
{
    return resolve_media_image($path, 'default_images/document-default.jpg', [
        'uploads/documents',
        'uploads/documents/images',
        'library_images/documents',
        'library_images/work_sheet_image'
    ]);
}

function news_image(?string $path): string
{
    return resolve_media_image($path, 'default_images/news-default.jpg', [
        'uploads/news',
        'library_images/news'
    ]);
}

function default_class_image(): string
{
    return asset('default_images/class-default.jpg');
}

function class_image(?string $path): string
{
    return resolve_media_image($path, 'default_images/class-default.jpg', [
        'uploads/classes',
        'library_images/class'
    ]);
}

function default_quiz_image(?string $skill = null): string
{
    return match (strtolower((string)$skill)) {
        'listening' => asset('library_images/work_sheet_image/L/L1.png'),
        'reading'   => asset('library_images/work_sheet_image/R/R1.png'),
        'writing'   => asset('library_images/work_sheet_image/W/W1.png'),
        'speaking'  => asset('library_images/work_sheet_image/All/test placement.jpg'),
        default     => asset('library_images/work_sheet_image/All/FINAL TEST - WRITING.jpg'),
    };
}

function quiz_image(?string $path = null, ?string $skill = null): string
{
    if (!empty($path)) {
        $cleanPath = ltrim(urldecode((string)$path), '/');
        $base = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__);
        if (file_exists($base . '/public/' . $cleanPath)) {
            return asset($cleanPath);
        }
    }
    return default_quiz_image($skill);
}




function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function currentRole(): ?string
{
    return $_SESSION['user_role'] ?? null;
}

function hasRole(string ...$roles): bool
{
    return in_array(currentRole(), $roles);
}

function flashMessage(): string
{
    $map = [
        'success' => ['alert-success', 'check_circle'],
        'error'   => ['alert-danger',  'error'],
        'warning' => ['alert-warning', 'warning'],
        'info'    => ['alert-info',    'info'],
    ];

    $html = '';
    foreach ($map as $type => [$class, $icon]) {
        if (!isset($_SESSION['_flash'][$type])) continue;
        $msg = $_SESSION['_flash'][$type];
        unset($_SESSION['_flash'][$type]);
        $html .= "<div class=\"alert {$class} alert-dismissible d-flex gap-2 align-items-start fade show shadow-sm mb-3\" role=\"alert\" style=\"border-radius:14px;border:none;\">"
               . "<span class=\"material-symbols-outlined mt-1\" style=\"font-size:1.1rem;flex-shrink:0;\">{$icon}</span>"
               . "<div class=\"flex-grow-1\" style=\"font-size:0.9rem;font-weight:500;\">{$msg}</div>"
               . "<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Đóng\"></button>"
               . "</div>";
    }
    return $html;
}


function embedUrl(?string $url): ?string
{
    if (!$url) return null;

    if (preg_match(
        '/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/',
        $url, $m
    )) {
        return 'https://www.youtube.com/embed/' . $m[1]
             . '?rel=0&modestbranding=1&showinfo=0';
    }

    if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $m)) {
        return 'https://drive.google.com/file/d/' . $m[1] . '/preview';
    }

    return null;
}

function csrfField(): string
{
    return csrf_field();
}

function logError(string $message, string $level = 'ERROR'): void
{
    $date    = date('Y-m-d H:i:s');
    $logDir  = STORAGE_PATH . '/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    $logFile = $logDir . '/' . date('Y-m-d') . '.log';
    $line    = "[{$date}] [{$level}] {$message}" . PHP_EOL;
    @file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
}

/**
 * Ghi nhật ký kiểm toán hệ thống
 */
function audit_log(
    string $action,
    string $module,
    string $description,
    ?string $targetType = null,
    ?string $targetId = null,
    ?array $oldData = null,
    ?array $newData = null,
    ?int $userId = null,
    ?string $userName = null,
    ?string $userRole = null
): int|bool {
    return AuditLogger::log(
        $action,
        $module,
        $description,
        $targetType,
        $targetId,
        $oldData,
        $newData,
        $userId,
        $userName,
        $userRole
    );
}

/**
 * Chuyển chuỗi họ và tên thành Title Case (chữ hoa đầu từ) chuẩn tiếng Việt
 */
function to_title_case(?string $str): string {
    if (empty($str)) return '';
    return mb_convert_case(trim($str), MB_CASE_TITLE, 'UTF-8');
}

/**
 * Làm sạch tên hiển thị: Loại bỏ phần mở ngoặc vai trò (Học Viên), (Quản Trị Viên), etc.
 */
function clean_user_name(?string $name): string {
    if (empty($name)) return '';
    // Xóa các ghi chú vai trò trong dấu ngoặc ở cuối chuỗi
    $cleaned = preg_replace('/\s*\([^)]*(?:học viên|quản trị|giảng viên|admin|manager|giám đốc|quản lý|teacher|student)[^)]*\)\s*$/iu', '', $name);
    return trim($cleaned ?? $name);
}

/**
 * Cung cấp thông tin hiển thị Badge vai trò chuẩn tương phản WCAG (>= 4.5:1)
 */
function role_badge_info(?string $role): array {
    $role = strtolower((string)$role);
    return match ($role) {
        'admin' => [
            'label' => 'Quản trị viên',
            'bg'    => '#DBEAFE',
            'color' => '#1E40AF',
            'class' => 'badge rounded-pill',
            'style' => 'background-color: #DBEAFE !important; color: #1E40AF !important; font-weight: 600; font-size: 0.72rem; padding: 4px 10px; border: 1px solid #BFDBFE;',
        ],
        'manager' => [
            'label' => 'Giám đốc / Quản lý',
            'bg'    => '#F3E8FF',
            'color' => '#6B21A8',
            'class' => 'badge rounded-pill',
            'style' => 'background-color: #F3E8FF !important; color: #6B21A8 !important; font-weight: 600; font-size: 0.72rem; padding: 4px 10px; border: 1px solid #E9D5FF;',
        ],
        'teacher' => [
            'label' => 'Giảng viên',
            'bg'    => '#DCFCE7',
            'color' => '#15803D',
            'class' => 'badge rounded-pill',
            'style' => 'background-color: #DCFCE7 !important; color: #15803D !important; font-weight: 600; font-size: 0.72rem; padding: 4px 10px; border: 1px solid #BBF7D0;',
        ],
        'student' => [
            'label' => 'Học viên',
            'bg'    => '#E0E7FF',
            'color' => '#3730A3',
            'class' => 'badge rounded-pill',
            'style' => 'background-color: #E0E7FF !important; color: #3730A3 !important; font-weight: 600; font-size: 0.72rem; padding: 4px 10px; border: 1px solid #C7D2FE;',
        ],
        default => [
            'label' => 'Người dùng',
            'bg'    => '#F1F5F9',
            'color' => '#334155',
            'class' => 'badge rounded-pill',
            'style' => 'background-color: #F1F5F9 !important; color: #334155 !important; font-weight: 600; font-size: 0.72rem; padding: 4px 10px; border: 1px solid #E2E8F0;',
        ],
    };
}

/**
 * Chuẩn hóa điểm số theo thang điểm IELTS (bước nhảy 0.5: x.0 hoặc x.5)
 * Quy tắc làm tròn chuẩn IELTS:
 * - Dưới 0.25: Làm tròn xuống .0 (VD: 6.1 -> 6.0, 6.2 -> 6.0)
 * - Từ 0.25 đến dưới 0.75: Làm tròn về .5 (VD: 6.25 -> 6.5, 6.6 -> 6.5, 6.7 -> 6.5)
 * - Từ 0.75 trở lên: Làm tròn lên .0 tiếp theo (VD: 6.75 -> 7.0, 6.8 -> 7.0)
 */
function round_ielts_band(float $score): float {
    if ($score <= 0) return 0.0;
    if ($score > 9.0) $score = 9.0;
    $base = floor($score);
    $frac = $score - $base;
    if ($frac >= 0.75) {
        return (float)min(9.0, $base + 1.0);
    } elseif ($frac >= 0.25) {
        return (float)min(9.0, $base + 0.5);
    }
    return (float)$base;
}

/**
 * Định dạng điểm IELTS dạng chuỗi (ví dụ: '6.5', '7.0', '—')
 */
function format_ielts_score($score): string {
    if ($score === null || $score === '' || $score === false) {
        return '—';
    }
    return number_format(round_ielts_band((float)$score), 1);
}

