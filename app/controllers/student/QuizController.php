<?php
/**
 * Student\QuizController v2 - Làm bài kiểm tra (phía Học viên)
 * Hỗ trợ: Exercise/Test, Listening/Reading/Writing, PDF đề bài, Mã truy cập
 */
class QuizController extends Controller
{
    private QuizModel $quizModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_STUDENT);
        $this->quizModel = new QuizModel();
    }

    // ═══════════════════════════════════════════════════════════
    // INDEX — Danh sách bài kiểm tra
    // ═══════════════════════════════════════════════════════════

    public function index(): void
    {
        $studentId = (int) $this->session->currentUser()['id'];
        $quizzes   = $this->quizModel->getActiveForStudent($studentId);
        $attempts  = $this->quizModel->getStudentAttempts($studentId);

        $this->view('student/quizzes/index', [
            'title'       => 'Bài kiểm tra',
            'currentUser' => $this->session->currentUser(),
            'quizzes'     => $quizzes,
            'attempts'    => $attempts,
        ], 'student');
    }

    // ═══════════════════════════════════════════════════════════
    // VERIFY CODE — Xác thực mã truy cập (chỉ cho bài kiểm tra)
    // ═══════════════════════════════════════════════════════════

    public function verifyCode(): void
    {
        $quizId = (int) ($_POST['quiz_id'] ?? 0);
        $code   = trim($_POST['access_code'] ?? '');

        if (!$quizId || strlen($code) !== 5) {
            $this->session->flash('error', 'Mã truy cập không hợp lệ.');
            $this->redirect('student/quizzes');
            return;
        }

        $quiz = $this->quizModel->find($quizId);
        if (!$quiz || $quiz['category'] !== 'test') {
            $this->session->flash('error', 'Bài kiểm tra không tồn tại.');
            $this->redirect('student/quizzes');
            return;
        }

        if ($this->quizModel->verifyAccessCode($quizId, $code)) {
            // Lưu xác thực vào session
            $_SESSION['quiz_code_verified_' . $quizId] = true;
            $this->redirect("student/quizzes/{$quizId}");
        } else {
            $this->session->flash('error', 'Mã truy cập không đúng. Vui lòng thử lại.');
            $this->redirect('student/quizzes');
        }
    }

    // ═══════════════════════════════════════════════════════════
    // SHOW — Trang làm bài
    // ═══════════════════════════════════════════════════════════

    public function show(string $id): void
    {
        $studentId = (int) $this->session->currentUser()['id'];
        $quiz      = $this->quizModel->getFullQuiz((int) $id);

        if (!$quiz || !$quiz['is_active']) {
            $this->session->flash('error', 'Bài kiểm tra không tồn tại hoặc chưa mở.');
            $this->redirect('student/quizzes');
            return;
        }

        // Kiểm tra mã truy cập (bài kiểm tra)
        if ($quiz['category'] === 'test') {
            if (empty($_SESSION['quiz_code_verified_' . $id])) {
                $this->session->flash('error', 'Vui lòng nhập mã truy cập để làm bài kiểm tra.');
                $this->redirect('student/quizzes');
                return;
            }
        }

        // Kiểm tra số lần làm (đã hết lượt CHÍNH THỨC thì chuyển sang chế độ Luyện tập lại,
        // không khóa bài — trừ khi hết lượt và bài đã hết hạn nộp, xử lý ở dưới)
        $attemptCount   = $this->quizModel->countAttempts((int) $id, $studentId);
        $maxAttempts    = (int) $quiz['max_attempts'];
        $effectiveMax   = $this->quizModel->getEffectiveMaxAttempts((int) $id, $studentId, $maxAttempts);
        $isPracticeMode = ($effectiveMax > 0 && $attemptCount >= $effectiveMax);

        // Kiểm tra hạn nộp
        if ($quiz['due_date'] && strtotime($quiz['due_date']) < time()) {
            $this->session->flash('error', 'Bài kiểm tra đã hết hạn nộp.');
            $this->redirect('student/quizzes');
            return;
        }

        audit_log(
            'QUIZ_START',
            'Quiz',
            "Học viên bắt đầu làm bài: {$quiz['title']} (" . ($isPracticeMode
                ? 'Chế độ luyện tập lại'
                : 'Lần làm thứ: ' . ($attemptCount + 1)) . ")",
            'Quiz',
            (string)$id,
            null,
            ['category' => $quiz['category'], 'skill_type' => $quiz['skill_type'], 'attempt_num' => $attemptCount + 1, 'is_practice' => $isPracticeMode]
        );

        $this->view('student/quizzes/take', [
            'title'          => 'Làm bài: ' . $quiz['title'],
            'currentUser'    => $this->session->currentUser(),
            'quiz'           => $quiz,
            'attemptCount'   => $attemptCount,
            'isPracticeMode' => $isPracticeMode,
        ], 'student');
    }

    // ═══════════════════════════════════════════════════════════
    // SUBMIT — Nộp bài
    // ═══════════════════════════════════════════════════════════

    public function submit(string $id): void
    {
        $studentId = (int) $this->session->currentUser()['id'];
        $quiz      = $this->quizModel->getFullQuiz((int) $id);

        if (!$quiz || !$quiz['is_active']) {
            $this->session->flash('error', 'Bài kiểm tra không hợp lệ.');
            $this->redirect('student/quizzes');
            return;
        }

        // Kiểm tra mã truy cập (bài kiểm tra)
        if ($quiz['category'] === 'test') {
            if (empty($_SESSION['quiz_code_verified_' . $id])) {
                $this->session->flash('error', 'Chưa xác thực mã làm bài kiểm tra này.');
                $this->redirect('student/quizzes');
                return;
            }
        }

        // Kiểm tra hạn nộp
        if ($quiz['due_date'] && strtotime($quiz['due_date']) < time()) {
            $this->session->flash('error', 'Bài kiểm tra đã hết hạn nộp.');
            $this->redirect('student/quizzes');
            return;
        }

        // Kiểm tra lượt — hết lượt chính thức thì nộp bài ở chế độ Luyện tập lại (không khóa bài)
        $attemptCount   = $this->quizModel->countAttempts((int) $id, $studentId);
        $maxAttempts    = (int) $quiz['max_attempts'];
        $effectiveMax   = $this->quizModel->getEffectiveMaxAttempts((int) $id, $studentId, $maxAttempts);
        $isPracticeMode = ($effectiveMax > 0 && $attemptCount >= $effectiveMax);

        $skillType = $quiz['skill_type'];

        if ($skillType === 'writing') {
            // ── Writing ──
            $taskCount = (int) ($quiz['writing_task_count'] ?? 1);
            $attemptId = $this->quizModel->createAttempt((int) $id, $studentId, 0, $isPracticeMode);

            $writing = $_POST['writing'] ?? [];
            for ($t = 1; $t <= $taskCount; $t++) {
                $text = trim($writing[$t] ?? '');
                if ($text !== '') {
                    $wordCount = str_word_count(strip_tags($text));
                    $this->quizModel->saveWritingSubmission((int) $attemptId, $t, $text, $wordCount);
                }
            }

            // Submit attempt (writing chưa có điểm)
            $db = \Database::getInstance();
            $db->execute(
                "UPDATE quiz_attempts SET submitted_at = NOW() WHERE id = ?",
                [$attemptId]
            );

            audit_log(
                'WRITING_SUBMIT',
                'Quiz',
                "Học viên nộp bài viết tự luận (Writing) cho bài \"{$quiz['title']}\" (Mã bài nộp: #{$attemptId})" . ($isPracticeMode ? ' [Luyện tập lại]' : ''),
                'QuizAttempt',
                (string)$attemptId,
                null,
                ['quiz_id' => $id, 'quiz_title' => $quiz['title'], 'task_count' => $taskCount, 'is_practice' => $isPracticeMode]
            );

            $this->session->flash('success', $isPracticeMode
                ? "Nộp bài luyện tập thành công! {$taskCount} task(s) đang chờ giáo viên chấm (điểm luyện tập không tính vào kết quả chính thức)."
                : "Nộp bài thành công! {$taskCount} task(s) đang chờ giáo viên chấm.");
        } else {
            // ── Listening / Reading ──
            $answers = $_POST['answers'] ?? []; // answers[section_id][question_num] = 'A'

            // Tính tổng câu hỏi
            $totalQuestions = (int) $quiz['total_questions'];
            $attemptId = $this->quizModel->createAttempt((int) $id, $studentId, $totalQuestions, $isPracticeMode);

            // Lưu câu trả lời
            foreach ($quiz['parts'] as $part) {
                foreach ($part['sections'] as $section) {
                    $sectionId = (int) $section['id'];
                    $qCount    = (int) $section['question_count'];

                    for ($q = 1; $q <= $qCount; $q++) {
                        $answerText = trim($answers[$sectionId][$q] ?? '');
                        $this->quizModel->saveAttemptAnswer(
                            (int) $attemptId,
                            $sectionId,
                            $q,
                            $answerText ?: null
                        );
                    }
                }
            }

            // Chấm điểm tự động
            $result = $this->quizModel->gradeAttempt((int) $attemptId);

            audit_log(
                'QUIZ_SUBMIT',
                'Quiz',
                "Học viên hoàn thành bài kiểm tra trắc nghiệm \"{$quiz['title']}\": Điểm {$result['score']}/10 ({$result['correct']}/{$result['total']} câu)" . ($isPracticeMode ? ' [Luyện tập lại]' : ''),
                'QuizAttempt',
                (string)$attemptId,
                null,
                ['score' => $result['score'], 'correct' => $result['correct'], 'total' => $result['total'], 'is_practice' => $isPracticeMode]
            );

            $this->session->flash('success', $isPracticeMode
                ? "Nộp bài luyện tập thành công! Điểm: {$result['score']}/10 ({$result['correct']}/{$result['total']} câu đúng) — Đây là điểm luyện tập, không tính vào kết quả chính thức."
                : "Nộp bài thành công! Điểm: {$result['score']}/10 ({$result['correct']}/{$result['total']} câu đúng)"
            );
        }

        // Xóa mã xác thực (nếu là test)
        unset($_SESSION['quiz_code_verified_' . $id]);

        $this->redirect("student/quizzes/result/{$attemptId}");
    }

    // ═══════════════════════════════════════════════════════════
    // RESULT — Xem kết quả
    // ═══════════════════════════════════════════════════════════

    public function result(string $id): void
    {
        $studentId = (int) $this->session->currentUser()['id'];
        $attempt   = $this->quizModel->getAttemptResult((int) $id);

        if (!$attempt || (int) $attempt['student_id'] !== $studentId) {
            $this->session->flash('error', 'Không tìm thấy kết quả.');
            $this->redirect('student/quizzes');
            return;
        }

        $writingSubmissions = [];
        if (($attempt['skill_type'] ?? '') === 'writing') {
            $writingSubmissions = $this->quizModel->getWritingSubmissionsByAttempt((int) $id);
        }

        $this->view('student/quizzes/result', [
            'title'              => 'Kết quả: ' . $attempt['quiz_title'],
            'currentUser'        => $this->session->currentUser(),
            'attempt'            => $attempt,
            'writingSubmissions' => $writingSubmissions,
        ], 'student');
    }
}