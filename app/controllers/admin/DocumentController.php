<?php
class DocumentController extends Controller
{
    private const PER_PAGE = 15;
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

        $currentUser = $this->session->currentUser();
        // getFilteredDocumentsForManagement signature: $keyword, $status, $category, $date, $creatorIds, $creatorRoles, $updatedTime, $updatedUnit, $currentUserId, $isInternal
        $documents = $this->documentModel->getFilteredDocumentsForManagement(
            $keyword, $status, $category, $date, $creatorIds, $creatorRoles, $updatedTime, $updatedUnit, $currentUser['id'], $isInternal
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
        ], 'admin');
    }

    public function create(): void
    {
        $this->requireRole(ROLE_ADMIN);
        $this->view('admin/documents/create', [
            'title'       => 'Thêm Tài Liệu',
            'currentUser' => $this->session->currentUser(),
            'old'         => $_SESSION['_old_input'] ?? [],
            'errors'      => $_SESSION['_errors'] ?? [],
        ], 'admin');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function store(): void
    {
        $this->requireRole(ROLE_ADMIN);
        $data = $this->collectFormData();
        $errors = $this->validateDocument($data);

        if (!empty($errors)) {
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('admin/documents/create');
            return;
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

        $slug = $this->generateSlug($data['title']);
        
        $currentUser = $this->session->currentUser();
        $newId = $this->documentModel->create([
            'title'      => $data['title'],
            'slug'       => $slug,
            'summary'    => $data['summary'],
            'content'    => $data['content'],
            'thumbnail'  => $data['thumbnail'],
            'category'   => $data['category'],
            'is_internal'=> $data['is_internal'],
            'file_path'  => $data['file_path'],
            'status'     => $data['status'],
            'created_by' => ($data['creator_type'] ?? 'system') === 'admin' ? $currentUser['id'] : null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        audit_log(
            'DOCUMENT_CREATE',
            'Document',
            "Tải lên/Tạo tài liệu mới: {$data['title']} (Nội bộ: " . ($data['is_internal'] ? 'Có' : 'Không') . ")",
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

        $this->view('admin/documents/edit', [
            'title'       => $isViewMode ? 'Xem Tài Liệu' : 'Sửa Tài Liệu',
            'currentUser' => $this->session->currentUser(),
            'document'    => $document,
            'old'         => $_SESSION['_old_input'] ?? $document,
            'errors'      => $_SESSION['_errors'] ?? [],
            'isViewMode'  => $isViewMode,
        ], 'admin');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function update(string $id): void
    {
        $this->requireRole(ROLE_ADMIN);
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

        if (!empty($_FILES['thumbnail_file']['name'])) {
            $data['thumbnail'] = $this->handleFileUpload($_FILES['thumbnail_file'], 'images', 'doc_thumb_');
        }

        if (!empty($_FILES['attachment_file']['name'])) {
            $uploadedPath = $this->handleFileUpload($_FILES['attachment_file'], 'files', 'file_');
            if ($uploadedPath) {
                $data['file_path'] = $uploadedPath;
            }
        }

        $updateData = [
            'title'      => $data['title'],
            'summary'    => $data['summary'],
            'content'    => $data['content'],
            'category'   => $data['category'],
            'is_internal'=> $data['is_internal'],
            'file_path'  => $data['file_path'],
            'status'     => $data['status'],
            'created_by' => ($data['creator_type'] ?? 'system') === 'admin' ? $currentUser['id'] : null,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if (!empty($data['thumbnail'])) {
            $updateData['thumbnail'] = $data['thumbnail'];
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
        return [
            'title'     => trim($this->input('title', '')),
            'summary'   => trim($this->input('summary', '')),
            'content'    => trim($_POST['content'] ?? ''),
            'thumbnail'  => trim($this->input('thumbnail', '')),
            'file_path'  => trim($this->input('file_path', '')),
            'category'   => $this->input('category', 'tai-lieu'),
            'is_internal'=> isset($_POST['is_internal']) ? 1 : 0,
            'status'     => $this->input('status', 'draft'),
            'creator_type' => $this->input('creator_type', 'system'),
        ];
    }

    private function handleFileUpload(array $file, string $subFolder, string $prefix): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) return null;
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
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

    private function validateDocument(array $data): array
    {
        $errors = [];
        if (mb_strlen($data['title']) < 3) $errors['title'] = 'Tiêu đề phải từ 3 ký tự trở lên.';
        if (!in_array($data['category'], ['tai-lieu', 'video', 'game'])) {
            $errors['category'] = 'Danh mục lựa chọn không chính xác.';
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