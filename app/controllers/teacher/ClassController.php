<?php
class ClassController extends Controller
{
    private ClassModel  $classModel;
    private LessonModel $lessonModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN);
        $this->classModel  = new ClassModel();
        $this->lessonModel = new LessonModel();
    }

    // GET teacher/classes
    public function index(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $classes   = $this->classModel->getByTeacher($teacherId);
        $classSessionModel = new ClassSessionModel();

        // Đếm số bài học + học viên cho mỗi lớp
        foreach ($classes as &$c) {
            $c['lesson_count']  = count($this->lessonModel->getByClass((int) $c['id']));//đếm số bài học của lớp
            $c['student_count'] = $this->classModel->countStudents((int) $c['id']);
            
            $progress = $classSessionModel->getProgress((int) $c['id']);
            $c['total_sessions'] = $progress['total'];
            $c['taught_sessions'] = $progress['taught'];
            $c['missing_lesson_date'] = $classSessionModel->getMissingLessonSession((int) $c['id']);
        }

        $this->view('teacher/classes/index', [
            'title'       => 'Lớp học của tôi',
            'currentUser' => $this->session->currentUser(),
            'classes'     => $classes,
        ], 'teacher');
    }

    // GET teacher/classes/{id}
    public function show(string $id): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];//lấy id của giáo viên
        $class     = $this->classModel->getDetail((int) $id);//lấy thông tin chi tiết của lớp học theo id

        // Kiểm tra lớp thuộc giáo viên này
        if (!$class || (int) $class['teacher_id'] !== $teacherId) {//nếu lớp không tồn tại hoặc lớp không thuộc về giáo viên hiện tại thì hiển thị lỗi và chuyển hướng về danh sách lớp
            $this->session->flash('error', 'Bạn không có quyền xem lớp học này.');
            $this->redirect('teacher/classes');
            return;
        }

        $classSessionModel = new ClassSessionModel();
        $progress = $classSessionModel->getProgress((int) $id);
        $class['total_sessions'] = $progress['total'];
        $class['taught_sessions'] = $progress['taught'];
        $class['missing_lesson_date'] = $classSessionModel->getMissingLessonSession((int) $id);

        $students = $this->classModel->getStudents((int) $id);
        $lessons  = $this->lessonModel->getByClass((int) $id);
        $materials = $this->classModel->getMaterials((int) $id);
        
        $quizModel = new QuizModel();
        $quizzes = $quizModel->getQuizzesByClass((int) $id);
        $teacherQuizzes = $quizModel->getAllQuizzesForAssign();

        $this->view('teacher/classes/show', [
            'title'       => 'Chi tiết lớp: ' . $class['name'],
            'currentUser' => $this->session->currentUser(),
            'class'       => $class,
            'students'    => $students,
            'lessons'     => $lessons,
            'materials'   => $materials,
            'quizzes'     => $quizzes,
            'teacherQuizzes' => $teacherQuizzes,
        ], 'teacher');
    }

    // POST teacher/classes/{id}/quizzes/add
    public function addQuiz(string $id): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $class     = $this->classModel->getDetail((int) $id);

        if (!$class || (int) $class['teacher_id'] !== $teacherId) {
            $this->session->flash('error', 'Bạn không có quyền thực hiện trên lớp học này.');
            $this->redirect('teacher/classes');
            return;
        }

        $quizId = (int)($_POST['quiz_id'] ?? 0);
        if ($quizId > 0) {
            $quizModel = new QuizModel();
            $quizModel->assignToSingleClass($quizId, (int)$id);
            $this->session->flash('success', 'Đã giao bài tập vào lớp học thành công.');
        } else {
            $this->session->flash('error', 'Vui lòng chọn bài tập hợp lệ.');
        }
        $this->redirect('teacher/classes/' . $id);
    }

    // POST teacher/classes/{id}/quizzes/remove
    public function removeQuiz(string $id): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $class     = $this->classModel->getDetail((int) $id);

        if (!$class || (int) $class['teacher_id'] !== $teacherId) {
            $this->session->flash('error', 'Bạn không có quyền thực hiện trên lớp học này.');
            $this->redirect('teacher/classes');
            return;
        }

        $quizId = (int)($_POST['quiz_id'] ?? 0);
        if ($quizId > 0) {
            $quizModel = new QuizModel();
            $quizModel->unassignFromSingleClass($quizId, (int)$id);
            $this->session->flash('success', 'Đã gỡ bài tập khỏi lớp học.');
        } else {
            $this->session->flash('error', 'Vui lòng chọn bài tập hợp lệ.');
        }
        $this->redirect('teacher/classes/' . $id);
    }
}