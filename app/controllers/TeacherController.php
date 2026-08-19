<?php
class TeacherController extends Controller
{
    private ClassModel      $classModel;
    private LessonModel     $lessonModel;
    private AssignmentModel $assignmentModel;
    private ClassSessionModel $sessionModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN);//chỉ giáo viên và admin mới được truy cập
        $this->classModel      = new ClassModel();
        $this->lessonModel     = new LessonModel();
        $this->assignmentModel = new AssignmentModel();
        $this->sessionModel    = new ClassSessionModel();
    }

    public function dashboard(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];//lấy id của giáo viên
        $classes = $this->classModel->getByTeacher($teacherId);//lấy danh sách lớp của giáo viên
        $pendingAssignments = $this->assignmentModel->getPendingGrading($teacherId);//lấy danh sách bài tập đang chờ chấm của giáo viên

        $db = Database::getInstance();

        // 1. Phân bổ học viên theo lớp (Top 5 lớp đông nhất)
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

        // 2. Thống kê chuyên cần (Tổng số học viên present/absent/late)
        $attendanceStats = $db->query(
            "SELECT a.status, COUNT(*) as count 
             FROM attendances a 
             JOIN classes c ON a.class_id = c.id 
             WHERE c.teacher_id = ?
             GROUP BY a.status",
            [$teacherId]
        );

        // 3. Phổ điểm thi/bài tập trung bình theo lớp
        $avgScores = $db->query(
            "SELECT c.name, AVG(g.avg_score) as avg_score 
             FROM classes c 
             JOIN grades g ON c.id = g.class_id 
             WHERE c.teacher_id = ? AND g.avg_score IS NOT NULL
             GROUP BY c.id
             ORDER BY avg_score DESC
             LIMIT 5",
            [$teacherId]
        );

        $this->view('teacher/dashboard', [
            'title'              => 'Dashboard | Giáo viên',
            'currentUser'        => $this->session->currentUser(),
            'classes'            => $classes,
            'pendingAssignments' => $pendingAssignments,
            'totalLessons'       => $this->lessonModel->countByTeacher($teacherId),
            'openAssignments'    => $this->assignmentModel->countOpen($teacherId),
            'pendingGrading'     => count($pendingAssignments),
            'todayLessons'       => $this->sessionModel->getTodayByTeacher($teacherId),
            'studentsPerClass'   => $studentsPerClass,
            'attendanceStats'    => $attendanceStats,
            'avgScores'          => $avgScores,
        ], 'teacher');
    }
}