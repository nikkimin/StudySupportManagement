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
        $method = $_SERVER['REQUEST_METHOD'];
        $url    = trim(filter_var($_GET['url'] ?? '', FILTER_SANITIZE_URL), '/');

        // Rewrite 'manager/' to 'admin/' internally for route matching
        $matchedUrl = $url;
        if (str_starts_with($url, 'manager')) {
            $matchedUrl = preg_replace('/^manager/', 'admin', $url);
        }

        foreach ($this->routes as [$routeMethod, $path, $controllerName, $action]) {
            if ($routeMethod !== $method) continue;

            $pattern = '#^' . preg_replace('/\{[^}]+\}/', '([^/]+)', $path) . '$#';

            if (preg_match($pattern, $matchedUrl, $matches)) {
                array_shift($matches);
                $this->dispatch($controllerName, $action, $matches);
                return;
            }
        }

        $this->resolveLegacy($matchedUrl);
    }


    private function dispatch(string $controllerName, string $action, array $params = []): void
    {
        $file = $this->findControllerFile($controllerName);

        if (!$file) {
            $this->error404("Controller không tồn tại: {$controllerName}");
        }

        require_once $file;

        // Lấy tên class thực
        $className = str_replace(['/', '\\'], ' ', $controllerName);
        $className = trim(substr(strrchr(' ' . $className, ' '), 1));

        if (!class_exists($className)) {
            $this->error404("Class không tồn tại: {$className}");
        }

        $controller = new $className();

        if (!method_exists($controller, $action)) {
            $this->error404("Action không tồn tại: {$action}");
        }

        call_user_func_array([$controller, $action], $params);
    }

    private function findControllerFile(string $controllerName): ?string
    {
        $className = basename(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $controllerName));

        $candidates = [
            APP_PATH . "/controllers/{$controllerName}.php",
            APP_PATH . "/controllers/" . str_replace(['\\', '/'], '/', $controllerName) . ".php",
            APP_PATH . "/controllers/admin/{$className}.php",
            APP_PATH . "/controllers/teacher/{$className}.php",
            APP_PATH . "/controllers/student/{$className}.php",
        ];

        foreach ($candidates as $path) {
            if (file_exists($path)) return $path;
        }

        return null;
    }

    /** Fallback: URL dạng controller/action/param */
    private function resolveLegacy(string $url): void
    {
        $parts    = explode('/', $url);
        $ctrlName = !empty($parts[0]) ? ucfirst($parts[0]) . 'Controller' : 'HomeController';
        $action   = $parts[1] ?? 'index';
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
