<?php
/**
 * AdminController - Trang tổng quan quản trị
 */
class AdminController extends Controller
{
    private UserModel   $userModel;
    private CourseModel $courseModel;
    private ClassSessionModel $classSessionModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN);//chỉ cho phép admin truy cập vào controller này, nếu không sẽ bị chặn ngay từ đầu
        $this->userModel   = new UserModel();
        $this->courseModel = new CourseModel();
        $this->classSessionModel = new ClassSessionModel();
    }

    public function dashboard(): void
    {
        // Thống kê
        $countByRole = $this->userModel->countByRole();//đếm số lượng người dùng theo từng vai trò để hiển thị thống kê trên dashboard
        $stats = [
            'total_students' => 0,//tạm thời để 0, sẽ cập nhật sau khi có UserModel::countByRole() trả về số lượng theo từng vai trò
            'total_teachers' => 0,
            'total_courses'  => $this->courseModel->count(),
            'total_classes'  => $this->classSessionModel->count(),
        ];
        foreach ($countByRole as $row) {//duyệt qua kết quả đếm số lượng người dùng theo vai trò để cập nhật thống kê
            if ($row['role'] === ROLE_STUDENT) $stats['total_students'] = $row['total'];
            if ($row['role'] === ROLE_TEACHER) $stats['total_teachers'] = $row['total'];
        }

        // Học viên đăng ký gần đây
        $recentStudents = $this->userModel->getByRole(ROLE_STUDENT);
        $recentStudents = array_slice($recentStudents, 0, 5);//lấy 5 học viên đăng ký gần đây nhất để hiển thị trên dashboard

        // Khóa học đang mở
        $activeCourses = $this->courseModel->getActive();

        $this->view('admin/dashboard', [//hiển thị view dashboard với dữ liệu thống kê, danh sách học viên gần đây và khóa học đang mở
            'title'          => 'Tổng quan | Admin',
            'currentUser'    => $this->session->currentUser(),
            'stats'          => $stats,
            'recentStudents' => $recentStudents,
            'activeCourses'  => $activeCourses,
        ], 'admin');
    }
}
