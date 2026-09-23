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

        $dateFilter = DateFilterHelper::parse($_GET);
        $startDate  = $dateFilter['start_date'];
        $endDate    = $dateFilter['end_date'];
        $preset     = $dateFilter['preset'];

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

        // 3. Tỷ lệ hoàn thành bài tập của các lớp (có áp dụng bộ lọc thời gian)
        $subDateCond = "";
        $completionParams = [];
        if ($startDate && $endDate) {
            $subDateCond = " AND s.submitted_at BETWEEN ? AND ? ";
            $completionParams = [$startDate, $endDate, $teacherId];
        } else {
            $completionParams = [$teacherId];
        }
        $completionStats = $db->query(
            "SELECT c.id AS class_id, c.name AS class_name, 
                    COUNT(s.id) AS submitted_count,
                    (SELECT COUNT(*) FROM enrollments e WHERE e.class_id = c.id AND e.status = 'active') * (SELECT COUNT(*) FROM assignments a WHERE a.class_id = c.id) AS total_expected
             FROM classes c
             LEFT JOIN assignments a ON a.class_id = c.id
             LEFT JOIN submissions s ON s.assignment_id = a.id AND s.submitted_at IS NOT NULL" . $subDateCond . "
             WHERE c.teacher_id = ? AND c.status = 'active'
             GROUP BY c.id",
            $completionParams
        );

        // 4. Mốc chuyên cần 5 tuần gần nhất để vẽ biểu đồ đường line có các mốc chi tiết
        $weeklyAttendanceTrend = [];
        for ($w = 4; $w >= 0; $w--) {
            $wStart = date('Y-m-d 00:00:00', strtotime("-{$w} weeks monday this week"));
            $wEnd   = date('Y-m-d 23:59:59', strtotime("-{$w} weeks sunday this week"));
            $wLabel = $w === 0 ? 'Hiện tại' : 'Tuần -' . $w;
            
            $wRow = $db->queryOne(
                "SELECT COUNT(*) AS total, SUM(a.status = 'present') AS present
                 FROM attendances a
                 JOIN classes c ON a.class_id = c.id
                 WHERE c.teacher_id = ? AND a.recorded_at BETWEEN ? AND ?",
                [$teacherId, $wStart, $wEnd]
            );
            $wTotal = (int)($wRow['total'] ?? 0);
            $wPres  = (int)($wRow['present'] ?? 0);
            $wRate  = $wTotal > 0 ? (int)round(($wPres / $wTotal) * 100) : 100;
            $weeklyAttendanceTrend[] = [
                'week'  => $wLabel,
                'rate'  => $wRate,
                'total' => $wTotal
            ];
        }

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

        // Giám sát tuân thủ & cảnh báo khẩn cấp dành cho giáo viên (5 nhóm)
        require_once __DIR__ . '/../models/AttendanceModel.php';
        require_once __DIR__ . '/../models/GradeModel.php';
        $attModel = new AttendanceModel();
        $gradeModel = new GradeModel();

        $highAbsentStudents = [];
        $lowGradeStudents = [];

        foreach ($classes as $c) {
            $cId = (int)$c['id'];
            $cName = $c['name'];
            
            // 1. Học sinh vắng nhiều (Vắng >= 2 buổi hoặc Chuyên cần < 80%)
            $attSummary = $attModel->getSummaryByClass($cId);
            foreach ($attSummary as $st) {
                $attPct = (int)($st['attendance_pct'] ?? 100);
                $absentCount = (int)($st['absent_count'] ?? 0);
                if ($attPct < 80 || $absentCount >= 2) {
                    $highAbsentStudents[] = [
                        'student_id'   => (int)$st['student_id'],
                        'full_name'    => $st['full_name'],
                        'avatar'       => $st['avatar'] ?? null,
                        'email'        => $st['email'] ?? '',
                        'class_id'     => $cId,
                        'class_name'   => $cName,
                        'att_pct'      => $attPct,
                        'absent_count' => $absentCount,
                        'reason'       => "Vắng {$absentCount} buổi ({$attPct}% chuyên cần)",
                        'link'         => url("teacher/reports/attendance?class_id={$cId}&highlight={$st['student_id']}#att-student-{$st['student_id']}"),
                    ];
                }
            }
            
            // 2. Điểm kém (< 5.0)
            $gradeSummary = $gradeModel->getClassGradesSummary($cId);
            foreach ($gradeSummary as $st) {
                $score = $st['avg_total_score'];
                if ($score !== null && (float)$score < 5.0) {
                    $lowGradeStudents[] = [
                        'student_id'   => (int)$st['student_id'],
                        'full_name'    => $st['full_name'],
                        'avatar'       => $st['avatar'] ?? null,
                        'class_id'     => $cId,
                        'class_name'   => $cName,
                        'score'        => round((float)$score, 1),
                        'reason'       => "Điểm TB: " . round((float)$score, 1) . "/10",
                        'link'         => url("teacher/grades/{$cId}"),
                    ];
                }
            }
        }

        // 1. Bài học chưa thêm (Các buổi học thuộc các lớp do teacher giảng dạy mà chưa thêm bài học, không tính các buổi đã hủy)
        $missingLessonSessions = $db->query(
            "SELECT cs.id as session_id, cs.session_date, cs.start_time, cs.end_time,
                    cl.id as class_id, cl.name as class_name, l.id as lesson_id, l.title as lesson_title
             FROM class_sessions cs
             JOIN classes cl ON cs.class_id = cl.id
             LEFT JOIN lessons l ON cs.id = l.class_session_id
             WHERE cl.teacher_id = ?
               AND cs.status != 'cancelled'
               AND cs.session_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
               AND (l.id IS NULL OR TRIM(COALESCE(l.title, '')) = '' OR TRIM(COALESCE(l.content, '')) = '')
             ORDER BY cs.session_date ASC, cs.start_time ASC",
            [$teacherId]
        );

        // 2. Chưa điểm danh (Các buổi học teacher chưa điểm danh. Tính từ giờ bắt đầu của ca học theo lịch)
        $unrecordedSessions = $db->query(
            "SELECT cs.id as session_id, cs.session_date, cs.start_time, cs.end_time,
                    cl.id as class_id, cl.name as class_name, l.id as lesson_id, l.title as lesson_title,
                    COUNT(a.id) as att_count
             FROM class_sessions cs
             JOIN classes cl ON cs.class_id = cl.id
             LEFT JOIN lessons l ON cs.id = l.class_session_id
             LEFT JOIN attendances a ON (a.lesson_id = l.id)
             WHERE cl.teacher_id = ?
               AND cs.status != 'cancelled'
               AND CONCAT(cs.session_date, ' ', cs.start_time) <= NOW()
             GROUP BY cs.id
             HAVING att_count = 0
             ORDER BY cs.session_date ASC, cs.start_time ASC",
            [$teacherId]
        );

        // 3. Bài viết / Bài tập chờ chấm quá 7 ngày
        $overdueWriting = $db->query(
            "SELECT ws.id AS submission_id, ws.submitted_at,
                    u.full_name AS student_name, q.title AS quiz_title, c.name AS class_name,
                    DATEDIFF(NOW(), ws.submitted_at) AS days_waiting
             FROM writing_submissions ws
             JOIN quiz_attempts a ON ws.attempt_id = a.id
             JOIN users u ON a.student_id = u.id
             JOIN quizzes q ON a.quiz_id = q.id
             JOIN quiz_classes qc ON qc.quiz_id = q.id
             JOIN classes c ON c.id = qc.class_id
             WHERE c.teacher_id = ? 
               AND ws.graded_at IS NULL
               AND ws.submitted_at <= DATE_SUB(NOW(), INTERVAL 7 DAY)
             GROUP BY ws.id
             ORDER BY ws.submitted_at ASC",
            [$teacherId]
        );

        $overdueAssignments = $db->query(
            "SELECT s.id AS submission_id, s.submitted_at,
                    u.full_name AS student_name, a.title AS assignment_title, cl.name AS class_name,
                    DATEDIFF(NOW(), s.submitted_at) AS days_waiting
             FROM submissions s
             JOIN assignments a ON s.assignment_id = a.id
             JOIN classes cl ON cl.id = a.class_id
             JOIN users u ON s.student_id = u.id
             WHERE a.teacher_id = ?
               AND s.score IS NULL
               AND s.submitted_at <= DATE_SUB(NOW(), INTERVAL 7 DAY)
             ORDER BY s.submitted_at ASC",
            [$teacherId]
        );

        $overdueGradingSubmissions = [];
        foreach ($overdueWriting as $ow) {
            $overdueGradingSubmissions[] = [
                'type'         => 'writing',
                'id'           => $ow['submission_id'],
                'student_name' => $ow['student_name'],
                'title'        => $ow['quiz_title'],
                'class_name'   => $ow['class_name'],
                'days_waiting' => (int)$ow['days_waiting'],
                'submitted_at' => $ow['submitted_at'],
                'link'         => url('teacher/quizzes/grade-writing/' . $ow['submission_id']),
            ];
        }
        foreach ($overdueAssignments as $oa) {
            $overdueGradingSubmissions[] = [
                'type'         => 'assignment',
                'id'           => $oa['submission_id'],
                'student_name' => $oa['student_name'],
                'title'        => $oa['assignment_title'],
                'class_name'   => $oa['class_name'],
                'days_waiting' => (int)$oa['days_waiting'],
                'submitted_at' => $oa['submitted_at'],
                'link'         => url('teacher/quizzes/pending-writing'),
            ];
        }

        $notificationModel = new NotificationModel();
        $unreadReminders   = $notificationModel->getUnreadByTeacher($teacherId);

        $attentionStudentsCount = count($lowGradeStudents) + count($highAbsentStudents);
        $totalAlertsCount = count($missingLessonSessions) + count($unrecordedSessions) + $attentionStudentsCount + count($unreadReminders);

        $this->view('teacher/dashboard', [
            'title'                     => 'Dashboard | Giáo viên',
            'currentUser'               => $this->session->currentUser(),
            'unreadReminders'           => $unreadReminders,

            'classes'                   => $classes,
            'pendingWriting'            => $pendingWriting,
            'pendingAssignments'        => $pendingAssignments,
            'pendingWritingCount'       => $pendingWritingCount,
            'pendingAssignmentCount'    => $pendingAssignmentSubmissionsCount,
            'totalLessons'              => $this->lessonModel->countByTeacher($teacherId),
            'openAssignments'           => $this->assignmentModel->countOpen($teacherId),
            'pendingGrading'            => $totalPendingCount,
            'todayLessons'              => $this->sessionModel->getTodayByTeacher($teacherId),
            'studentsPerClass'          => $studentsPerClass,
            'attendanceStats'           => $attendanceStats,
            'completionStats'           => $completionStats,
            'performance'               => $perf,
            'atRiskStudents'            => $atRiskStudents,
            'highAbsentStudents'        => $highAbsentStudents,
            'lowGradeStudents'          => $lowGradeStudents,
            'attentionStudentsCount'    => $attentionStudentsCount,
            'unrecordedSessions'        => $unrecordedSessions,
            'lateAttendanceSessions'    => $unrecordedSessions, // backward-compat alias
            'missingLessonSessions'     => $missingLessonSessions,
            'overdueGradingSubmissions' => $overdueGradingSubmissions,
            'totalAlertsCount'          => $totalAlertsCount,
            'totalActionItems'          => $totalAlertsCount,
            'quizStats'                 => $quizStats,
            'weeklyAttendanceTrend'     => $weeklyAttendanceTrend,
            'parsedFilter'              => $dateFilter,
            'filters'                   => [
                'date_preset'   => $preset,
                'start_date'    => $dateFilter['raw_start'],
                'end_date'      => $dateFilter['raw_end'],
                'specific_date' => $dateFilter['specific_date'],
            ]
        ], 'teacher');
    }

    /**
     * Trung tâm Báo cáo Lớp học Thống nhất (Single Report Hub with Tabs)
     */
    public function reports(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $classes   = $this->classModel->getByTeacher($teacherId);

        $classId = (int)($_GET['class_id'] ?? 0);
        if (!$classId && !empty($classes)) {
            $classId = (int)$classes[0]['id'];
        }

        $activeTab = $_GET['tab'] ?? 'attendance';

        $class = null;
        $analytics = [];
        $skills = [];
        $lessons = [];
        $summary = [];
        $matrix = [];
        $recordedCount = 0;
        $atRiskCount = 0;

        if ($classId) {
            $class = $this->classModel->find($classId);
            if ($class && (int)$class['teacher_id'] === $teacherId) {
                // 1. Dữ liệu sổ điểm & 4 kỹ năng IELTS
                $analytics = $this->reportModel->getGradebookAnalytics($classId);
                $skills = $this->reportModel->getTeacherSkillsAnalytics($classId);

                // 2. Dữ liệu chuyên cần & ma trận
                require_once __DIR__ . '/../models/AttendanceModel.php';
                $attendanceModel = new AttendanceModel();
                
                require_once __DIR__ . '/../models/LessonModel.php';
                $lessonModel = new LessonModel();

                $lessons = $lessonModel->getByClass($classId);
                $summary = $attendanceModel->getSummaryByClass($classId);
                $records = $attendanceModel->getByClass($classId);

                foreach ($records as $r) {
                    $matrix[(int) $r['student_id']][(int) $r['lesson_id']] = $r['status'];
                }

                $recordedLessonIds = array_unique(array_column($records, 'lesson_id'));
                $recordedCount     = count($recordedLessonIds);
                $atRiskCount       = count(array_filter($summary, fn($s) => (int)($s['attendance_pct'] ?? 100) < 80));
            }
        }

        $dateFilter = DateFilterHelper::parse($_GET);

        $this->view('teacher/reports/index', [
            'title'         => 'Trung Tâm Báo Cáo Học Vụ Lớp Học',
            'currentUser'   => $this->session->currentUser(),
            'classes'       => $classes,
            'classId'       => $classId,
            'class'         => $class,
            'activeTab'     => $activeTab,
            'analytics'     => $analytics,
            'skills'        => $skills,
            'lessons'       => $lessons,
            'summary'       => $summary,
            'matrix'        => $matrix,
            'recordedCount' => $recordedCount,
            'atRiskCount'   => $atRiskCount,
            'parsedFilter'  => $dateFilter,
            'filters'       => [
                'date_preset'   => $dateFilter['preset'],
                'start_date'    => $dateFilter['raw_start'],
                'end_date'      => $dateFilter['raw_end'],
                'specific_date' => $dateFilter['specific_date'],
            ]
        ], 'teacher');
    }

    public function gradesAnalytics(): void
    {
        $classId = (int)($_GET['class_id'] ?? 0);
        $this->redirect('teacher/reports?tab=grades' . ($classId ? '&class_id=' . $classId : ''));
    }

    public function attendanceReport(): void
    {
        $classId = (int)($_GET['class_id'] ?? 0);
        $this->redirect('teacher/reports?tab=attendance' . ($classId ? '&class_id=' . $classId : ''));
    }

    /**
     * Đánh dấu 1 nhắc nhở khẩn cấp là đã đọc
     */
    public function markNotificationRead(string $id): void
    {
        $this->requireRole(ROLE_TEACHER);
        $teacherId = (int) $this->session->currentUser()['id'];
        $notificationModel = new NotificationModel();
        $ok = $notificationModel->markAsRead((int) $id, $teacherId);
        $this->json(['success' => $ok]);
    }

    /**
     * Đánh dấu tất cả nhắc nhở khẩn cấp là đã đọc
     */
    public function markAllNotificationsRead(): void
    {
        $this->requireRole(ROLE_TEACHER);
        $teacherId = (int) $this->session->currentUser()['id'];
        $notificationModel = new NotificationModel();
        $ok = $notificationModel->markAllAsRead($teacherId);
        $this->json(['success' => $ok]);
    }
}