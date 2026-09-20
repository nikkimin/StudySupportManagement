<?php
//Thiết lập môi trường
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');

require_once BASE_PATH . '/config/app.php';
require_once BASE_PATH . '/core/App.php';
require_once BASE_PATH . '/core/Router.php';
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/Model.php';
require_once BASE_PATH . '/core/Database.php';
require_once BASE_PATH . '/core/Session.php';
require_once BASE_PATH . '/core/helpers.php';
require_once BASE_PATH . '/core/UploadHelper.php';

$app = new App();
$app->run();
//đóng vai trò quản lý, mọi request sẽ được xử lý qua App và Router để gọi đúng Controller và Action tương ứng.