<?php

class DocumentController extends Controller
{
    private function getDashboardLayout(): string
    {
        $role = $this->session->get('user_role');
        if ($role === 'teacher') return 'teacher';
        if ($role === 'student') return 'student';
        if ($role === 'admin' || $role === 'manager') return 'admin';
        return 'auth';
    }

    public function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
        $documentModel = new DocumentModel();
        
        $keyword    = trim($_GET['keyword'] ?? '');
        $category   = $_GET['category'] ?? 'all';
        $accessType = $_GET['access_type'] ?? 'all';
        $duration   = $_GET['duration'] ?? '';
        $sort       = $_GET['sort'] ?? 'newest';
        $page       = max(1, (int)($_GET['page'] ?? 1));
        $perPage    = 20;
        $role       = $this->session->get('user_role') ?? '';

        if (!empty($_GET['is_internal'])) {
            $accessType = 'internal';
        }

        $allDocuments = $documentModel->getFilteredDocuments($keyword, $category, $accessType, $role);

        // Filter by duration if specified
        if ($duration !== '') {
            $allDocuments = array_values(array_filter($allDocuments, function($doc) use ($duration) {
                $dur = (int)($doc['duration_minutes'] ?? 0);
                if ($duration === 'under_30') return $dur > 0 && $dur < 30;
                if ($duration === '30_60') return $dur >= 30 && $dur <= 60;
                if ($duration === 'over_60') return $dur > 60;
                return true;
            }));
        }

        // Sort
        if ($sort === 'oldest') {
            usort($allDocuments, fn($a, $b) => strcmp($a['created_at'] ?? '', $b['created_at'] ?? ''));
        } elseif ($sort === 'name_asc') {
            usort($allDocuments, fn($a, $b) => strcmp(mb_strtolower($a['title'] ?? ''), mb_strtolower($b['title'] ?? '')));
        } elseif ($sort === 'name_desc') {
            usort($allDocuments, fn($a, $b) => strcmp(mb_strtolower($b['title'] ?? ''), mb_strtolower($a['title'] ?? '')));
        } elseif ($sort === 'duration_desc') {
            usort($allDocuments, fn($a, $b) => ($b['duration_minutes'] ?? 0) <=> ($a['duration_minutes'] ?? 0));
        }

        $total = count($allDocuments);
        $totalPages = (int)ceil($total / $perPage);
        $documentList = array_slice($allDocuments, ($page - 1) * $perPage, $perPage);

        return $this->view('documents/index', [
            'documentList'      => $documentList,
            'title'             => 'Tài Liệu & Bộ Đề Tự Luyện - EduCenter',
            'currentCategory'   => $category,
            'currentAccessType' => $accessType,
            'currentDuration'   => $duration,
            'currentSort'       => $sort,
            'keyword'           => $keyword,
            'userRole'          => $role,
            'page'              => $page,
            'perPage'           => $perPage,
            'total'             => $total,
            'totalPages'        => $totalPages,
            'isDocumentPage'    => true 
        ], $this->getDashboardLayout());
    }

    public function detail($slug)
    {
        $role = $this->session->get('user_role') ?? '';
        $isStaff = in_array($role, ['admin', 'teacher', 'manager']);
        $isStudent = ($role === 'student');

        $documentModel = new DocumentModel();
        $document = $documentModel->getBySlug($slug, $isStaff);

        if (!$document) {
            $this->abort(404, 'Tài liệu không tồn tại');
        }

        $accessType = $document['access_type'] ?? ($document['is_internal'] ? 'internal' : 'public');
        if ($accessType === 'internal' && !$isStaff) {
            $this->abort(403, 'Tài liệu này chỉ dành riêng cho nội bộ trung tâm.');
        }

        if ($accessType === 'student' && !$isStudent && !$isStaff) {
            $this->session->flash('error', 'Tài liệu này chỉ dành cho Học viên. Vui lòng đăng nhập để xem chi tiết.');
            $this->redirect('auth/login');
            return;
        }

        audit_log(
            'DOCUMENT_VIEW',
            'Document',
            "Xem/Tải chi tiết tài liệu: {$document['title']}",
            'Document',
            (string)$document['id'],
            null,
            ['slug' => $slug, 'access_type' => $accessType]
        );

        return $this->view('documents/detail', [
            'document' => $document,
            'title' => htmlspecialchars($document['title']) . ' - EduCenter',
            'userRole' => $role,
            'isDocumentPage' => true
        ], $this->getDashboardLayout());
    }

    /**
     * Mở giao diện làm bài tự luyện mô phỏng (R, L, W)
     */
    public function practice($slug)
    {
        $role = $this->session->get('user_role') ?? '';
        $isStaff = in_array($role, ['admin', 'teacher', 'manager']);
        $isStudent = ($role === 'student');

        $documentModel = new DocumentModel();
        $document = $documentModel->getBySlug($slug, $isStaff);

        if (!$document) {
            $this->abort(404, 'Bộ đề không tồn tại');
        }

        $accessType = $document['access_type'] ?? ($document['is_internal'] ? 'internal' : 'public');
        if ($accessType === 'internal' && !$isStaff) {
            $this->abort(403, 'Bộ đề này chỉ dành riêng cho nội bộ trung tâm.');
        }

        if ($accessType === 'student' && !$isStudent && !$isStaff) {
            $this->session->flash('error', 'Bộ đề tự luyện này chỉ dành cho Học viên. Vui lòng đăng nhập để làm bài.');
            $this->redirect('auth/login');
            return;
        }

        // Kiểm tra xem có phải danh mục tự luyện R, L, W không
        $practiceCategories = ['bo-de-r', 'bo-de-l', 'bo-de-w'];
        if (!in_array($document['category'], $practiceCategories)) {
            $this->redirect('tai-lieu/' . $slug);
            return;
        }

        // Nếu liên kết với Quiz, tự động fallback các thông tin còn thiếu từ Quiz
        $linkedQuiz = null;
        if (!empty($document['quiz_id'])) {
            require_once __DIR__ . '/../models/QuizModel.php';
            $quizModel = new QuizModel();
            $linkedQuiz = $quizModel->getFullQuiz((int)$document['quiz_id']);
            if ($linkedQuiz) {
                if (empty($document['file_path']) && !empty($linkedQuiz['pdf_url'])) {
                    $document['file_path'] = $linkedQuiz['pdf_url'];
                }
                if (empty($document['audio_url']) && !empty($linkedQuiz['audio_url'])) {
                    $document['audio_url'] = $linkedQuiz['audio_url'];
                }
                if (empty($document['duration_minutes']) && !empty($linkedQuiz['duration_minutes'])) {
                    $document['duration_minutes'] = $linkedQuiz['duration_minutes'];
                }
                if (empty($document['total_questions'])) {
                    $document['total_questions'] = $quizModel->getQuestionCount((int)$document['quiz_id']);
                }
            }
        }

        $parsedAnswers = $documentModel->parseAnswerKeys($document['answer_keys'] ?? '');
        $totalQuestions = (int)($document['total_questions'] ?? 0);
        if ($totalQuestions <= 0) {
            $totalQuestions = count($parsedAnswers);
        }
        if ($totalQuestions <= 0) {
            $totalQuestions = 40; // Default IELTS count
        }

        return $this->view('documents/practice', [
            'document'       => $document,
            'linkedQuiz'     => $linkedQuiz,
            'totalQuestions' => $totalQuestions,
            'currentUser'    => $this->session->currentUser(),
            'title'          => 'Làm bài tự luyện: ' . htmlspecialchars($document['title']),
            'isFullWidth'    => true,
        ], 'exam'); // Focus/standalone layout — không header/footer, tránh vỡ giao diện với khách vãng lai
    }

    /**
     * Nộp bài tự luyện mô phỏng
     */
    public function submitPractice($slug)
    {
        $role = $this->session->get('user_role') ?? '';
        $isStaff = in_array($role, ['admin', 'teacher', 'manager']);
        $isStudent = ($role === 'student');

        $documentModel = new DocumentModel();
        $document = $documentModel->getBySlug($slug, $isStaff);

        if (!$document) {
            $this->abort(404, 'Bộ đề không tồn tại');
        }

        $accessType = $document['access_type'] ?? ($document['is_internal'] ? 'internal' : 'public');
        if ($accessType === 'internal' && !$isStaff) {
            $this->abort(403, 'Không có quyền truy cập');
        }
        if ($accessType === 'student' && !$isStudent && !$isStaff) {
            $this->session->flash('error', 'Vui lòng đăng nhập học viên.');
            $this->redirect('auth/login');
            return;
        }

        $currentUser = $this->session->currentUser();
        $userId = $currentUser['id'] ?? null;
        $guestName = trim($_POST['guest_name'] ?? '');
        $guestPhone = trim($_POST['guest_phone'] ?? '');
        $guestEmail = trim($_POST['guest_email'] ?? '');

        $category = $document['category'];
        $attemptId = null;

        if ($category === 'bo-de-w') {
            // WRITING: Không chấm điểm, lưu bài viết và hiển thị gợi ý & bài mẫu
            $writingContent = trim($_POST['writing_content'] ?? '');
            if (empty($writingContent) && !empty($_POST['writing'])) {
                if (is_array($_POST['writing'])) {
                    $parts = [];
                    foreach ($_POST['writing'] as $t => $w) {
                        if (trim($w) !== '') {
                            $parts[] = "=== TASK {$t} ===\n" . trim($w);
                        }
                    }
                    $writingContent = implode("\n\n", $parts);
                } else {
                    $writingContent = trim($_POST['writing']);
                }
            }
            
            $attemptId = $documentModel->savePracticeAttempt([
                'document_id'    => (int)$document['id'],
                'user_id'        => $userId ? (int)$userId : null,
                'guest_name'     => $guestName ?: null,
                'guest_phone'    => $guestPhone ?: null,
                'guest_email'    => $guestEmail ?: null,
                'score'          => null,
                'correct_count'  => 0,
                'total_questions'=> 0,
                'answers_json'   => null,
                'writing_content'=> $writingContent,
            ]);

            $this->session->flash('success', 'Nộp bài viết thành công! Bạn có thể xem gợi ý và bài viết mẫu bên dưới.');
        } else {
            // READING & LISTENING: Tự động chấm điểm
            $rawAnswers = $_POST['answers'] ?? []; // answers[1] = 'A' OR answers[section][q]
            $answers = [];
            $flattenAnswers = function($items) use (&$flattenAnswers, &$answers) {
                if (is_array($items)) {
                    foreach ($items as $k => $v) {
                        if (is_array($v)) {
                            $flattenAnswers($v);
                        } else {
                            $answers[$k] = is_string($v) ? trim($v) : $v;
                        }
                    }
                }
            };
            $flattenAnswers($rawAnswers);

            $gradeResult = $documentModel->gradePractice((int)$document['id'], $answers);

            $attemptId = $documentModel->savePracticeAttempt([
                'document_id'    => (int)$document['id'],
                'user_id'        => $userId ? (int)$userId : null,
                'guest_name'     => $guestName ?: null,
                'guest_phone'    => $guestPhone ?: null,
                'guest_email'    => $guestEmail ?: null,
                'score'          => $gradeResult['score'],
                'correct_count'  => $gradeResult['correct'],
                'total_questions'=> $gradeResult['total'],
                'answers_json'   => json_encode($gradeResult['details'], JSON_UNESCAPED_UNICODE),
                'writing_content'=> null,
            ]);

            $this->session->flash('success', "Nộp bài thành công! Bạn đạt {$gradeResult['score']}/10 ({$gradeResult['correct']}/{$gradeResult['total']} câu đúng).");
        }

        $this->redirect('tai-lieu/' . $slug . '/ket-qua/' . $attemptId);
    }

    /**
     * Xem kết quả bài làm tự luyện
     */
    public function practiceResult($slug, $attemptId)
    {
        $role = $this->session->get('user_role') ?? '';
        $isStaff = in_array($role, ['admin', 'teacher', 'manager']);
        $documentModel = new DocumentModel();
        $document = $documentModel->getBySlug($slug, $isStaff);
        if (!$document) {
            $this->abort(404, 'Tài liệu không tồn tại');
        }

        $attempt = $documentModel->getPracticeAttempt((int)$attemptId);
        if (!$attempt || (int)$attempt['document_id'] !== (int)$document['id']) {
            $this->abort(404, 'Kết quả không tồn tại');
        }

        $currentUser = $this->session->currentUser();
        $currentUserId = $currentUser['id'] ?? null;
        if ($role === 'student' && !empty($attempt['user_id']) && (int)$attempt['user_id'] !== (int)$currentUserId) {
            $this->abort(403, 'Bạn không có quyền xem kết quả làm bài của học viên khác.');
        }

        $details = [];
        if (!empty($attempt['answers_json'])) {
            $details = json_decode($attempt['answers_json'], true) ?: [];
        }

        return $this->view('documents/practice_result', [
            'document' => $document,
            'attempt'  => $attempt,
            'details'  => $details,
            'title'    => 'Kết quả tự luyện: ' . htmlspecialchars($document['title']),
        ], $this->getDashboardLayout());
    }
}
