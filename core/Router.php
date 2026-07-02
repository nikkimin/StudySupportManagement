<?php

class Router
{
    private array $routes = [];

    public function get(string $path, string $controller, string $action): void
    {
        $this->routes[] = ['GET', $path, $controller, $action];
    }

    public function post(string $path, string $controller, string $action): void
    {
        $this->routes[] = ['POST', $path, $controller, $action];
    }

    public function any(string $path, string $controller, string $action): void
    {
        $this->get($path, $controller, $action);
        $this->post($path, $controller, $action);
    }
   
    public function resolve(): void
    {
        $method = $_SERVER['REQUEST_METHOD']; //lấy phương thức hiện tại
        $url    = trim(filter_var($_GET['url'] ?? '', FILTER_SANITIZE_URL), '/'); //lấy URL và làm sạch

        foreach ($this->routes as [$routeMethod, $path, $controllerName, $action]) { //duyệt qua các route đã đăng ký
            if ($routeMethod !== $method) continue; //bỏ qua nếu phương thức không khớp

            $pattern = '#^' . preg_replace('/\{[^}]+\}/', '([^/]+)', $path) . '$#';//chuyển đường dẫn có tham số thành regex

            if (preg_match($pattern, $url, $matches)) { //nếu URL khớp với pattern
                array_shift($matches); //loại bỏ phần toàn bộ chuỗi khớp, chỉ giữ tham số
                $this->dispatch($controllerName, $action, $matches); //gọi controller và action với tham số
                return;
            }
        }

        $this->resolveLegacy($url);
    }


    private function dispatch(string $controllerName, string $action, array $params = []): void
    {
        $file = $this->findControllerFile($controllerName); //tìm file controller theo nhiều vị trí khác nhau

        if (!$file) {
            $this->error404("Controller không tồn tại: {$controllerName}");
        }

        require_once $file;

        // Lấy tên class thực (phần sau dấu \ hoặc /)
        $className = str_replace(['/', '\\'], ' ', $controllerName); // chuyển đổi dấu / hoặc \ thành khoảng trắng để lấy phần cuối
        $className = trim(substr(strrchr(' ' . $className, ' '), 1));// lấy phần cuối sau dấu khoảng trắng, tức là tên class thực

        if (!class_exists($className)) {
            $this->error404("Class không tồn tại: {$className}");
        }

        $controller = new $className();

        if (!method_exists($controller, $action)) {
            $this->error404("Action không tồn tại: {$action}");
        }

        call_user_func_array([$controller, $action], $params);//gọi action với tham số
    }

    private function findControllerFile(string $controllerName): ?string
    {
        $className = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $controllerName));

        $candidates = [ //tìm kiếm theo thứ tự ưu tiên
            APP_PATH . "/controllers/{$controllerName}.php",
            APP_PATH . "/controllers/" . str_replace(['\\', '/'], '/', $controllerName) . ".php",
            APP_PATH . "/controllers/admin/{$className}.php",
            APP_PATH . "/controllers/teacher/{$className}.php",
            APP_PATH . "/controllers/student/{$className}.php",
        ];

        foreach ($candidates as $path) { //duyệt qua các đường dẫn ứng viên
            if (file_exists($path)) return $path;
        }

        return null;
    }

    /** Fallback: URL dạng controller/action/param */
    private function resolveLegacy(string $url): void //nếu không khớp với route nào, thử phân tích URL theo dạng controller/action/param1/param2
    {
        $parts    = explode('/', $url);//chia URL thành các phần
        $ctrlName = !empty($parts[0]) ? ucfirst($parts[0]) . 'Controller' : 'HomeController';//lấy phần đầu làm tên controller, nếu trống thì mặc định là HomeController
        $action   = $parts[1] ?? 'index';//lấy phần thứ hai làm action, nếu không có thì mặc định là index
        $params   = array_slice($parts, 2);

        $this->dispatch($ctrlName, $action, $params);
    }

    private function error404(string $msg = ''): void
    {

        http_response_code(404);
        if (APP_ENV === 'development' && $msg) {
            echo "<h2>404 - Không tìm thấy</h2><p style='color:#e74c3c'>{$msg}</p>";
        } else {
            $view = APP_PATH . '/views/errors/404.php';
            if (file_exists($view)) require_once $view;
            else echo '<h1>404 - Không tìm thấy trang</h1>';
        }
        exit;
    }
}
