<?php
class TeacherController extends Controller
{
    private ClassModel      $classModel;
    private LessonModel     $lessonModel;
    private AssignmentModel $assignmentModel;
    private ClassSessionModel $sessionModel;

    private ReportModel     $reportModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN);//chỉ giáo viên và admin mới được truy cập
        $this->classModel      = new ClassModel();
        $this->lessonModel     = new LessonModel();
        $this->assignmentModel = new AssignmentModel();
        $this->sessionModel    = new ClassSessionModel();
        
        require_once __DIR__ . '/../models/ReportModel.php';
        $this->reportModel     = new ReportModel();
    }

    public function dashboard(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];//lấy id của giáo viên
        $classes = $this->classModel->getByTeacher($teacherId);//lấy danh sách lớp của giáo viên
        
        require_once __DIR__ . '/../models/QuizModel.php';
        $quizModel = new QuizModel();
        $pendingWriting = $quizModel->getPendingWritingByTeacher($teacherId);
        $pendingAssignments = $this->assignmentModel->getPendingGrading($teacherId);//lấy danh sách bài tập đang chờ chấm của giáo viên

        $pendingWritingCount = count($pendingWriting);
        $pendingAssignmentSubmissionsCount = (int)array_sum(array_column($pendingAssignments, 'pending_count'));
        $totalPendingCount = $pendingWritingCount + $pendingAssignmentSubmissionsCount;

        // Lấy danh sách học viên có nguy cơ cần can thiệp sớm
        $atRiskStudents = $this->reportModel->getTeacherAtRiskStudents($teacherId, 6);

        $preset = $_GET['date_preset'] ?? '';
        $startDate = null;
        $endDate = null;

        if ($preset === 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($preset === 'week') {
            $startDate = date('Y-m-d 00:00:00', strtotime('monday this week'));
            $endDate = date('Y-m-d 23:59:59', strtotime('sunday this week'));
        } elseif ($preset === 'month') {
            $startDate = date('Y-m-01 00:00:00');
            $endDate = date('Y-m-t 23:59:59');
        } elseif ($preset === 'custom') {
            $startInput = $_GET['start_date'] ?? '';
            $endInput = $_GET['end_date'] ?? '';
            if ($startInput && $endInput) {
                $startDate = date('Y-m-d 00:00:00', strtotime($startInput));
                $endDate = date('Y-m-d 23:59:59', strtotime($endInput));
            }
        }

        // 1. Phân bổ học viên theo lớp (Top 5 lớp đông nhất)
        $db = Database::getInstance();
        $studentsPerClass = $db->query(
            "SELECT c.name, COUNT(e.student_id) as student_count 
             FROM classes c 
             LEFT JOIN enrollments e ON c.id = e.class_id AND e.status = 'active'
             WHERE c.teacher_id = ? AND c.status = 'active'
             GROUP BY c.id 
             ORDER BY student_count DESC 
             LIMIT 5",
            [$teacherId]
        );

        // 2. Thống kê chuyên cần của các lớp giáo viên dạy (được lọc theo khoảng thời gian)
        $attCond = "";
        $attParams = [$teacherId];
        if ($startDate && $endDate) {
            $attCond = " AND a.recorded_at BETWEEN ? AND ? ";
            $attParams[] = $startDate;
            $attParams[] = $endDate;
        }
        $attendanceStats = $db->query(
            "SELECT a.status, COUNT(*) as count 
             FROM attendances a 
             JOIN classes c ON a.class_id = c.id 
             WHERE c.teacher_id = ?" . $attCond . "
             GROUP BY a.status",
            $attParams
        );

        // 3. Tỷ lệ hoàn thành bài tập của các lớp
        $completionStats = $db->query(
            "SELECT c.id AS class_id, c.name AS class_name, 
                    COUNT(s.id) AS submitted_count,
                    (SELECT COUNT(*) FROM enrollments e WHERE e.class_id = c.id AND e.status = 'active') * (SELECT COUNT(*) FROM assignments a WHERE a.class_id = c.id) AS total_expected
             FROM classes c
             LEFT JOIN assignments a ON a.class_id = c.id
             LEFT JOIN submissions s ON s.assignment_id = a.id AND s.submitted_at IS NOT NULL
             WHERE c.teacher_id = ? AND c.status = 'active'
             GROUP BY c.id",
            [$teacherId]
        );

        // Hiệu suất giảng dạy của giáo viên
        $perf = $this->reportModel->getTeacherPerformanceStats($teacherId, $startDate, $endDate);

        // Thống kê bài tập & đề thi
        $teacherQuizzes = $quizModel->getByTeacher($teacherId);
        $totalQuizzes = count($teacherQuizzes);
        $activeQuizzes = count(array_filter($teacherQuizzes, fn($q) => !empty($q['is_active'])));
        $quizStats = [
            'total'     => $totalQuizzes,
            'active'    => $activeQuizzes,
            'hidden'    => $totalQuizzes - $activeQuizzes,
            'questions' => (int)array_sum(array_map(fn($q) => (int)($q['question_count'] ?? 0), $teacherQuizzes)),
            'skills'    => [
                'listening' => count(array_filter($teacherQuizzes, fn($q) => ($q['skill_type'] ?? '') === 'listening')),
                'reading'   => count(array_filter($teacherQuizzes, fn($q) => ($q['skill_type'] ?? '') === 'reading')),
                'writing'   => count(array_filter($teacherQuizzes, fn($q) => ($q['skill_type'] ?? '') === 'writing')),
            ]
        ];

        $this->view('teacher/dashboard', [
            'title'                 => 'Dashboard | Giáo viên',
            'currentUser'           => $this->session->currentUser(),
            'classes'               => $classes,
            'pendingWriting'        => $pendingWriting,
            'pendingAssignments'    => $pendingAssignments,
            'pendingWritingCount'   => $pendingWritingCount,
            'pendingAssignmentCount'=> $pendingAssignmentSubmissionsCount,
            'totalLessons'          => $this->lessonModel->countByTeacher($teacherId),
            'openAssignments'       => $this->assignmentModel->countOpen($teacherId),
            'pendingGrading'        => $totalPendingCount,
            'todayLessons'          => $this->sessionModel->getTodayByTeacher($teacherId),
            'studentsPerClass'      => $studentsPerClass,
            'attendanceStats'       => $attendanceStats,
            'completionStats'       => $completionStats,
            'performance'           => $perf,
            'atRiskStudents'        => $atRiskStudents,
            'quizStats'             => $quizStats,
            'filters'               => [
                'date_preset' => $preset,
                'start_date' => $_GET['start_date'] ?? '',
                'end_date' => $_GET['end_date'] ?? '',
            ]
        ], 'teacher');
    }

    public function gradesAnalytics(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $classes   = $this->classModel->getByTeacher($teacherId);

        $classId = (int)($_GET['class_id'] ?? 0);
        if (!$classId && !empty($classes)) {
            $classId = (int)$classes[0]['id'];
        }

        $class = null;
        $analytics = [];
        $skills = [];
        if ($classId) {
            $class = $this->classModel->find($classId);
            if ($class && (int)$class['teacher_id'] === $teacherId) {
                $analytics = $this->reportModel->getGradebookAnalytics($classId);
                $skills = $this->reportModel->getTeacherSkillsAnalytics($classId);
            }
        }

        $this->view('teacher/reports/grades_analytics', [
            'title'       => 'Báo cáo điểm số',
            'currentUser' => $this->session->currentUser(),
            'classes'     => $classes,
            'classId'     => $classId,
            'class'       => $class,
            'analytics'   => $analytics,
            'skills'      => $skills,
        ], 'teacher');
    }

    public function attendanceReport(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $classes   = $this->classModel->getByTeacher($teacherId);

        $classId = (int)($_GET['class_id'] ?? 0);
        if (!$classId && !empty($classes)) {
            $classId = (int)$classes[0]['id'];
        }

        $class = null;
        $lessons = [];
        $summary = [];
        $matrix = [];
        $recordedCount = 0;
        $atRiskCount = 0;

        if ($classId) {
            $class = $this->classModel->find($classId);
            if ($class && (int)$class['teacher_id'] === $teacherId) {
                require_once __DIR__ . '/../models/AttendanceModel.php';
                $attendanceModel = new AttendanceModel();
                
                require_once __DIR__ . '/../models/LessonModel.php';
                $lessonModel = new LessonModel();

                $lessons = $lessonModel->getByClass($classId);
                $summary = $attendanceModel->getSummaryByClass($classId);
                $records = $attendanceModel->getByClass($classId);

                // Matrix: matrix[student_id][lesson_id] = status
                foreach ($records as $r) {
                    $matrix[(int) $r['student_id']][(int) $r['lesson_id']] = $r['status'];
                }

                $recordedLessonIds = array_unique(array_column($records, 'lesson_id'));
                $recordedCount     = count($recordedLessonIds);
                $atRiskCount   = count(array_filter($summary, fn($s) => (int)($s['attendance_pct'] ?? 100) < 80));
            }
        }

        $this->view('teacher/reports/attendance_report', [
            'title'         => 'Báo cáo chuyên cần lớp học',
            'currentUser'   => $this->session->currentUser(),
            'classes'       => $classes,
            'classId'       => $classId,
            'class'         => $class,
            'lessons'       => $lessons,
            'summary'       => $summary,
            'matrix'        => $matrix,
            'recordedCount' => $recordedCount,
            'atRiskCount'   => $atRiskCount,
        ], 'teacher');
    }
}