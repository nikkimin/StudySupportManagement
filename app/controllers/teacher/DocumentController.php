<?php
/**
 * Teacher\DocumentController — Quản lý kho tài liệu dành cho Giảng viên
 */
class DocumentController extends Controller
{
    private const PER_PAGE = 15;
    private DocumentModel $documentModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN);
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
        $documents = $this->documentModel->getFilteredDocumentsForManagement(
            $keyword, $status, $category, $date, $creatorIds, $creatorRoles, $updatedTime, $updatedUnit, $currentUser['id'], $isInternal
        );
        $total = count($documents);

        $perPage = self::PER_PAGE;
        $documents = array_slice($documents, ($page - 1) * $perPage, $perPage);

        require_once __DIR__ . '/../../models/UserModel.php';
        $userModel = new UserModel();
        $creators = $userModel->getAdminsAndTeachers();

        $this->view('teacher/documents/index', [
            'title'        => 'Kho Tài Liệu',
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
        ], 'teacher');
    }

    public function create(): void
    {
        $this->view('teacher/documents/create', [
            'title'       => 'Thêm Tài Liệu Mới',
            'currentUser' => $this->session->currentUser(),
            'old'         => $_SESSION['_old_input'] ?? [],
            'errors'      => $_SESSION['_errors'] ?? [],
        ], 'teacher');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function store(): void
    {
        $data = $this->collectFormData();
        $errors = $this->validateDocument($data);

        if (!empty($errors)) {
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('teacher/documents/create');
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
            'created_by' => $currentUser['id'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        audit_log(
            'DOCUMENT_CREATE',
            'Document',
            "Giảng viên tạo tài liệu mới: {$data['title']}",
            'Document',
            (string)$newId,
            null,
            $data
        );

        $this->session->flash('success', 'Đã tạo tài liệu "' . e($data['title']) . '" thành công!');
        $this->redirect('teacher/documents');
    }

    public function edit(string $id): void
    {
        $currentUser = $this->session->currentUser();
        $document = $this->documentModel->find((int) $id);
        if (!$document) {
            $this->session->flash('error', 'Không tìm thấy tài liệu.');
            $this->redirect('teacher/documents');
            return;
        }

        $isViewMode = ($_GET['view'] ?? '') === '1';

        $this->view('teacher/documents/edit', [
            'title'       => $isViewMode ? 'Xem Tài Liệu' : 'Chỉnh Sửa Tài Liệu',
            'currentUser' => $currentUser,
            'document'    => $document,
            'old'         => $_SESSION['_old_input'] ?? $document,
            'errors'      => $_SESSION['_errors'] ?? [],
            'isViewMode'  => $isViewMode,
        ], 'teacher');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function update(string $id): void
    {
        $currentUser = $this->session->currentUser();
        $document = $this->documentModel->find((int) $id);
        if (!$document) {
            $this->session->flash('error', 'Không tìm thấy tài liệu.');
            $this->redirect('teacher/documents');
            return;
        }

        $data = $this->collectFormData();
        $errors = $this->validateDocument($data);

        if (!empty($errors)) {
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('teacher/documents/edit/' . $id);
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
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if (!empty($data['thumbnail'])) {
            $updateData['thumbnail'] = $data['thumbnail'];
        }

        $this->documentModel->update((int) $id, $updateData);

        audit_log(
            'DOCUMENT_UPDATE',
            'Document',
            "Giảng viên cập nhật tài liệu: {$data['title']} (ID: {$id})",
            'Document',
            (string)$id,
            null,
            $updateData
        );

        $this->session->flash('success', 'Đã cập nhật tài liệu "' . e($data['title']) . '".');
        $this->redirect('teacher/documents');
    }

    public function destroy(string $id): void
    {
        $currentUser = $this->session->currentUser();
        $document = $this->documentModel->find((int) $id);
        if (!$document) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Không tìm thấy tài liệu.']);
                exit;
            }
            $this->session->flash('error', 'Không tìm thấy tài liệu.');
            $this->redirect('teacher/documents');
            return;
        }

        audit_log(
            'DOCUMENT_DELETE',
            'Document',
            "Giảng viên xóa tài liệu: {$document['title']} (ID: {$id})",
            'Document',
            (string)$id,
            null,
            null
        );

        $this->documentModel->delete((int) $id);
        
        if ($this->isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Đã xóa tài liệu "' . e($document['title']) . '".']);
            exit;
        }
        
        $this->session->flash('success', 'Đã xóa tài liệu "' . e($document['title']) . '".');
        $this->redirect('teacher/documents');
    }

    private function collectFormData(): array
    {
        return [
            'title'      => trim($this->input('title', '')),
            'summary'    => trim($this->input('summary', '')),
            'content'    => trim($_POST['content'] ?? ''),
            'thumbnail'  => trim($this->input('thumbnail', '')),
            'file_path'  => trim($this->input('file_path', '')),
            'category'   => $this->input('category', 'tai-lieu'),
            'is_internal'=> isset($_POST['is_internal']) ? 1 : 0,
            'status'     => $this->input('status', 'draft'),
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
            echo json_encode(['success' => false, 'message' => 'Không tìm thấy file hoặc file bị lỗi.']);
            exit;
        }

        $file = $_FILES['image'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Định dạng ảnh không hợp lệ.']);
            exit;
        }

        $uploadedRelativePath = $this->handleFileUpload($file, 'editor', 'doc_editor_');
        if ($uploadedRelativePath) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'url' => url($uploadedRelativePath)]);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Không thể lưu file ảnh.']);
        }
        exit;
    }
}
