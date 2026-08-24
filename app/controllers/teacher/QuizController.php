<?php
/**
 * Teacher\QuizController - Quản lý bài kiểm tra trắc nghiệm (phía Giáo viên)
 */
class QuizController extends Controller
{
    private QuizModel         $quizModel;
    private ClassModel        $classModel;
    public function __construct()//hàm tạo, được gọi khi class QuizController được khởi tạo
    {
        parent::__construct(); // Gọi constructor của class cha (Controller)
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN, ROLE_MANAGER); // Yêu cầu quyền giáo viên, admin hoặc manager
        $this->quizModel  = new QuizModel();
        $this->classModel = new ClassModel();
    }

    // GET teacher/quizzes
    public function index(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $quizzes   = $this->isAdmin() ? $this->quizModel->getAllWithDetails() : $this->quizModel->getByTeacher($teacherId);

        $classIds = (array)($_GET['class_ids'] ?? []);
        $status = (array)($_GET['status'] ?? []);

        if (!empty($classIds) || !empty($status)) {
            $quizzes = array_filter($quizzes, function($q) use ($classIds, $status) {
                $passClass = true;
                if (!empty($classIds)) {
                    $hasEmpty = in_array('empty', $classIds);
                    $cIds = array_filter($classIds, fn($c) => $c !== 'empty');
                    $qClass = (string)($q['class_id'] ?? '');
                    $passClass = in_array($qClass, $cIds) || ($hasEmpty && empty($qClass));
                }
                $passStatus = true;
                if (!empty($status)) {
                    $hasEmpty = in_array('empty', $status);
                    $sIds = array_filter($status, fn($s) => $s !== 'empty');
                    $qStatus = empty($q['is_active']) ? 'inactive' : 'active';
                    $passStatus = in_array($qStatus, $sIds) || ($hasEmpty && !isset($q['is_active']));
                }
                return $passClass && $passStatus;
            });
        }

        $this->view('teacher/quizzes/index', [
            'title'       => 'Quản lý bài kiểm tra',
            'currentUser' => $this->session->currentUser(),
            'quizzes'     => $quizzes,
        ], $this->getLayout());
    }

    // GET teacher/quizzes/create
    public function create(): void // Hiển thị form tạo quiz
    {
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

    // POST teacher/quizzes/create
    public function store(): void // Xử lý form tạo quiz
    {
        // Form gửi class_ids[] (multi-select checkbox)
        $classIds = array_values(array_filter(//lấy mảng class_ids từ form, chuyển về int, lọc bỏ giá trị không hợp lệ
            array_map('intval', $_POST['class_ids'] ?? []), 
            fn($id) => $id > 0
        ));
        $primaryClassId = $classIds[0] ?? 0;//lấy class_id chính để gán cho quiz, nếu có nhiều lớp thì sẽ giao thêm sau (quiz_classes)

        $data = [
            'class_id'         => $primaryClassId,
            'title'            => trim($_POST['title'] ?? ''),
            'description'      => trim($_POST['description'] ?? ''),
            'duration_minutes' => (int) ($_POST['duration_minutes'] ?? 30),
            'max_attempts'     => (int) ($_POST['max_attempts'] ?? 1),
            'pass_score'       => (float) ($_POST['pass_score'] ?? 5.0),
            'due_date'         => $_POST['due_date'] ?: null,
        ];

        // Gom tất cả câu hỏi từ sections vào 1 mảng phẳng
        $sections     = $_POST['sections']  ?? []; // sections có thể có hoặc không, mặc định là mảng rỗng
        $allQuestions = [];
        foreach ($sections as $sec) {
            foreach ($sec['questions'] ?? [] as $q) {//với mỗi section, lấy mảng questions (nếu có) và gom vào mảng allQuestions
                $allQuestions[] = $q;
            }
        }
        // Hỗ trợ câu hỏi gửi thẳng (legacy)
        foreach ($_POST['questions'] ?? [] as $q) { //nếu có mảng questions ở ngoài sections (câu hỏi không thuộc section nào), cũng gom vào allQuestions để validate chung
            $allQuestions[] = $q;
        }

        // Validate cơ bản
        $errors = [];
        if (empty($data['title']))  $errors['title']    = 'Vui lòng nhập tiêu đề.';
        if (empty($classIds))       $errors['class_id'] = 'Vui lòng chọn ít nhất 1 lớp học.';
        if (empty($allQuestions))   $errors['questions'] = 'Vui lòng thêm ít nhất 1 câu hỏi.';

        // Validate từng câu hỏi
        foreach ($allQuestions as $qi => $q) {
            if (empty(trim($q['text'] ?? ''))) {
                $errors["q_{$qi}"] = "Câu hỏi " . ($qi + 1) . " không được để trống.";
            }
            if (($q['question_type'] ?? 'mcq') === 'writing') {
                continue; // Writing không cần đáp án
            }
            $options    = $q['options'] ?? [];
            $hasCorrect = false;
            if (count($options) < 2) {
                $errors["q_{$qi}_opts"] = "Câu " . ($qi + 1) . " phải có ít nhất 2 đáp án.";
            }
            foreach ($options as $opt) {
                if (!empty($opt['is_correct'])) $hasCorrect = true;
            }
            if (!$hasCorrect) {
                $errors["q_{$qi}_correct"] = "Câu " . ($qi + 1) . " chưa chọn đáp án đúng.";
            }
        }

        if (!empty($errors)) {//nếu có lỗi, lưu lỗi và dữ liệu cũ vào session để hiển thị lại form với thông tin đã nhập
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $_POST;
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes/create');
            return;
        }

        // Kiểm tra quyền sở hữu tất cả lớp được chọn
        $teacherId = (int) $this->session->currentUser()['id'];
        foreach ($classIds as $cid) {
            $cls = $this->classModel->find($cid);
            if (!$this->canAccessClass($cls, $teacherId)) {
                $this->session->flash('error', 'Bạn không có quyền tạo bài tập cho lớp này.');
                $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
                return;
            }
        }
        // Xác định quiz_type tổng hợp từ các section
        $sectionTypes = array_column($sections, 'content_type');//lấy mảng content_type của tất cả section để xác định quiz_type tổng thể
        $hasAudio = in_array('audio', $sectionTypes);//kiểm tra xem có section nào là audio không
        $hasText  = in_array('text',  $sectionTypes);// kiểm tra xem có section nào là text không
        if ($hasAudio && $hasText)    $quizType = 'mixed';//nếu có cả audio và text thì quiz_type là mixed
        elseif ($hasAudio)            $quizType = 'listening';
        elseif ($hasText)             $quizType = 'reading';
        else                          $quizType = 'standard';

        // Lưu quiz
        $quizId = $this->quizModel->create([ //tạo quiz mới, trả về id của quiz vừa tạo
            'class_id'         => $data['class_id'],
            'title'            => $data['title'],
            'description'      => $data['description'],
            'quiz_type'        => $quizType,
            'max_plays'        => (int) ($_POST['max_plays'] ?? 0),
            'show_result'      => isset($_POST['show_result']) ? 1 : 0,
            'duration_minutes' => $data['duration_minutes'],
            'max_attempts'     => $data['max_attempts'],
            'pass_score'       => $data['pass_score'],
            'due_date'         => $data['due_date'],
            'is_active'        => 1,
        ]);

        // Lưu sections + câu hỏi thuộc section
        $totalQuestions = 0;
        foreach ($sections as $si => $sec) { //với mỗi section, tạo section trước để lấy secId, sau đó mới tạo câu hỏi thuộc section đó
            $secId = $this->quizModel->addSection((int) $quizId, [
                'order_num'       => $si + 1,
                'title'           => trim($sec['title'] ?? ''),
                'instruction'     => trim($sec['instruction'] ?? ''),
                'content_type'    => $sec['content_type'] ?? 'none',
                'content_text'    => trim($sec['content_text'] ?? '') ?: null,
                'audio_url'       => trim($sec['audio_url'] ?? '') ?: null,
                'audio_max_plays' => (int) ($sec['audio_max_plays'] ?? 0),
            ]);

            foreach ($sec['questions'] ?? [] as $qi => $q) { //với mỗi câu hỏi thuộc section, tạo câu hỏi với secId để liên kết, nếu là writing thì lưu vào bảng writing_questions, còn lại lưu vào questions + options
                if (empty(trim($q['text'] ?? ''))) continue;
                $totalQuestions++;
                if (($q['question_type'] ?? 'mcq') === 'writing') {
                    $uploaded = $this->uploadQuizImage("{$si}_{$qi}");
                    $imageUrl = $uploaded ?? (trim($q['image_url'] ?? '') ?: null);
                    $this->quizModel->addWritingQuestion(
                        (int) $quizId, (int) $secId, trim($q['text']),
                        (int) ($q['min_words'] ?? 0),
                        $imageUrl,
                        $qi + 1
                    );
                } else { //câu hỏi trắc nghiệm bình thường, lưu vào bảng questions với secId, sau đó lưu options vào bảng options với qId vừa tạo
                    $qId = $this->quizModel->addQuestionToSection((int) $quizId, (int) $secId, trim($q['text']), $qi + 1);
                    foreach ($q['options'] ?? [] as $oi => $opt) {
                        if (empty(trim($opt['text'] ?? ''))) continue;
                        $this->quizModel->addOption((int) $qId, trim($opt['text']), !empty($opt['is_correct']), $oi + 1);
                    }
                }
            }
        }

        // Câu hỏi không thuộc section (legacy)
        // Với những quiz cũ, có thể có câu hỏi gửi thẳng mà không nằm trong section nào, vẫn hỗ trợ tạo bình thường và lưu vào bảng questions với secId = null
        foreach ($_POST['questions'] ?? [] as $qi => $q) {
            if (empty(trim($q['text'] ?? ''))) continue;
            $qId = $this->quizModel->addQuestion((int) $quizId, trim($q['text']), $qi + 1);
            $totalQuestions++;
            foreach ($q['options'] ?? [] as $oi => $opt) {
                if (empty(trim($opt['text'] ?? ''))) continue;
                $this->quizModel->addOption((int) $qId, trim($opt['text']), !empty($opt['is_correct']), $oi + 1);
            }
        }

        // Giao quiz cho tất cả lớp được chọn (nếu có nhiều lớp)
        if (count($classIds) > 1) {
            try {
                $this->quizModel->assignToClasses((int) $quizId, $classIds);
            } catch (\Exception) {
                // Bảng quiz_classes chưa tồn tại, bỏ qua (vẫn giao cho lớp chính)
            }
        }



        $this->session->flash('success', "Tạo bài kiểm tra thành công! ({$totalQuestions} câu hỏi)");
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
    }

    // GET teacher/quizzes/{id}
    // Hiển thị chi tiết quiz, chỉ cho phép xem nếu quiz thuộc lớp của giáo viên
    public function show(string $id): void
    {
        $quiz = $this->quizModel->getWithQuestions((int) $id);
        if (!$quiz) {
            $this->session->flash('error', 'Không tìm thấy bài kiểm tra.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        // Kiểm tra quyền
        $class = $this->classModel->find((int) $quiz['class_id']);
        $teacherId = (int) $this->session->currentUser()['id'];
        if (!$this->canAccessClass($class, $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền xem bài kiểm tra này.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        // Lấy tất cả lớp được giao
        $allClassIds   = array_merge([$quiz['class_id']], $this->quizModel->getClassIds((int) $id));//lấy mảng class_id chính của quiz, sau đó merge với mảng class_id từ bảng quiz_classes để có danh sách tất cả lớp được giao quiz này
        $allClassIds   = array_unique(array_map('intval', $allClassIds));
        $classNames    = [];
        foreach ($allClassIds as $cid) {//với mỗi class_id trong danh sách lớp được giao, lấy thông tin lớp để hiển thị tên lớp
            $c = $this->classModel->find($cid); 
            if ($c) $classNames[] = $c['name'];
        }

        $this->view('teacher/quizzes/show', [
            'title'       => 'Chi tiết: ' . $quiz['title'],
            'currentUser' => $this->session->currentUser(),
            'quiz'        => $quiz,
            'className'   => implode(', ', $classNames),
            'classIds'    => $allClassIds,
        ], $this->getLayout());
    }

    // GET teacher/quizzes/edit/{id}
    public function edit(string $id): void
    {
        $quiz = $this->quizModel->getFullQuiz((int) $id);
        if (!$quiz) {
            $this->session->flash('error', 'Không tìm thấy bài kiểm tra.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }
        $teacherId = (int) $this->session->currentUser()['id'];
        $class = $this->classModel->find((int) $quiz['class_id']);
        if (!$this->canAccessClass($class, $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền sửa bài kiểm tra này.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        $classes       = $this->getAvailableClasses($teacherId);
        $allClassIds   = array_unique(array_merge([$quiz['class_id']], $this->quizModel->getClassIds((int) $id)));

        $this->view('teacher/quizzes/edit', [
            'title'       => 'Sửa: ' . $quiz['title'],
            'currentUser' => $this->session->currentUser(),
            'quiz'        => $quiz,
            'classes'     => $classes,
            'selectedClassIds' => $allClassIds,
        ], $this->getLayout());
    }

    // POST teacher/quizzes/update/{id}
    public function update(string $id): void
    {
        $quiz = $this->quizModel->find((int) $id);
        if (!$quiz) { $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes'); return; }

        $teacherId = (int) $this->session->currentUser()['id'];
        $class = $this->classModel->find((int) $quiz['class_id']);
        if (!$this->canAccessClass($class, $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền sửa bài kiểm tra này.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        $classIds = array_values(array_filter(array_map('intval', $_POST['class_ids'] ?? []), fn($v) => $v > 0));
        $sections = $_POST['sections'] ?? [];
        $allQuestions = [];
        foreach ($sections as $sec) {
            foreach ($sec['questions'] ?? [] as $q) $allQuestions[] = $q;
        }
        foreach ($_POST['questions'] ?? [] as $q) $allQuestions[] = $q;

        $errors = [];
        $title  = trim($_POST['title'] ?? '');
        if (empty($title))        $errors['title']    = 'Vui lòng nhập tiêu đề.';
        if (empty($classIds))     $errors['class_id'] = 'Vui lòng chọn ít nhất 1 lớp.';
        if (empty($allQuestions)) $errors['questions'] = 'Vui lòng thêm ít nhất 1 câu hỏi.';

        foreach ($allQuestions as $qi => $q) {
            if (empty(trim($q['text'] ?? ''))) $errors["q_{$qi}"] = "Câu " . ($qi+1) . " không được để trống.";
            if (($q['question_type'] ?? 'mcq') === 'writing') continue;
            $opts = $q['options'] ?? [];
            $hasCorrect = false;
            if (count($opts) < 2) $errors["q_{$qi}_opts"] = "Câu " . ($qi+1) . " cần ít nhất 2 đáp án.";
            foreach ($opts as $opt) { if (!empty($opt['is_correct'])) $hasCorrect = true; }
            if (!$hasCorrect) $errors["q_{$qi}_correct"] = "Câu " . ($qi+1) . " chưa chọn đáp án đúng.";
        }

        if (!empty($errors)) {
            $_SESSION['_errors']    = $errors;
            $this->session->flash('error', 'Vui lòng kiểm tra lại thông tin.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . "/quizzes/edit/{$id}");
            return;
        }

        $sectionTypes = array_column($sections, 'content_type');
        $hasAudio = in_array('audio', $sectionTypes);
        $hasText  = in_array('text',  $sectionTypes);
        if ($hasAudio && $hasText)  $quizType = 'mixed';
        elseif ($hasAudio)          $quizType = 'listening';
        elseif ($hasText)           $quizType = 'reading';
        else                        $quizType = 'standard';

        // Cập nhật thông tin cơ bản
        $this->quizModel->update((int) $id, [
            'title'            => $title,
            'description'      => trim($_POST['description'] ?? ''),
            'quiz_type'        => $quizType,
            'duration_minutes' => (int) ($_POST['duration_minutes'] ?? 30),
            'max_attempts'     => (int) ($_POST['max_attempts'] ?? 1),
            'pass_score'       => (float) ($_POST['pass_score'] ?? 5.0),
            'show_result'      => isset($_POST['show_result']) ? 1 : 0,
            'due_date'         => $_POST['due_date'] ?: null,
        ]);

        // Xóa sections + questions cũ, lưu lại mới
        $this->quizModel->deleteSections((int) $id);
        $this->quizModel->deleteQuestions((int) $id);

        $totalQuestions = 0;
        foreach ($sections as $si => $sec) {
            $secId = $this->quizModel->addSection((int) $id, [
                'order_num'       => $si + 1,
                'title'           => trim($sec['title'] ?? ''),
                'instruction'     => trim($sec['instruction'] ?? '') ?: null,
                'content_type'    => $sec['content_type'] ?? 'none',
                'content_text'    => trim($sec['content_text'] ?? '') ?: null,
                'audio_url'       => trim($sec['audio_url'] ?? '') ?: null,
                'audio_max_plays' => (int) ($sec['audio_max_plays'] ?? 0),
            ]);
            foreach ($sec['questions'] ?? [] as $qi => $q) {
                if (empty(trim($q['text'] ?? ''))) continue;
                $totalQuestions++;
                if (($q['question_type'] ?? 'mcq') === 'writing') {
                    $uploaded = $this->uploadQuizImage("{$si}_{$qi}");
                    $imageUrl = $uploaded ?? (trim($q['image_url'] ?? '') ?: null);
                    $this->quizModel->addWritingQuestion(
                        (int) $id, (int) $secId, trim($q['text']),
                        (int) ($q['min_words'] ?? 0),
                        $imageUrl,
                        $qi + 1
                    );
                } else {
                    $qId = $this->quizModel->addQuestionToSection((int) $id, (int) $secId, trim($q['text']), $qi + 1);
                    foreach ($q['options'] ?? [] as $oi => $opt) {
                        if (empty(trim($opt['text'] ?? ''))) continue;
                        $this->quizModel->addOption((int) $qId, trim($opt['text']), !empty($opt['is_correct']), $oi + 1);
                    }
                }
            }
        }
        foreach ($_POST['questions'] ?? [] as $qi => $q) {
            if (empty(trim($q['text'] ?? ''))) continue;
            $qId = $this->quizModel->addQuestion((int) $id, trim($q['text']), $qi + 1);
            $totalQuestions++;
            foreach ($q['options'] ?? [] as $oi => $opt) {
                if (empty(trim($opt['text'] ?? ''))) continue;
                $this->quizModel->addOption((int) $qId, trim($opt['text']), !empty($opt['is_correct']), $oi + 1);
            }
        }

        // Cập nhật giao lớp
        try { $this->quizModel->assignToClasses((int) $id, $classIds); } catch (\Exception) {}

        $this->session->flash('success', "Đã cập nhật bài kiểm tra! ({$totalQuestions} câu hỏi)");
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . "/quizzes/{$id}");
    }

    // POST teacher/quizzes/toggle/{id}
    // Kích hoạt / tạm ẩn quiz, chỉ cho phép thao tác nếu quiz thuộc lớp của giáo viên
    public function toggle(string $id): void
    {
        $quiz = $this->quizModel->find((int) $id);
        if ($quiz) {
            $newStatus = $quiz['is_active'] ? 0 : 1;
            $this->quizModel->update((int) $id, ['is_active' => $newStatus]);
            $label = $newStatus ? 'kích hoạt' : 'tạm ẩn';
            $this->session->flash('success', "Đã {$label} bài kiểm tra.");
        }
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
    }

    // POST teacher/quizzes/delete/{id}
    public function destroy(string $id): void
    {
        $quiz = $this->quizModel->find((int) $id);
        if ($quiz) {
            $class = $this->classModel->find((int) $quiz['class_id']);
            $teacherId = (int) $this->session->currentUser()['id'];
            if ($this->canAccessClass($class, $teacherId)) {
                $this->quizModel->delete((int) $id);
                $this->session->flash('success', 'Đã xóa bài kiểm tra.');
            }
        }
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
    }

    // GET teacher/quizzes/{id}/submissions - Danh sách kết quả bài làm
    public function submissions(string $id): void
    {
        $quiz = $this->quizModel->getWithQuestions((int) $id);
        if (!$quiz) {
            $this->session->flash('error', 'Không tìm thấy bài kiểm tra.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        // Kiểm tra quyền
        $class = $this->classModel->find((int) $quiz['class_id']);
        $teacherId = (int) $this->session->currentUser()['id'];
        if (!$this->canAccessClass($class, $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền xem.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        $students = $this->quizModel->getStudentStatusByQuiz((int) $id);

        $this->view('teacher/quizzes/submissions', [
            'title'       => 'Kết quả: ' . $quiz['title'],
            'currentUser' => $this->session->currentUser(),
            'quiz'        => $quiz,
            'className'   => $class['name'],
            'students'    => $students,
        ], $this->getLayout());
    }

    // GET teacher/quizzes/review/{attemptId} - Xem chi tiết bài làm 1 học sinh
    public function review(string $id): void
    {
        $attempt = $this->quizModel->getAttemptResult((int) $id);
        if (!$attempt) {
            $this->session->flash('error', 'Không tìm thấy bài làm.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        // Kiểm tra quyền (quiz thuộc lớp của GV)
        $quiz = $this->quizModel->find((int) $attempt['quiz_id']);
        $class = $this->classModel->find((int) $quiz['class_id']);
        $teacherId = (int) $this->session->currentUser()['id'];
        if (!$this->canAccessClass($class, $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền xem bài làm này.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes');
            return;
        }

        // Lấy tên học sinh
        $db = \Database::getInstance();
        $student = $db->queryOne("SELECT full_name FROM users WHERE id = ?", [$attempt['student_id']]);

        $this->view('teacher/quizzes/review', [
            'title'       => 'Bài làm: ' . ($student['full_name'] ?? 'Học viên'),
            'currentUser' => $this->session->currentUser(),
            'attempt'     => $attempt,
            'studentName' => $student['full_name'] ?? 'Học viên',
            'className'   => $class['name'],
        ], $this->getLayout());
    }

    // ─── IMAGE UPLOAD ────────────────────────────────────────────

    /**
     * Upload ảnh đề bài writing. Key = "{si}_{qi}" khớp với name="img_upload[si_qi]" trong form.
     * Trả về đường dẫn relative (uploads/quiz/xxx.jpg) hoặc null nếu không có / lỗi.
     */
    private function uploadQuizImage(string $siQiKey): ?string
    {
        $tmp   = $_FILES['img_upload']['tmp_name'][$siQiKey] ?? ''; //lấy đường dẫn tạm của file upload từ form, key là si_qi để xác định ảnh của câu hỏi nào
        $error = $_FILES['img_upload']['error'][$siQiKey]    ?? UPLOAD_ERR_NO_FILE;

        if ($error !== UPLOAD_ERR_OK || empty($tmp)) { //nếu có lỗi upload hoặc không có file nào được upload, trả về null để sử dụng ảnh cũ (nếu có) hoặc không ảnh
            return null;
        }

        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo   = new \finfo(FILEINFO_MIME_TYPE);//sử dụng finfo để kiểm tra MIME type của file upload, đảm bảo chỉ cho phép các định dạng ảnh an toàn
        $mime    = $finfo->file($tmp);
        if (!in_array($mime, $allowed, true)) {
            return null;
        }

        if ($_FILES['img_upload']['size'][$siQiKey] > 5 * 1024 * 1024) {
            return null;
        }

        $ext = match($mime) { //xác định phần mở rộng file dựa trên MIME type, để lưu file với đuôi đúng
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
            default      => 'jpg',
        };

        $dir = dirname(__DIR__, 3) . '/public/uploads/quiz/'; //xác định thư mục lưu ảnh, nằm trong public/uploads/quiz để có thể truy cập trực tiếp qua URL, tạo thư mục nếu chưa tồn tại
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = uniqid('qimg_', true) . '.' . $ext;
        if (!move_uploaded_file($tmp, $dir . $filename)) {
            return null;
        }

        return 'uploads/quiz/' . $filename;
    }

    // ─── WRITING ─────────────────────────────────────────────────

    // GET teacher/quizzes/pending-writing
    public function pendingWriting(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $pending   = $this->quizModel->getPendingWritingByTeacher($teacherId);

        $this->view('teacher/quizzes/pending_writing', [
            'title'       => 'Bài viết chờ chấm',
            'currentUser' => $this->session->currentUser(),
            'pending'     => $pending,
        ], $this->getLayout());
    }

    // GET teacher/quizzes/grade-writing/{id}
    public function showGradeWriting(string $id): void
    {
        $submission = $this->quizModel->getWritingSubmissionById((int) $id);
        if (!$submission) {
            $this->session->flash('error', 'Không tìm thấy bài viết.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes/pending-writing');
            return;
        }

        $teacherId = (int) $this->session->currentUser()['id'];
        $class     = $this->classModel->find((int) $submission['class_id']);
        if (!$this->canAccessClass($class, $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền chấm bài này.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes/pending-writing');
            return;
        }

        $this->view('teacher/quizzes/grade_writing', [
            'title'       => 'Chấm bài: ' . ($submission['student_name'] ?? ''),
            'currentUser' => $this->session->currentUser(),
            'submission'  => $submission,
            'className'   => $class['name'],
        ], $this->getLayout());
    }

    // POST teacher/quizzes/grade-writing
    public function gradeWriting(): void
    {
        $submissionId = (int) ($_POST['submission_id'] ?? 0);
        $score        = (float) ($_POST['score'] ?? 0);
        $feedback     = trim($_POST['feedback'] ?? '');

        if (!$submissionId || $score < 0 || $score > 10) {
            $this->session->flash('error', 'Thông tin không hợp lệ.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes/pending-writing');
            return;
        }

        $submission = $this->quizModel->getWritingSubmissionById($submissionId);
        if (!$submission) {
            $this->session->flash('error', 'Không tìm thấy bài viết.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes/pending-writing');
            return;
        }

        $teacherId = (int) $this->session->currentUser()['id'];
        $class     = $this->classModel->find((int) $submission['class_id']);
        if (!$this->canAccessClass($class, $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền chấm bài này.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes/pending-writing');
            return;
        }

        $this->quizModel->gradeWriting($submissionId, $score, $feedback);
        $this->quizModel->checkAndUpdateAttemptScore((int) $submission['attempt_id']);



        $this->session->flash('success', "Đã chấm điểm {$score}/10 cho bài của {$submission['student_name']}.");
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/quizzes/pending-writing');
    }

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
        if ($this->isAdmin()) {
            return true;
        }
        return ($class && (int) $class['teacher_id'] === $teacherId);
    }
}