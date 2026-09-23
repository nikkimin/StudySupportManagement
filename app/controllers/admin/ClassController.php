<?php

class ClassController extends Controller
{
    private const PER_PAGE = 20;
    private ClassModel  $classModel;
    private CourseModel $courseModel;
    private UserModel   $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->classModel  = new ClassModel();
        $this->courseModel = new CourseModel();
        $this->userModel   = new UserModel();
    }

    // ── Danh sách lớp ────────────────────────────────────────────

    public function index(): void
    {
        $keyword      = trim($_GET['q'] ?? '');
        $filterStatus = $_GET['status']    ?? [];
        $teacherIds   = $_GET['teacher_ids'] ?? [];
        $room         = trim($_GET['room'] ?? '');
        if (isset($_GET['room_enabled']) && $room === '') $room = 'empty';
        $schedule     = trim($_GET['schedule'] ?? '');
        if (isset($_GET['schedule_enabled']) && $schedule === '') $schedule = 'empty';
        $maxCapacity  = (int)($_GET['capacity'] ?? 0);
        $sort         = $_GET['sort']      ?? 'newest';
        $page         = max(1, (int) ($_GET['page'] ?? 1));

        $allClasses = $this->classModel->getFiltered($keyword, $filterStatus, $room, $schedule, $maxCapacity, $sort, (array)$teacherIds);

        $stats = ['total' => 0, 'active' => 0, 'inactive' => 0, 'completed' => 0, 'pending' => 0];
        foreach ($this->classModel->countByStatus() as $row) {
            $stats[$row['status']] = (int) $row['total'];
        }
        $stats['total'] = array_sum(array_diff_key($stats, ['total' => 0]));

        $total      = count($allClasses);
        $perPage    = self::PER_PAGE;
        $totalPages = (int) ceil($total / $perPage);
        $classes    = array_slice($allClasses, ($page - 1) * $perPage, $perPage);

        $classSessionModel = new ClassSessionModel();
        foreach ($classes as &$classRow) {
            $progress = $classSessionModel->getProgress((int) ($classRow['id'] ?? 0));
            $classRow['total_sessions'] = (int) ($progress['total'] ?? 0);
            $classRow['taught_sessions'] = (int) ($progress['taught'] ?? 0);
            $classRow['progress_percent'] = $classRow['total_sessions'] > 0
                ? min(100, (int) round(($classRow['taught_sessions'] / $classRow['total_sessions']) * 100))
                : 0;
        }
        unset($classRow);

        // Fetch teachers list for filter dropdown
        $teachers = $this->userModel->getTeachers();

        $this->view('admin/classes/index', [
            'title'        => 'Quản lý lớp học',
            'currentUser'  => $this->session->currentUser(),
            'classes'      => $classes,
            'stats'        => $stats,
            'keyword'      => $keyword,
            'filterStatus' => $filterStatus,
            'teacherIds'   => $teacherIds,
            'room'         => $room,
            'schedule'     => $schedule,
            'capacity'     => $maxCapacity,
            'sort'         => $sort,
            'page'         => $page,
            'perPage'      => $perPage,
            'total'        => $total,
            'totalPages'   => $totalPages,
            'teachers'     => $teachers,
            'pendingClassCount' => (class_exists('ChangeRequestModel') ? (new ChangeRequestModel())->countPending('class') : 0),
        ], 'admin');
    }

    // ── Chi tiết lớp + quản lý học viên ──────────────────────────

    public function show(string $id): void
    {
        $class = $this->classModel->getDetail((int) $id);
        if (!$class) {
            $this->session->flash('error', 'Lớp học không tồn tại.');
            $this->redirect('admin/classes');
            return;
        }

        $classSessionModel = new ClassSessionModel();
        $classSessionModel->syncOverdueSessions((int) $id);
        $progress = $classSessionModel->getProgress((int) $id);
        $class['total_sessions'] = $progress['total'];
        $class['taught_sessions'] = $progress['taught'];
        $class['missing_lesson_date'] = $classSessionModel->getMissingLessonSession((int) $id);

        $course = $this->courseModel->find((int)$class['course_id']);
        $courseDuration = (int)($course['duration'] ?? 0);

        // Học viên đang trong lớp
        $students = $this->classModel->getStudents((int) $id);

        // Học viên có thể thêm vào (chưa trong lớp hoặc từng bị hủy, role = student)
        $allStudents       = $this->userModel->getStudents();
        $activeEnrolledIds = array_column(
            array_filter($students, fn($s) => ($s['enrollment_status'] ?? 'active') === 'active'),
            'id'
        );
        $availableStudents = array_filter(
            $allStudents,
            fn($s) => !in_array($s['id'], $activeEnrolledIds)
        );

        // Tài liệu
        $materials = $this->classModel->getMaterials((int) $id);

        // Đề thi (Quizzes)
        $quizModel = new QuizModel();
        $quizzes = $quizModel->getQuizzesByClass((int) $id);

        // Bài tập (Assignments)
        $assignmentModel = new AssignmentModel();
        $assignments = $assignmentModel->getByClass((int) $id);

        // Buổi học (Sessions & Lessons)
        $db = \Database::getInstance();
        $lessons = $db->query(
            "SELECT cs.id, cs.session_date, cs.start_time, cs.end_time, cs.status AS session_status, cs.note AS session_note,
                    cs.is_makeup, cs.makeup_plan, cs.makeup_for_session_id,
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

        // Dữ liệu điểm danh của lớp
        $attendanceRecords = $db->query(
            "SELECT student_id, lesson_id, status, note, is_completed FROM `attendances` WHERE class_id = ?",
            [(int) $id]
        );
        $attendanceMap = [];
        foreach ($attendanceRecords as $ar) {
            $attendanceMap[(int)$ar['lesson_id']][(int)$ar['student_id']] = $ar;
        }

        // Đếm số buổi hiện tại (không tính buổi đã hủy)
        $activeSessionsCount = 0;
        foreach ($lessons as $l) {
            if (($l['session_status'] ?? '') !== 'cancelled') {
                $activeSessionsCount++;
            }
        }

        $this->view('admin/classes/show', [
            'title'               => 'Chi tiết lớp: ' . $class['name'],
            'currentUser'         => $this->session->currentUser(),
            'class'               => $class,
            'course'              => $course,
            'courseDuration'      => $courseDuration,
            'activeSessionsCount' => $activeSessionsCount,
            'students'            => $students,
            'availableStudents'   => array_values($availableStudents),
            'materials'           => $materials,
            'quizzes'             => $quizzes,
            'assignments'         => $assignments,
            'lessons'             => $lessons,
            'attendanceMap'       => $attendanceMap,
        ], 'admin');
    }

    // ── Hủy buổi học (Chỉ Admin / Manager) ────────────────────────
    public function cancelSession(string $id, string $sessionId): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/classes/' . $id . '?tab=sessions');
            return;
        }

        $class = $this->findOr404((int)$id);
        $reason = trim($_POST['reason'] ?? '');
        if ($reason === '') {
            $this->session->flash('error', 'Vui lòng nhập lý do hủy ca học.');
            $this->redirect('admin/classes/' . $id . '?tab=sessions&lesson_id=' . $sessionId);
            return;
        }

        $currentUser = $this->session->currentUser();
        $classSessionModel = new ClassSessionModel();
        $result = $classSessionModel->cancelSessionByAdmin((int)$sessionId, $reason, (int)($currentUser['id'] ?? 0));

        if ($result['success']) {
            audit_log(
                'CLASS_SESSION_CANCEL',
                'ClassSession',
                "Hủy ca học #{$sessionId} của lớp {$class['name']}. Lý do: {$reason}",
                'Class',
                (string)$id,
                null,
                ['session_id' => $sessionId, 'class_id' => $id, 'reason' => $reason]
            );
            $this->session->flash('success', 'Đã hủy ca học thành công.');
        } else {
            $this->session->flash('error', $result['message'] ?? 'Lỗi khi hủy ca học.');
        }

        $this->redirect('admin/classes/' . $id . '?tab=sessions&lesson_id=' . $sessionId);
    }

    // ── Khôi phục buổi học ───────────────────────────────────────
    public function restoreSession(string $id, string $sessionId): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/classes/' . $id . '?tab=sessions');
            return;
        }

        $class = $this->findOr404((int)$id);
        $currentUser = $this->session->currentUser();
        $classSessionModel = new ClassSessionModel();
        $result = $classSessionModel->restoreSessionByAdmin((int)$sessionId, (int)($currentUser['id'] ?? 0));

        if ($result['success']) {
            audit_log(
                'CLASS_SESSION_RESTORE',
                'ClassSession',
                "Khôi phục ca học #{$sessionId} của lớp {$class['name']}",
                'Class',
                (string)$id,
                null,
                ['session_id' => $sessionId, 'class_id' => $id]
            );
            $this->session->flash('success', 'Đã khôi phục ca học thành công.');
        } else {
            $this->session->flash('error', $result['message'] ?? 'Lỗi khi khôi phục ca học.');
        }

        $this->redirect('admin/classes/' . $id . '?tab=sessions&lesson_id=' . $sessionId);
    }

    // ── Thêm ca học / buổi bù (Chỉ Admin / Manager) ───────────────
    public function addSession(string $id): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/classes/' . $id . '?tab=sessions');
            return;
        }

        $class = $this->findOr404((int)$id);
        $sessionDate = trim($_POST['session_date'] ?? '');
        $startTime   = trim($_POST['start_time'] ?? '');
        $endTime     = trim($_POST['end_time'] ?? '');
        $room        = trim($_POST['room'] ?? ($class['room'] ?? ''));
        $topic       = trim($_POST['topic'] ?? '');
        $reason      = trim($_POST['reason'] ?? '');
        $confirmOver = !empty($_POST['confirm_over_duration']);
        $sessionPurpose = trim($_POST['session_purpose'] ?? 'extra');
        $makeupForId = (int)($_POST['makeup_for_session_id'] ?? 0);
        $isMakeup = ($sessionPurpose === 'makeup' && $makeupForId > 0) ? 1 : 0;

        if (empty($sessionDate) || empty($startTime) || empty($endTime)) {
            $this->session->flash('error', 'Vui lòng điền đầy đủ ngày học, giờ bắt đầu và giờ kết thúc.');
            $this->redirect('admin/classes/' . $id . '?tab=sessions');
            return;
        }

        if ($isMakeup) {
            $db = \Database::getInstance();
            $cancelledSession = $db->queryOne("SELECT * FROM class_sessions WHERE id = ? AND class_id = ? AND status = 'cancelled'", [$makeupForId, (int)$id]);
            if (!$cancelledSession) {
                $this->session->flash('error', 'Buổi học cần bù không hợp lệ hoặc không ở trạng thái Đã hủy.');
                $this->redirect('admin/classes/' . $id . '?tab=sessions');
                return;
            }
        }

        // Kiểm tra giới hạn khóa học
        $course = $this->courseModel->find((int)$class['course_id']);
        $courseDuration = (int)($course['duration'] ?? 0);

        $db = \Database::getInstance();
        $activeCount = (int)$db->queryOne(
            "SELECT COUNT(*) as cnt FROM class_sessions WHERE class_id = ? AND status != 'cancelled'",
            [(int)$id]
        )['cnt'];

        // Option A: Cảnh báo số buổi đã đạt giới hạn của khóa học, yêu cầu xác nhận lý do phát sinh buổi học bù/ôn tập
        if ($courseDuration > 0 && $activeCount >= $courseDuration) {
            if (!$confirmOver && empty($reason)) {
                $this->session->flash('error', "Lớp đã đạt đủ giới hạn {$courseDuration} buổi của khóa học ({$activeCount}/{$courseDuration} buổi). Để thêm buổi học bù/ôn tập phát sinh, vui lòng nhập lý do và xác nhận thêm buổi bù.");
                $this->redirect('admin/classes/' . $id . '?tab=sessions');
                return;
            }
        }

        // Thêm vào class_sessions
        $note = !empty($reason) ? ('Buổi phát sinh/học bù: ' . $reason) : null;
        $db->execute(
            "INSERT INTO class_sessions (class_id, session_date, start_time, end_time, topic, room, status, note, is_makeup, makeup_for_session_id)
             VALUES (?, ?, ?, ?, ?, ?, 'upcoming', ?, ?, ?)",
            [
                (int)$id,
                $sessionDate,
                $startTime,
                $endTime,
                $topic ?: null,
                $room ?: null,
                $note,
                $isMakeup,
                $isMakeup ? $makeupForId : null
            ]
        );
        $newSessionId = $db->lastInsertId();

        if ($isMakeup) {
            $db->execute("UPDATE class_sessions SET makeup_plan = 'makeup_session' WHERE id = ?", [$makeupForId]);
        }

        audit_log(
            'CLASS_SESSION_ADD',
            'ClassSession',
            "Thêm ca học mới (#{$newSessionId}) ngày {$sessionDate} ({$startTime}-{$endTime}) cho lớp {$class['name']}" . ($reason ? ". Lý do: {$reason}" : ""),
            'Class',
            (string)$id,
            null,
            ['session_id' => $newSessionId, 'class_id' => $id, 'date' => $sessionDate, 'reason' => $reason]
        );

        $this->session->flash('success', 'Đã thêm buổi học mới thành công.');
        $this->redirect('admin/classes/' . $id . '?tab=sessions&lesson_id=' . $newSessionId);
    }

    // ── Thêm học viên vào lớp ────────────────────────────────────

    public function addStudent(string $id): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/classes/' . $id);
            return;
        }
        $class      = $this->findOr404((int) $id);
        $studentIds = $_POST['student_ids'] ?? [];

        // Hỗ trợ cả student_id (cũ) và student_ids[] (mới)
        if (empty($studentIds) && !empty($_POST['student_id'])) {
            $studentIds = [(int) $_POST['student_id']];
        }

        if (empty($studentIds)) {
            $this->session->flash('error', 'Vui lòng chọn ít nhất 1 học viên.');
            $this->redirect('admin/classes/' . $id);
            return;
        }

        // Kiểm tra sĩ số trước
        $current = $this->classModel->countStudents((int) $id);
        $maxLeft  = (int) $class['max_students'] - $current;

        if ($maxLeft <= 0) {
            $this->session->flash('error', "Lớp đã đủ sĩ số ({$class['max_students']} học viên).");
            $this->redirect('admin/classes/' . $id);
            return;
        }

        $currentUser = $this->session->currentUser();
        if (($currentUser['role'] ?? '') === ROLE_ADMIN) {
            $validStudentIds = [];
            $studentNames = [];
            foreach ($studentIds as $sid) {
                $sid = (int)$sid;
                if (!$sid || $this->classModel->isStudentEnrolled((int)$id, $sid)) continue;
                $stu = $this->userModel->find($sid);
                if ($stu) {
                    $validStudentIds[] = $sid;
                    $studentNames[] = $stu['full_name'] ?? ("#{$sid}");
                }
            }

            if (empty($validStudentIds)) {
                $this->session->flash('error', 'Không có học viên hợp lệ để thêm (có thể đã trong lớp).');
                $this->redirect('admin/classes/' . $id);
                return;
            }

            $changeModel = new ChangeRequestModel();
            $title = "Thêm " . count($validStudentIds) . " học viên vào lớp " . $class['name'];
            $changeModel->createRequest(
                ChangeRequestModel::ENTITY_CLASS,
                ChangeRequestModel::ACTION_ADD_STUDENT,
                (int)$id,
                $title,
                null,
                ['student_ids' => $validStudentIds],
                ['class_name' => $class['name'], 'student_names' => $studentNames],
                (int)$currentUser['id'],
                $currentUser['full_name'] ?? 'Admin'
            );
            $this->session->flash('success', 'Yêu cầu thêm học viên vào lớp đã được gửi và đang chờ Manager phê duyệt.');
            $this->redirect('admin/classes/' . $id);
            return;
        }

        $added       = 0;
        $skipped     = 0;
        $names       = [];
        $skipReasons = [];
        $enrollmentModel = new EnrollmentModel();

        foreach ($studentIds as $studentId) {
            $studentId = (int) $studentId;
            if (!$studentId) continue;

            $student = $this->userModel->find($studentId);
            $stName  = $student['full_name'] ?? "ID#{$studentId}";

            // Bỏ qua nếu đã trong lớp
            if ($this->classModel->isStudentEnrolled((int) $id, $studentId)) {
                $skipped++;
                $skipReasons[] = "{$stName} (đã có trong lớp)";
                continue;
            }

            // Bỏ qua nếu hết chỗ
            if ($added >= $maxLeft) {
                $skipped++;
                $skipReasons[] = "{$stName} (lớp đã đủ sĩ số)";
                continue;
            }

            $validationError = $enrollmentModel->validateEnrollment(
                $studentId,
                (int)$class['course_id'],
                (int)$id
            );
            if ($validationError) {
                $skipped++;
                $skipReasons[] = "{$stName}: {$validationError}";
                continue;
            }

            $ok = $this->classModel->addStudent((int) $id, $studentId, (int) $class['course_id']);
            if ($ok) {
                $names[] = e($stName);
                $added++;

                audit_log(
                    'CLASS_ADD_STUDENT',
                    'Class',
                    "Thêm học viên {$stName} vào lớp {$class['name']}",
                    'Class',
                    (string)$id,
                    null,
                    ['class_id' => $id, 'class_name' => $class['name'], 'student_id' => $studentId, 'student_name' => $stName]
                );
            }
        }

        if ($added > 0) {
            $nameList = implode(', ', array_slice($names, 0, 3));
            $more     = count($names) > 3 ? ' và ' . (count($names) - 3) . ' người khác' : '';
            $msg      = "Đã thêm {$added} học viên vào lớp: {$nameList}{$more}.";
            if ($skipped > 0) $msg .= " (Bỏ qua {$skipped} học viên: " . implode('; ', $skipReasons) . ")";
            $this->session->flash('success', $msg);
        } else {
            $reasonText = !empty($skipReasons) ? ': ' . implode('; ', $skipReasons) : '.';
            $this->session->flash('error', 'Không thể thêm học viên' . $reasonText);
        }

        $this->redirect('admin/classes/' . $id);
    }

    // ── Xóa học viên khỏi lớp ────────────────────────────────────

    public function removeStudent(string $id): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $class = $this->findOr404((int) $id);

        $enrollmentId = (int) ($_POST['enrollment_id'] ?? 0);
        if (!$enrollmentId) {
            $this->session->flash('error', 'Dữ liệu không hợp lệ.');
            $this->redirect('admin/classes/' . $id);
            return;
        }

        $currentUser = $this->session->currentUser();
        if (($currentUser['role'] ?? '') === ROLE_ADMIN) {
            $changeModel = new ChangeRequestModel();
            $title = "Xóa học viên khỏi lớp {$class['name']} (Mã ghi danh #{$enrollmentId})";
            $changeModel->createRequest(
                ChangeRequestModel::ENTITY_CLASS,
                ChangeRequestModel::ACTION_REMOVE_STUDENT,
                (int)$id,
                $title,
                ['class_name' => $class['name'], 'enrollment_id' => $enrollmentId],
                ['enrollment_id' => $enrollmentId],
                ['class_name' => $class['name']],
                (int)$currentUser['id'],
                $currentUser['full_name'] ?? 'Admin'
            );
            $this->session->flash('success', 'Yêu cầu xóa học viên khỏi lớp đã được gửi và đang chờ Manager phê duyệt.');
            $this->redirect('admin/classes/' . $id);
            return;
        }

        audit_log(
            'CLASS_REMOVE_STUDENT',
            'Class',
            "Xóa học viên khỏi lớp {$class['name']} (Mã ghi danh: #{$enrollmentId})",
            'Class',
            (string)$id,
            ['enrollment_id' => $enrollmentId, 'class_id' => $id, 'class_name' => $class['name']],
            null
        );

        $this->classModel->removeStudent($enrollmentId);
        $this->session->flash('success', 'Đã xóa học viên khỏi lớp.');
        $this->redirect('admin/classes/' . $id);
    }

    // ── Tạo lớp mới ──────────────────────────────────────────────

    public function create(): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->view('admin/classes/create', [
            'title'       => 'Thêm lớp học',
            'currentUser' => $this->session->currentUser(),
            'courses'     => $this->courseModel->getActive(),
            'teachers'    => $this->userModel->getTeachers(),
            'old'         => $_SESSION['_old_input'] ?? [],
            'errors'      => $_SESSION['_errors']    ?? [],
        ], 'admin');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function store(): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/classes/create');
            return;
        }
        $data   = $this->collectFormData();
        $errors = $this->validateClass($data);

        if (!empty($errors)) {
            $this->flashErrors($errors);
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('admin/classes/create');
            return;
        }

        // Xử lý ảnh lớp học (upload từ file hoặc chọn từ thư viện)
        $classImage = null;
        if (!empty($data['image'])) {
            $cleanPreset = ltrim($data['image'], '/');
            if (str_starts_with($cleanPreset, 'library_images/class/') && file_exists(BASE_PATH . '/public/' . $cleanPreset)) {
                $classImage = $cleanPreset;
            }
        }
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = $this->handleClassImageUpload($_FILES['image_file']);
            if ($uploaded) {
                $classImage = $uploaded;
            }
        }

        $uploadedMaterials = $this->uploadMaterialFiles('pending');

        $currentUser = $this->session->currentUser();
        $payload = [
            'name'        => $data['name'],
            'course_id'   => $data['course_id'],
            'teacher_id'  => $data['teacher_id'] ?: null,
            'room'        => $data['room'] ?: null,
            'image'       => $classImage,
            'schedule'    => $data['schedule'] ?: null,
            'max_students'=> $data['max_students'],
            'status'      => $data['status'],
            'created_at'  => date('Y-m-d H:i:s'),
        ];


        if (($currentUser['role'] ?? '') === ROLE_ADMIN) {
            $course = $this->courseModel->find($data['course_id']);
            $teacher = $data['teacher_id'] ? $this->userModel->find($data['teacher_id']) : null;
            $extra = [
                'course_name'   => $course['name'] ?? null,
                'teacher_name'  => $teacher['full_name'] ?? null,
                'new_materials' => $uploadedMaterials,
            ];

            $changeModel = new ChangeRequestModel();
            $title = "Thêm lớp học mới: " . $data['name'];
            $changeModel->createRequest(
                ChangeRequestModel::ENTITY_CLASS,
                ChangeRequestModel::ACTION_CREATE,
                null,
                $title,
                null,
                $payload,
                $extra,
                (int)$currentUser['id'],
                $currentUser['full_name'] ?? 'Admin'
            );
            $this->session->flash('success', 'Yêu cầu thêm lớp học mới đã được gửi và đang chờ Manager phê duyệt.');
            $this->redirect('admin/classes');
            return;
        }

        $newId = $this->classModel->create($payload);
        $this->classModel->generateSessions((int) $newId);
        
        // Di chuyển các file từ pending sang thư mục của newId
        if (!empty($uploadedMaterials)) {
            $classDir = BASE_PATH . '/public/uploads/classes/' . $newId . '/';
            if (!is_dir($classDir)) mkdir($classDir, 0755, true);
            foreach ($uploadedMaterials as $mat) {
                $oldPath = BASE_PATH . '/public/' . $mat['file_path'];
                $fileName = basename($mat['file_path']);
                $newRelPath = 'uploads/classes/' . $newId . '/' . $fileName;
                $newFullPath = BASE_PATH . '/public/' . $newRelPath;
                if (file_exists($oldPath)) {
                    rename($oldPath, $newFullPath);
                }
                $this->classModel->addMaterial(
                    (int)$newId,
                    $mat['title'],
                    $newRelPath,
                    $mat['file_type'],
                    $mat['file_size']
                );
            }
        }

        audit_log(
            'CLASS_CREATE',
            'Class',
            "Tạo mới lớp học: {$data['name']} (Sĩ số tối đa: {$data['max_students']})",
            'Class',
            (string)$newId,
            null,
            $data
        );

        $this->session->flash('success', 'Đã tạo lớp "' . e($data['name']) . '" thành công!');
        $this->redirect('admin/classes');
    }

    // ── Sửa lớp ──────────────────────────────────────────────────

    public function edit(string $id): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $class = $this->findOr404((int) $id);

        $this->view('admin/classes/edit', [
            'title'       => 'Sửa lớp học',
            'currentUser' => $this->session->currentUser(),
            'class'       => $class,
            'students'    => $this->classModel->getStudents((int) $id),
            'materials'   => $this->classModel->getMaterials((int) $id),
            'courses'     => $this->courseModel->getActive(),
            'teachers'    => $this->userModel->getTeachers(),
            'old'         => $_SESSION['_old_input'] ?? $class,
            'errors'      => $_SESSION['_errors']    ?? [],
        ], 'admin');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function update(string $id): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/classes/edit/' . $id);
            return;
        }
        $class  = $this->findOr404((int) $id);
        $data   = $this->collectFormData();
        $errors = $this->validateClass($data);

        if (!empty($errors)) {
            $this->flashErrors($errors);
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('admin/classes/edit/' . $id);
            return;
        }

        // Xử lý ảnh lớp học (upload từ file hoặc chọn từ thư viện)
        $classImage = $class['image'] ?? null;
        if (!empty($data['image'])) {
            $cleanPreset = ltrim($data['image'], '/');
            if (str_starts_with($cleanPreset, 'library_images/class/') && file_exists(BASE_PATH . '/public/' . $cleanPreset)) {
                $classImage = $cleanPreset;
            }
        }
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploaded = $this->handleClassImageUpload($_FILES['image_file']);
            if ($uploaded) {
                $classImage = $uploaded;
            }
        }

        $updateData = [
            'name'         => $data['name'],
            'course_id'    => $data['course_id'],
            'teacher_id'   => $data['teacher_id'] ?: null,
            'room'         => $data['room'] ?: null,
            'image'        => $classImage,
            'schedule'     => $data['schedule'] ?: null,
            'max_students' => $data['max_students'],
            'status'       => $data['status'],
        ];


        // Xử lý upload tài liệu mới và danh sách tài liệu chọn xóa
        $uploadedMaterials = $this->uploadMaterialFiles((string)$id);
        $deleteIds = array_map('intval', $_POST['delete_material'] ?? []);

        $currentUser = $this->session->currentUser();
        if (($currentUser['role'] ?? '') === ROLE_ADMIN) {
            $course = $this->courseModel->find($updateData['course_id']);
            $teacher = $updateData['teacher_id'] ? $this->userModel->find($updateData['teacher_id']) : null;
            
            // Lấy thông tin các tài liệu chọn xóa để hiển thị trực quan khi Manager duyệt
            $deletedMaterialsInfo = [];
            if (!empty($deleteIds)) {
                $existingMaterials = $this->classModel->getMaterials((int)$id);
                foreach ($existingMaterials as $em) {
                    if (in_array((int)$em['id'], $deleteIds)) {
                        $deletedMaterialsInfo[] = [
                            'id'        => (int)$em['id'],
                            'title'     => $em['title'],
                            'file_path' => $em['file_path'],
                        ];
                    }
                }
            }

            $extra = [
                'course_name'         => $course['name'] ?? null,
                'teacher_name'        => $teacher['full_name'] ?? null,
                'new_materials'       => $uploadedMaterials,
                'delete_material_ids' => $deleteIds,
                'deleted_materials'   => $deletedMaterialsInfo,
            ];

            $changeModel = new ChangeRequestModel();
            $title = "Cập nhật lớp học #" . $id . ": " . $data['name'];
            $changeModel->createRequest(
                ChangeRequestModel::ENTITY_CLASS,
                ChangeRequestModel::ACTION_UPDATE,
                (int)$id,
                $title,
                $class,
                $updateData,
                $extra,
                (int)$currentUser['id'],
                $currentUser['full_name'] ?? 'Admin'
            );
            $this->session->flash('success', 'Yêu cầu cập nhật lớp học đã được gửi và đang chờ Manager phê duyệt.');
            $this->redirect('admin/classes');
            return;
        }

        $diff = AuditLogger::diff($class, $updateData);

        $this->classModel->update((int) $id, $updateData);

        // Lưu tài liệu mới vào database (cho trường hợp Manager sửa trực tiếp)
        foreach ($uploadedMaterials as $mat) {
            $this->classModel->addMaterial(
                (int)$id,
                $mat['title'],
                $mat['file_path'],
                $mat['file_type'],
                $mat['file_size']
            );
        }
        $this->classModel->generateSessions((int) $id);

        foreach ($deleteIds as $mid) {
            $filePath = $this->classModel->deleteMaterial((int) $mid);
            if ($filePath) {
                $fullPath = BASE_PATH . '/public/' . $filePath;
                if (file_exists($fullPath)) @unlink($fullPath);
            }
        }

        audit_log(
            'CLASS_UPDATE',
            'Class',
            "Cập nhật thông tin lớp học: {$data['name']} (ID: {$id})",
            'Class',
            (string)$id,
            $diff['old'],
            $diff['new']
        );

        $this->session->flash('success', 'Đã cập nhật lớp "' . e($data['name']) . '".');
        $this->redirect('admin/classes');
    }

    // ── Xóa lớp ──────────────────────────────────────────────────

    public function destroy(string $id): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/classes');
            return;
        }
        $class        = $this->findOr404((int) $id);
        $studentCount = $this->classModel->countStudents((int) $id);

        if ($studentCount > 0) {
            $this->session->flash('error',
                'Không thể xóa lớp "' . e($class['name']) . '" vì đang có ' . $studentCount . ' học viên.'
            );
            $this->redirect('admin/classes');
            return;
        }

        $currentUser = $this->session->currentUser();
        if (($currentUser['role'] ?? '') === ROLE_ADMIN) {
            $changeModel = new ChangeRequestModel();
            $title = "Xóa lớp học #" . $id . ": " . $class['name'];
            $changeModel->createRequest(
                ChangeRequestModel::ENTITY_CLASS,
                ChangeRequestModel::ACTION_DELETE,
                (int)$id,
                $title,
                $class,
                null,
                null,
                (int)$currentUser['id'],
                $currentUser['full_name'] ?? 'Admin'
            );
            $this->session->flash('success', 'Yêu cầu xóa lớp học đã được gửi và đang chờ Manager phê duyệt.');
            $this->redirect('admin/classes');
            return;
        }

        $materials = $this->classModel->getMaterials((int) $id);
        foreach ($materials as $mat) {
            $fullPath = BASE_PATH . '/public/' . $mat['file_path'];
            if (file_exists($fullPath)) @unlink($fullPath);
        }

        audit_log(
            'CLASS_DELETE',
            'Class',
            "Xóa lớp học: {$class['name']} (ID: {$id})",
            'Class',
            (string)$id,
            ['name' => $class['name'], 'status' => $class['status']],
            null
        );

        $this->classModel->delete((int) $id);
        $this->session->flash('success', 'Đã xóa lớp "' . e($class['name']) . '".');
        $this->redirect('admin/classes');
    }

    // ── Helpers ──────────────────────────────────────────────────

    private function collectFormData(): array
    {
        return [
            'name'         => trim($this->input('name', '')),
            'course_id'    => (int) $this->input('course_id', '0'),
            'teacher_id'   => (int) $this->input('teacher_id', '0'),
            'room'         => trim($this->input('room', '')),
            'image'        => trim($this->input('image_preset', '')), // đường dẫn preset từ thư viện
            'schedule'     => trim($this->input('schedule', '')),
            'max_students' => max(1, (int) $this->input('max_students', '30')),
            'status'       => $this->input('status', 'active'),
        ];
    }

    private function handleClassImageUpload(array $file): string|false
    {
        return UploadHelper::uploadImage($file, 'uploads/classes/covers', 10 * 1024 * 1024, 'class_');
    }

    private function validateClass(array $data): array
    {
        $errors = [];

        if (mb_strlen($data['name']) < 2) {
            $errors['name'] = 'Tên lớp phải có ít nhất 2 ký tự.';
        }

        if (!$data['course_id']) {
            $errors['course_id'] = 'Vui lòng chọn chương trình khóa học.';
        }

        if ($data['max_students'] < 1 || $data['max_students'] > 100) {
            $errors['max_students'] = 'Sĩ số tối đa từ 1 đến 100.';
        }

        if (!in_array($data['status'], ['active', 'inactive', 'completed'], true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }

        return $errors;
    }

    private function findOr404(int $id): array
    {
        $class = $this->classModel->find($id);
        if (!$class) {
            $this->session->flash('error', 'Lớp học không tồn tại.');
            $this->redirect('admin/classes');
            exit;
        }
        return $class;
    }

    private function uploadMaterialFiles(string $subDir): array
    {
        if (empty($_FILES['materials']['name'][0])) return [];

        $allowedTypes = [
            'application/pdf', 'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'audio/mpeg', 'audio/mp3', 'audio/wav',
            'video/mp4', 'image/jpeg', 'image/png'
        ];

        $cleanSubDir = trim(str_replace(['\\', '..'], '/', $subDir), '/');
        $uploadDir   = BASE_PATH . '/public/uploads/classes/' . $cleanSubDir . '/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $files    = $_FILES['materials'];
        $titles   = $_POST['material_titles'] ?? [];
        $count    = count($files['name']);
        $uploaded = [];

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
            if ($files['size'][$i] > 20 * 1024 * 1024) continue; // max 20MB

            $mime = mime_content_type($files['tmp_name'][$i]);
            if (!in_array($mime, $allowedTypes)) {
                $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
                if (!in_array($ext, ['pdf', 'doc', 'docx', 'mp3', 'mp4', 'jpg', 'png'])) {
                    continue;
                }
            }

            $fileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9.\-_]/', '', $files['name'][$i]);
            $dest     = $uploadDir . $fileName;
            
            $title = !empty($titles[$i]) ? trim($titles[$i]) : $files['name'][$i];

            if (move_uploaded_file($files['tmp_name'][$i], $dest)) {
                $uploaded[] = [
                    'title'     => $title,
                    'file_path' => 'uploads/classes/' . $cleanSubDir . '/' . $fileName,
                    'file_type' => $files['type'][$i] ?: $mime,
                    'file_size' => (int)$files['size'][$i]
                ];
            }
        }

        return $uploaded;
    }

    private function handleFileUploads(int $classId): void
    {
        $uploaded = $this->uploadMaterialFiles((string)$classId);
        foreach ($uploaded as $mat) {
            $this->classModel->addMaterial(
                $classId,
                $mat['title'],
                $mat['file_path'],
                $mat['file_type'],
                $mat['file_size']
            );
        }
    }
}