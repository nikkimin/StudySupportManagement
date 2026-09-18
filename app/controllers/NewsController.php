<?php
class NewsController extends Controller
{
    private function getDashboardLayout(): string
    {
        $role = $this->session->get('user_role');
        if ($role === 'teacher') return 'teacher';
        if ($role === 'student') return 'student';
        if ($role === 'admin') return 'admin';
        return 'auth';
    }

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $newsModel = new NewsModel();
        
        $keyword    = trim($_GET['keyword'] ?? '');
        $category   = $_GET['category'] ?? 'all';
        $accessType = $_GET['access_type'] ?? 'all';
        $fromDate   = trim($_GET['from_date'] ?? '');
        $toDate     = trim($_GET['to_date'] ?? '');
        $page       = max(1, (int)($_GET['page'] ?? 1));
        $perPage    = 20;
        $role       = $this->session->get('user_role') ?? '';

        if (!empty($_GET['is_internal'])) {
            $accessType = 'internal';
        }

        $allNews = $newsModel->getFilteredNews($keyword, $category, $accessType, $role);

        // Filter by date range
        if ($fromDate !== '' || $toDate !== '') {
            $allNews = array_values(array_filter($allNews, function($item) use ($fromDate, $toDate) {
                $created = date('Y-m-d', strtotime($item['created_at']));
                if ($fromDate !== '' && $created < $fromDate) return false;
                if ($toDate !== '' && $created > $toDate) return false;
                return true;
            }));
        }

        $total = count($allNews);
        $totalPages = (int)ceil($total / $perPage);
        $newsList = array_slice($allNews, ($page - 1) * $perPage, $perPage);

        return $this->view('news/index', [
            'newsList'          => $newsList,
            'title'             => 'Tin tức - EduCenter',
            'currentCategory'   => $category,
            'currentAccessType' => $accessType,
            'fromDate'          => $fromDate,
            'toDate'            => $toDate,
            'keyword'           => $keyword,
            'userRole'          => $role,
            'page'              => $page,
            'perPage'           => $perPage,
            'total'             => $total,
            'totalPages'        => $totalPages,
            'isNewsPage'        => true 
        ], $this->getDashboardLayout());
    }

    public function detail($slug)
    {
        $role = $this->session->get('user_role') ?? '';
        $isStaff = in_array($role, ['admin', 'teacher', 'manager']);
        $isStudent = ($role === 'student');

        $newsModel = new NewsModel();
        $article = $newsModel->getBySlug($slug, $isStaff);

        if (!$article) {
            $this->abort(404, 'Tin tức không tồn tại');
        }

        $accessType = $article['access_type'] ?? ($article['is_internal'] ? 'internal' : 'public');
        if ($accessType === 'internal' && !$isStaff) {
            $this->abort(403, 'Tin tức này chỉ dành riêng cho nội bộ trung tâm.');
        }

        if ($accessType === 'student' && !$isStudent && !$isStaff) {
            $this->session->flash('error', 'Bài viết này chỉ dành cho Học viên. Vui lòng đăng nhập để xem chi tiết.');
            $this->redirect('auth/login');
            return;
        }

        return $this->view('news/detail', [
            'article' => $article,
            'title' => htmlspecialchars($article['title']) . ' - EduCenter',
            'isNewsPage' => true
        ], $this->getDashboardLayout());
    }
}
