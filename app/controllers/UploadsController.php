<?php
/**
 * UploadsController - Điều phối và phục vụ file upload tĩnh an toàn
 * Giải quyết triệt để lỗi rewrite Apache khi truy cập /uploads/... bị trỏ vào Router
 */
class UploadsController extends Controller
{
    public function serve(): void
    {
        $url = trim(filter_var($_GET['url'] ?? '', FILTER_SANITIZE_URL), '/');
        
        $subPath = preg_replace('#^uploads/#i', '', $url);
        $subPath = str_replace(['../', '..\\'], '', $subPath);
        
        $filePath = PUBLIC_PATH . '/uploads/' . $subPath;

        if (!file_exists($filePath) || is_dir($filePath)) {
            http_response_code(404);
            echo "<h2>404 - Không tìm thấy tệp tin</h2><p>Tệp tin yêu cầu không tồn tại trên hệ thống.</p>";
            exit;
        }

        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $mimeTypes = [
            'pdf'  => 'application/pdf',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
            'mp3'  => 'audio/mpeg',
            'wav'  => 'audio/wav',
            'mp4'  => 'video/mp4',
            'doc'  => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'zip'  => 'application/zip',
            'rar'  => 'application/x-rar-compressed',
        ];

        $contentType = $mimeTypes[$ext] ?? (function_exists('mime_content_type') ? mime_content_type($filePath) : 'application/octet-stream');

        header('Content-Type: ' . $contentType);
        header('Content-Length: ' . filesize($filePath));
        header('Content-Disposition: inline; filename="' . basename($filePath) . '"');
        header('Cache-Control: public, max-age=86400');

        readfile($filePath);
        exit;
    }

    public function index(): void
    {
        $this->serve();
    }

    public function __call($method, $args): void
    {
        $this->serve();
    }
}