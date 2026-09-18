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
        $keyword   = trim($_GET['search'] ?? '');
        $status    = trim($_GET['status'] ?? '');
        $page      = max(1, (int)($_GET['page'] ?? 1));
        $perPage   = 20;

        $allClasses = $this->classModel->getByTeacher($teacherId);
        $classSessionModel = new ClassSessionModel();

        // Filter by status if requested
        if ($status !== '') {
            $allClasses = array_values(array_filter($allClasses, fn($c) => ($c['status'] ?? '') === $status));
        }

        // Filter by keyword if requested
        if ($keyword !== '') {
            $kwLower = mb_strtolower($keyword, 'UTF-8');
            $allClasses = array_values(array_filter($allClasses, function($c) use ($kwLower) {
                return (str_contains(mb_strtolower($c['name'] ?? '', 'UTF-8'), $kwLower))
                    || (str_contains(mb_strtolower($c['course_name'] ?? '', 'UTF-8'), $kwLower));
            }));
        }

        $total = count($allClasses);
        $totalPages = (int)ceil($total / $perPage);
        $classes = array_slice($allClasses, ($page - 1) * $perPage, $perPage);

        // Đếm số bài học + học viên cho mỗi lớp
        foreach ($classes as &$c) {
            $c['lesson_count']  = count($this->lessonModel->getByClass((int) $c['id']));
            $c['student_count'] = $this->classModel->countStudents((int) $c['id']);
            
            $progress = $classSessionModel->getProgress((int) $c['id']);
            $c['total_sessions'] = $progress['total'];
            $c['taught_sessions'] = $progress['taught'];
            $c['missing_lesson_date'] = $classSessionModel->getMissingLessonSession((int) $c['id']);
        }
        unset($c);

        $this->view('teacher/classes/index', [
            'title'       => 'Lớp học của tôi',
            'currentUser' => $this->session->currentUser(),
            'classes'     => $classes,
            'status'      => $status,
            'search'      => $keyword,
            'page'        => $page,
            'total'       => $total,
            'totalPages'  => $totalPages,
        ], 'teacher');
    }

    // GET teacher/classes/{id}
    public function show(string $id): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];//lấy id của giáo viên
        $class     = $this->classModel->getDetail((int) $id);//lấy thông tin chi tiết của lớp học theo id

        $role = $this->session->get('user_role');
        // Kiểm tra lớp thuộc giáo viên này (hoặc người truy cập là Admin)
        if (!$class || ($role !== ROLE_ADMIN && (int) $class['teacher_id'] !== $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền xem lớp học này.');
            $this->redirect('teacher/classes');
            return;
        }

        $classSessionModel = new ClassSessionModel();
        $classSessionModel->syncOverdueSessions((int) $id);
        $progress = $classSessionModel->getProgress((int) $id);
        $class['total_sessions'] = $progress['total'];
        $class['taught_sessions'] = $progress['taught'];
        $class['missing_lesson_date'] = $classSessionModel->getMissingLessonSession((int) $id);

        $students = $this->classModel->getStudents((int) $id);
        $materials = $this->classModel->getMaterials((int) $id);
        
        $quizModel = new QuizModel();
        $quizzes = $quizModel->getQuizzesByClass((int) $id);
        $teacherQuizzes = $quizModel->getAllQuizzesForAssign();

        // Lấy tất cả các Buổi học (sessions) của lớp, kết hợp thông tin bài học (lessons) nếu có
        $db = \Database::getInstance();
        $lessons = $db->query(
            "SELECT cs.id, cs.session_date, cs.start_time, cs.end_time, cs.status AS session_status,
                    l.id AS lesson_id, l.title AS lesson_title, l.title AS title, l.content AS lesson_content, 
                    l.video_url AS lesson_video, l.status AS lesson_status,
                    (SELECT COUNT(*) FROM class_sessions cs2 
                     WHERE cs2.class_id = cs.class_id 
                       AND (cs2.session_date < cs.session_date OR (cs2.session_date = cs.session_date AND cs2.id <= cs.id))
                    ) AS order_num
             FROM class_sessions cs
             LEFT JOIN lessons l ON cs.id = l.class_session_id
             WHERE cs.class_id = ?
             ORDER BY cs.session_date ASC, cs.start_time ASC",
            [(int) $id]
        );

        // Lấy tất cả dữ liệu điểm danh của lớp để hiển thị trong các buổi học
        $attendanceRecords = $db->query(
            "SELECT student_id, lesson_id, status, note, is_completed FROM `attendances` WHERE class_id = ?",
            [(int) $id]
        );
        $attendanceMap = [];
        foreach ($attendanceRecords as $ar) {
            $attendanceMap[(int)$ar['lesson_id']][(int)$ar['student_id']] = $ar;
        }

        $recordedLessons = [];
         foreach ($lessons as $l) {
            $lid = (int)($l['lesson_id'] ?? 0);
            if ($lid > 0) {
                $recordedLessons[$lid] = isset($attendanceMap[$lid]) && !empty($attendanceMap[$lid]);
            }
        }

        $this->view('teacher/classes/show', [
            'title'       => 'Chi tiết lớp: ' . $class['name'],
            'currentUser' => $this->session->currentUser(),
            'class'       => $class,
            'students'    => $students,
            'lessons'     => $lessons,
            'materials'   => $materials,
            'quizzes'     => $quizzes,
            'teacherQuizzes' => $teacherQuizzes,
            'attendanceMap'  => $attendanceMap,
            'recordedLessons'=> $recordedLessons,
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
        $lessonId = (int)($_POST['lesson_id'] ?? 0);
        $classSessionId = (int)($_POST['class_session_id'] ?? 0);

        if ($quizId > 0) {
            $db = \Database::getInstance();
            
            // Lazy-create lesson nếu chưa tồn tại
            if ($lessonId === 0 && $classSessionId > 0) {
                $existing = $db->queryOne("SELECT id FROM lessons WHERE class_session_id = ? LIMIT 1", [$classSessionId]);
                if ($existing) {
                    $lessonId = (int)$existing['id'];
                } else {
                    $session = $db->queryOne("SELECT * FROM class_sessions WHERE id = ?", [$classSessionId]);
                    if ($session && (int)$session['class_id'] === (int)$id) {
                        $orderNum = (int)$db->queryOne(
                            "SELECT COUNT(*) as cnt FROM class_sessions WHERE class_id = ? AND (session_date < ? OR (session_date = ? AND id <= ?))",
                            [(int)$id, $session['session_date'], $session['session_date'], $classSessionId]
                        )['cnt'];
                        
                        $db->execute(
                            "INSERT INTO lessons (course_id, class_id, title, order_num, lesson_date, class_session_id, status, is_public, created_at)
                             VALUES (?, ?, ?, ?, ?, ?, 'taught', 1, NOW())",
                            [
                                (int)$class['course_id'],
                                (int)$id,
                                "Lesson " . $orderNum,
                                $orderNum,
                                $session['session_date'],
                                $classSessionId
                            ]
                        );
                        $lessonId = (int)$db->lastInsertId();
                    }
                }
            }

            $quizModel = new QuizModel();
            $quizModel->assignToSingleClass($quizId, (int)$id, $lessonId > 0 ? $lessonId : null);
            $this->session->flash('success', 'Đã giao bài tập thành công.');
        } else {
            $this->session->flash('error', 'Vui lòng chọn bài tập hợp lệ.');
        }

        $redirectTo = $_POST['redirect_to'] ?? '';
        if ($redirectTo) {
            // Cập nhật lại redirect_to với lesson_id mới nếu có lazy-create
            if ($lessonId > 0 && strpos($redirectTo, 'lesson_id=0') !== false) {
                $redirectTo = str_replace('lesson_id=0', 'lesson_id=' . $lessonId, $redirectTo);
            }
            $this->redirect($redirectTo);
        } else {
            $this->redirect('teacher/classes/' . $id);
        }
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
        $lessonId = (int)($_POST['lesson_id'] ?? 0);

        if ($quizId > 0) {
            $quizModel = new QuizModel();
            $quizModel->unassignFromSingleClass($quizId, (int)$id, $lessonId > 0 ? $lessonId : null);
            $this->session->flash('success', 'Đã gỡ bài tập.');
        } else {
            $this->session->flash('error', 'Vui lòng chọn bài tập hợp lệ.');
        }

        $redirectTo = $_POST['redirect_to'] ?? '';
        if ($redirectTo) {
            $this->redirect($redirectTo);
        } else {
            $this->redirect('teacher/classes/' . $id);
        }
    }

    // POST teacher/classes/{id}/sessions/{sessionId}/status
    public function updateSessionStatus(string $id, string $sessionId): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $class     = $this->classModel->getDetail((int) $id);

        if (!$class || (int) $class['teacher_id'] !== $teacherId) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền thực hiện trên lớp học này.']);
            exit;
        }

        $newStatus = trim($_POST['status'] ?? 'upcoming');
        $lessonTitle = isset($_POST['lesson_title']) ? trim($_POST['lesson_title']) : null;
        $lessonContent = isset($_POST['lesson_content']) ? trim($_POST['lesson_content']) : null;

        $classSessionModel = new ClassSessionModel();
        $result = $classSessionModel->updateSessionStatus((int)$sessionId, $newStatus, $lessonTitle, $lessonContent);

        header('Content-Type: application/json');
        echo json_encode($result);
        exit;
    }
}