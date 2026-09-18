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

        $search  = trim($_GET['search'] ?? '');
        $spec    = trim($_GET['spec'] ?? 'all');
        $exp     = trim($_GET['exp'] ?? '');
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;

        $allTeachers = $this->userModel->getPublicTeachers();

        if ($search !== '' || $spec !== 'all' || $exp !== '') {
            $allTeachers = array_values(array_filter($allTeachers, function($t) use ($search, $spec, $exp) {
                if ($search !== '') {
                    $haystack = mb_strtolower(($t['full_name'] ?? '') . ' ' . ($t['specialization'] ?? '') . ' ' . ($t['certificates'] ?? ''));
                    if (strpos($haystack, mb_strtolower($search)) === false) return false;
                }
                if ($spec !== 'all') {
                    $s = mb_strtolower($t['specialization'] ?? '');
                    if ($spec === 'ielts' && strpos($s, 'ielts') === false) return false;
                    if ($spec === 'foundation' && strpos($s, 'gốc') === false && strpos($s, 'nền') === false) return false;
                    if ($spec === 'skills' && strpos($s, 'kỹ năng') === false && strpos($s, 'skill') === false) return false;
                }
                if ($exp !== '') {
                    $years = (int)($t['experience_years'] ?? 0);
                    if ($exp === '1_3' && ($years < 1 || $years > 3)) return false;
                    if ($exp === '3_5' && ($years < 3 || $years > 5)) return false;
                    if ($exp === 'over_5' && $years <= 5) return false;
                }
                return true;
            }));
        }

        $total = count($allTeachers);
        $totalPages = (int)ceil($total / $perPage);
        $teachers = array_slice($allTeachers, ($page - 1) * $perPage, $perPage);

        $this->view('home/teachers', [
            'title'          => 'Góc giảng viên',
            'teachers'       => $teachers,
            'search'         => $search,
            'spec'           => $spec,
            'exp'            => $exp,
            'page'           => $page,
            'perPage'        => $perPage,
            'total'          => $total,
            'totalPages'     => $totalPages,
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
