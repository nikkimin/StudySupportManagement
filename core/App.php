<?php
class App
{
    private Router $router;

    public function __construct()
    {
        $this->registerAutoload();
        Session::start();
        $this->router = new Router();
    }

    private function registerAutoload(): void
    {
        spl_autoload_register(function (string $class): void {
            $locations = [
                BASE_PATH . "/core/{$class}.php",
                BASE_PATH . "/app/models/{$class}.php",
                BASE_PATH . "/app/controllers/{$class}.php",
                BASE_PATH . "/app/middlewares/{$class}.php",
                BASE_PATH . "/app/helpers/{$class}.php",
            ];
            foreach ($locations as $file) {
                if (file_exists($file)) {
                    require_once $file;
                    return;
                }
            }
        });
    }

    public function run(): void
    {
        $router = $this->router;
        require_once BASE_PATH . '/routes/web.php';

        $this->router->resolve();
    }
}
