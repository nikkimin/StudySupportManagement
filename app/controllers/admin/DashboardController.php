<?php
/**
 * DashboardController - Trang tổng quan quản trị hệ thống
 * Nằm trong thư mục app/controllers/admin
 */
class DashboardController extends Controller
{
    private UserModel         $userModel;
    private CourseModel        $courseModel;
    private ClassSessionModel  $classSessionModel;
    private ReportModel        $reportModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN);
        $this->userModel         = new UserModel();
        $this->courseModel        = new CourseModel();
        $this->classSessionModel  = new ClassSessionModel();
        $this->reportModel        = new ReportModel();
    }

    /**
     * Trang tổng quan dashboard hiển thị toàn bộ các thống kê tổng quan
     */
    public function index(): void
    {
        // Thống kê số lượng người dùng theo vai trò
        $countByRole = $this->userModel->countByRole();
        $stats = [
            'total_students' => 0,
            'total_teachers' => 0,
            'total_courses'  => $this->courseModel->count(),
            'total_classes'  => $this->classSessionModel->count(),
        ];
        foreach ($countByRole as $row) {
            if ($row['role'] === ROLE_STUDENT) $stats['total_students'] = (int)$row['total'];
            if ($row['role'] === ROLE_TEACHER) $stats['total_teachers'] = (int)$row['total'];
        }

        // Thống kê chất lượng & hoạt động trung tâm
        $passRate        = $this->reportModel->getCenterWidePassRate();
        $attendanceRate  = $this->reportModel->getCenterWideAttendanceRate();
        $enrollmentTrend = $this->reportModel->getEnrollmentTrend(6);

        // Danh sách học viên mới đăng ký gần đây (5 học viên)
        $recentStudents = $this->userModel->getByRole(ROLE_STUDENT);
        $recentStudents = array_slice($recentStudents, 0, 5);

        // Khóa học đang hoạt động
        $activeCourses = $this->courseModel->getActive();

        $this->view('admin/dashboard', [
            'title'           => 'Tổng quan | Admin',
            'currentUser'     => $this->session->currentUser(),
            'stats'           => $stats,
            'passRate'        => $passRate,
            'attendanceRate'  => $attendanceRate,
            'enrollmentTrend' => json_encode($enrollmentTrend),
            'recentStudents'  => $recentStudents,
            'activeCourses'   => $activeCourses,
        ], 'admin');
    }
}
