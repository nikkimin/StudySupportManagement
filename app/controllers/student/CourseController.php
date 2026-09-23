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
        $studentId = (int)$this->session->get('user_id');
        $status    = trim($_GET['status'] ?? 'active');
        $search    = trim($_GET['q'] ?? '');
        $page      = max(1, (int)($_GET['page'] ?? 1));
        $perPage   = 20;

        $allCourses = $this->enrollmentModel->getCoursesWithClass($studentId, 'all');

        $activeCount = 0;
        $completedCount = 0;
        $cancelledCount = 0;

        foreach ($allCourses as $c) {
            $dur   = (int)($c['duration'] ?? 0);
            $comp  = (int)($c['completed_count'] ?? 0);
            $eStat = $c['enroll_status'] ?? 'active';
            $isD   = ($dur > 0 && $comp >= $dur) || ($eStat === 'completed');
            $isC   = in_array($eStat, ['cancelled', 'dropped']);

            if ($isC) {
                $cancelledCount++;
            } elseif ($isD) {
                $completedCount++;
            } else {
                $activeCount++;
            }
        }
        $allCount = count($allCourses);

        // Filter by status and search keyword
        $filtered = array_filter($allCourses, function($course) use ($status, $search) {
            $duration     = (int)($course['duration'] ?? 0);
            $completed    = (int)($course['completed_count'] ?? 0);
            $enrollStatus = $course['enroll_status'] ?? 'active';
            $isDone       = ($duration > 0 && $completed >= $duration) || ($enrollStatus === 'completed');
            $isCancelled  = in_array($enrollStatus, ['cancelled', 'dropped']);

            if ($status === 'active' && ($isDone || $isCancelled)) return false;
            if ($status === 'completed' && (!$isDone || $isCancelled)) return false;
            if ($status === 'cancelled' && !$isCancelled) return false;

            if ($search !== '') {
                $term = mb_strtolower($search, 'UTF-8');
                $name = mb_strtolower($course['class_name'] ?? '', 'UTF-8');
                $cname = mb_strtolower($course['course_name'] ?? '', 'UTF-8');
                $teacher = mb_strtolower($course['teacher_name'] ?? '', 'UTF-8');
                if (!str_contains($name, $term) && !str_contains($cname, $term) && !str_contains($teacher, $term)) {
                    return false;
                }
            }
            return true;
        });

        $total = count($filtered);
        $totalPages = max(1, (int)ceil($total / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $offset = ($page - 1) * $perPage;
        $myCourses = array_slice($filtered, $offset, $perPage);

        $this->view('student/courses/index', [
            'title'          => 'Lớp học của tôi',
            'currentUser'    => $this->session->currentUser(),
            'myCourses'      => $myCourses,
            'total'          => $total,
            'page'           => $page,
            'totalPages'     => $totalPages,
            'status'         => $status,
            'search'         => $search,
            'allCount'       => $allCount,
            'activeCount'    => $activeCount,
            'completedCount' => $completedCount,
            'cancelledCount' => $cancelledCount,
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

        $db = \Database::getInstance();
        $lessons = $db->query(
            "SELECT cs.id, cs.session_date, cs.start_time, cs.end_time, cs.status AS session_status,
                    l.id AS lesson_id, l.title AS lesson_title, l.content AS lesson_content, 
                    l.video_url AS lesson_video, l.status AS lesson_status
             FROM class_sessions cs
             LEFT JOIN lessons l ON cs.id = l.class_session_id
             WHERE cs.class_id = ?
             ORDER BY cs.session_date ASC, cs.start_time ASC",
            [(int)$id]
        );
        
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
