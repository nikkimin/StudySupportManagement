<?php
/**
 * UploadHelper - Tiện ích xử lý tải lên tập tin an toàn và tập trung
 */
class UploadHelper
{
    public const DEFAULT_IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    public const DEFAULT_IMAGE_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];

    /**
     * Upload ảnh với MIME type inspection bảo mật cao
     */
    public static function uploadImage(
        array $file,
        string $subDir = 'uploads/',
        int $maxSizeBytes = 10485760, // 10MB
        string $prefix = 'img_'
    ): string|false {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return false;
        }

        if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > $maxSizeBytes) {
            return false;
        }

        $tmpName = (string)($file['tmp_name'] ?? '');
        if ($tmpName === '' || !file_exists($tmpName)) {
            return false;
        }

        // Chấp nhận is_uploaded_file hoặc trong môi trường test CLI
        if (!is_uploaded_file($tmpName) && (!defined('IN_TEST') || !IN_TEST)) {
            return false;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpName);

        if (!isset(self::DEFAULT_IMAGE_MIMES[$mime])) {
            return false;
        }

        $ext = self::DEFAULT_IMAGE_MIMES[$mime];
        $filename = uniqid($prefix, true) . '.' . $ext;

        $cleanSubDir = trim(str_replace(['\\', '..'], ['/', ''], $subDir), '/');
        $targetDir = PUBLIC_PATH . '/' . $cleanSubDir . '/';

        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            return false;
        }

        $dest = $targetDir . $filename;
        $moved = is_uploaded_file($tmpName)
            ? move_uploaded_file($tmpName, $dest)
            : copy($tmpName, $dest);

        return $moved ? ($cleanSubDir . '/' . $filename) : false;
    }

    /**
     * Upload tài liệu hoặc file đa phương tiện theo danh mục đuôi file mở rộng cho phép
     */
    public static function uploadFile(
        array $file,
        string $subDir,
        array $allowedExtensions,
        int $maxSizeBytes = 20971520, // 20MB
        string $prefix = 'file_'
    ): string|false {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return false;
        }

        if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > $maxSizeBytes) {
            return false;
        }

        $tmpName = (string)($file['tmp_name'] ?? '');
        if ($tmpName === '' || !file_exists($tmpName)) {
            return false;
        }

        if (!is_uploaded_file($tmpName) && (!defined('IN_TEST') || !IN_TEST)) {
            return false;
        }

        $origName = (string)($file['name'] ?? '');
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

        // Kiểm tra an toàn đuôi file (chống upload script executable như php, phtml, exe, sh, js)
        $dangerousExts = ['php', 'phtml', 'php3', 'php4', 'php5', 'php7', 'phar', 'exe', 'sh', 'pl', 'cgi', 'asp', 'aspx', 'jsp', 'bat', 'cmd'];
        if (in_array($ext, $dangerousExts, true)) {
            return false;
        }

        if (!in_array($ext, array_map('strtolower', $allowedExtensions), true)) {
            return false;
        }

        $filename = uniqid($prefix, true) . '.' . $ext;
        $cleanSubDir = trim(str_replace(['\\', '..'], ['/', ''], $subDir), '/');
        $targetDir = PUBLIC_PATH . '/' . $cleanSubDir . '/';

        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            return false;
        }

        $dest = $targetDir . $filename;
        $moved = is_uploaded_file($tmpName)
            ? move_uploaded_file($tmpName, $dest)
            : copy($tmpName, $dest);

        return $moved ? ($cleanSubDir . '/' . $filename) : false;
    }
}
