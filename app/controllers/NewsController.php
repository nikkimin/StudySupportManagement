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
        
        $keyword = trim($_GET['keyword'] ?? '');
        $category = $_GET['category'] ?? 'all';
        $accessType = $_GET['access_type'] ?? 'all';
        $role = $this->session->get('user_role') ?? '';

        if (!empty($_GET['is_internal'])) {
            $accessType = 'internal';
        }

        $newsList = $newsModel->getFilteredNews($keyword, $category, $accessType, $role);

        return $this->view('news/index', [
            'newsList' => $newsList,
            'title' => 'Tin tức - EduCenter',
            'currentCategory' => $category,
            'currentAccessType' => $accessType,
            'userRole' => $role,
            'isNewsPage' => true 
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
