<?php
/**
 * Admin\NewsController - Quản lý tin tức từ admin
 */
class NewsController extends Controller
{
    private const PER_PAGE = 20;
    private NewsModel $newsModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->newsModel = new NewsModel();
    }

    // ── Danh sách ────────────────────────────────────────────────

    public function index(): void
    {
        $keyword     = trim($_GET['search'] ?? '');
        $category    = $_GET['category'] ?? [];
        $status      = $_GET['status'] ?? [];
        $date        = $_GET['date'] ?? '';
        if (isset($_GET['date_enabled']) && $date === '') $date = 'empty';
        $updatedTime = (int)($_GET['updated_time'] ?? 0);
        $updatedUnit = trim($_GET['updated_unit'] ?? 'DAY');
        $page        = max(1, (int) ($_GET['page'] ?? 1));
        $isInternal  = isset($_GET['is_internal']) ? 1 : 0;
        $accessType  = $_GET['access_type'] ?? '';

        $news = $this->newsModel->getFilteredNewsForAdmin($keyword, $status, $category, $date, $updatedTime, $updatedUnit, $isInternal, $accessType);
        $total = count($news);

        // Simple pagination
        $perPage = self::PER_PAGE;
        $news = array_slice($news, ($page - 1) * $perPage, $perPage);

        $this->view('admin/news/index', [
            'title'       => 'Quản lý Tin tức',
            'currentUser' => $this->session->currentUser(),
            'news'        => $news,
            'keyword'     => $keyword,
            'category'    => $category,
            'status'      => $status,
            'date'        => $date,
            'updatedTime' => $updatedTime,
            'updatedUnit' => $updatedUnit,
            'page'        => $page,
            'perPage'     => $perPage,
            'total'       => $total,
            'totalPages'  => (int) ceil($total / $perPage),
            'isInternal'  => $isInternal,
            'accessType'  => $accessType,
        ], 'admin');
    }

    // ── Tạo mới ──────────────────────────────────────────────────

    public function create(): void
    {
        $this->requireRole(ROLE_ADMIN);
        $this->view('admin/news/create', [
            'title'       => 'Thêm Tin Tức',
            'currentUser' => $this->session->currentUser(),
            'old'         => $_SESSION['_old_input'] ?? [],
            'errors'      => $_SESSION['_errors'] ?? [],
        ], 'admin');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function store(): void
    {
        $this->requireRole(ROLE_ADMIN);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/news/create');
            return;
        }
        $data = $this->collectFormData();
        $errors = $this->validateNews($data);

        if (!empty($errors)) {
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('admin/news/create');
            return;
        }

        // Xử lý preset từ thư viện nếu có
        if (!empty($data['thumbnail'])) {
            $cleanPreset = ltrim(urldecode($data['thumbnail']), '/');
            if (str_starts_with($cleanPreset, 'library_images/')) {
                if (str_starts_with($cleanPreset, 'library_images/news/') && file_exists(BASE_PATH . '/public/' . $cleanPreset)) {
                    $data['thumbnail'] = $cleanPreset;
                } else {
                    $data['thumbnail'] = null;
                }
            }
        }

        // Xử lý upload ảnh từ form nếu có
        if (isset($_FILES['thumbnail_file']) && $_FILES['thumbnail_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $data['thumbnail'] = $this->handleThumbnailUpload($_FILES['thumbnail_file']);
            if (!$data['thumbnail']) {
                $errors['thumbnail_file'] = $this->getThumbnailUploadError($_FILES['thumbnail_file']);
                $_SESSION['_errors']    = $errors;
                $_SESSION['_old_input'] = $data;
                $this->redirect('admin/news/create');
                return;
            }
        }

        $slug = $this->generateSlug($data['title']);
        
        $newId = $this->newsModel->create([
            'title'     => $data['title'],
            'slug'      => $slug,
            'summary'   => $data['summary'],
            'content'   => $data['content'],
            'thumbnail' => $data['thumbnail'],
            'category'  => $data['category'],
            'access_type'=> $data['access_type'],
            'is_internal'=> $data['is_internal'],
            'status'    => $data['status'],
            'created_by'=> ($data['creator_type'] ?? 'system') === 'admin' ? ($this->session->currentUser()['id'] ?? null) : null,
            'created_at'=> date('Y-m-d H:i:s')
        ]);

        audit_log(
            'NEWS_CREATE',
            'News',
            "Đăng bài viết/tin tức: {$data['title']} (Danh mục: {$data['category']})",
            'News',
            (string)$newId,
            null,
            $data
        );

        $this->session->flash('success', 'Đã tạo tin tức "' . e($data['title']) . '" thành công!');
        $this->redirect('admin/news');
    }

    // ── Chỉnh sửa ────────────────────────────────────────────────

    public function edit(string $id): void
    {
        $currentUser = $this->session->currentUser();
        $isViewMode = ($_GET['view'] ?? '') === '1' || (($currentUser['role'] ?? '') === ROLE_MANAGER);
        $article = $this->newsModel->find((int) $id);
        if (!$article) {
            $this->session->flash('error', 'Không tìm thấy bài viết.');
            $this->redirect('admin/news');
            return;
        }

        $this->view('admin/news/edit', [
            'title'       => $isViewMode ? 'Xem Tin Tức' : 'Sửa Tin Tức',
            'currentUser' => $currentUser,
            'article'     => $article,
            'old'         => $_SESSION['_old_input'] ?? $article,
            'errors'      => $_SESSION['_errors'] ?? [],
            'isViewMode'  => $isViewMode,
        ], 'admin');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function update(string $id): void
    {
        $this->requireRole(ROLE_ADMIN);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/news/edit/' . $id);
            return;
        }
        $article = $this->newsModel->find((int) $id);
        if (!$article) {
            $this->session->flash('error', 'Không tìm thấy bài viết.');
            $this->redirect('admin/news');
            return;
        }

        $data = $this->collectFormData();
        $errors = $this->validateNews($data);

        if (!empty($errors)) {
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('admin/news/edit/' . $id);
            return;
        }

        // Xử lý preset từ thư viện nếu có
        if (!empty($data['thumbnail'])) {
            $cleanPreset = ltrim(urldecode($data['thumbnail']), '/');
            if (str_starts_with($cleanPreset, 'library_images/')) {
                if (str_starts_with($cleanPreset, 'library_images/news/') && file_exists(BASE_PATH . '/public/' . $cleanPreset)) {
                    $data['thumbnail'] = $cleanPreset;
                } else {
                    $data['thumbnail'] = $article['thumbnail'] ?? null;
                }
            }
        }

        // Xử lý upload ảnh từ form nếu có
        if (isset($_FILES['thumbnail_file']) && $_FILES['thumbnail_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $data['thumbnail'] = $this->handleThumbnailUpload($_FILES['thumbnail_file']);
            if (!$data['thumbnail']) {
                $errors['thumbnail_file'] = $this->getThumbnailUploadError($_FILES['thumbnail_file']);
                $_SESSION['_errors']    = $errors;
                $_SESSION['_old_input'] = $data;
                $this->redirect('admin/news/edit/' . $id);
                return;
            }
        }

        $updateData = [
            'title'      => $data['title'],
            'summary'    => $data['summary'],
            'content'    => $data['content'],
            'category'   => $data['category'],
            'access_type'=> $data['access_type'],
            'is_internal'=> $data['is_internal'],
            'status'     => $data['status'],
            'created_by' => ($data['creator_type'] ?? 'system') === 'admin' ? ($this->session->currentUser()['id'] ?? null) : null,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if (!empty($data['thumbnail'])) {
            $updateData['thumbnail'] = $data['thumbnail'];
        }

        $diff = AuditLogger::diff($article, $updateData);

        $this->newsModel->update((int) $id, $updateData);

        audit_log(
            'NEWS_UPDATE',
            'News',
            "Cập nhật bài viết/tin tức: {$data['title']} (ID: {$id})",
            'News',
            (string)$id,
            $diff['old'],
            $diff['new']
        );

        $this->session->flash('success', 'Đã cập nhật tin tức "' . e($data['title']) . '".');
        $this->redirect('admin/news');
    }

    // ── Xóa ──────────────────────────────────────────────────────

    public function destroy(string $id): void
    {
        $this->requireRole(ROLE_ADMIN);
        if (!$this->verifyCsrf()) {
            if ($this->isAjaxRequest()) {
                $this->json(['success' => false, 'message' => 'Phiên làm việc hết hạn.'], 419);
                return;
            }
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/news');
            return;
        }
        $article = $this->newsModel->find((int) $id);
        if (!$article) {
            // Kiểm tra xem có phải AJAX request không
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Không tìm thấy bài viết.']);
                exit;
            }
            $this->session->flash('error', 'Không tìm thấy bài viết.');
            $this->redirect('admin/news');
            return;
        }

        audit_log(
            'NEWS_DELETE',
            'News',
            "Xóa bài viết/tin tức: {$article['title']} (ID: {$id})",
            'News',
            (string)$id,
            ['title' => $article['title'], 'category' => $article['category']],
            null
        );

        $this->newsModel->delete((int) $id);
        
        // Kiểm tra xem có phải AJAX request không
        if ($this->isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Đã xóa tin tức "' . e($article['title']) . '".']);
            exit;
        }
        
        $this->session->flash('success', 'Đã xóa tin tức "' . e($article['title']) . '".');
        $this->redirect('admin/news');
    }

    // ── Upload ảnh ───────────────────────────────────────────────

    public function uploadImage(): void
    {
        $this->requireRole(ROLE_ADMIN);
        header('Content-Type: application/json');

        if (empty($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Upload ảnh thất bại']);
            exit;
        }

        $file = $_FILES['image'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Chỉ hỗ trợ ảnh JPG, PNG, GIF, WebP']);
            exit;
        }

        if ($file['size'] > 5 * 1024 * 1024) { // 5MB
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Ảnh không được vượt quá 5MB']);
            exit;
        }

        $uploadDir = PUBLIC_PATH . '/uploads/news/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = uniqid('news_') . '.' . $ext;
        $filepath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            echo json_encode([
                'success' => true,
                'url'     => url('uploads/news/' . $filename)
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Lưu ảnh thất bại']);
        }
        exit;
    }

    // ── Cập nhật Banner ──────────────────────────────────────────

    public function updateBanner(): void
    {
        $this->requireRole(ROLE_ADMIN);
        if (empty($_FILES['banner_file']) || $_FILES['banner_file']['error'] !== UPLOAD_ERR_OK) {
            $this->session->flash('error', 'Upload ảnh thất bại.');
            $this->redirect('admin/news');
            return;
        }

        $file = $_FILES['banner_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $this->session->flash('error', 'Chỉ hỗ trợ ảnh JPG, PNG, GIF, WebP.');
            $this->redirect('admin/news');
            return;
        }

        if ($file['size'] > 5 * 1024 * 1024) { // 5MB
            $this->session->flash('error', 'Ảnh không được vượt quá 5MB.');
            $this->redirect('admin/news');
            return;
        }

        $uploadDir = PUBLIC_PATH . '/default_images/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filepath = $uploadDir . 'tin-tuc.png';

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            $this->session->flash('success', 'Đã cập nhật banner trang tin tức thành công.');
        } else {
            $this->session->flash('error', 'Lưu ảnh thất bại.');
        }

        $this->redirect('admin/news');
    }

    // ── Helpers ──────────────────────────────────────────────────

    private function collectFormData(): array
    {
        $accessType = $this->input('access_type', 'public');
        if (!in_array($accessType, ['public', 'student', 'internal'])) {
            $accessType = !empty($_POST['is_internal']) ? 'internal' : 'public';
        }
        $isInternal = ($accessType === 'internal') ? 1 : 0;

        return [
            'title'       => trim($this->input('title', '')),
            'summary'     => trim($this->input('summary', '')),
            'content'     => trim($_POST['content'] ?? ''),
            'thumbnail'   => trim($this->input('thumbnail', '')),
            'category'    => $this->input('category', 'Tin tức'),
            'access_type' => $accessType,
            'is_internal' => $isInternal,
            'status'      => $this->input('status', 'draft'),
            'creator_type'=> $this->input('creator_type', 'system'),
        ];
    }

    private function handleThumbnailUpload(array $file): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            return null;
        }

        if ($file['size'] > 5 * 1024 * 1024) { // 5MB
            return null;
        }

        $uploadDir = PUBLIC_PATH . '/uploads/news/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = uniqid('news_') . '.' . $ext;
        $filepath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return 'uploads/news/' . $filename;
        }

        return null;
    }

    private function getThumbnailUploadError(array $file): string
    {
        return match ((int)($file['error'] ?? UPLOAD_ERR_NO_FILE)) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ảnh vượt quá giới hạn kích thước cho phép.',
            UPLOAD_ERR_PARTIAL => 'Ảnh chỉ được tải lên một phần. Vui lòng thử lại.',
            UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE => 'Không thể lưu ảnh trên máy chủ.',
            UPLOAD_ERR_NO_FILE => 'Vui lòng chọn ảnh đại diện.',
            default => 'Upload ảnh thất bại.',
        };
    }

    private function validateNews(array $data): array
    {
        $errors = [];

        if (mb_strlen($data['title']) < 3) {
            $errors['title'] = 'Tiêu đề phải có ít nhất 3 ký tự.';
        }

        if ($data['summary'] !== '' && mb_strlen($data['summary']) < 10) {
            $errors['summary'] = 'Tóm tắt phải có ít nhất 10 ký tự.';
        }

        if (mb_strlen($data['content']) < 20) {
            $errors['content'] = 'Nội dung phải có ít nhất 20 ký tự.';
        }

        if (!in_array($data['category'], ['Tin tức', 'IELTS', 'Sự kiện', 'Khác'])) {
            $errors['category'] = 'Danh mục không hợp lệ.';
        }

        if (!in_array($data['access_type'], ['public', 'student', 'internal'])) {
            $errors['access_type'] = 'Loại tin tức không hợp lệ.';
        }

        if (!in_array($data['status'], ['draft', 'published'])) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }

        return $errors;
    }

    private function generateSlug(string $title): string
    {
        return slugify($title);
    }

    public function uploadFile(): void
    {
        header('Content-Type: application/json');

        if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Upload file thất bại']);
            exit;
        }

        $file = $_FILES['file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, ['pdf', 'doc', 'docx'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Chỉ hỗ trợ file PDF, DOC, DOCX']);
            exit;
        }

        if ($file['size'] > 10 * 1024 * 1024) { // 10MB
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'File không được vượt quá 10MB']);
            exit;
        }

        $uploadDir = PUBLIC_PATH . '/uploads/news_files/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = uniqid('file_') . '.' . $ext;
        $filepath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            echo json_encode([
                'success' => true,
                'url'     => url('uploads/news_files/' . $filename)
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Lưu file thất bại']);
        }
        exit;
    }
}