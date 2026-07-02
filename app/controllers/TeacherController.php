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

        $this->view('teacher/dashboard', [
            'title'              => 'Dashboard | Giáo viên',
            'currentUser'        => $this->session->currentUser(),
            'classes'            => $classes,
            'pendingAssignments' => $pendingAssignments,
            'totalLessons'       => $this->lessonModel->countByTeacher($teacherId),
            'openAssignments'    => $this->assignmentModel->countOpen($teacherId),
            'pendingGrading'     => count($pendingAssignments),
            'todayLessons'       => $this->sessionModel->getTodayByTeacher($teacherId),
        ], 'teacher');
    }
}