<?php
/**
 * GradeController - Kết quả học tập của học viên
 */
class GradeController extends Controller
{
    private QuizModel $quizModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_STUDENT, ROLE_ADMIN);
        $this->quizModel = new QuizModel();
    }

    public function index(): void
    {
        $currentUser = $this->session->currentUser();
        $studentId   = (int) $currentUser['id'];

        // ── Lịch sử làm bài thi / bài tập (quiz attempts) ─────────
        $attempts = $this->quizModel->getStudentAttempts($studentId);

        // Chuẩn hoá thành $grades thống nhất theo student/quizzes
        $grades = [];
        foreach ($attempts as $a) {
            $submitted = !empty($a['submitted_at']);
            $score     = $submitted ? (float) $a['score'] : null;
            $passScore = (float) $a['pass_score'];
            $skillType = $a['skill_type'] ?? 'reading';
            $category  = ($a['category'] ?? '') === 'test' ? 'test' : 'exercise';

            // Kiểm tra trạng thái chấm bài cho Writing
            $hasPendingWriting = false;
            $writingSubmissions = [];
            if ($skillType === 'writing' && $submitted) {
                $writingSubmissions = $this->quizModel->getWritingSubmissionsByAttempt((int) $a['id']);
                $hasPendingWriting = !empty($writingSubmissions) && count(array_filter($writingSubmissions, fn($w) => $w['score'] === null)) > 0;
            }

            if (($a['status'] ?? '') === 'disqualified') {
                $status = 'disqualified';
            } elseif (!$submitted) {
                $status = 'doing';
            } elseif ($hasPendingWriting) {
                $status = 'pending';
            } else {
                $status = ($score !== null && $score >= $passScore) ? 'pass' : 'fail';
            }

            $grades[] = [
                'id'                      => (int)$a['id'],
                'attempt_id'              => (int)$a['id'],
                'quiz_id'                 => (int)$a['quiz_id'],
                'title'                   => $a['quiz_title'],
                'skill_type'              => $skillType,
                'category'                => $category,
                'class_name'              => $a['class_name'] ?? 'Tất cả lớp',
                'lesson_order_num'        => $a['lesson_order_num'] ?? null,
                'lesson_title'            => $a['lesson_title'] ?? null,
                'score'                   => $score,
                'pass_score'              => $passScore,
                'correct_count'           => (int)($a['correct_count'] ?? 0),
                'total_questions'         => (int)($a['total_questions'] ?? 0),
                'status'                  => $status,
                'disqualification_reason' => $a['disqualification_reason'] ?? null,
                'date'                    => $submitted ? $a['submitted_at'] : null,
                'has_result'              => $submitted,
                'writing_task_count'      => (int)($a['writing_task_count'] ?? 1),
                'pdf_url'                 => $a['pdf_url'] ?? '',
            ];
        }

        // Sắp xếp theo ngày làm bài mới nhất
        usort($grades, function($a, $b) {
            $tA = !empty($a['date']) ? strtotime($a['date']) : 0;
            $tB = !empty($b['date']) ? strtotime($b['date']) : 0;
            return $tB <=> $tA;
        });

        // ── Thống kê điểm & Phân loại theo Kỹ năng / Mục đích ──────
        $submittedGrades = array_filter($grades, fn($g) => $g['status'] !== 'doing');
        $gradedGrades    = array_filter($submittedGrades, fn($g) => $g['status'] !== 'pending' && $g['status'] !== 'disqualified' && $g['score'] !== null);
        $pendingCount    = count(array_filter($grades, fn($g) => $g['status'] === 'pending'));
        $passCount       = count(array_filter($gradedGrades, fn($g) => $g['status'] === 'pass'));
        $totalGrades     = count($grades);

        // Đếm theo kỹ năng
        $listeningCount  = count(array_filter($grades, fn($g) => $g['skill_type'] === 'listening'));
        $readingCount    = count(array_filter($grades, fn($g) => $g['skill_type'] === 'reading'));
        $writingCount    = count(array_filter($grades, fn($g) => $g['skill_type'] === 'writing'));

        // Đếm theo phân loại
        $testCount       = count(array_filter($grades, fn($g) => $g['category'] === 'test'));
        $exerciseCount   = count(array_filter($grades, fn($g) => $g['category'] === 'exercise'));

        $avgScore = !empty($gradedGrades)
            ? round_ielts_band(array_sum(array_column(array_values($gradedGrades), 'score')) / count($gradedGrades))
            : 0.0;

        audit_log(
            'GRADE_VIEW',
            'Grade',
            "Học viên xem bảng kết quả học tập (Điểm TB: {$avgScore}/9.0, Tổng bài: {$totalGrades})",
            'Grade',
            (string)$studentId,
            null,
            ['avg_score' => $avgScore, 'total_grades' => $totalGrades]
        );

        $this->view('student/grades', [
            'title'          => 'Kết quả học tập & Bảng điểm',
            'currentUser'    => $currentUser,
            'grades'         => $grades,
            'avgScore'       => $avgScore,
            'passCount'      => $passCount,
            'pendingCount'   => $pendingCount,
            'totalGrades'    => $totalGrades,
            'listeningCount' => $listeningCount,
            'readingCount'   => $readingCount,
            'writingCount'   => $writingCount,
            'testCount'      => $testCount,
            'exerciseCount'  => $exerciseCount,
        ], 'student');
    }
}
