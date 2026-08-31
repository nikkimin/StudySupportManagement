<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/Model.php';
require_once BASE_PATH . '/app/models/CourseModel.php';
require_once BASE_PATH . '/app/models/UserModel.php';
require_once BASE_PATH . '/app/models/NewsModel.php';
require_once BASE_PATH . '/app/models/DocumentModel.php';

/**
 * HomeController - Trang chủ & các trang giới thiệu công khai
 */
class HomeController extends Controller
{
    private CourseModel $courseModel;
    private UserModel $userModel;
    private NewsModel $newsModel;
    private DocumentModel $documentModel;

    public function __construct()
    {
        parent::__construct();
        $this->courseModel   = new CourseModel();
        $this->userModel     = new UserModel();
        $this->newsModel     = new NewsModel();
        $this->documentModel = new DocumentModel();
    }

    /** GET / — Trang chủ quảng bá (khách) hoặc dashboard (đã đăng nhập) */
    public function index(): void
    {
        // Đã đăng nhập → về dashboard theo role
        if ($this->session->isLoggedIn()) {
            $role = $this->session->get('user_role');
            $this->redirect("{$role}/dashboard");
            return;
        }

        $roadmap   = $this->courseModel->getRoadmap();
        $teachers  = $this->userModel->getPublicTeachers();
        $newsList  = $this->newsModel->getFilteredNews('', 'all', false, false);
        $documents = $this->documentModel->getFilteredDocuments('', 'all', false, false);

        $this->view('home/index', [
            'title'        => 'Trang chủ',
            'courses'      => array_slice($roadmap, 0, 8),
            'roadmap'      => $roadmap,
            'teachers'     => array_slice($teachers, 0, 4),
            'newsList'     => array_slice($newsList, 0, 3),
            'documents'    => array_slice($documents, 0, 4),
            'isHomePage'   => true,
        ], 'auth');
    }

    /** GET /gioi-thieu — Về IELTS LOGIN */
    public function about(): void
    {
        if ($this->session->isLoggedIn()) {
            $role = $this->session->get('user_role');
            $this->redirect("{$role}/dashboard");
            return;
        }

        $this->view('home/about', [
            'title'       => 'Giới thiệu',
            'isAboutPage' => true,
        ], 'auth');
    }

    /** GET /giao-vien — Góc giảng viên */
    public function teachers(): void
    {
        if ($this->session->isLoggedIn()) {
            $role = $this->session->get('user_role');
            $this->redirect("{$role}/dashboard");
            return;
        }

        $teachers = $this->userModel->getPublicTeachers();

        $this->view('home/teachers', [
            'title'          => 'Góc giảng viên',
            'teachers'       => $teachers,
            'isTeachersPage' => true,
        ], 'auth');
    }

    /** GET /lo-trinh — Góc lộ trình */
    public function roadmap(): void
    {
        if ($this->session->isLoggedIn()) {
            $role = $this->session->get('user_role');
            $this->redirect("{$role}/dashboard");
            return;
        }

        $roadmap = $this->courseModel->getRoadmap();

        $this->view('home/roadmap', [
            'title'         => 'Góc lộ trình',
            'roadmap'       => $roadmap,
            'isRoadmapPage' => true,
        ], 'auth');
    }
}
