<?php
class CourseController extends Controller
{
    private EnrollmentModel $enrollmentModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_STUDENT, ROLE_ADMIN);
        $this->enrollmentModel = new EnrollmentModel();
    }

    public function index(): void
    {
        $studentId = $this->session->get('user_id');
        $myCourses = $this->enrollmentModel->getCoursesWithClass($studentId);

        $courseDetail = null;
        $lessons = [];
        $quizzes = [];

        if (count($myCourses) === 1) {
            $classId = (int)$myCourses[0]['class_id'];
            $courseDetail = $this->enrollmentModel->getCourseDetail($studentId, $classId);
            if ($courseDetail) {
                $lessonModel = new LessonModel();
                $lessons     = $lessonModel->getByClass($classId);

                $quizModel   = new QuizModel();
                $quizzes     = $quizModel->getActiveByClassForStudent($classId, $studentId);
            }
        }

        $this->view('student/courses/index', [
            'title'        => 'Khóa học của tôi',
            'currentUser'  => $this->session->currentUser(),
            'myCourses'    => $myCourses,
            'courseDetail' => $courseDetail,
            'lessons'      => $lessons,
            'quizzes'      => $quizzes
        ], 'student');
    }

    public function show(string $id): void
    {
        $studentId    = $this->session->get('user_id');
        $courseDetail = $this->enrollmentModel->getCourseDetail($studentId, (int)$id);

        if (!$courseDetail) {
            $this->session->flash('error', 'Bạn không có quyền xem lớp học này.');
            $this->redirect('student/courses');
            return;
        }

        $lessonModel = new LessonModel();
        $lessons     = $lessonModel->getByClass((int)$id);
        
        $quizModel   = new QuizModel();
        $quizzes     = $quizModel->getActiveByClassForStudent((int)$id, (int)$studentId);

        $this->view('student/courses/show', [
            'title'        => 'Lớp học: ' . ($courseDetail['class_name'] ?? ''),
            'currentUser'  => $this->session->currentUser(),
            'courseDetail' => $courseDetail,
            'lessons'      => $lessons,
            'quizzes'      => $quizzes,
        ], 'student');
    }
}
