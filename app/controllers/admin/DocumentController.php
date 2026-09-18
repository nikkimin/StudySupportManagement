<?php
class DocumentController extends Controller
{
    private const PER_PAGE = 20;
    private DocumentModel $documentModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->documentModel = new DocumentModel();
    }

    public function index(): void
    {
        $keyword      = trim($_GET['keyword'] ?? '');
        $category     = $_GET['category'] ?? [];
        $status       = $_GET['status'] ?? [];
        $date         = $_GET['date'] ?? '';
        if (isset($_GET['date_enabled']) && $date === '') $date = 'empty';
        $creatorIds   = $_GET['creator_ids'] ?? [];
        $creatorRoles = $_GET['creator_roles'] ?? [];
        $updatedTime  = (int)($_GET['updated_time'] ?? 0);
        $updatedUnit  = trim($_GET['updated_unit'] ?? 'DAY');
        $page         = max(1, (int) ($_GET['page'] ?? 1));
        $isInternal   = isset($_GET['is_internal']) ? 1 : 0;
        $accessType   = $_GET['access_type'] ?? '';

        $currentUser = $this->session->currentUser();
        // getFilteredDocumentsForManagement signature: $keyword, $status, $category, $date, $creatorIds, $creatorRoles, $updatedTime, $updatedUnit, $currentUserId, $isInternal, $accessType
        $documents = $this->documentModel->getFilteredDocumentsForManagement(
            $keyword, $status, $category, $date, $creatorIds, $creatorRoles, $updatedTime, $updatedUnit, $currentUser['id'], $isInternal, $accessType
        );
        $total = count($documents);

        $perPage = self::PER_PAGE;
        $documents = array_slice($documents, ($page - 1) * $perPage, $perPage);

        // Fetch list of potential creators for the filter dropdown
        require_once __DIR__ . '/../../models/UserModel.php';
        $userModel = new UserModel();
        $creators = $userModel->getAdminsAndTeachers();

        $this->view('admin/documents/index', [
            'title'        => 'Quản lý Tài liệu',
            'currentUser'  => $currentUser,
            'documents'    => $documents,
            'keyword'      => $keyword,
            'category'     => $category,
            'status'       => $status,
            'date'         => $date,
            'creatorIds'   => $creatorIds,
            'creatorRoles' => $creatorRoles,
            'updatedTime'  => $updatedTime,
            'updatedUnit'  => $updatedUnit,
            'creators'     => $creators,
            'page'         => $page,
            'perPage'      => $perPage,
            'total'        => $total,
            'totalPages'   => (int) ceil($total / $perPage),
            'isInternal'   => $isInternal,
            'accessType'   => $accessType,
        ], 'admin');
    }

    public function create(): void
    {
        $this->requireRole(ROLE_ADMIN);

        require_once __DIR__ . '/../../models/QuizModel.php';
        $quizModel = new QuizModel();

        $this->view('admin/documents/create', [
            'title'       => 'Thêm Tài Liệu',
            'currentUser' => $this->session->currentUser(),
            'quizzes'     => $quizModel->all('title', 'ASC'),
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
            $this->redirect('admin/documents/create');
            return;
        }
        $data = $this->collectFormData();
        $errors = $this->validateDocument($data, true);

        if (!empty($errors)) {
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('admin/documents/create');
            return;
        }

        // Xử lý preset ảnh tài liệu từ thư viện nếu có
        if (!empty($data['thumbnail'])) {
            $cleanPreset = ltrim(urldecode($data['thumbnail']), '/');
            if (str_starts_with($cleanPreset, 'library_images/')) {
                $isAllowedPreset = (
                    str_starts_with($cleanPreset, 'library_images/documents/') ||
                    str_starts_with($cleanPreset, 'library_images/work_sheet_image/')
                ) && file_exists(BASE_PATH . '/public/' . $cleanPreset);
                $data['thumbnail'] = $isAllowedPreset ? $cleanPreset : null;
            }
        }

        if (!empty($_FILES['thumbnail_file']['name'])) {
            $data['thumbnail'] = $this->handleFileUpload($_FILES['thumbnail_file'], 'images', 'doc_thumb_');
        }

        if (!empty($_FILES['attachment_file']['name'])) {
            $uploadedPath = $this->handleFileUpload($_FILES['attachment_file'], 'files', 'file_');
            if ($uploadedPath) {
                $data['file_path'] = $uploadedPath;
            }
        }

        if (!empty($_FILES['audio_file']['name'])) {
            $uploadedAudio = $this->handleFileUpload($_FILES['audio_file'], 'audio', 'doc_audio_');
            if ($uploadedAudio) {
                $data['audio_url'] = $uploadedAudio;
            }
        }

        $slug = $this->generateSlug($data['title']);
        
        $currentUser = $this->session->currentUser();
        $newId = $this->documentModel->create([
            'title'            => $data['title'],
            'slug'             => $slug,
            'summary'          => $data['summary'],
            'content'          => $data['content'],
            'thumbnail'        => $data['thumbnail'],
            'category'         => $data['category'],
            'access_type'      => $data['access_type'],
            'is_internal'      => $data['is_internal'],
            'file_path'        => $data['file_path'],
            'duration_minutes' => $data['duration_minutes'],
            'audio_url'        => $data['audio_url'],
            'total_questions'  => $data['total_questions'],
            'answer_keys'      => $data['answer_keys'],
            'writing_guide'    => $data['writing_guide'],
            'quiz_id'          => $data['quiz_id'],
            'status'           => $data['status'],
            'created_by'       => ($data['creator_type'] ?? 'system') === 'admin' ? $currentUser['id'] : null,
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        audit_log(
            'DOCUMENT_CREATE',
            'Document',
            "Tải lên/Tạo tài liệu mới: {$data['title']} (Loại: {$data['access_type']}, Danh mục: {$data['category']})",
            'Document',
            (string)$newId,
            null,
            $data
        );

        $this->session->flash('success', 'Đã tạo tài liệu "' . e($data['title']) . '" thành công!');
        $this->redirect('admin/documents');
    }

    public function edit(string $id): void
    {
        $currentUser = $this->session->currentUser();
        $isViewMode = ($_GET['view'] ?? '') === '1' || (($currentUser['role'] ?? '') === ROLE_MANAGER);
        $document = $this->documentModel->find((int) $id);
        if (!$document || ($document['status'] === 'draft' && $document['created_by'] != $currentUser['id'])) {
            $this->session->flash('error', 'Không tìm thấy tài liệu.');
            $this->redirect('admin/documents');
            return;
        }

        require_once __DIR__ . '/../../models/QuizModel.php';
        $quizModel = new QuizModel();
        $quizzes = $quizModel->all('title', 'ASC');

        $this->view('admin/documents/edit', [
            'title'       => $isViewMode ? 'Xem Tài Liệu' : 'Sửa Tài Liệu',
            'currentUser' => $currentUser,
            'document'    => $document,
            'quizzes'     => $quizzes,
            'old'         => $_SESSION['_old_input'] ?? $document,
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
            $this->redirect('admin/documents/edit/' . $id);
            return;
        }
        $currentUser = $this->session->currentUser();
        $document = $this->documentModel->find((int) $id);
        if (!$document || ($document['status'] === 'draft' && $document['created_by'] != $currentUser['id'])) {
            $this->session->flash('error', 'Không tìm thấy tài liệu.');
            $this->redirect('admin/documents');
            return;
        }

        $data = $this->collectFormData();
        $errors = $this->validateDocument($data);

        if (!empty($errors)) {
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('admin/documents/edit/' . $id);
            return;
        }

        // Xử lý preset ảnh tài liệu từ thư viện nếu có
        if (!empty($data['thumbnail'])) {
            $cleanPreset = ltrim(urldecode($data['thumbnail']), '/');
            if (str_starts_with($cleanPreset, 'library_images/')) {
                $isAllowedPreset = (
                    str_starts_with($cleanPreset, 'library_images/documents/') ||
                    str_starts_with($cleanPreset, 'library_images/work_sheet_image/')
                ) && file_exists(BASE_PATH . '/public/' . $cleanPreset);
                $data['thumbnail'] = $isAllowedPreset ? $cleanPreset : ($document['thumbnail'] ?? null);
            }
        }

        if (!empty($_FILES['thumbnail_file']['name'])) {
            $data['thumbnail'] = $this->handleFileUpload($_FILES['thumbnail_file'], 'images', 'doc_thumb_');
        }

        if (!empty($_FILES['attachment_file']['name'])) {
            $uploadedPath = $this->handleFileUpload($_FILES['attachment_file'], 'files', 'file_');
            if ($uploadedPath) {
                $data['file_path'] = $uploadedPath;
            }
        }

        if (!empty($_FILES['audio_file']['name'])) {
            $uploadedAudio = $this->handleFileUpload($_FILES['audio_file'], 'audio', 'doc_audio_');
            if ($uploadedAudio) {
                $data['audio_url'] = $uploadedAudio;
            }
        }

        $updateData = [
            'title'            => $data['title'],
            'summary'          => $data['summary'],
            'content'          => $data['content'],
            'category'         => $data['category'],
            'access_type'      => $data['access_type'],
            'is_internal'      => $data['is_internal'],
            'file_path'        => $data['file_path'],
            'duration_minutes' => $data['duration_minutes'],
            'total_questions'  => $data['total_questions'],
            'answer_keys'      => $data['answer_keys'],
            'writing_guide'    => $data['writing_guide'],
            'quiz_id'          => $data['quiz_id'],
            'status'           => $data['status'],
            'created_by'       => ($data['creator_type'] ?? 'system') === 'admin' ? $currentUser['id'] : null,
            'updated_at'       => date('Y-m-d H:i:s'),
        ];

        if (!empty($data['thumbnail'])) {
            $updateData['thumbnail'] = $data['thumbnail'];
        }
        if (!empty($data['audio_url'])) {
            $updateData['audio_url'] = $data['audio_url'];
        }

        $diff = AuditLogger::diff($document, $updateData);

        $this->documentModel->update((int) $id, $updateData);

        audit_log(
            'DOCUMENT_UPDATE',
            'Document',
            "Cập nhật tài liệu: {$data['title']} (ID: {$id})",
            'Document',
            (string)$id,
            $diff['old'],
            $diff['new']
        );

        $this->session->flash('success', 'Đã cập nhật tài liệu "' . e($data['title']) . '".');
        $this->redirect('admin/documents');
    }

    public function destroy(string $id): void
    {
        $this->requireRole(ROLE_ADMIN);
        if (!$this->verifyCsrf()) {
            if ($this->isAjaxRequest()) {
                $this->json(['success' => false, 'message' => 'Phiên làm việc hết hạn.'], 419);
                return;
            }
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/documents');
            return;
        }
        $currentUser = $this->session->currentUser();
        $document = $this->documentModel->find((int) $id);
        if (!$document || ($document['status'] === 'draft' && $document['created_by'] != $currentUser['id'])) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Không tìm thấy tài liệu.']);
                exit;
            }
            $this->session->flash('error', 'Không tìm thấy tài liệu.');
            $this->redirect('admin/documents');
            return;
        }

        audit_log(
            'DOCUMENT_DELETE',
            'Document',
            "Xóa tài liệu: {$document['title']} (ID: {$id})",
            'Document',
            (string)$id,
            ['title' => $document['title'], 'file_path' => $document['file_path']],
            null
        );

        $this->documentModel->delete((int) $id);
        
        if ($this->isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Đã xóa tài liệu "' . e($document['title']) . '".']);
            exit;
        }
        
        $this->session->flash('success', 'Đã xóa tài liệu "' . e($document['title']) . '".');
        $this->redirect('admin/documents');
    }


    private function collectFormData(): array
    {
        $accessType = $this->input('access_type', 'public');
        if (!in_array($accessType, ['public', 'student', 'internal'])) {
            $accessType = !empty($_POST['is_internal']) ? 'internal' : 'public';
        }
        $isInternal = ($accessType === 'internal') ? 1 : 0;

        return [
            'title'            => trim($this->input('title', '')),
            'summary'          => trim($this->input('summary', '')),
            'content'          => trim($_POST['content'] ?? ''),
            'thumbnail'        => trim($this->input('thumbnail', '')),
            'file_path'        => trim($this->input('file_path', '')),
            'category'         => $this->input('category', 'tai-lieu'),
            'access_type'      => $accessType,
            'is_internal'      => $isInternal,
            'duration_minutes' => (int)$this->input('duration_minutes', 0),
            'total_questions'  => (int)$this->input('total_questions', 0),
            'audio_url'        => trim($this->input('audio_url', '')),
            'answer_keys'      => trim($_POST['answer_keys'] ?? ''),
            'writing_guide'    => trim($_POST['writing_guide'] ?? ''),
            'quiz_id'          => !empty($_POST['quiz_id']) ? (int)$_POST['quiz_id'] : null,
            'status'           => $this->input('status', 'draft'),
            'creator_type'     => $this->input('creator_type', 'system'),
        ];
    }

    private function handleFileUpload(array $file, string $subFolder, string $prefix): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) return null;
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        $allowedExtensions = [
            'images' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'files'  => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar', 'txt'],
            'audio'  => ['mp3', 'wav', 'ogg', 'm4a', 'aac'],
            'editor' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx']
        ];
        $validExts = $allowedExtensions[$subFolder] ?? ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'mp3'];
        if (!in_array($ext, $validExts, true)) {
            return null;
        }

        $uploadDir = PUBLIC_PATH . "/uploads/documents/{$subFolder}/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = uniqid($prefix) . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return "uploads/documents/{$subFolder}/" . $filename;
        }
        return null;
    }

    private function validateDocument(array $data, bool $isCreate = false): array
    {
        $errors = [];
        if (mb_strlen($data['title']) < 3) $errors['title'] = 'Tiêu đề phải từ 3 ký tự trở lên.';
        $validCategories = $isCreate
            ? ['tai-lieu', 'bieu-mau', 'bo-de-r', 'bo-de-l', 'bo-de-w', 'bo-de-s']
            : ['tai-lieu', 'bieu-mau', 'bo-de-r', 'bo-de-l', 'bo-de-w', 'bo-de-s', 'video', 'game'];
        if (!in_array($data['category'], $validCategories)) {
            $errors['category'] = 'Danh mục lựa chọn không chính xác.';
        }
        if ($isCreate && in_array($data['category'], ['bo-de-r', 'bo-de-l', 'bo-de-w'], true) && empty($data['quiz_id'])) {
            $errors['quiz_id'] = 'Vui lòng chọn đề để đồng bộ cho danh mục mô phỏng.';
        }
        if (!in_array($data['access_type'], ['public', 'student', 'internal'])) {
            $errors['access_type'] = 'Loại tài liệu không chính xác.';
        }
        return $errors;
    }

    private function generateSlug(string $title): string
    {
        return slugify($title);
    }
    
    public function uploadImage(): void
    {

        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Không tìm thấy file hoặc file tải lên bị lỗi.'
            ]);
            return;
        }

        $file = $_FILES['image'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        // 2. Kiểm tra định dạng file ảnh hợp lệ
        if (!in_array($file['type'], $allowedTypes)) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Định dạng file không hợp lệ. Chỉ chấp nhận tệp JPG, PNG, GIF, WEBP.'
            ]);
            return;
        }


        $uploadedRelativePath = $this->handleFileUpload($file, 'editor', 'doc_editor_');

        if ($uploadedRelativePath) {
            $baseUrl = url($uploadedRelativePath); 

            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'url'     => $baseUrl
            ]);
        } else {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Không thể lưu file ảnh vào thư mục server.'
            ]);
        }
    }

    public function uploadFile(): void
    {
        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Không tìm thấy file hoặc file tải lên bị lỗi.'
            ]);
            return;
        }

        $file = $_FILES['file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ['pdf', 'doc', 'docx'])) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Định dạng file không hợp lệ. Chỉ chấp nhận tệp PDF, DOC, DOCX.'
            ]);
            return;
        }

        $uploadedRelativePath = $this->handleFileUpload($file, 'editor', 'doc_editor_file_');

        if ($uploadedRelativePath) {
            $baseUrl = url($uploadedRelativePath); 
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'url'     => $baseUrl
            ]);
        } else {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Không thể lưu file vào thư mục server.'
            ]);
        }
    }
}