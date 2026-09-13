<?php
/**
 * Teacher\QuizController v2 - Quản lý bài kiểm tra (phía Giáo viên)
 * Hỗ trợ: Exercise/Test, Listening/Reading/Writing, PDF đề bài, Part > Section > Answers
 */
class QuizController extends Controller
{
    private QuizModel  $quizModel;
    private ClassModel $classModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN, ROLE_MANAGER);
        $this->quizModel  = new QuizModel();
        $this->classModel = new ClassModel();
    }

    // ═══════════════════════════════════════════════════════════
    // INDEX — Danh sách bài kiểm tra (dạng bảng)
    // ═══════════════════════════════════════════════════════════

    public function index(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $quizzes   = $this->isAdmin()
            ? $this->quizModel->getAllWithDetails()
            : $this->quizModel->getByTeacher($teacherId);

        // Thêm question_count cho mỗi quiz
        foreach ($quizzes as &$q) {
            $q['question_count'] = $this->quizModel->getQuestionCount((int) $q['id']);
        }

        // Filters
        $filterCategory  = $_GET['category'] ?? '';
        $filterSkill     = $_GET['skill_type'] ?? '';
        $filterStatus    = $_GET['status'] ?? '';
        $filterClassIds  = (array) ($_GET['class_ids'] ?? []);

        if ($filterCategory || $filterSkill || $filterStatus || !empty($filterClassIds)) {
            $quizzes = array_filter($quizzes, function ($q) use ($filterCategory, $filterSkill, $filterStatus, $filterClassIds) {
                if ($filterCategory && ($q['category'] ?? '') !== $filterCategory) return false;
                if ($filterSkill && ($q['skill_type'] ?? '') !== $filterSkill) return false;
                if ($filterStatus) {
                    $isActive = !empty($q['is_active']);
                    if ($filterStatus === 'active' && !$isActive) return false;
                    if ($filterStatus === 'inactive' && $isActive) return false;
                }
                if (!empty($filterClassIds)) {
                    $qClassIds = $this->quizModel->getClassIds((int) $q['id']);
                    if (empty(array_intersect($filterClassIds, $qClassIds))) return false;
                }
                return true;
            });
        }

        $this->view('teacher/quizzes/index', [
            'title'       => 'Quản lý bài kiểm tra',
            'currentUser' => $this->session->currentUser(),
            'quizzes'     => array_values($quizzes),
            'classes'     => $this->getAvailableClasses($teacherId),
        ], $this->getLayout());
    }

    // ═══════════════════════════════════════════════════════════
    // CREATE — Form tạo bài mới (Wizard 2 bước)
    // ═══════════════════════════════════════════════════════════

    public function create(): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $teacherId = (int) $this->session->currentUser()['id'];
        $classes   = $this->getAvailableClasses($teacherId);

        $this->view('teacher/quizzes/create', [
            'title'       => 'Tạo bài kiểm tra mới',
            'currentUser' => $this->session->currentUser(),
            'classes'     => $classes,
            'errors'      => $_SESSION['_errors'] ?? [],
            'old'         => $_SESSION['_old_input'] ?? [],
        ], $this->getLayout());

        unset($_SESSION['_errors'], $_SESSION['_old_input']);
    }

    // ═══════════════════════════════════════════════════════════
    // STORE — Xử lý lưu bài mới
    // ═══════════════════════════════════════════════════════════

    public function store(): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $classIds = array_values(array_filter(
            array_map('intval', $_POST['class_ids'] ?? []),
            fn($id) => $id > 0
        ));

        $category  = $_POST['category'] ?? 'exercise';
        $skillType = $_POST['skill_type'] ?? 'reading';
        $title     = trim($_POST['title'] ?? '');

        // ── Validate ──
        $errors = [];
        if (empty($title))     $errors['title']    = 'Vui lòng nhập tiêu đề.';
        if (empty($classIds))  $errors['class_id'] = 'Vui lòng chọn ít nhất 1 lớp học.';

        // PDF required
        if (empty($_FILES['pdf_file']['tmp_name']) || $_FILES['pdf_file']['error'] !== UPLOAD_ERR_OK) {
            $errors['pdf'] = 'Vui lòng upload file PDF đề bài.';
        }

        // Audio required for Listening
        if ($skillType === 'listening') {
            if (empty($_FILES['audio_file']['tmp_name']) || $_FILES['audio_file']['error'] !== UPLOAD_ERR_OK) {
                $errors['audio'] = 'Bài Listening cần upload file audio.';
            }
        }

        // Test: duration required
        if ($category === 'test') {
            $duration = (int) ($_POST['duration_minutes'] ?? 0);
            if ($duration <= 0) $errors['duration'] = 'Bài kiểm tra cần có thời gian làm bài.';
        }

        // Validate questions/tasks
        if ($skillType === 'writing') {
            $taskCount = (int) ($_POST['writing_task_count'] ?? 1);
            if ($taskCount < 1 || $taskCount > 2) {
                $errors['tasks'] = 'Số tasks phải là 1 hoặc 2.';
            }
        } else {
            // L/R: validate parts + sections
            $parts = $_POST['parts'] ?? [];
            $totalQuestions = 0;
            foreach ($parts as $part) {
                foreach ($part['sections'] ?? [] as $sec) {
                    $totalQuestions += (int) ($sec['question_count'] ?? 0);
                }
            }
            if ($totalQuestions === 0) {
                $errors['questions'] = 'Vui lòng thêm ít nhất 1 câu hỏi.';
            }
            if ($totalQuestions > 40) {
                $errors['questions'] = 'Tổng số câu hỏi không được vượt quá 40 câu (hiện tại: ' . $totalQuestions . ').';
            }
        }

        // Permission check
        $teacherId = (int) $this->session->currentUser()['id'];
        foreach ($classIds as $cid) {
            $cls = $this->classModel->find($cid);
            if (!$this->canAccessClass($cls, $teacherId)) {
                $errors['class_id'] = 'Bạn không có quyền tạo bài cho lớp này.';
                break;
            }
        }

        if (!empty($errors)) {
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $_POST;
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes/create');
            return;
        }

        // ── Upload files ──
        $pdfUrl   = $this->quizModel->uploadFile('pdf_file', 'pdf');
        $audioUrl = ($skillType === 'listening') ? $this->quizModel->uploadFile('audio_file', 'audio') : null;

        if (!$pdfUrl) {
            $_SESSION['_errors'] = ['pdf' => 'Upload PDF thất bại. Vui lòng thử lại.'];
            $_SESSION['_old_input'] = $_POST;
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes/create');
            return;
        }

        if ($skillType === 'listening' && !$audioUrl) {
            $_SESSION['_errors'] = ['audio' => 'Upload file nghe (audio) thất bại. Vui lòng thử lại.'];
            $_SESSION['_old_input'] = $_POST;
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes/create');
            return;
        }

        // ── Access code for test ──
        $accessCode = null;
        if ($category === 'test') {
            $accessCode = trim($_POST['access_code'] ?? '');
            if (strlen($accessCode) !== 5 || !ctype_digit($accessCode)) {
                $accessCode = $this->quizModel->generateAccessCode();
            }
        }

        // ── Save quiz ──
        $quizId = $this->quizModel->create([
            'title'              => $title,
            'description'        => trim($_POST['description'] ?? ''),
            'category'           => $category,
            'skill_type'         => $skillType,
            'pdf_url'            => $pdfUrl,
            'audio_url'          => $audioUrl,
            'max_attempts'       => (int) ($_POST['max_attempts'] ?? 1),
            'show_result'        => isset($_POST['show_result']) ? 1 : 0,
            'pass_score'         => (float) ($_POST['pass_score'] ?? 5.0),
            'due_date'           => $_POST['due_date'] ?: null,
            'access_code'        => $accessCode,
            'duration_minutes'   => ($category === 'test') ? (int) ($_POST['duration_minutes'] ?? 30) : 0,
            'audio_max_plays'    => ($skillType === 'listening') ? (int) ($_POST['audio_max_plays'] ?? 0) : 0,
            'writing_task_count' => ($skillType === 'writing') ? (int) ($_POST['writing_task_count'] ?? 1) : null,
            'is_active'          => 1,
            'created_by'         => $teacherId,
        ]);

        // ── Assign to classes ──
        $this->quizModel->assignToClasses((int) $quizId, $classIds);

        // ── Save parts + sections + answers (L/R only) ──
        $totalQuestions = 0;
        if ($skillType !== 'writing') {
            $parts = $_POST['parts'] ?? [];
            $globalQuestionNum = 0; // Đánh số câu liên tục xuyên suốt

            foreach ($parts as $pi => $part) {
                $partId = $this->quizModel->addPart((int) $quizId, [
                    'order_num' => $pi + 1,
                    'title'     => trim($part['title'] ?? 'Part ' . ($pi + 1)),
                ]);

                foreach ($part['sections'] ?? [] as $si => $sec) {
                    $qCount = (int) ($sec['question_count'] ?? 0);
                    $totalQuestions += $qCount;

                    $sectionId = $this->quizModel->addSection((int) $partId, (int) $quizId, [
                        'order_num'      => $si + 1,
                        'title'          => trim($sec['title'] ?? ''),
                        'question_type'  => $sec['question_type'] ?? 'mcq_single',
                        'question_count' => $qCount,
                        'option_count'   => (int) ($sec['option_count'] ?? 4),
                    ]);

                    // Lưu đáp án
                    $answers = $sec['answers'] ?? [];
                    for ($q = 1; $q <= $qCount; $q++) {
                        $answerText = trim($answers[$q] ?? $answers[$q - 1] ?? '');
                        $this->quizModel->addAnswer((int) $sectionId, $q, $answerText ?: null);
                    }
                }
            }
        }

        $label = $skillType === 'writing'
            ? ($_POST['writing_task_count'] ?? 1) . ' task(s)'
            : "{$totalQuestions} câu hỏi";

        // Đồng bộ sang Kho tài liệu (Bộ đề tự luyện mô phỏng) nếu được chọn
        if (!empty($_POST['publish_to_document'])) {
            require_once __DIR__ . '/../../models/DocumentModel.php';
            $docModel = new DocumentModel();
            $docModel->syncFromQuiz((int) $quizId, [
                'access_type'      => $_POST['document_access_type'] ?? 'public',
                'duration_minutes' => (int) ($_POST['document_duration_minutes'] ?? ($_POST['duration_minutes'] ?? 60)),
                'writing_guide'    => trim($_POST['document_writing_guide'] ?? ''),
                'created_by'       => $teacherId,
            ]);
        }

        audit_log(
            'QUIZ_CREATE',
            'Quiz',
            "Tạo đề thi/bài tập mới: {$title} ({$skillType}, {$label})",
            'Quiz',
            (string)$quizId,
            null,
            ['title' => $title, 'category' => $category, 'skill_type' => $skillType, 'duration_minutes' => $_POST['duration_minutes'] ?? null]
        );

        $this->session->flash('success', "Tạo bài kiểm tra thành công! ({$label})");
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
    }

    // ═══════════════════════════════════════════════════════════
    // SHOW — Chi tiết bài kiểm tra
    // ═══════════════════════════════════════════════════════════

    public function show(string $id): void
    {
        $quiz = $this->quizModel->getFullQuiz((int) $id);
        if (!$quiz) {
            $this->session->flash('error', 'Không tìm thấy bài kiểm tra.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        // Kiểm tra quyền qua class_ids
        $teacherId = (int) $this->session->currentUser()['id'];
        if (!$this->canAccessQuiz($quiz, $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền xem bài kiểm tra này.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        // Lấy tên lớp
        $classNames = [];
        foreach ($quiz['class_ids'] as $cid) {
            $c = $this->classModel->find((int) $cid);
            if ($c) $classNames[] = $c['name'];
        }

        $this->view('teacher/quizzes/show', [
            'title'       => 'Chi tiết: ' . $quiz['title'],
            'currentUser' => $this->session->currentUser(),
            'quiz'        => $quiz,
            'className'   => implode(', ', $classNames),
        ], $this->getLayout());
    }

    // ═══════════════════════════════════════════════════════════
    // EDIT — Form chỉnh sửa
    // ═══════════════════════════════════════════════════════════

    public function edit(string $id): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $quiz = $this->quizModel->getFullQuiz((int) $id);
        if (!$quiz) {
            $this->session->flash('error', 'Không tìm thấy bài kiểm tra.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        $teacherId = (int) $this->session->currentUser()['id'];
        if (!$this->canAccessQuiz($quiz, $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền sửa bài kiểm tra này.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        $classes = $this->getAvailableClasses($teacherId);

        require_once __DIR__ . '/../../models/DocumentModel.php';
        $docModel = new DocumentModel();
        $linkedDoc = $docModel->findBy('quiz_id', (int)$id);

        $this->view('teacher/quizzes/edit', [
            'title'       => 'Sửa: ' . $quiz['title'],
            'currentUser' => $this->session->currentUser(),
            'quiz'        => $quiz,
            'classes'     => $classes,
            'linkedDoc'   => $linkedDoc ?: null,
        ], $this->getLayout());
    }

    // ═══════════════════════════════════════════════════════════
    // UPDATE — Xử lý cập nhật bài
    // ═══════════════════════════════════════════════════════════

    public function update(string $id): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $quiz = $this->quizModel->find((int) $id);
        if (!$quiz) {
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        $teacherId = (int) $this->session->currentUser()['id'];
        $classIds  = array_values(array_filter(array_map('intval', $_POST['class_ids'] ?? []), fn($v) => $v > 0));
        $category  = $_POST['category'] ?? $quiz['category'];
        $skillType = $_POST['skill_type'] ?? $quiz['skill_type'];
        $title     = trim($_POST['title'] ?? '');

        // Validate
        $errors = [];
        if (empty($title))    $errors['title']    = 'Vui lòng nhập tiêu đề.';
        if (empty($classIds)) $errors['class_id'] = 'Vui lòng chọn ít nhất 1 lớp.';

        if ($skillType !== 'writing') {
            $parts = $_POST['parts'] ?? [];
            $totalQuestions = 0;
            foreach ($parts as $part) {
                foreach ($part['sections'] ?? [] as $sec) {
                    $totalQuestions += (int) ($sec['question_count'] ?? 0);
                }
            }
            if ($totalQuestions === 0) $errors['questions'] = 'Vui lòng thêm ít nhất 1 câu hỏi.';
            if ($totalQuestions > 40) $errors['questions'] = 'Tổng câu hỏi không được vượt quá 40.';
        }

        if (!empty($errors)) {
            $_SESSION['_errors'] = $errors;
            $this->session->flash('error', 'Vui lòng kiểm tra lại thông tin.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . "/quizzes/edit/{$id}");
            return;
        }

        // Upload PDF/Audio mới (nếu có), hoặc giữ cũ
        $pdfUrl = $quiz['pdf_url'];
        if (!empty($_FILES['pdf_file']['tmp_name'])) {
            $uploadedPdf = $this->quizModel->uploadFile('pdf_file', 'pdf');
            if (!$uploadedPdf) {
                $_SESSION['_errors'] = ['pdf' => 'Upload file PDF mới thất bại. Vui lòng thử lại.'];
                $this->session->flash('error', 'Vui lòng kiểm tra lại thông tin.');
                $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . "/quizzes/edit/{$id}");
                return;
            }
            $pdfUrl = $uploadedPdf;
        }

        $audioUrl = null;
        if ($skillType === 'listening') {
            $audioUrl = $quiz['audio_url'];
            if (!empty($_FILES['audio_file']['tmp_name'])) {
                $uploadedAudio = $this->quizModel->uploadFile('audio_file', 'audio');
                if (!$uploadedAudio) {
                    $_SESSION['_errors'] = ['audio' => 'Upload file nghe (audio) mới thất bại. Vui lòng thử lại.'];
                    $this->session->flash('error', 'Vui lòng kiểm tra lại thông tin.');
                    $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . "/quizzes/edit/{$id}");
                    return;
                }
                $audioUrl = $uploadedAudio;
            }
        }

        // Access code
        $accessCode = null;
        if ($category === 'test') {
            $accessCode = trim($_POST['access_code'] ?? $quiz['access_code'] ?? '');
            if (strlen($accessCode) !== 5 || !ctype_digit($accessCode)) {
                $accessCode = $this->quizModel->generateAccessCode();
            }
        }

        // Update quiz
        $this->quizModel->update((int) $id, [
            'title'              => $title,
            'description'        => trim($_POST['description'] ?? ''),
            'category'           => $category,
            'skill_type'         => $skillType,
            'pdf_url'            => $pdfUrl,
            'audio_url'          => $audioUrl,
            'max_attempts'       => (int) ($_POST['max_attempts'] ?? 1),
            'show_result'        => isset($_POST['show_result']) ? 1 : 0,
            'pass_score'         => (float) ($_POST['pass_score'] ?? 5.0),
            'due_date'           => $_POST['due_date'] ?: null,
            'access_code'        => $accessCode,
            'duration_minutes'   => ($category === 'test') ? (int) ($_POST['duration_minutes'] ?? 30) : 0,
            'audio_max_plays'    => ($skillType === 'listening') ? (int) ($_POST['audio_max_plays'] ?? 0) : 0,
            'writing_task_count' => ($skillType === 'writing') ? (int) ($_POST['writing_task_count'] ?? 1) : null,
        ]);

        // Xóa parts cũ, tạo lại
        $this->quizModel->deleteParts((int) $id);

        if ($skillType !== 'writing') {
            $parts = $_POST['parts'] ?? [];
            foreach ($parts as $pi => $part) {
                $partId = $this->quizModel->addPart((int) $id, [
                    'order_num' => $pi + 1,
                    'title'     => trim($part['title'] ?? 'Part ' . ($pi + 1)),
                ]);
                foreach ($part['sections'] ?? [] as $si => $sec) {
                    $qCount = (int) ($sec['question_count'] ?? 0);
                    $sectionId = $this->quizModel->addSection((int) $partId, (int) $id, [
                        'order_num'      => $si + 1,
                        'title'          => trim($sec['title'] ?? ''),
                        'question_type'  => $sec['question_type'] ?? 'mcq_single',
                        'question_count' => $qCount,
                        'option_count'   => (int) ($sec['option_count'] ?? 4),
                    ]);
                    $answers = $sec['answers'] ?? [];
                    for ($q = 1; $q <= $qCount; $q++) {
                        $answerText = trim($answers[$q] ?? $answers[$q - 1] ?? '');
                        $this->quizModel->addAnswer((int) $sectionId, $q, $answerText ?: null);
                    }
                }
            }
        }

        // Cập nhật giao lớp
        $this->quizModel->assignToClasses((int) $id, $classIds);

        // Đồng bộ sang Kho tài liệu (nếu chọn xuất bản hoặc đã được liên kết từ trước)
        require_once __DIR__ . '/../../models/DocumentModel.php';
        $docModel = new DocumentModel();
        $linkedDoc = $docModel->findBy('quiz_id', (int)$id);
        if (!empty($_POST['publish_to_document']) || $linkedDoc) {
            $docModel->syncFromQuiz((int)$id, [
                'access_type'      => $_POST['document_access_type'] ?? ($linkedDoc['access_type'] ?? 'public'),
                'duration_minutes' => (int) ($_POST['document_duration_minutes'] ?? ($_POST['duration_minutes'] ?? 60)),
                'writing_guide'    => trim($_POST['document_writing_guide'] ?? ($linkedDoc['writing_guide'] ?? '')),
                'created_by'       => $teacherId,
            ]);
        }

        audit_log(
            'QUIZ_UPDATE',
            'Quiz',
            "Cập nhật đề thi/bài tập: {$title} (ID: {$id})",
            'Quiz',
            (string)$id,
            $quiz,
            ['title' => $title, 'category' => $category, 'skill_type' => $skillType]
        );

        $this->session->flash('success', 'Đã cập nhật bài kiểm tra!');
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . "/quizzes/{$id}");
    }

    // ═══════════════════════════════════════════════════════════
    // TOGGLE / DELETE
    // ═══════════════════════════════════════════════════════════

    public function toggle(string $id): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $quiz = $this->quizModel->find((int) $id);
        if ($quiz) {
            $newStatus = $quiz['is_active'] ? 0 : 1;
            $this->quizModel->update((int) $id, ['is_active' => $newStatus]);
            $label = $newStatus ? 'kích hoạt' : 'tạm ẩn';

            audit_log(
                'QUIZ_TOGGLE_STATUS',
                'Quiz',
                "Thay đổi trạng thái đề thi/bài tập #{$id} ({$quiz['title']}) thành {$label}",
                'Quiz',
                (string)$id,
                ['is_active' => $quiz['is_active']],
                ['is_active' => $newStatus]
            );

            $this->session->flash('success', "Đã {$label} bài kiểm tra.");
        }
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
    }

    // ═══════════════════════════════════════════════════════════
    // GRANT ATTEMPT — Cấp thêm 1 lượt làm bài cho học viên
    // ═══════════════════════════════════════════════════════════

    public function grantAttempt(string $id): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $quizId    = (int) $id;
        $studentId = (int) ($_POST['student_id'] ?? 0);
        $quiz      = $this->quizModel->find($quizId);

        if (!$quiz || $studentId <= 0) {
            $this->session->flash('error', 'Không tìm thấy bài kiểm tra hoặc học viên.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . "/quizzes/{$quizId}/submissions");
            return;
        }

        $teacherId = (int) $this->session->currentUser()['id'];
        if (!$this->canAccessQuiz(['class_ids' => $this->quizModel->getClassIds($quizId)], $teacherId)) {
            $this->abort(403, 'Bạn không có quyền cấp lượt làm cho bài kiểm tra này.');
        }

        $this->quizModel->grantExtraAttempt($quizId, $studentId, $teacherId);

        audit_log(
            'QUIZ_GRANT_ATTEMPT',
            'Quiz',
            "Cấp thêm 1 lượt làm bài \"{$quiz['title']}\" cho học viên (ID: {$studentId})",
            'Quiz',
            (string)$quizId,
            null,
            ['student_id' => $studentId]
        );

        $this->session->flash('success', 'Đã cấp thêm 1 lượt làm bài cho học viên.');
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . "/quizzes/{$quizId}/submissions");
    }

    public function destroy(string $id): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $quiz = $this->quizModel->find((int) $id);
        if ($quiz) {
            $teacherId = (int) $this->session->currentUser()['id'];
            if ($this->canAccessQuiz(['class_ids' => $this->quizModel->getClassIds((int) $id)], $teacherId)) {
                audit_log(
                    'QUIZ_DELETE',
                    'Quiz',
                    "Xóa đề thi/bài tập: {$quiz['title']} (ID: {$id})",
                    'Quiz',
                    (string)$id,
                    $quiz,
                    null
                );

                $this->quizModel->delete((int) $id);
                $this->session->flash('success', 'Đã xóa bài kiểm tra.');
            }
        }
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
    }

    // ═══════════════════════════════════════════════════════════
    // SUBMISSIONS — Kết quả làm bài
    // ═══════════════════════════════════════════════════════════

    public function submissions(string $id): void
    {
        $quiz = $this->quizModel->getFullQuiz((int) $id);
        if (!$quiz) {
            $this->session->flash('error', 'Không tìm thấy bài kiểm tra.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        $teacherId = (int) $this->session->currentUser()['id'];
        if (!$this->canAccessQuiz($quiz, $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền xem.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        $students = $this->quizModel->getStudentStatusByQuiz((int) $id);

        // Lấy tên lớp
        $classNames = [];
        foreach ($quiz['class_ids'] as $cid) {
            $c = $this->classModel->find((int) $cid);
            if ($c) $classNames[] = $c['name'];
        }

        $this->view('teacher/quizzes/submissions', [
            'title'       => 'Kết quả: ' . $quiz['title'],
            'currentUser' => $this->session->currentUser(),
            'quiz'        => $quiz,
            'className'   => implode(', ', $classNames),
            'students'    => $students,
        ], $this->getLayout());
    }

    // ═══════════════════════════════════════════════════════════
    // REVIEW — Xem chi tiết bài làm 1 học sinh
    // ═══════════════════════════════════════════════════════════

    public function review(string $id): void
    {
        $attempt = $this->quizModel->getAttemptResult((int) $id);
        if (!$attempt) {
            $this->session->flash('error', 'Không tìm thấy bài làm.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        $quiz = $this->quizModel->find((int) $attempt['quiz_id']);
        $teacherId = (int) $this->session->currentUser()['id'];
        $quizClassIds = $this->quizModel->getClassIds((int) $attempt['quiz_id']);
        if (!$this->canAccessQuiz(['class_ids' => $quizClassIds], $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền xem bài làm này.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        $db = \Database::getInstance();
        $student = $db->queryOne("SELECT full_name FROM users WHERE id = ?", [$attempt['student_id']]);

        // Lấy writing submissions nếu là bài Writing
        $writingSubmissions = [];
        if ($quiz && $quiz['skill_type'] === 'writing') {
            $writingSubmissions = $this->quizModel->getWritingSubmissionsByAttempt((int) $id);
        }

        $this->view('teacher/quizzes/review', [
            'title'              => 'Bài làm: ' . ($student['full_name'] ?? 'Học viên'),
            'currentUser'        => $this->session->currentUser(),
            'attempt'            => $attempt,
            'quiz'               => $quiz,
            'studentName'        => $student['full_name'] ?? 'Học viên',
            'writingSubmissions' => $writingSubmissions,
        ], $this->getLayout());
    }

    // ═══════════════════════════════════════════════════════════
    // WRITING GRADING — Chấm bài viết
    // ═══════════════════════════════════════════════════════════

    public function pendingWriting(): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $teacherId = (int) $this->session->currentUser()['id'];
        $pending   = $this->quizModel->getPendingWritingByTeacher($teacherId);

        $this->view('teacher/quizzes/pending_writing', [
            'title'       => 'Bài viết chờ chấm',
            'currentUser' => $this->session->currentUser(),
            'pending'     => $pending,
        ], $this->getLayout());
    }

    public function showGradeWriting(string $id): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $submission = $this->quizModel->getWritingSubmissionById((int) $id);
        if (!$submission) {
            $this->session->flash('error', 'Không tìm thấy bài viết.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes/pending-writing');
            return;
        }

        $this->view('teacher/quizzes/grade_writing', [
            'title'       => 'Chấm bài: ' . ($submission['student_name'] ?? ''),
            'currentUser' => $this->session->currentUser(),
            'submission'  => $submission,
        ], $this->getLayout());
    }

    public function gradeWriting(): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $submissionId = (int) ($_POST['submission_id'] ?? 0);
        $scores = [
            'task_achievement' => (float) ($_POST['score_task_achievement'] ?? 0),
            'coherence'        => (float) ($_POST['score_coherence'] ?? 0),
            'lexical'          => (float) ($_POST['score_lexical'] ?? 0),
            'grammar'          => (float) ($_POST['score_grammar'] ?? 0),
        ];
        $feedback = trim($_POST['feedback'] ?? '');

        // Validate scores 0-9
        foreach ($scores as $key => $val) {
            if ($val < 0 || $val > 9) {
                $this->session->flash('error', 'Điểm phải từ 0 đến 9.');
                $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . "/quizzes/grade-writing/{$submissionId}");
                return;
            }
        }

        $submission = $this->quizModel->getWritingSubmissionById($submissionId);
        if (!$submission) {
            $this->session->flash('error', 'Không tìm thấy bài viết.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes/pending-writing');
            return;
        }

        $this->quizModel->gradeWriting($submissionId, $scores, $feedback);
        $this->quizModel->checkAndUpdateAttemptScore((int) $submission['attempt_id']);

        $avgScore = round(array_sum($scores) / 4, 1);

        audit_log(
            'WRITING_GRADE',
            'Grade',
            "Chấm bài tự luận (Writing) của học viên {$submission['student_name']}: Điểm {$avgScore}/9",
            'WritingSubmission',
            (string)$submissionId,
            null,
            ['scores' => $scores, 'avg_score' => $avgScore, 'feedback' => truncate($feedback, 100)]
        );

        $this->session->flash('success', "Đã chấm điểm {$avgScore}/9 cho bài của {$submission['student_name']}.");
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes/pending-writing');
    }

    // ═══════════════════════════════════════════════════════════
    // HELPERS
    // ═══════════════════════════════════════════════════════════
    // SYNC / EXPORT TO DOCUMENTS (Kho tài liệu)
    // ═══════════════════════════════════════════════════════════

    /** Trả về thông tin đầy đủ của Quiz dưới dạng JSON để nạp nhanh vào kho tài liệu */
    public function apiInfo(string $id): void
    {
        header('Content-Type: application/json');
        $quiz = $this->quizModel->getFullQuiz((int)$id);
        if (!$quiz) {
            echo json_encode(['success' => false, 'message' => 'Không tìm thấy bài kiểm tra']);
            return;
        }

        $skill = $quiz['skill_type'] ?? 'reading';
        $docCategory = match($skill) {
            'listening' => 'bo-de-l',
            'writing'   => 'bo-de-w',
            default     => 'bo-de-r',
        };

        $answerLines = [];
        $qNum = 1;
        if (!empty($quiz['parts'])) {
            foreach ($quiz['parts'] as $part) {
                foreach ($part['sections'] as $sec) {
                    foreach ($sec['answers'] as $ans) {
                        $val = trim($ans['answer_text'] ?? '');
                        $answerLines[] = "{$qNum}. {$val}";
                        $qNum++;
                    }
                }
            }
        }
        $answerKeysText = implode("\n", $answerLines);

        echo json_encode([
            'success' => true,
            'quiz' => [
                'id'                 => (int)$quiz['id'],
                'title'              => $quiz['title'],
                'description'        => $quiz['description'] ?? '',
                'category'           => $quiz['category'],
                'skill_type'         => $quiz['skill_type'],
                'doc_category'       => $docCategory,
                'pdf_url'            => $quiz['pdf_url'],
                'audio_url'          => $quiz['audio_url'],
                'duration_minutes'   => (int)($quiz['duration_minutes'] ?: 60),
                'total_questions'    => (int)($quiz['total_questions'] ?: count($answerLines)),
                'answer_keys_text'   => $answerKeysText,
                'writing_task_count' => (int)($quiz['writing_task_count'] ?? 0),
            ]
        ]);
    }

    /** Xuất bản 1-click hoặc cập nhật quiz sang kho tài liệu */
    public function publishToDocument(string $id): void
    {
        $quizId = (int)$id;
        $quiz = $this->quizModel->find($quizId);
        if (!$quiz) {
            $this->session->flash('error', 'Không tìm thấy bài kiểm tra.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        require_once __DIR__ . '/../../models/DocumentModel.php';
        $docModel = new DocumentModel();

        $accessType = $_POST['access_type'] ?? 'public';
        $duration = (int)($_POST['duration_minutes'] ?? ($quiz['duration_minutes'] ?: 60));
        $writingGuide = trim($_POST['writing_guide'] ?? '');
        $currentUser = $this->session->currentUser();

        $result = $docModel->syncFromQuiz($quizId, [
            'access_type'      => $accessType,
            'duration_minutes' => $duration,
            'writing_guide'    => $writingGuide,
            'created_by'       => $currentUser['id'] ?? null,
        ]);

        audit_log(
            'QUIZ_PUBLISH_TO_DOCUMENT',
            'Quiz',
            "Xuất bản đề thi \"{$quiz['title']}\" sang Kho tài liệu (Slug: {$result['slug']})",
            'Document',
            (string)$result['id'],
            null,
            ['quiz_id' => $quizId, 'document_id' => $result['id'], 'slug' => $result['slug'], 'action' => $result['action']]
        );

        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'slug' => $result['slug'], 'message' => 'Đã xuất bản thành công vào Kho tài liệu!']);
            return;
        }

        $this->session->flash('success', 'Đã xuất bản bài kiểm tra sang Kho tài liệu (Đề tự luyện mô phỏng) thành công!');
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
    }

    // ═══════════════════════════════════════════════════════════

    private function isAdmin(): bool
    {
        $role = $this->session->currentUser()['role'] ?? '';
        return $role === ROLE_ADMIN || $role === ROLE_MANAGER;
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
        if ($this->isAdmin()) return true;
        return ($class && (int) $class['teacher_id'] === $teacherId);
    }

    /** Kiểm tra quyền truy cập quiz thông qua class_ids */
    private function canAccessQuiz(array $quiz, int $teacherId): bool
    {
        if ($this->isAdmin()) return true;
        $classIds = $quiz['class_ids'] ?? [];
        foreach ($classIds as $cid) {
            $class = $this->classModel->find((int) $cid);
            if ($class && (int) $class['teacher_id'] === $teacherId) return true;
        }
        return false;
    }
}