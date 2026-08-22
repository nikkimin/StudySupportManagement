<?php
/**
 * Teacher\AttendanceController — Điểm danh
 *
 * Routes (đã có trong web.php):
 *  GET  teacher/attendance/{classId} → index()
 *  POST teacher/attendance/save      → save()
 */
class AttendanceController extends Controller
{
    private AttendanceModel $attendanceModel;
    private ClassModel      $classModel;
    private LessonModel     $lessonModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN);
        $this->attendanceModel = new AttendanceModel();
        $this->classModel      = new ClassModel();
        $this->lessonModel     = new LessonModel();
    }

    // ── GET teacher/attendance — Chọn lớp ────────────────────────

    public function selectClass(): void //hiển thị danh sách lớp để giáo viên chọn lớp cần điểm danh
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $classes   = $this->classModel->getByTeacher($teacherId);

        $db = \Database::getInstance();
        foreach ($classes as &$c) {
            $row = $db->queryOne(
                "SELECT COUNT(*) AS cnt FROM enrollments WHERE class_id = ? AND status = 'active'", //đếm số học viên đang học của lớp
                [(int) $c['id']]
            );
            $c['student_count'] = (int) ($row['cnt'] ?? 0);
        }

        $this->view('teacher/attendance/select', [
            'title'       => 'Điểm danh — Chọn lớp',
            'currentUser' => $this->session->currentUser(),
            'classes'     => $classes,
        ], 'teacher');
    }

    // ── GET teacher/attendance/{classId} ──────────────────────────
    // Hiển thị danh sách buổi học + form điểm danh

    public function index(string $classId): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $class     = $this->findClassOr404((int) $classId, $teacherId);

        // Lấy buổi học đang được chọn (mặc định buổi gần nhất chưa điểm danh)
        $lessonId  = (int) ($_GET['lesson_id'] ?? 0);
        $lessons   = $this->lessonModel->getByClass((int) $classId);

        // Nếu không chọn buổi → tự động chọn buổi gần nhất chưa điểm danh
        if (!$lessonId && !empty($lessons)) {
            foreach ($lessons as $l) {
                if (!$this->attendanceModel->isRecorded((int) $l['id'])) {
                    $lessonId = (int) $l['id'];
                    break;
                }
            }
            // Nếu tất cả đã điểm danh → chọn buổi cuối
            if (!$lessonId) {
                $lessonId = (int) end($lessons)['id'];
            }
        }

        $currentLesson  = $lessonId ? $this->lessonModel->find($lessonId) : null;
        $students       = $this->classModel->getStudents((int) $classId);
        $existingRecords = $lessonId ? $this->attendanceModel->getByLesson($lessonId) : [];

        // Map existing records để dễ lookup
        $recordMap = [];
        foreach ($existingRecords as $r) { //tạo một mảng $recordMap có key là student_id và value là record điểm danh của học sinh đó, giúp dễ dàng tra cứu khi hiển thị form điểm danh
            $recordMap[$r['student_id']] = $r;
        }

        // Pre-compute trạng thái đã điểm danh của từng buổi học (tránh gọi model trong view)
        $recordedLessons = [];
        foreach ($lessons as $l) {
            $recordedLessons[(int) $l['id']] = $this->attendanceModel->isRecorded((int) $l['id']);
        }

        $isRecorded = $lessonId ? $this->attendanceModel->isRecorded($lessonId) : false;
        $summary    = $this->attendanceModel->getSummaryByClass((int) $classId);

        $this->view('teacher/attendance/index', [
            'title'          => 'Điểm danh — ' . $class['name'],
            'currentUser'    => $this->session->currentUser(),
            'class'          => $class,
            'lessons'        => $lessons,
            'currentLesson'  => $currentLesson,
            'lessonId'       => $lessonId,
            'students'       => $students,
            'recordMap'      => $recordMap,
            'recordedLessons'=> $recordedLessons,
            'isRecorded'     => $isRecorded,
            'summary'        => $summary,
        ], 'teacher');
    }

    // ── GET teacher/attendance/{classId}/report ───────────────────
    // Báo cáo chuyên cần của lớp học
    public function report(string $classId): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $class     = $this->findClassOr404((int) $classId, $teacherId);

        $lessons = $this->lessonModel->getByClass((int) $classId);
        $summary = $this->attendanceModel->getSummaryByClass((int) $classId);
        $records = $this->attendanceModel->getByClass((int) $classId);

        // Ma trận: matrix[student_id][lesson_id] = status
        $matrix = [];
        foreach ($records as $r) {
            $matrix[(int) $r['student_id']][(int) $r['lesson_id']] = $r['status'];
        }

        // Đếm số buổi đã điểm danh (có ít nhất 1 record)
        $recordedLessonIds = array_unique(array_column($records, 'lesson_id'));
        $recordedCount     = count($recordedLessonIds);

        // Số HS dưới ngưỡng 80%
        $atRiskCount = count(array_filter($summary, fn($s) => (int)($s['attendance_pct'] ?? 100) < 80));

        $this->view('teacher/attendance/report', [
            'title'         => 'Báo cáo chuyên cần — ' . $class['name'],
            'currentUser'   => $this->session->currentUser(),
            'class'         => $class,
            'lessons'       => $lessons,
            'summary'       => $summary,
            'matrix'        => $matrix,
            'recordedCount' => $recordedCount,
            'atRiskCount'   => $atRiskCount,
        ], 'teacher');
    }

    // ── POST teacher/attendance/save ─────────────────────────────
    // Xử lý lưu điểm danh từ form, có thể là điểm danh mới hoặc cập nhật lại điểm danh cũ
    public function save(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $classId   = (int) ($_POST['class_id']  ?? 0);
        $lessonId  = (int) ($_POST['lesson_id'] ?? 0);

        $class  = $this->findClassOr404($classId, $teacherId);
        $lesson = $this->lessonModel->find($lessonId);

        if (!$lesson || (int) $lesson['class_id'] !== $classId) {
            $this->session->flash('error', 'Buổi học không hợp lệ.');
            $this->redirect('teacher/attendance/' . $classId);
            return;
        }

        $statuses = $_POST['status']   ?? [];
        $notes    = $_POST['note']     ?? [];
        $completedInputs = $_POST['is_completed'] ?? [];
        $records  = [];

        foreach ($statuses as $studentId => $status) {
            $records[] = [
                'student_id'   => (int) $studentId,
                'status'       => in_array($status, ['present', 'absent', 'late']) ? $status : 'present',
                'note'         => trim($notes[$studentId] ?? ''),
                'is_completed' => isset($completedInputs[$studentId]) ? 1 : 0,
            ];
        }

        if (empty($records)) {
            $this->session->flash('error', 'Không có dữ liệu điểm danh.');
            $this->redirect('teacher/attendance/' . $classId . '?lesson_id=' . $lessonId);
            return;
        }

        $this->attendanceModel->saveAll($classId, $lessonId, $records);

        // Cập nhật trạng thái buổi học → "Đã dạy"
        $this->lessonModel->update($lessonId, ['status' => 'taught']);

        $present = count(array_filter($records, fn($r) => $r['status'] === 'present'));
        $total   = count($records);
        $this->session->flash('success',
            "Đã lưu điểm danh buổi \"{$lesson['title']}\": {$present}/{$total} học viên có mặt."
        );
        $this->redirect('teacher/attendance/' . $classId . '?lesson_id=' . $lessonId);
    }

    // ── Helpers ───────────────────────────────────────────────────

    private function findClassOr404(int $classId, int $teacherId): array
    {
        $class = $this->classModel->find($classId);
        if (!$class || (int) $class['teacher_id'] !== $teacherId) {
            $this->session->flash('error', 'Lớp học không tồn tại hoặc bạn không có quyền truy cập.');
            $this->redirect('teacher/dashboard');
            exit;
        }
        return $class;
    }
}