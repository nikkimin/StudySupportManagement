<?php
/**
 * Student\LessonController
 * GET student/lessons/{id} → show()
 */
class LessonController extends Controller
{
    private LessonModel $lessonModel;
    private ClassModel  $classModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_STUDENT, ROLE_ADMIN);
        $this->lessonModel = new LessonModel();
        $this->classModel  = new ClassModel();
    }

    public function show(string $id): void
    {
        $studentId = (int) $this->session->get('user_id');
        $lesson    = $this->lessonModel->find((int) $id);

        if (!$lesson) {
            $this->session->flash('error', 'Bài học không tồn tại.');
            $this->redirect('student/dashboard');
            return;
        }

        // Kiểm tra học viên có trong lớp
        $db       = Database::getInstance();
        $enrolled = $db->queryOne(
            "SELECT id FROM `enrollments`
             WHERE student_id = ? AND class_id = ? AND status = 'active' LIMIT 1",
            [$studentId, $lesson['class_id']]
        );

        if (!$enrolled) {
            $this->session->flash('error', 'Bạn không có quyền xem bài học này.');
            $this->redirect('student/dashboard');
            return;
        }

        $allLessons = $this->lessonModel->getByClass((int) $lesson['class_id']);
        $materials  = $this->classModel->getMaterials((int) $lesson['class_id']);
        $class      = $this->classModel->find((int) $lesson['class_id']);

        // Lấy bài tập & Quiz của buổi học này
        require_once __DIR__ . '/../../models/QuizModel.php';
        $quizModel  = new QuizModel();
        $quizzes    = $quizModel->getByLessonForStudent((int)$id, $studentId);

        // Lấy bài tập tự luận của lớp
        $assignments = $db->query(
            "SELECT a.*, s.id AS submission_id, s.score, s.feedback
             FROM assignments a
             LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
             WHERE a.class_id = ?
             ORDER BY a.created_at DESC",
            [$studentId, (int)$lesson['class_id']]
        );

        $this->view('student/lessons/show', [
            'title'       => $lesson['title'],
            'currentUser' => $this->session->currentUser(),
            'lesson'      => $lesson,
            'allLessons'  => $allLessons,
            'materials'   => $materials,
            'class'       => $class,
            'quizzes'     => $quizzes,
            'assignments' => $assignments,
        ], 'student');
    }
}