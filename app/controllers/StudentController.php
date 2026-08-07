<?php
/**
 * StudentController - Dashboard học viên
 */
class StudentController extends Controller
{
    private EnrollmentModel $enrollmentModel;
    private ClassSessionModel $sessionModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_STUDENT, ROLE_ADMIN);
        
        $this->enrollmentModel = new EnrollmentModel();
        $this->sessionModel    = new ClassSessionModel();
    }

    public function dashboard(): void
    {
        $studentId = $this->session->get('user_id');

       
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
        header('Location: ' . BASE_URL . '/auth/login');
        exit();
    }

    $student_id = $_SESSION['user']['id'];

    // Lấy danh sách lịch học trong 7 ngày tới
    $upcoming_schedules = ClassSessionModel::getUpcoming7DaysByStudent($student_id);

    // Truyền dữ liệu ra View
    require_once '../app/views/student/dashboard.php';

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
        $db = Database::getInstance();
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
            'progress'         => 0, // Tính năng tiến độ chưa có, tạm để 0
        ], 'student');
    }
}
