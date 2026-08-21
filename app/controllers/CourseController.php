<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/models/CourseModel.php';

class CourseController extends Controller
{
    private CourseModel $courseModel;

    public function __construct()
    {
        parent::__construct();
        $this->courseModel = new CourseModel();
    }

    private function getLayout(): string
    {
        if ($this->session->isLoggedIn()) {
            $role = $this->session->get('user_role');
            if ($role === 'student') return 'student';
            if ($role === 'teacher') return 'teacher';
            if ($role === 'admin') return 'admin';
        }
        return 'auth'; // Layout mặc định cho khách
    }

    public function index(): void
    {
        $courses = $this->courseModel->getActive();

        $this->view('courses/index', [
            'title'        => 'Danh sách Khóa học - IELTS Login',
            'currentUser'  => $this->session->currentUser(),
            'courses'      => $courses,
            'isCoursePage' => true
        ], $this->getLayout());
    }

    public function show(string $id): void
    {
        $course = $this->courseModel->find((int)$id);

        if (!$course || $course['status'] !== 'active') {
            $this->session->flash('error', 'Khóa học không tồn tại hoặc đã bị ẩn.');
            $this->redirect('courses');
            return;
        }

        $this->view('courses/show', [
            'title'        => $course['name'] . ' - IELTS Login',
            'currentUser'  => $this->session->currentUser(),
            'course'       => $course,
            'isCoursePage' => true
        ], $this->getLayout());
    }
}
