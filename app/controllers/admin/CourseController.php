<?php
class CourseController extends Controller
{
    private const PER_PAGE      = 20;
    private const VALID_STATUS  = ['draft', 'active', 'inactive'];

    private CourseModel $courseModel;
    private UserModel   $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->courseModel = new CourseModel();
        $this->userModel   = new UserModel();
    }


    public function index(): void
    {
        $keyword = trim($_GET['search'] ?? '');
        $level   = $_GET['level']  ?? [];
        $status  = $_GET['status'] ?? [];
        $priceRange  = trim($_GET['price_range'] ?? '');
        $maxStudent  = (int)($_GET['max_student'] ?? 0);
        $sort    = $_GET['sort']   ?? 'newest';
        $page    = max(1, (int) ($_GET['page'] ?? 1));

        $allCourses = $this->courseModel->getFiltered($keyword, $status, '', $priceRange, $maxStudent, $sort);

        foreach ($allCourses as &$c) {
            if (!isset($c['student_count'])) {
                $c['student_count'] = $this->courseModel->countStudents((int) $c['id']);
            }
        }
        unset($c);

        $total      = count($allCourses);
        $perPage    = self::PER_PAGE;
        $totalPages = (int) ceil($total / $perPage);
        $courses    = array_slice($allCourses, ($page - 1) * $perPage, $perPage);

        $stats = $this->courseModel->getStats();

        $this->view('admin/courses/index', [
            'title'       => 'Chương trình Khóa học',
            'currentUser' => $this->session->currentUser(),
            'courses'     => $courses,
            'stats'       => $stats,
            'keyword'     => $keyword,
            'status'      => $status,
            'priceRange'  => $priceRange,
            'maxStudent'  => $maxStudent,
            'sort'        => $sort,
            'page'        => $page,
            'perPage'     => $perPage,
            'total'       => $total,
            'totalPages'  => $totalPages,
        ], 'admin');
    }


    public function create(): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->view('admin/courses/create', [
            'title'       => 'Thêm khóa học',
            'currentUser' => $this->session->currentUser(),
            'old'         => $_SESSION['_old_input'] ?? [],
            'errors'      => $_SESSION['_errors']    ?? [],
        ], 'admin');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function store(): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/courses/create');
            return;
        }
        $data   = $this->collectFormData();
        $errors = $this->validateCourse($data);

        // Xử lý ảnh thumbnail (upload từ file hoặc chọn từ thư viện có sẵn)
        $thumbnail = null;
        if (!empty($data['thumbnail'])) {
            $cleanPreset = ltrim($data['thumbnail'], '/');
            if (str_starts_with($cleanPreset, 'library_images/courses/') && file_exists(BASE_PATH . '/public/' . $cleanPreset)) {
                $thumbnail = $cleanPreset;
            }
        }
        if (isset($_FILES['thumbnail_file']) && $_FILES['thumbnail_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = $this->handleThumbnailUpload($_FILES['thumbnail_file']);
            if ($uploaded) {
                $thumbnail = $uploaded;
            } else {
                $errors['thumbnail'] = 'Ảnh khóa học không hợp lệ hoặc quá kích thước (tối đa 10MB).';
            }
        }

        if (!empty($errors)) {
            $this->flashErrors($errors);
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('admin/courses/create');
            return;
        }

        $currentUser = $this->session->currentUser();
        $payload = [
            'name'        => $data['name'],
            'description' => $data['description'] ?: null,
            'thumbnail'   => $thumbnail,
            'entry_score' => $data['entry_score'] ?: null,
            'target_score'=> $data['target_score'] ?: null,
            'price'       => $data['price'],
            'duration'    => $data['duration'] ?: null,
            'status'      => $data['status'],
            'created_at'  => date('Y-m-d H:i:s'),
        ];

        if (($currentUser['role'] ?? '') === ROLE_ADMIN) {
            $changeModel = new ChangeRequestModel();
            $title = "Thêm khóa học mới: " . $data['name'];
            $changeModel->createRequest(
                ChangeRequestModel::ENTITY_COURSE,
                ChangeRequestModel::ACTION_CREATE,
                null,
                $title,
                null,
                $payload,
                null,
                (int)$currentUser['id'],
                $currentUser['full_name'] ?? 'Admin'
            );
            $this->session->flash('success', 'Yêu cầu thêm mới khóa học đã được gửi và đang chờ Manager phê duyệt.');
            $this->redirect('admin/courses');
            return;
        }

        $newId = $this->courseModel->create($payload);

        audit_log(
            'COURSE_CREATE',
            'Course',
            "Tạo mới khóa học: {$data['name']} (Giá: " . formatCurrency($data['price']) . ")",
            'Course',
            (string)$newId,
            null,
            $data
        );

        $this->session->flash('success', 'Đã tạo khóa học "' . e($data['name']) . '" thành công!');
        $this->redirect('admin/courses');
    }


    public function edit(string $id): void
    {
        $currentUser = $this->session->currentUser();
        $isManager = ($currentUser['role'] ?? '') === ROLE_MANAGER;
        $isViewMode = $isManager || ($_GET['view'] ?? '') === '1';

        if (!$isViewMode) {
            $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        }

        $course = $this->findOr404((int) $id);

        $this->view('admin/courses/create', [
            'title'       => $isViewMode ? 'Xem khóa học' : 'Sửa khóa học',
            'currentUser' => $currentUser,
            'course'      => $course,
            'old'         => $_SESSION['_old_input'] ?? $course,
            'errors'      => $_SESSION['_errors']    ?? [],
            'isViewMode'  => $isViewMode,
        ], 'admin');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function update(string $id): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/courses/edit/' . $id);
            return;
        }
        $course = $this->findOr404((int) $id);
        $data   = $this->collectFormData();
        $errors = $this->validateCourse($data);

        // Xử lý ảnh thumbnail (upload từ file hoặc chọn từ thư viện có sẵn)
        $thumbnail = $course['thumbnail'] ?? null;
        if (!empty($data['thumbnail'])) {
            $cleanPreset = ltrim($data['thumbnail'], '/');
            if (str_starts_with($cleanPreset, 'library_images/courses/') && file_exists(BASE_PATH . '/public/' . $cleanPreset)) {
                $thumbnail = $cleanPreset;
            }
        }
        if (isset($_FILES['thumbnail_file']) && $_FILES['thumbnail_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = $this->handleThumbnailUpload($_FILES['thumbnail_file']);
            if ($uploaded) {
                $thumbnail = $uploaded;
            } else {
                $errors['thumbnail'] = 'Ảnh khóa học không hợp lệ hoặc quá kích thước (tối đa 10MB).';
            }
        }

        if (!empty($errors)) {
            $this->flashErrors($errors);
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('admin/courses/edit/' . $id);
            return;
        }

        $updateData = [
            'name'        => $data['name'],
            'description' => $data['description'] ?: null,
            'thumbnail'   => $thumbnail,
            'entry_score' => $data['entry_score'] ?: null,
            'target_score'=> $data['target_score'] ?: null,
            'price'       => $data['price'],
            'duration'    => $data['duration'] ?: null,
            'status'      => $data['status'],
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        $currentUser = $this->session->currentUser();
        if (($currentUser['role'] ?? '') === ROLE_ADMIN) {
            $changeModel = new ChangeRequestModel();
            $title = "Cập nhật khóa học #" . $id . ": " . $data['name'];
            $changeModel->createRequest(
                ChangeRequestModel::ENTITY_COURSE,
                ChangeRequestModel::ACTION_UPDATE,
                (int)$id,
                $title,
                $course,
                $updateData,
                null,
                (int)$currentUser['id'],
                $currentUser['full_name'] ?? 'Admin'
            );
            $this->session->flash('success', 'Yêu cầu cập nhật khóa học đã được gửi và đang chờ Manager phê duyệt.');
            $this->redirect('admin/courses');
            return;
        }

        $diff = AuditLogger::diff($course, $updateData);

        $this->courseModel->update((int) $id, $updateData);

        audit_log(
            'COURSE_UPDATE',
            'Course',
            "Cập nhật khóa học: {$data['name']} (ID: {$id})",
            'Course',
            (string)$id,
            $diff['old'],
            $diff['new']
        );

        $this->session->flash('success', 'Đã cập nhật khóa học "' . e($data['name']) . '".');
        $this->redirect('admin/courses');
    }



    public function destroy(string $id): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/courses');
            return;
        }
        $course = $this->findOr404((int) $id);

        $studentCount = $this->courseModel->countStudents((int) $id);
        if ($studentCount > 0) {
            $this->session->flash('error',
                'Không thể xóa khóa học "' . e($course['name']) . '" vì đang có ' . $studentCount . ' học viên đăng ký.'
            );
            $this->redirect('admin/courses');
            return;
        }

        $currentUser = $this->session->currentUser();
        if (($currentUser['role'] ?? '') === ROLE_ADMIN) {
            $changeModel = new ChangeRequestModel();
            $title = "Xóa khóa học #" . $id . ": " . $course['name'];
            $changeModel->createRequest(
                ChangeRequestModel::ENTITY_COURSE,
                ChangeRequestModel::ACTION_DELETE,
                (int)$id,
                $title,
                $course,
                null,
                null,
                (int)$currentUser['id'],
                $currentUser['full_name'] ?? 'Admin'
            );
            $this->session->flash('success', 'Yêu cầu xóa khóa học đã được gửi và đang chờ Manager phê duyệt.');
            $this->redirect('admin/courses');
            return;
        }

        audit_log(
            'COURSE_DELETE',
            'Course',
            "Xóa khóa học: {$course['name']} (ID: {$id})",
            'Course',
            (string)$id,
            ['name' => $course['name'], 'price' => $course['price'], 'status' => $course['status']],
            null
        );

        $this->courseModel->delete((int) $id);
        $this->session->flash('success', 'Đã xóa khóa học "' . e($course['name']) . '".');
        $this->redirect('admin/courses');
    }


    private function collectFormData(): array
    {
        return [
            'name'        => trim($this->input('name', '')),
            'description' => trim($_POST['description'] ?? ''),
            'thumbnail'   => trim($this->input('thumbnail_preset', '')), // đường dẫn preset từ thư viện
            'entry_score' => trim($this->input('entry_score', '')),
            'target_score'=> trim($this->input('target_score', '')),
            'price'       => (float) str_replace(',', '', $this->input('price', '0')),
            'duration'    => (int) $this->input('duration', '0'),
            'status'      => $this->input('status', 'draft'),
        ];
    }

    private function handleThumbnailUpload(array $file): string|false
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return false;
        if (($file['size'] ?? 0) > 10 * 1024 * 1024) return false;
        if (!is_uploaded_file($file['tmp_name'] ?? '')) return false;

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) return false;

        $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
        $ext      = $extMap[$mime] ?? 'jpg';
        $filename = 'course_' . uniqid('', true) . '.' . $ext;
        $uploadDir = PUBLIC_PATH . '/uploads/courses/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $dest = $uploadDir . $filename;
        return move_uploaded_file($file['tmp_name'], $dest) ? 'uploads/courses/' . $filename : false;
    }

    private function validateCourse(array $data): array
    {
        $errors = [];

        if (mb_strlen($data['name']) < 3) {
            $errors['name'] = 'Tên khóa học phải có ít nhất 3 ký tự.';
        }

        if ($data['price'] < 0) {
            $errors['price'] = 'Học phí không được âm.';
        }

        if ($data['duration'] < 0) {
            $errors['duration'] = 'Số buổi học không được âm.';
        }

        if (!in_array($data['status'], self::VALID_STATUS, true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }

        return $errors;
    }

    private function flashErrors(array $errors): void
    {
        $list = '<ul class="mb-0 ps-3 mt-1">';
        foreach ($errors as $err) {
            $list .= '<li>' . htmlspecialchars($err, ENT_QUOTES, 'UTF-8') . '</li>';
        }
        $list .= '</ul>';
        $this->session->flash('error', 'Vui lòng kiểm tra lại thông tin:' . $list);
    }

    private function findOr404(int $id): array
    {
        $course = $this->courseModel->find($id);
        if (!$course) {
            $this->session->flash('error', 'Khóa học không tồn tại.');
            $this->redirect('admin/courses');
            exit;
        }
        return $course;
    }
}
