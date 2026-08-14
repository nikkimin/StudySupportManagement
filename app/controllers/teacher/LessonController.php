<?php
/**
 * Teacher\LessonController — Quản lý bài học
 *
 * Routes (đã có trong web.php):
 *  GET  teacher/lessons              → index()
 *  GET  teacher/lessons/create       → create()
 *  POST teacher/lessons/create       → store()
 *  GET  teacher/lessons/edit/{id}    → edit()
 *  POST teacher/lessons/edit/{id}    → update()
 *  POST teacher/lessons/delete/{id}  → destroy()
 */
class LessonController extends Controller
{
    private LessonModel        $lessonModel;
    private ClassModel         $classModel;
    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN);
        $this->lessonModel = new LessonModel();
        $this->classModel  = new ClassModel();
    }

    // ── Danh sách bài học ─────────────────────────────────────────

    public function index(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        
        // Lấy danh sách lớp của GV để filter
        $myClasses = $this->getAvailableClasses($teacherId);

        // Fetch all lessons for teacher or admin
        $lessons = $this->isAdmin() ? $this->lessonModel->getAllWithDetails() : $this->lessonModel->getByTeacher($teacherId);

        $classIds = (array)($_GET['class_ids'] ?? []);
        $status = (array)($_GET['status'] ?? []);

        if (!empty($classIds) || !empty($status)) {
            $lessons = array_filter($lessons, function($l) use ($classIds, $status) {
                $passClass = true;
                if (!empty($classIds)) {
                    $hasEmpty = in_array('empty', $classIds);
                    $cIds = array_filter($classIds, fn($c) => $c !== 'empty');
                    $lClass = (string)($l['class_id'] ?? '');
                    $passClass = in_array($lClass, $cIds) || ($hasEmpty && empty($lClass));
                }
                $passStatus = true;
                if (!empty($status)) {
                    $hasEmpty = in_array('empty', $status);
                    $sIds = array_filter($status, fn($s) => $s !== 'empty');
                    $lStatus = $l['status'] ?? 'upcoming';
                    $passStatus = in_array($lStatus, $sIds) || ($hasEmpty && empty($l['status']));
                }
                return $passClass && $passStatus;
            });
        }

        $this->view('teacher/lessons/index', [
            'title'        => 'Bài học',
            'currentUser'  => $this->session->currentUser(),
            'lessons'      => $lessons,
            'myClasses'    => $myClasses,
        ], $this->getLayout());
    }

    // ── Xem chi tiết bài học ─────────────────────────────────────

    public function show(string $id): void
    {
        $lesson = $this->findOr404((int) $id);
        $class  = $this->classModel->find((int) $lesson['class_id']);

        $this->view('teacher/lessons/show', [
            'title'       => $lesson['title'],
            'currentUser' => $this->session->currentUser(),
            'lesson'      => $lesson,
            'materials'   => $this->lessonModel->getMaterials((int) $id),
            'class'       => $class,
        ], $this->getLayout());
    }

    // ── Tạo bài học mới ──────────────────────────────────────────

    public function create(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $this->view('teacher/lessons/create', [
            'title'      => 'Tạo bài học mới',
            'currentUser'=> $this->session->currentUser(),
            'myClasses'  => $this->getAvailableClasses($teacherId),
            'old'        => $_SESSION['_old_input'] ?? [],
            'errors'     => $_SESSION['_errors']    ?? [],
        ], $this->getLayout());
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function store(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $data      = $this->collectFormData();
        $errors    = $this->validate($data);

        // Lấy danh sách class_ids từ form multi-checkbox
        $classIds = array_map('intval', $_POST['class_ids'] ?? []);
        $classIds = array_filter($classIds, fn($id) => $id > 0);
        $classIds = array_unique($classIds);

        if (empty($classIds)) {
            $errors['class_ids'] = 'Vui lòng chọn ít nhất một lớp học.';
        }

        // Kiểm tra tất cả lớp thuộc GV này
        $validClasses = [];
        foreach ($classIds as $cid) {
            $class = $this->classModel->find($cid);
            if (!$this->canAccessClass($class, $teacherId)) {
                $errors['class_ids'] = 'Một hoặc nhiều lớp học không hợp lệ.';
                break;
            }
            $validClasses[$cid] = $class;
        }

        if (!empty($errors)) {
            $this->flashErrors($errors);
            $_SESSION['_errors']    = $errors;
            $data['class_ids'] = $classIds;
            $_SESSION['_old_input'] = $data;
            $this->redirect('teacher/lessons/create');
            return;
        }

        // Tạo bài học cho từng lớp đã chọn
        $createdCount = 0;
        $firstLessonId = null;
        $firstMaterials = []; // Lưu thông tin file đã upload của lớp đầu tiên

        foreach ($validClasses as $cid => $class) {
            $orderNum = $this->lessonModel->nextOrderNum($cid);

            $lessonId = $this->lessonModel->create([
                'class_id'    => $cid,
                'course_id'   => $class['course_id'],
                'title'       => $data['title'],
                'content'     => $data['content'] ?: null,
                'video_url'   => $data['video_url'] ?: null,
                'order_num'   => $orderNum,
                'lesson_date' => $data['lesson_date'] ?: null,
                'status'      => $data['status'],
                'is_public'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);

            if ($firstLessonId === null) {
                // Lớp đầu tiên: upload file gốc bằng move_uploaded_file()
                $this->handleFileUploads((int) $lessonId);
                $firstLessonId = $lessonId;
                // Lưu lại danh sách materials vừa upload để copy cho các lớp sau
                $firstMaterials = $this->lessonModel->getMaterials((int) $lessonId);
            } else {
                // Các lớp sau: copy file từ lớp đầu tiên
                $this->copyMaterialsToLesson((int) $lessonId, $firstMaterials);
            }



            $createdCount++;
        }

        $msg = $createdCount > 1
            ? 'Đã tạo bài học "' . e($data['title']) . '" cho ' . $createdCount . ' lớp thành công!'
            : 'Đã tạo bài học "' . e($data['title']) . '" thành công!';

        $this->session->flash('success', $msg);
        $this->redirect('teacher/lessons');
    }

    // ── Sửa bài học ───────────────────────────────────────────────

    public function edit(string $id): void
    {
        $lesson    = $this->findOr404((int) $id);
        $teacherId = (int) $this->session->currentUser()['id'];

        $this->view('teacher/lessons/edit', [
            'title'      => 'Sửa bài học',
            'currentUser'=> $this->session->currentUser(),
            'lesson'     => $lesson,
            'materials'  => $this->lessonModel->getMaterials((int) $id),
            'myClasses'  => $this->getAvailableClasses($teacherId),
            'old'        => $_SESSION['_old_input'] ?? $lesson,
            'errors'     => $_SESSION['_errors']    ?? [],
        ], $this->getLayout());
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function update(string $id): void
    {
        $lesson    = $this->findOr404((int) $id);
        $teacherId = (int) $this->session->currentUser()['id'];
        $data      = $this->collectFormData();
        $errors    = $this->validate($data);

        if (!empty($errors)) {
            $this->flashErrors($errors);
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('teacher/lessons/edit/' . $id);
            return;
        }

        $this->lessonModel->update((int) $id, [
            'title'       => $data['title'],
            'content'     => $data['content'] ?: null,
            'video_url'   => $data['video_url'] ?: null,
            'lesson_date' => $data['lesson_date'] ?: null,
            'status'      => $data['status'],
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        // Upload tài liệu mới nếu có
        $this->handleFileUploads((int) $id);

        // Xóa tài liệu được tick xóa
        $deleteIds = $_POST['delete_material'] ?? [];
        foreach ($deleteIds as $mid) {
            $filePath = $this->lessonModel->deleteMaterial((int) $mid);
            if ($filePath) {
                $fullPath = BASE_PATH . '/public/' . $filePath;
                if (file_exists($fullPath)) @unlink($fullPath);
            }
        }

        $this->session->flash('success', 'Đã cập nhật bài học "' . e($data['title']) . '".');
        $this->redirect('teacher/lessons?class_id=' . $lesson['class_id']);
    }

    // ── Xóa bài học ───────────────────────────────────────────────

    public function destroy(string $id): void
    {
        $lesson = $this->findOr404((int) $id);

        // Xóa file tài liệu trước
        $materials = $this->lessonModel->getMaterials((int) $id);
        foreach ($materials as $mat) {
            $fullPath = BASE_PATH . '/public/' . $mat['file_path'];
            if (file_exists($fullPath)) @unlink($fullPath);
        }

        $this->lessonModel->delete((int) $id);
        $this->session->flash('success', 'Đã xóa bài học "' . e($lesson['title']) . '".');
        $this->redirect('teacher/lessons?class_id=' . $lesson['class_id']);
    }

    // ── Helpers ───────────────────────────────────────────────────

    private function collectFormData(): array
    {
        return [
            'class_id'    => (int)  $this->input('class_id', '0'),
            'title'       => trim(  $this->input('title', '')),
            'content'     => trim(  $this->input('content', '')),
            'video_url'   => trim(  $this->input('video_url', '')),
            'lesson_date' =>        $this->input('lesson_date', ''),
            'status'      =>        $this->input('status', 'upcoming'),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];
        // class_id validation is handled separately in store() (multi) and update() (single)
        if (mb_strlen($data['title']) < 3) {
            $errors['title'] = 'Tiêu đề phải có ít nhất 3 ký tự.';
        }
        if (!in_array($data['status'], ['upcoming', 'taught', 'cancelled'], true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }
        if ($data['video_url'] && !filter_var($data['video_url'], FILTER_VALIDATE_URL)) {
            $errors['video_url'] = 'Link video không đúng định dạng URL.';
        }
        return $errors;
    }

    private function handleFileUploads(int $lessonId): void
    {
        if (empty($_FILES['materials']['name'][0])) return;

        $allowedTypes = ['application/pdf', 'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'audio/mpeg', 'audio/mp3', 'audio/wav',
            'video/mp4', 'image/jpeg', 'image/png'];

        $uploadDir = BASE_PATH . '/public/uploads/lessons/' . $lessonId . '/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $files = $_FILES['materials'];
        $count = count($files['name']);

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
            if ($files['size'][$i] > 20 * 1024 * 1024) continue; // max 20MB

            $mimeType = mime_content_type($files['tmp_name'][$i]);
            if (!in_array($mimeType, $allowedTypes)) continue;

            $ext      = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
            $fileName = uniqid() . '.' . strtolower($ext);
            $destPath = $uploadDir . $fileName;

            if (move_uploaded_file($files['tmp_name'][$i], $destPath)) {
                $this->lessonModel->addMaterial(
                    $lessonId,
                    $files['name'][$i],
                    'uploads/lessons/' . $lessonId . '/' . $fileName,
                    $mimeType,
                    $files['size'][$i]
                );
            }
        }
    }

    private function copyMaterialsToLesson(int $lessonId, array $firstMaterials): void
    {
        if (empty($firstMaterials)) return;

        $uploadDir = BASE_PATH . '/public/uploads/lessons/' . $lessonId . '/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        foreach ($firstMaterials as $mat) {
            $srcPath = BASE_PATH . '/public/' . $mat['file_path'];
            if (!file_exists($srcPath)) continue;

            $ext      = pathinfo($srcPath, PATHINFO_EXTENSION);
            $fileName = uniqid() . '.' . strtolower($ext);
            $destPath = $uploadDir . $fileName;

            if (copy($srcPath, $destPath)) {
                $this->lessonModel->addMaterial(
                    $lessonId,
                    $mat['title'],
                    'uploads/lessons/' . $lessonId . '/' . $fileName,
                    $mat['file_type'],
                    $mat['file_size']
                );
            }
        }
    }


    private function flashErrors(array $errors): void
    {
        $list = '<ul class="mb-0 ps-3 mt-1">';
        foreach ($errors as $e) $list .= '<li>' . htmlspecialchars($e, ENT_QUOTES, 'UTF-8') . '</li>';
        $list .= '</ul>';
        $this->session->flash('error', 'Vui lòng kiểm tra lại:' . $list);
    }

    private function findOr404(int $id): array
    {
        $lesson    = $this->lessonModel->find($id);
        $teacherId = (int) $this->session->currentUser()['id'];
        if (!$lesson) {
            $this->session->flash('error', 'Bài học không tồn tại.');
            $this->redirect('teacher/lessons');
            exit;
        }
        // Kiểm tra GV có quyền sửa không
        $class = $this->classModel->find($lesson['class_id']);
        if (!$this->canAccessClass($class, $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền chỉnh sửa bài học này.');
            $this->redirect('teacher/lessons');
            exit;
        }
        return $lesson;
    }

    private function isAdmin(): bool
    {
        return ($this->session->currentUser()['role'] ?? '') === ROLE_ADMIN;
    }

    private function getLayout(): string
    {
        return $this->isAdmin() ? 'admin' : 'teacher';
    }

    private function getAvailableClasses(int $teacherId): array
    {
        return $this->isAdmin() ? $this->classModel->all() : $this->classModel->getByTeacher($teacherId);
    }

    private function canAccessClass(array|false $class, int $teacherId): bool
    {
        if ($this->isAdmin()) {
            return true;
        }
        return ($class && (int) $class['teacher_id'] === $teacherId);
    }
}