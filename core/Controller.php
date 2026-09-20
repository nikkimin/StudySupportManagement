<?php
/** Base Controller — lớp cha của mọi Controller */
abstract class Controller
{
    protected Session $session;

    public function __construct()
    {
        $this->session = new Session();
    }

    /** Render view với layout */
    protected function view(string $view, array $data = [], string $layout = 'none'): void
    {
        // Tự động inject currentUser nếu đã đăng nhập và chưa được truyền
        if (!isset($data['currentUser']) && Session::isLoggedIn()) {
            $data['currentUser'] = Session::currentUser();
        }

        // Tự động inject footerCourses cho modal đăng ký khi khách chưa đăng nhập
        if (!isset($data['footerCourses']) && !Session::isLoggedIn() && class_exists('CourseModel')) {
            try {
                $data['footerCourses'] = (new CourseModel())->getActive();
            } catch (\Throwable $e) {
                $data['footerCourses'] = [];
            }
        }

        extract($data);

        $viewFile = APP_PATH . "/views/{$view}.php";

        if (!file_exists($viewFile)) {
            $this->abort(404, "View không tồn tại: {$view}");
        }

        if ($layout === 'none') {
            require $viewFile;
        } else {
            $layoutFile = APP_PATH . "/views/layouts/{$layout}.php";
            if (!file_exists($layoutFile)) {
                $this->abort(500, "Layout không tồn tại: {$layout}");
            }
            ob_start();
            require $viewFile;
            $content = ob_get_clean();
            require $layoutFile;
        }
    }

    protected function redirect(string $url): void
    {
        $cleanUrl = ltrim($url, '/');
        if (!headers_sent()) {
            header("Location: " . BASE_URL . '/' . $cleanUrl);
        }
        if (defined('IN_TEST') && IN_TEST) {
            return;
        }
        exit;
    }

    protected function json(mixed $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        if (defined('IN_TEST') && IN_TEST) {
            return;
        }
        exit;
    }

    protected function abort(int $code, string $message = ''): void
    {
        http_response_code($code);
        $errorView = APP_PATH . "/views/errors/{$code}.php";
        if (file_exists($errorView)) {
            require_once $errorView;
        } else {
            echo "<h1>Lỗi {$code}</h1><p>{$message}</p>";
        }
        if (defined('IN_TEST') && IN_TEST) {
            return;
        }
        exit;
    }

    protected function requireLogin(): void
    {
        if (!$this->session->get('user_id')) {
            $this->redirect('auth/login');
        }
    }

    protected function requireRole(string ...$roles): void
    {
        $this->requireLogin();
        $userRole = $this->session->get('user_role');
        if (!in_array($userRole, $roles)) {
            $this->abort(403, 'Bạn không có quyền truy cập trang này.');
        }
    }

    protected function input(string $key, mixed $default = null): mixed
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($value) ? trim($value) : $value;
    }

    protected function isAjaxRequest(): bool
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Flash danh sách lỗi vào session dưới dạng danh sách HTML đã escape
     */
    protected function flashErrors(array $errors, string $prefix = 'Vui lòng kiểm tra lại:'): void
    {
        if (empty($errors)) {
            return;
        }
        $list = '<ul class="mb-0 ps-3 mt-1">';
        foreach ($errors as $err) {
            $list .= '<li>' . htmlspecialchars((string)$err, ENT_QUOTES, 'UTF-8') . '</li>';
        }
        $list .= '</ul>';
        $this->session->flash('error', $prefix . $list);
    }

    protected function verifyCsrf(?string $token = null): bool
    {
        if ($token === null) {
            $token = $_POST[CSRF_TOKEN_NAME] ?? $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
            if ($token === '' && function_exists('getallheaders')) {
                $headers = getallheaders();
                foreach ($headers as $key => $value) {
                    if (strcasecmp($key, 'X-CSRF-TOKEN') === 0 || strcasecmp($key, 'X-CSRF_TOKEN') === 0) {
                        $token = $value;
                        break;
                    }
                }
            }
            if ($token === '') {
                $contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';
                if (stripos($contentType, 'application/json') !== false) {
                    $raw = file_get_contents('php://input');
                    if ($raw) {
                        $json = json_decode($raw, true);
                        if (is_array($json)) {
                            $token = $json[CSRF_TOKEN_NAME] ?? $json['_csrf_token'] ?? $json['csrf_token'] ?? '';
                        }
                    }
                }
            }
        }
        return $this->session->verifyCsrf((string)$token);
    }
}
