<?php
/**
 * Teacher\GradeController - Sổ điểm tổng hợp
 */
class GradeController extends Controller
{
    private GradeModel $gradeModel;
    private ClassModel $classModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN);
        $this->gradeModel = new GradeModel();
        $this->classModel = new ClassModel();
    }

    // GET teacher/grades — Sổ điểm tổng quan (Danh sách các lớp)
    public function overview(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        
        $classesOverview = $this->gradeModel->getTeacherClassesOverview($teacherId);

        $this->view('teacher/grades/overview', [
            'title'       => 'Sổ điểm | Lớp học',
            'currentUser' => $this->session->currentUser(),
            'classes'     => $classesOverview
        ], 'teacher');
    }

    // GET teacher/grades/{classId} — Chi tiết sổ điểm của lớp
    public function index(string $classId): void
    {
        $classId = (int)$classId;
        $class = $this->classModel->find($classId);
        
        if (!$class || (int)$class['teacher_id'] !== (int)$this->session->currentUser()['id']) {
            $this->redirect('teacher/grades');
        }

        $studentsData = $this->gradeModel->getClassGradesSummary($classId);
        
        // Thống kê
        $alarmThreshold = 5.0;
        $alarmCount = 0;
        $gradedCount = 0;
        $passCount = 0;

        foreach ($studentsData as $st) {
            if ($st['avg_total_score'] !== null) {
                $gradedCount++;
                if ($st['avg_total_score'] >= $alarmThreshold) {
                    $passCount++;
                } else {
                    $alarmCount++;
                }
            }
        }

        $passRate = $gradedCount > 0 ? round(($passCount / $gradedCount) * 100) : 0;

        $this->view('teacher/grades/index', [
            'title'       => 'Sổ điểm chi tiết | ' . e($class['name']),
            'currentUser' => $this->session->currentUser(),
            'class'       => $class,
            'students'    => $studentsData,
            'gradedCount' => $gradedCount,
            'passRate'    => $passRate,
            'alarmCount'  => $alarmCount,
            'alarmThreshold' => $alarmThreshold
        ], 'teacher');
    }

    // POST teacher/grades/save — (placeholder)
    public function save(): void
    {
        $this->redirect('teacher/grades');
    }
}
