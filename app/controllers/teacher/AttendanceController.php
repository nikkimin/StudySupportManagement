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
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN, ROLE_MANAGER);
        $this->attendanceModel = new AttendanceModel();
        $this->classModel      = new ClassModel();
        $this->lessonModel     = new LessonModel();
    }

    // ── GET teacher/attendance — Chọn lớp ────────────────────────

    public function selectClass(): void //hiển thị danh sách lớp để giáo viên chọn lớp cần điểm danh
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $classes   = $this->isAdmin()
            ? $this->classModel->getAllWithCourse()
            : $this->classModel->getByTeacher($teacherId);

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
            'rolePrefix'  => $this->getRolePrefix(),
        ], $this->getLayout());
    }

    // ── GET teacher/attendance/{classId} ──────────────────────────
    // Hiển thị danh sách buổi học + form điểm danh

    public function index(string $classId): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $class     = $this->findClassOr404((int) $classId, $teacherId);

        $lessonId  = (int) ($_GET['lesson_id'] ?? 0);
        $role      = $this->session->get('user_role');

        if ($role === ROLE_MANAGER) {
            $target = 'manager/classes/' . $classId;
            if ($lessonId > 0) {
                $target .= '?lesson_id=' . $lessonId;
            }
            $this->redirect($target);
            return;
        }

        if ($role === ROLE_ADMIN) {
            $target = 'admin/classes/' . $classId;
            if ($lessonId > 0) {
                $target .= '?tab=sessions&lesson_id=' . $lessonId;
            }
            $this->redirect($target);
            return;
        }

        if ($lessonId > 0) {
            $this->redirect('teacher/classes/' . $classId . '?tab=lessons&lesson_id=' . $lessonId);
        } else {
            $this->redirect('teacher/classes/' . $classId . '?tab=lessons');
        }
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
            'rolePrefix'    => $this->getRolePrefix(),
        ], $this->getLayout());
    }

    // ── GET teacher/attendance/{classId}/export ───────────────────
    // Xuất báo cáo chuyên cần lớp học ra CSV (UTF-8 BOM cho Excel)
    public function export(string $classId): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $class     = $this->findClassOr404((int) $classId, $teacherId);

        $lessons = $this->lessonModel->getByClass((int) $classId);
        $summary = $this->attendanceModel->getSummaryByClass((int) $classId);
        $records = $this->attendanceModel->getByClass((int) $classId);

        $matrix = [];
        foreach ($records as $r) {
            $matrix[(int) $r['student_id']][(int) $r['lesson_id']] = $r['status'];
        }

        $classNameClean = preg_replace('/[^a-zA-Z0-9_-]/', '_', $class['name'] ?? 'lop');
        $filename = 'Chuyen_can_' . $classNameClean . '_' . date('Ymd_His') . '.csv';

        if (!headers_sent()) {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Pragma: no-cache');
            header('Expires: 0');
        }

        $out = fopen('php://output', 'w');
        // Ghi UTF-8 BOM
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

        // Tiêu đề
        fputcsv($out, ['BÁO CÁO CHUYÊN CẦN - ' . ($class['name'] ?? '')]);
        fputcsv($out, ['Thời gian xuất:', date('d/m/Y H:i:s')]);
        fputcsv($out, ['Tổng số buổi học:', count($lessons)]);
        fputcsv($out, ['Tổng số học viên:', count($summary)]);
        fputcsv($out, []); // Dòng trống

        // Headers cơ bản + từng buổi học
        $headerRow = [
            'STT',
            'Mã học viên',
            'Họ và tên',
            'Tổng buổi học',
            'Có mặt (P)',
            'Đi muộn (M)',
            'Vắng mặt (V)',
            'Tỷ lệ chuyên cần (%)',
            'Đánh giá'
        ];
        foreach ($lessons as $li => $l) {
            $orderNum = $l['order_num'] ?? ($li + 1);
            $dateText = !empty($l['lesson_date']) ? ' (' . date('d/m', strtotime($l['lesson_date'])) . ')' : '';
            $headerRow[] = 'B' . $orderNum . $dateText;
        }
        fputcsv($out, $headerRow);

        $stt = 1;
        foreach ($summary as $s) {
            $sid = (int) $s['student_id'];
            $pct = (int) ($s['attendance_pct'] ?? 0);
            $eval = $pct >= 80 ? 'Đạt chuẩn (>=80%)' : 'Nguy cơ (<80%)';

            $row = [
                $stt++,
                'HV' . str_pad((string)$sid, 4, '0', STR_PAD_LEFT),
                $s['full_name'] ?? '',
                count($lessons),
                $s['present_count'] ?? 0,
                $s['late_count'] ?? 0,
                $s['absent_count'] ?? 0,
                $pct . '%',
                $eval
            ];

            // Từng buổi học
            foreach ($lessons as $l) {
                $lid = (int) $l['id'];
                $status = $matrix[$sid][$lid] ?? null;
                $row[] = match($status) {
                    'present' => 'Có mặt (P)',
                    'late'    => 'Đi muộn (M)',
                    'absent'  => 'Vắng (V)',
                    default   => '—',
                };
            }

            fputcsv($out, $row);
        }

        fclose($out);
        if (php_sapi_name() !== 'cli') {
            exit;
        }
    }

    // ── POST teacher/attendance/save ─────────────────────────────
    // Xử lý lưu điểm danh từ form, có thể là điểm danh mới hoặc cập nhật lại điểm danh cũ
    public function save(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        $classId   = (int) ($_POST['class_id']  ?? 0);
        $lessonId  = (int) ($_POST['lesson_id'] ?? 0);
        $classSessionId = (int) ($_POST['class_session_id'] ?? 0);

        $class  = $this->findClassOr404($classId, $teacherId);
        $db = \Database::getInstance();

        // Tìm thông tin ngày và giờ ca học để kiểm tra điều kiện điểm danh
        $sessionDate = null;
        $startTime   = null;
        if ($classSessionId > 0) {
            $sessRow = $db->queryOne("SELECT session_date, start_time FROM class_sessions WHERE id = ? AND class_id = ?", [$classSessionId, $classId]);
            if ($sessRow) {
                $sessionDate = $sessRow['session_date'];
                $startTime   = $sessRow['start_time'];
            }
        }

        $attCheck = ClassSessionModel::canTakeAttendance($sessionDate, $startTime);

        // Tự động tạo bài học (lazy-create) nếu chưa tồn tại
        if ($lessonId === 0 && $classSessionId > 0) {
            $existing = $db->queryOne(
                "SELECT id FROM lessons WHERE class_session_id = ? LIMIT 1",
                [$classSessionId]
            );
            if ($existing) {
                $lessonId = (int)$existing['id'];
            } else {
                $session = $db->queryOne("SELECT * FROM class_sessions WHERE id = ?", [$classSessionId]);
                if ($session && (int)$session['class_id'] === $classId) {
                    $orderNum = (int)$db->queryOne(
                        "SELECT COUNT(*) as cnt FROM class_sessions WHERE class_id = ? AND (session_date < ? OR (session_date = ? AND id <= ?))",
                        [$classId, $session['session_date'], $session['session_date'], $classSessionId]
                    )['cnt'];
                    
                    $lessonTitle = trim($_POST['lesson_title'] ?? '');
                    $initialStatus = $attCheck['allowed'] ? 'taught' : 'upcoming';
                    
                    $db->execute(
                        "INSERT INTO lessons (course_id, class_id, title, order_num, lesson_date, class_session_id, status, is_public, created_at)
                         VALUES (?, ?, ?, ?, ?, ?, ?, 1, NOW())",
                        [
                            (int)$class['course_id'],
                            $classId,
                            $lessonTitle ?: ("Lesson " . $orderNum),
                            $orderNum,
                            $session['session_date'],
                            $classSessionId,
                            $initialStatus
                        ]
                    );
                    $lessonId = (int)$db->lastInsertId();
                }
            }
        }

        $lesson = $this->lessonModel->find($lessonId);

        if (!$lesson || (int) $lesson['class_id'] !== $classId) {
            $this->session->flash('error', 'Buổi học không hợp lệ.');
            $this->redirect('teacher/classes/' . $classId);
            return;
        }

        // Bổ sung lấy ngày học từ lesson nếu session chưa có
        if (!$sessionDate) {
            $sessionDate = !empty($lesson['lesson_date']) ? $lesson['lesson_date'] : null;
            $attCheck = ClassSessionModel::canTakeAttendance($sessionDate, $startTime);
        }

        $redirectTo = $_POST['redirect_to'] ?? '';
        $redirectUrl = $redirectTo ?: ('teacher/classes/' . $classId . '?tab=lessons&lesson_id=' . ($classSessionId ?: $lessonId));

        // Nhận và kiểm tra hợp lệ thông tin bài học từ form
        $lessonTitle   = trim($_POST['lesson_title'] ?? '');
        $lessonContent = trim($_POST['lesson_content'] ?? '');
        $lessonVideoUrl= trim($_POST['lesson_video_url'] ?? '');

        if (empty($lessonTitle)) {
            $this->session->flash('error', 'Tiêu đề bài học không được để trống.');
            $this->redirect($redirectUrl);
            return;
        }

        $statuses = $_POST['status']   ?? [];
        $notes    = $_POST['note']     ?? [];
        $completedInputs = $_POST['is_completed'] ?? [];

        $actionType = $_POST['action_type'] ?? 'attendance';

        if ($actionType === 'lesson') {
            $currentStatus = trim($_POST['session_status'] ?? 'upcoming');
            
            $this->lessonModel->update($lessonId, [
                'title'     => $lessonTitle,
                'content'   => $lessonContent ?: null,
                'video_url' => $lessonVideoUrl ?: null,
                'status'    => $currentStatus
            ]);
            
            $this->session->flash('success', 'Đã lưu nội dung bài học.');
            $this->redirect($redirectUrl);
            return;
        }

        // RÀNG BUỘC THỜI GIAN: Chưa tới ngày học hoặc chưa tới giờ dạy thì chưa cho phép điểm danh
        if (!$attCheck['allowed']) {
            if (!empty($statuses)) {
                // Giáo viên cố gắng gửi kết quả điểm danh cho buổi học chưa tới giờ
                $this->session->flash('error', $attCheck['message']);
                $this->redirect($redirectUrl);
                return;
            }

            // Nếu không gửi điểm danh mà chỉ lưu nội dung bài học trước: Cho phép lưu với trạng thái upcoming
            $this->lessonModel->update($lessonId, [
                'title'     => $lessonTitle,
                'content'   => $lessonContent ?: null,
                'video_url' => $lessonVideoUrl ?: null,
                'status'    => 'upcoming'
            ]);

            $targetSessionId = !empty($lesson['class_session_id']) ? (int)$lesson['class_session_id'] : $classSessionId;
            if ($targetSessionId > 0) {
                $db->execute("UPDATE class_sessions SET status = 'upcoming' WHERE id = ? AND status != 'cancelled'", [$targetSessionId]);
            }

            $this->session->flash('info', "Đã lưu nội dung bài học. Lưu ý: " . $attCheck['message']);
            $this->redirect($redirectUrl);
            return;
        }

        $currentUserRole = $this->session->currentUser()['role'] ?? ROLE_TEACHER;
        if (ClassSessionModel::isAttendanceLocked($sessionDate, $currentUserRole)) {
            $this->session->flash('error', 'Buổi học này đã diễn ra quá 7 ngày và đã bị khóa điểm danh theo quy định. Giáo viên không thể chỉnh sửa. Vui lòng liên hệ Admin/Manager nếu cần điều chỉnh.');
            $this->redirect($redirectUrl);
            return;
        }

        if (in_array($currentUserRole, [ROLE_ADMIN, ROLE_MANAGER], true) && ClassSessionModel::isAttendanceLocked($sessionDate, ROLE_TEACHER)) {
            audit_log(
                'ATTENDANCE_OVERRIDE_LOCKED',
                'Attendance',
                "Quản lý/Admin ({$currentUserRole}) mở khóa điều chỉnh điểm danh buổi học ngày {$sessionDate} (Lớp #{$classId})",
                'ClassSession',
                (string)$classSessionId
            );
        }

        $records = [];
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
            $this->redirect($redirectUrl);
            return;
        }

        // Lấy dữ liệu điểm danh cũ để so sánh diff
        $oldRecords = $this->attendanceModel->getByLesson($lessonId);
        $isUpdate   = !empty($oldRecords);

        $this->attendanceModel->saveAll($classId, $lessonId, $records);

        // Xác định trạng thái buổi học (đã có điểm danh => xác nhận là 'taught')
        $requestedStatus = trim($_POST['session_status'] ?? 'taught');
        if ($requestedStatus === 'taught' || $requestedStatus === 'completed') {
            $finalStatus = 'taught';
        } elseif ($requestedStatus === 'cancelled') {
            $finalStatus = 'cancelled';
        } else {
            $finalStatus = 'taught';
        }

        // Cập nhật thông tin bài học và trạng thái buổi học
        $this->lessonModel->update($lessonId, [
            'title'     => $lessonTitle,
            'content'   => $lessonContent ?: null,
            'video_url' => $lessonVideoUrl ?: null,
            'status'    => $finalStatus
        ]);

        // Đồng bộ trạng thái ca học (class_session)
        $targetSessionId = !empty($lesson['class_session_id']) ? (int)$lesson['class_session_id'] : $classSessionId;
        if ($targetSessionId > 0) {
            $db->execute(
                "UPDATE class_sessions SET status = ? WHERE id = ?",
                [$finalStatus, $targetSessionId]
            );
        }

        $present = count(array_filter($records, fn($r) => $r['status'] === 'present'));
        $absent  = count(array_filter($records, fn($r) => $r['status'] === 'absent'));
        $late    = count(array_filter($records, fn($r) => $r['status'] === 'late'));
        $total   = count($records);

        if ($isUpdate) {
            $oldMap = [];
            foreach ($oldRecords as $or) {
                $oldMap[$or['student_id']] = $or['status'];
            }
            $changes = [];
            foreach ($records as $nr) {
                $sid = $nr['student_id'];
                $oldSt = $oldMap[$sid] ?? 'chưa có';
                if ($oldSt !== $nr['status']) {
                    $changes[] = "Học viên #{$sid}: {$oldSt} → {$nr['status']}";
                }
            }
            $changeDesc = !empty($changes) ? ' (Thay đổi: ' . implode(', ', array_slice($changes, 0, 5)) . ')' : '';

            audit_log(
                'ATTENDANCE_UPDATE',
                'Attendance',
                "Sửa kết quả điểm danh lớp {$class['name']}, buổi \"{$lessonTitle}\": Có mặt {$present}, Vắng {$absent}, Trễ {$late}{$changeDesc}",
                'Class',
                (string)$classId,
                $oldMap,
                array_column($records, 'status', 'student_id')
            );
        } else {
            audit_log(
                'ATTENDANCE_RECORD',
                'Attendance',
                "Thực hiện điểm danh lớp {$class['name']}, buổi \"{$lessonTitle}\": {$present}/{$total} có mặt, {$absent} vắng, {$late} trễ",
                'Class',
                (string)$classId,
                null,
                ['present' => $present, 'absent' => $absent, 'late' => $late, 'total' => $total]
            );
        }

        $this->session->flash('success',
            "Đã lưu điểm danh buổi \"" . e($lessonTitle) . "\": {$present}/{$total} học viên có mặt."
        );

        $redirectTo = $_POST['redirect_to'] ?? '';
        if ($redirectTo) {
            $this->redirect($redirectTo);
        } else {
            $this->redirect('teacher/attendance/' . $classId . '?lesson_id=' . $lessonId);
        }
    }

    // ── Helpers ───────────────────────────────────────────────────

    private function findClassOr404(int $classId, int $teacherId): array
    {
        $class = $this->classModel->find($classId);
        $role = $this->session->get('user_role');
        $isAdminOrManager = in_array($role, [ROLE_ADMIN, ROLE_MANAGER], true);
        if (!$class || (!$isAdminOrManager && (int) $class['teacher_id'] !== $teacherId)) {
            $this->session->flash('error', 'Lớp học không tồn tại hoặc bạn không có quyền truy cập.');
            $redirectPath = $isAdminOrManager
                ? ($role === ROLE_MANAGER ? 'manager/attendance' : 'admin/classes')
                : 'teacher/dashboard';
            $this->redirect($redirectPath);
            exit;
        }
        return $class;
    }

    private function isAdmin(): bool
    {
        $role = $this->session->currentUser()['role'] ?? '';
        return $role === ROLE_ADMIN || $role === ROLE_MANAGER;
    }

    private function getLayout(): string
    {
        return $this->isAdmin() ? 'admin' : 'teacher';
    }

    private function getRolePrefix(): string
    {
        $role = $this->session->currentUser()['role'] ?? '';
        if ($role === ROLE_ADMIN) return 'admin';
        if ($role === ROLE_MANAGER) return 'manager';
        return 'teacher';
    }
}