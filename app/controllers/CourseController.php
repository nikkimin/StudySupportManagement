<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/models/CourseModel.php';

class CourseController extends Controller
{
    private CourseModel $courseModel;

    public function __construct()
    {
        parent::__construct();
        $this->courseModel = new CourseModel();
    }

    private function getLayout(): string
    {
        if ($this->session->isLoggedIn()) {
            $role = $this->session->get('user_role');
            if ($role === 'student') return 'student';
            if ($role === 'teacher') return 'teacher';
            if ($role === 'admin') return 'admin';
        }
        return 'auth'; // Layout mặc định cho khách
    }

    public function index(): void
    {
        $keyword    = trim($_GET['search'] ?? '');
        $level      = trim($_GET['level'] ?? 'all');
        $priceRange = trim($_GET['price_range'] ?? '');
        $page       = max(1, (int)($_GET['page'] ?? 1));
        $perPage    = 20;

        // Search with status active
        $allCourses = $this->courseModel->getFiltered($keyword, 'active', '', $priceRange, 0, 'newest');

        // Filter by level if specified
        if ($level !== '' && $level !== 'all') {
            $allCourses = array_values(array_filter($allCourses, function($c) use ($level) {
                $nameUpper = mb_strtoupper($c['name']);
                return match($level) {
                    'beginner'  => strpos($nameUpper, 'BEGINNER') !== false,
                    'pre'       => strpos($nameUpper, 'PRE') !== false,
                    'freshman'  => strpos($nameUpper, 'FRESHMAN') !== false,
                    'sophomore' => strpos($nameUpper, 'SOPHOMORE') !== false,
                    'junior'    => strpos($nameUpper, 'JUNIOR') !== false,
                    'senior'    => strpos($nameUpper, 'SENIOR') !== false,
                    'expert'    => strpos($nameUpper, 'EXPERT') !== false,
                    'master'    => strpos($nameUpper, 'MASTER') !== false,
                    default     => true,
                };
            }));
        }

        $total = count($allCourses);
        $totalPages = (int)ceil($total / $perPage);
        $courses = array_slice($allCourses, ($page - 1) * $perPage, $perPage);

        $this->view('courses/index', [
            'title'        => 'Danh sách Khóa học - IELTS Login',
            'currentUser'  => $this->session->currentUser(),
            'courses'      => $courses,
            'isCoursePage' => true,
            'keyword'      => $keyword,
            'level'        => $level,
            'priceRange'   => $priceRange,
            'page'         => $page,
            'perPage'      => $perPage,
            'total'        => $total,
            'totalPages'   => $totalPages,
        ], $this->getLayout());
    }

    public function show(string $id): void
    {
        $course = $this->courseModel->find((int)$id);

        if (!$course || $course['status'] !== 'active') {
            $this->session->flash('error', 'Khóa học không tồn tại hoặc đã bị ẩn.');
            $this->redirect('courses');
            return;
        }

        $this->view('courses/show', [
            'title'        => $course['name'] . ' - IELTS Login',
            'currentUser'  => $this->session->currentUser(),
            'course'       => $course,
            'isCoursePage' => true
        ], $this->getLayout());
    }
}
