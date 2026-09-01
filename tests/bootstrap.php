<?php
/**
 * Test Bootstrap File for EnglishDoAn QA Automation Suite
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('TEST_MODE', true);
define('IN_TEST', true);

// Include Config
require_once BASE_PATH . '/config/app.php';

// Include Core Files
require_once BASE_PATH . '/core/Database.php';
require_once BASE_PATH . '/core/Model.php';
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/Router.php';
require_once BASE_PATH . '/core/Session.php';
require_once BASE_PATH . '/core/AuditLogger.php';
require_once BASE_PATH . '/core/helpers.php';

// Autoloader for models and controllers
spl_autoload_register(function ($class) {
    $prefixes = [
        BASE_PATH . '/core/' . $class . '.php',
        BASE_PATH . '/app/models/' . $class . '.php',
        BASE_PATH . '/app/controllers/' . $class . '.php',
        BASE_PATH . '/app/controllers/admin/' . $class . '.php',
        BASE_PATH . '/app/controllers/teacher/' . $class . '.php',
        BASE_PATH . '/app/controllers/student/' . $class . '.php',
    ];

    foreach ($prefixes as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Require TestCase Base
require_once __DIR__ . '/TestCase.php';
