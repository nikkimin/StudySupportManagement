<?php
/**
 * StudentController - Dashboard học viên
 */
class StudentController extends Controller
{
    private EnrollmentModel $enrollmentModel;
    private ClassSessionModel $sessionModel;
    private ReportModel     $reportModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_STUDENT, ROLE_ADMIN);
        
        $this->enrollmentModel = new EnrollmentModel();
        $this->sessionModel    = new ClassSessionModel();
        
        require_once __DIR__ . '/../models/ReportModel.php';
        $this->reportModel     = new ReportModel();
    }

    public function dashboard(): void
    {
        $studentId = $this->session->get('user_id');

        $db = Database::getInstance();
        $userRow = $db->queryOne("SELECT created_at FROM users WHERE id = ?", [$studentId]);
        $currentUser = $this->session->currentUser();
        $currentUser['created_at'] = $userRow['created_at'] ?? null;

        // Lấy bài tập chưa làm
        require_once __DIR__ . '/../models/QuizModel.php';
        $quizModel = new QuizModel();
        $studentQuizzes = $quizModel->getActiveForStudent($studentId);
        $pendingQuizzes = 0;
        foreach ($studentQuizzes as $q) {
            $canTake = (int)$q['attempt_count'] < (int)$q['max_attempts'];
            $isExpired = !empty($q['due_date']) && strtotime($q['due_date']) < time();
            if ($canTake && !$isExpired) {
                $pendingQuizzes++;
            }
        }
        
        // Lấy lịch học
        $nextSession = $this->sessionModel->getNextSession($studentId);
        $upcomingSessions = $this->sessionModel->getUpcomingByStudent($studentId, 7);
        $myCourses = $this->enrollmentModel->getCoursesWithClass($studentId);

        // Chuyên cần
        require_once __DIR__ . '/../models/AttendanceModel.php';
        $attModel = new AttendanceModel();
        $attSummary = $attModel->getStudentSummary($studentId);
        $totalAtt = (int)$attSummary['total'];
        $presentAtt = (int)$attSummary['present_count'];
        $attendancePct = $totalAtt > 0 ? round(($presentAtt / $totalAtt) * 100) : 100;

        // Điểm TB
        $gpaRow = $db->queryOne("
            SELECT AVG(score) as avg_score FROM (
                SELECT score FROM submissions WHERE student_id = ? AND score IS NOT NULL
                UNION ALL
                SELECT score FROM quiz_attempts WHERE student_id = ? AND score IS NOT NULL
            ) as scores
        ", [$studentId, $studentId]);
        $gpa = $gpaRow['avg_score'] ? round($gpaRow['avg_score'], 1) : '—';

        // Lịch trình sắp tới
        $upcomingEvents = array_map(function($s) {
            return [
                'time' => date('H:i', strtotime($s['start_time'])),
                'title' => $s['class_name'] . ' - ' . $s['course_name'],
                'description' => 'Ngày: ' . date('d/m/Y', strtotime($s['session_date'])) . ' | Phòng: ' . $s['room'],
            ];
        }, $upcomingSessions);

        // Lịch sử điểm số & Tiến trình học tập từ ReportModel
        $gradeHistory = $this->reportModel->getStudentGradeHistory($studentId);
        $progressPct = $this->reportModel->getStudentProgressPercentage($studentId);

        $this->view('student/dashboard', [
            'title'            => 'Dashboard | Học viên',
            'currentUser'      => $currentUser,
            'activeCourses'    => count($myCourses),
            'pendingQuizzes'   => $pendingQuizzes,
            'nextSession'      => $nextSession,
            'upcomingEvents'   => $upcomingEvents,
            'myCourses'        => $myCourses,
            'enrolledClasses'  => $myCourses,
            'attendance'       => $attendancePct,
            'gpa'              => $gpa,
            'currentCourse'    => !empty($myCourses) ? reset($myCourses) : null,
            'progress'         => $progressPct,
            'gradeHistory'     => $gradeHistory,
        ], 'student');
    }

    public function learningPath(): void
    {
        $studentId = $this->session->get('user_id');
        $pathData = $this->reportModel->getStudentLearningPath($studentId);

        $this->view('student/reports/learning_path', [
            'title'       => 'Bản đồ học tập',
            'currentUser' => $this->session->currentUser(),
            'pathData'    => $pathData,
        ], 'student');
    }
}
