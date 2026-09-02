<?php
/**
 * GradeController - Kết quả học tập của học viên
 */
class GradeController extends Controller
{
    private QuizModel       $quizModel;
    private AttendanceModel $attendanceModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_STUDENT, ROLE_ADMIN);
        $this->quizModel       = new QuizModel();
        $this->attendanceModel = new AttendanceModel();
    }

    public function index(): void
    {
        $currentUser = $this->session->currentUser();
        $studentId   = (int) $currentUser['id'];

        // ── Lịch sử bài tập (quiz attempts) ──────────────────────
        $attempts = $this->quizModel->getStudentAttempts($studentId);

        // Chuẩn hoá thành $grades để view xử lý thống nhất
        $grades = [];
        foreach ($attempts as $a) {
            $submitted = !empty($a['submitted_at']);
            $score     = $submitted ? (float) $a['score'] : null;
            $passScore = (float) $a['pass_score'];

            // Kiểm tra có writing đang chờ chấm không
            $hasPendingWriting = false;
            if ($submitted && $score !== null) {
                $writings = $this->quizModel->getWritingSubmissionsByAttempt((int) $a['id']);
                $hasPendingWriting = !empty($writings) && count(array_filter($writings, fn($w) => $w['score'] === null)) > 0;
            }

            if (!$submitted) {
                $status = 'doing';
            } elseif ($hasPendingWriting) {
                $status = 'pending';
            } else {
                $status = ($score !== null && $score >= $passScore) ? 'pass' : 'fail';
            }

            $grades[] = [
                'id'         => $a['id'],
                'title'      => $a['quiz_title'],
                'class_name' => $a['class_name'] ?? 'Tất cả lớp',
                'score'      => $score,
                'pass_score' => $passScore,
                'status'     => $status,
                'date'       => $submitted ? $a['submitted_at'] : null,
                'has_result' => $submitted,
            ];
        }

        // Lấy thêm danh sách bài nộp tự luận (Assignment submissions)
        $db = Database::getInstance();
        $submissions = $db->query(
            "SELECT s.id, s.score, s.feedback, s.submitted_at, s.graded_at, a.title, a.max_score, cl.name AS class_name
             FROM submissions s
             JOIN assignments a ON s.assignment_id = a.id
             JOIN classes cl ON a.class_id = cl.id
             WHERE s.student_id = ?
             ORDER BY s.submitted_at DESC",
            [$studentId]
        );

        foreach ($submissions as $sub) {
            $isGraded = ($sub['score'] !== null);
            $score = $isGraded ? (float)$sub['score'] : null;
            $passScore = 5.0;
            
            if (!$isGraded) {
                $status = 'pending';
            } else {
                $status = ($score >= $passScore) ? 'pass' : 'fail';
            }

            $grades[] = [
                'id'         => 'sub_' . $sub['id'],
                'title'      => $sub['title'] . ' (Tự luận)',
                'class_name' => $sub['class_name'] ?? 'Lớp học',
                'score'      => $score,
                'pass_score' => $passScore,
                'status'     => $status,
                'date'       => $sub['submitted_at'],
                'has_result' => $isGraded,
                'feedback'   => $sub['feedback'] ?? '',
            ];
        }

        // ── Thống kê điểm ────────────────────────────────────────
        $submittedGrades = array_filter($grades, fn($g) => $g['status'] !== 'doing');
        $gradedGrades    = array_filter($submittedGrades, fn($g) => $g['status'] !== 'pending' && $g['score'] !== null);
        $passCount       = count(array_filter($gradedGrades, fn($g) => $g['status'] === 'pass'));
        $totalGrades     = count($submittedGrades);
        $avgScore = !empty($gradedGrades)
            ? round(array_sum(array_column(array_values($gradedGrades), 'score')) / count($gradedGrades), 1)
            : 0;

        // ── Điểm danh ────────────────────────────────────────────
        $attendanceLog  = $this->attendanceModel->getByStudent($studentId);
        $attendanceStat = $this->attendanceModel->getStudentSummary($studentId);

        $totalAtt   = (int) $attendanceStat['total'];
        $presentCnt = (int) $attendanceStat['present_count'];
        $attendancePct = $totalAtt > 0 ? round($presentCnt / $totalAtt * 100) : 100;

        audit_log(
            'GRADE_VIEW',
            'Grade',
            "Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: {$avgScore}, Chuyên cần: {$attendancePct}%)",
            'Grade',
            (string)$studentId,
            null,
            ['avg_score' => $avgScore, 'attendance_pct' => $attendancePct, 'total_grades' => $totalGrades]
        );

        $this->view('student/grades', [
            'title'         => 'Kết quả học tập',
            'currentUser'   => $currentUser,
            'grades'        => $grades,
            'attendanceLog' => $attendanceLog,
            'avgScore'      => $avgScore,
            'passCount'     => $passCount,
            'totalGrades'   => $totalGrades,
            'attendancePct' => $attendancePct,
            'presentCount'  => $presentCnt,
            'absentCount'   => (int) $attendanceStat['absent_count'],
            'lateCount'     => (int) $attendanceStat['late_count'],
        ], 'student');
    }
}
