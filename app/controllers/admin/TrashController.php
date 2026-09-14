<?php
/**
 * TrashController - Quản lý Thùng rác hệ thống & Khôi phục dữ liệu
 */
class TrashController extends Controller
{
    private UserModel $userModel;
    private CourseModel $courseModel;
    private ClassModel $classModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN);
        $this->userModel = new UserModel();
        $this->courseModel = new CourseModel();
        $this->classModel = new ClassModel();
    }

    /**
     * Giao diện Thùng rác hệ thống (3 tab: Người dùng, Khóa học, Lớp học)
     */
    public function index(): void
    {
        $users = $this->userModel->getTrashUsers();
        $courses = $this->courseModel->getTrashCourses();
        $classes = $this->classModel->getTrashClasses();

        $activeTab = $_GET['tab'] ?? 'users';
        if (!in_array($activeTab, ['users', 'courses', 'classes'], true)) {
            $activeTab = 'users';
        }

        $this->view('admin/trash/index', [
            'title'       => 'Thùng rác hệ thống',
            'currentUser' => $this->session->currentUser(),
            'users'       => $users,
            'courses'     => $courses,
            'classes'     => $classes,
            'activeTab'   => $activeTab,
            'totalTrash'  => count($users) + count($courses) + count($classes),
        ], 'admin');
    }

    /**
     * Khôi phục bản ghi từ thùng rác
     */
    public function restore(string $type, string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/trash?tab=' . $type);
            return;
        }

        $targetId = (int)$id;

        switch ($type) {
            case 'users':
                $user = $this->userModel->find($targetId);
                $this->userModel->restore($targetId);
                audit_log(
                    'USER_RESTORE',
                    'Trash',
                    "Khôi phục tài khoản người dùng: " . ($user['full_name'] ?? "#{$targetId}"),
                    'User',
                    (string)$targetId,
                    null,
                    ['status' => 'restored']
                );
                $this->session->flash('success', 'Đã khôi phục tài khoản "' . e($user['full_name'] ?? "#{$targetId}") . '" thành công.');
                break;

            case 'courses':
                $course = $this->courseModel->find($targetId);
                $this->courseModel->restore($targetId);
                audit_log(
                    'COURSE_RESTORE',
                    'Trash',
                    "Khôi phục khóa học: " . ($course['name'] ?? "#{$targetId}"),
                    'Course',
                    (string)$targetId,
                    null,
                    ['status' => 'restored']
                );
                $this->session->flash('success', 'Đã khôi phục khóa học "' . e($course['name'] ?? "#{$targetId}") . '" thành công.');
                break;

            case 'classes':
                $class = $this->classModel->find($targetId);
                $this->classModel->restore($targetId);
                audit_log(
                    'CLASS_RESTORE',
                    'Trash',
                    "Khôi phục lớp học: " . ($class['name'] ?? "#{$targetId}"),
                    'Class',
                    (string)$targetId,
                    null,
                    ['status' => 'restored']
                );
                $this->session->flash('success', 'Đã khôi phục lớp học "' . e($class['name'] ?? "#{$targetId}") . '" thành công.');
                break;

            default:
                $this->session->flash('error', 'Loại đối tượng khôi phục không hợp lệ.');
                break;
        }

        $this->redirect('admin/trash?tab=' . $type);
    }

    /**
     * Xóa vĩnh viễn bản ghi khỏi CSDL (Purge / Force Delete)
     */
    public function purge(string $type, string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/trash?tab=' . $type);
            return;
        }

        $targetId = (int)$id;

        switch ($type) {
            case 'users':
                $user = $this->userModel->find($targetId);
                audit_log(
                    'USER_PURGE',
                    'Trash',
                    "Xóa vĩnh viễn tài khoản: " . ($user['full_name'] ?? "#{$targetId}"),
                    'User',
                    (string)$targetId,
                    $user ?: null,
                    null
                );
                $this->userModel->forceDelete($targetId);
                $this->session->flash('success', 'Đã xóa vĩnh viễn tài khoản khỏi hệ thống.');
                break;

            case 'courses':
                $course = $this->courseModel->find($targetId);
                audit_log(
                    'COURSE_PURGE',
                    'Trash',
                    "Xóa vĩnh viễn khóa học: " . ($course['name'] ?? "#{$targetId}"),
                    'Course',
                    (string)$targetId,
                    $course ?: null,
                    null
                );
                $this->courseModel->forceDelete($targetId);
                $this->session->flash('success', 'Đã xóa vĩnh viễn khóa học khỏi hệ thống.');
                break;

            case 'classes':
                $class = $this->classModel->find($targetId);
                audit_log(
                    'CLASS_PURGE',
                    'Trash',
                    "Xóa vĩnh viễn lớp học: " . ($class['name'] ?? "#{$targetId}"),
                    'Class',
                    (string)$targetId,
                    $class ?: null,
                    null
                );
                $this->classModel->forceDelete($targetId);
                $this->session->flash('success', 'Đã xóa vĩnh viễn lớp học khỏi hệ thống.');
                break;

            default:
                $this->session->flash('error', 'Loại đối tượng không hợp lệ.');
                break;
        }

        $this->redirect('admin/trash?tab=' . $type);
    }
}
