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
    return BASE_URL . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}


function formatDate(string $date, string $format = 'd/m/Y'): string
{
    return date($format, strtotime($date));
}


function formatDateTime(string $datetime): string
{
    return date('H:i - d/m/Y', strtotime($datetime));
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

function avatar(?string $path): string
{
    if ($path && file_exists(BASE_PATH . '/public/' . $path)) {
        return asset($path);
    }
    return asset('images/default-avatar.png');
}

/** Render avatar thống nhất: có ảnh thì hiện ảnh, không có thì hiện initials màu sắc đẹp */
function renderAvatar(?string $avatar, string $fullName, int $size = 36, string $fontSize = '0.75rem', string $extraClass = ''): string
{
    if ($avatar && file_exists(BASE_PATH . '/public/' . $avatar)) {
        $src = asset($avatar);
        return sprintf(
            '<img src="%s" alt="%s" class="rounded-circle object-fit-cover flex-shrink-0 %s" style="width:%dpx;height:%dpx;border:1px solid var(--outline-variant);" />',
            e($src),
            e($fullName),
            e($extraClass),
            $size,
            $size
        );
    }

    $name = trim($fullName);
    $words = explode(' ', $name);
    $initial = count($words) >= 2
        ? mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr(end($words), 0, 1))
        : mb_strtoupper(mb_substr($name, 0, 2));

    $colors = ['#F5C800', '#3c6934', '#715c00', '#1565C0', '#9C27B0', '#E65100', '#006064'];
    $bg = $colors[crc32($name) % count($colors)];

    return sprintf(
        '<div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0 %s" style="width:%dpx;height:%dpx;background:%s;font-size:%s;user-select:none;border:1px solid rgba(0,0,0,0.05);">%s</div>',
        e($extraClass),
        $size,
        $size,
        $bg,
        $fontSize,
        e($initial)
    );
}


/** Kiểm tra người dùng đã đăng nhập */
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
    $token = $_SESSION[CSRF_TOKEN_NAME] ?? '';
    return "<input type=\"hidden\" name=\"" . CSRF_TOKEN_NAME . "\" value=\"{$token}\">";
}

function logError(string $message, string $level = 'ERROR'): void
{
    $date    = date('Y-m-d H:i:s');
    $logFile = STORAGE_PATH . '/logs/' . date('Y-m-d') . '.log';
    $line    = "[{$date}] [{$level}] {$message}" . PHP_EOL;
    file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
}

function uploadImage(array $file, string $folder = 'uploads'): string|false
{
    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    if ($file['size'] > MAX_FILE_SIZE) return false;
    if (!in_array($file['type'], ALLOWED_IMAGE_TYPES)) return false;

    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_', true) . '.' . strtolower($ext);
    $dir      = BASE_PATH . "/public/uploads/{$folder}";
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $dest = "{$dir}/{$filename}";
    return move_uploaded_file($file['tmp_name'], $dest) ? "uploads/{$folder}/{$filename}" : false;
}