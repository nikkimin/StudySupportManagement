<?php
class NewsController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
    }
    public function index()
    {
        $newsModel = new NewsModel();
        
        $keyword = $_GET['keyword'] ?? '';
        $category = $_GET['category'] ?? 'all';
        $role = $this->session->get('user_role');
        $canViewInternal = in_array($role, ['admin', 'teacher']);
        $isInternalOnly = !empty($_GET['is_internal']);

        $newsList = $newsModel->getFilteredNews($keyword, $category, $isInternalOnly, $canViewInternal);

        // Truyền thêm biến 'isNewsPage' => true
        return $this->view('news/index', [
            'newsList' => $newsList,
            'title' => 'Tin tức - EduCenter',
            'isNewsPage' => true 
        ], 'auth');
    }

    public function detail($slug)
    {
        $role = $this->session->get('user_role');
        $canViewInternal = in_array($role, ['admin', 'teacher']);

        $newsModel = new NewsModel();
        $article = $newsModel->getBySlug($slug, $canViewInternal);

        if (!$article) {
            $this->abort(404, 'Tin tức không tồn tại');
        }

        return $this->view('news/detail', [
            'article' => $article,
            'title' => htmlspecialchars($article['title']) . ' - EduCenter',
            'isNewsPage' => true
        ], 'auth');
    }
}