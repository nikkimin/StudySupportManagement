<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/Model.php';

/**
 * HomeController - Trang chủ giới thiệu
 */
class HomeController extends Controller
{
    public function index(): void
    {
        // Đã đăng nhập → về dashboard theo role
        if ($this->session->isLoggedIn()) {
            $role = $this->session->get('user_role');
            $this->redirect("{$role}/dashboard");
        }

        // Chưa đăng nhập → về trang login
        $this->redirect('auth/login');
    }
}
