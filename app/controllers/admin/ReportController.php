<?php
class ReportController extends Controller
{
    private UserModel   $userModel;
    private CourseModel $courseModel;
    private ReportModel $reportModel;

    public function __construct() { 
        parent::__construct(); 
        $this->requireRole(ROLE_ADMIN); 
        $this->userModel   = new UserModel();
        $this->courseModel = new CourseModel();
        $this->reportModel = new ReportModel();
    }

    public function index(): void {
        // Thống kê nhân sự / quy mô
        $countByRole = $this->userModel->countByRole();
        $stats = [
            'total_students' => 0,
            'total_teachers' => 0,
            'total_courses'  => $this->courseModel->count(),
            'total_classes'  => $this->reportModel->getTotalActiveClasses(),
        ];
        foreach ($countByRole as $row) {
            if ($row['role'] === ROLE_STUDENT) $stats['total_students'] = $row['total'];
            if ($row['role'] === ROLE_TEACHER) $stats['total_teachers'] = $row['total'];
        }

        // Thống kê chất lượng & hoạt động
        $passRate = $this->reportModel->getCenterWidePassRate();
        $attendanceRate = $this->reportModel->getCenterWideAttendanceRate();
        
        // Dữ liệu biểu đồ tuyển sinh
        $enrollmentTrend = $this->reportModel->getEnrollmentTrend(6);

        // Học viên đăng ký gần đây
        $recentStudents = $this->userModel->getByRole(ROLE_STUDENT);
        $recentStudents = array_slice($recentStudents, 0, 5);

        $this->view('admin/reports/index', [
            'title'           => 'Thống kê báo cáo',
            'currentUser'     => $this->session->currentUser(),
            'stats'           => $stats,
            'passRate'        => $passRate,
            'attendanceRate'  => $attendanceRate,
            'enrollmentTrend' => json_encode($enrollmentTrend),
            'recentStudents'  => $recentStudents,
        ], 'admin');
    }

    public function revenue(): void { }
    public function students(): void { }
}
