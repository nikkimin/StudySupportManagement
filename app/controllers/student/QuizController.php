<?php
/**
 * Student\QuizController - Làm bài kiểm tra trắc nghiệm (phía Học viên)
 */
class QuizController extends Controller
{
    private QuizModel         $quizModel;
    private NotificationModel $notifModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_STUDENT);
        $this->quizModel  = new QuizModel();
        $this->notifModel = new NotificationModel();
    }

    // GET student/quizzes - Danh sách bài kiểm tra
    public function index(): void
    {
        $studentId = (int) $this->session->currentUser()['id'];
        $quizzes   = $this->quizModel->getActiveForStudent($studentId);
        $attempts  = $this->quizModel->getStudentAttempts($studentId);

        $this->view('student/quizzes/index', [
            'title'       => 'Bài kiểm tra trắc nghiệm',
            'currentUser' => $this->session->currentUser(),
            'quizzes'     => $quizzes,
            'attempts'    => $attempts,
        ], 'student');
    }

    // GET student/quizzes/{id} - Hiển thị trang làm bài
    public function show(string $id): void
    {
        $studentId = (int) $this->session->currentUser()['id'];
        $quiz      = $this->quizModel->getFullQuiz((int) $id);

        if (!$quiz || !$quiz['is_active']) {
            $this->session->flash('error', 'Bài kiểm tra không tồn tại hoặc chưa mở.');
            $this->redirect('student/quizzes');
            return;
        }

        // Kiểm tra số lần làm
        $attemptCount = $this->quizModel->countAttempts((int) $id, $studentId);
        if ($attemptCount >= (int) $quiz['max_attempts']) {
            $this->session->flash('error', 'Bạn đã hết lượt làm bài kiểm tra này.');
            $this->redirect('student/quizzes');
            return;
        }

        // Kiểm tra hạn nộp
        if ($quiz['due_date'] && strtotime($quiz['due_date']) < time()) {
            $this->session->flash('error', 'Bài kiểm tra đã hết hạn nộp.');
            $this->redirect('student/quizzes');
            return;
        }

        $this->view('student/quizzes/take', [
            'title'        => 'Làm bài: ' . $quiz['title'],
            'currentUser'  => $this->session->currentUser(),
            'quiz'         => $quiz,
            'attemptCount' => $attemptCount,
        ], 'student');
    }

    // POST student/quizzes/{id}/submit - Nộp bài
    public function submit(string $id): void
    {
        $studentId = (int) $this->session->currentUser()['id'];
        $quiz      = $this->quizModel->getFullQuiz((int) $id);

        if (!$quiz || !$quiz['is_active']) {
            $this->session->flash('error', 'Bài kiểm tra không hợp lệ.');
            $this->redirect('student/quizzes');
            return;
        }

        // Kiểm tra lượt
        $attemptCount = $this->quizModel->countAttempts((int) $id, $studentId);
        if ($attemptCount >= (int) $quiz['max_attempts']) {
            $this->session->flash('error', 'Bạn đã hết lượt làm.');
            $this->redirect('student/quizzes');
            return;
        }

        $allQ    = $quiz['all_questions'] ?? [];
        $answers = $_POST['answers']  ?? [];
        $writing = $_POST['writing']  ?? [];

        // Tách MCQ và Writing
        $mcqQ     = array_filter($allQ, fn($q) => ($q['question_type'] ?? 'mcq') !== 'writing');
        $writingQ = array_filter($allQ, fn($q) => ($q['question_type'] ?? 'mcq') === 'writing');

        // total_questions chỉ tính MCQ (cơ sở chấm tự động)
        $totalMcq = count($mcqQ);

        // Tạo attempt
        $attemptId = $this->quizModel->createAttempt((int) $id, $studentId, $totalMcq);

        // Lưu câu trả lời MCQ
        foreach ($mcqQ as $q) {
            $selectedOptionId = isset($answers[$q['id']]) ? (int) $answers[$q['id']] : null;
            $this->quizModel->saveAnswer((int) $attemptId, (int) $q['id'], $selectedOptionId);
        }

        // Lưu bài viết (Writing)
        foreach ($writingQ as $q) {
            $text = trim($writing[$q['id']] ?? '');
            if ($text !== '') {
                $wordCount = str_word_count(strip_tags($text));
                $this->quizModel->saveWritingAnswer((int) $attemptId, (int) $q['id'], $text, $wordCount);
            }
        }

        // Chấm điểm MCQ
        $result = $this->quizModel->gradeAttempt((int) $attemptId);

        $hasWriting = !empty($writingQ);
        if ($hasWriting) {
            $wCount = count($writingQ);
            $this->session->flash('success', "Nộp bài thành công! MCQ: {$result['score']}/10. {$wCount} bài viết đang chờ giáo viên chấm.");

            // Gửi thông báo cho giáo viên: học sinh nộp bài writing
            $teacherId = $this->notifModel->getTeacherIdByClass((int) $quiz['class_id']);
            if ($teacherId) {
                $studentName = $this->session->currentUser()['full_name'] ?? 'Học viên';
                $this->notifModel->createNotification(
                    $teacherId,
                    'quiz_submitted',
                    '📝 ' . $studentName . ' vừa nộp bài viết',
                    $studentName . ' đã nộp bài kiểm tra "' . $quiz['title'] . '" (phần viết đang chờ chấm).',
                    url('teacher/quizzes/pending-writing')
                );
            }
        } else {
            $this->session->flash('success', "Nộp bài thành công! Điểm: {$result['score']}/10 ({$result['correct']}/{$result['total']} câu đúng)");
        }
        $this->redirect("student/quizzes/result/{$attemptId}");
    }

    // GET student/quizzes/result/{attemptId} - Xem kết quả
    public function result(string $id): void
    {
        $studentId = (int) $this->session->currentUser()['id'];
        $attempt   = $this->quizModel->getAttemptResult((int) $id);

        if (!$attempt || (int) $attempt['student_id'] !== $studentId) {
            $this->session->flash('error', 'Không tìm thấy kết quả.');
            $this->redirect('student/quizzes');
            return;
        }

        $writingSubmissions = $this->quizModel->getWritingSubmissionsByAttempt((int) $id);

        $this->view('student/quizzes/result', [
            'title'              => 'Kết quả: ' . $attempt['quiz_title'],
            'currentUser'        => $this->session->currentUser(),
            'attempt'            => $attempt,
            'writingSubmissions' => $writingSubmissions,
        ], 'student');
    }
}