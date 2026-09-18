<?php
class AssessmentController extends Controller
{
    private AssessmentReportModel $assessmentModel;
    private ClassModel $classModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->assessmentModel = new AssessmentReportModel();
        $this->classModel = new ClassModel();
    }

    private function getRoleLayout(): string
    {
        $role = $this->session->get('user_role');
        if ($role === ROLE_TEACHER) return 'teacher';
        if ($role === ROLE_STUDENT) return 'student';
        return 'admin'; // For Admin & Manager
    }

    public function index(): void
    {
        $role       = $this->session->get('user_role');
        $userId     = (int)$this->session->get('user_id');
        $keyword    = trim($_GET['keyword'] ?? '');
        $classId    = (int)($_GET['class_id'] ?? 0);
        $result     = trim($_GET['result'] ?? 'all');
        $bandRange  = trim($_GET['band_range'] ?? '');
        $fromDate   = trim($_GET['from_date'] ?? '');
        $toDate     = trim($_GET['to_date'] ?? '');
        $page       = max(1, (int)($_GET['page'] ?? 1));
        $perPage    = 20;

        $studentFilterId = ($role === ROLE_STUDENT) ? $userId : 0;
        $allReports = $this->assessmentModel->getFiltered($keyword, $studentFilterId, $classId);

        // Filter by result (Pass/Fail)
        if ($result !== 'all' && $result !== '') {
            $allReports = array_values(array_filter($allReports, function($r) use ($result) {
                $isPass = ($r['rating_result'] ?? 'Pass') === 'Pass';
                return $result === 'pass' ? $isPass : !$isPass;
            }));
        }

        // Filter by band range
        if ($bandRange !== '') {
            $allReports = array_values(array_filter($allReports, function($r) use ($bandRange) {
                $band = (float)($r['overall_band'] ?? 0);
                if ($bandRange === 'under_5') return $band > 0 && $band < 5.0;
                if ($bandRange === '5_65') return $band >= 5.0 && $band <= 6.5;
                if ($bandRange === '7_plus') return $band >= 7.0;
                return true;
            }));
        }

        // Filter by date range
        if ($fromDate !== '' || $toDate !== '') {
            $allReports = array_values(array_filter($allReports, function($r) use ($fromDate, $toDate) {
                $repDate = !empty($r['report_date']) ? date('Y-m-d', strtotime($r['report_date'])) : date('Y-m-d', strtotime($r['created_at']));
                if ($fromDate !== '' && $repDate < $fromDate) return false;
                if ($toDate !== '' && $repDate > $toDate) return false;
                return true;
            }));
        }

        $total = count($allReports);
        $totalPages = (int)ceil($total / $perPage);
        $reports = array_slice($allReports, ($page - 1) * $perPage, $perPage);

        $changeModel = new ChangeRequestModel();
        $pendingMap = $changeModel->getPendingMap(ChangeRequestModel::ENTITY_ASSESSMENT);

        // Fetch classes for filter dropdown
        $classes = $this->classModel->all('name', 'ASC');

        $this->view('assessments/index', [
            'title'       => 'Phiếu đánh giá kết quả',
            'reports'     => $reports,
            'role'        => $role,
            'currentUser' => $this->session->currentUser(),
            'keyword'     => $keyword,
            'classId'     => $classId,
            'result'      => $result,
            'bandRange'   => $bandRange,
            'fromDate'    => $fromDate,
            'toDate'      => $toDate,
            'classes'     => $classes,
            'page'        => $page,
            'perPage'     => $perPage,
            'total'       => $total,
            'totalPages'  => $totalPages,
            'pendingMap'  => $pendingMap
        ], $this->getRoleLayout());
    }

    public function show(string $id): void
    {
        $report = $this->assessmentModel->getDetail((int)$id);
        if (!$report) {
            $this->session->flash('error', 'Không tìm thấy phiếu đánh giá.');
            $this->redirect('assessments');
            return;
        }

        $role = $this->session->get('user_role');
        if ($role === ROLE_STUDENT && (int)$report['student_id'] !== (int)$this->session->get('user_id')) {
            $this->session->flash('error', 'Bạn không có quyền xem phiếu đánh giá này.');
            $this->redirect('assessments');
            return;
        }

        $changeModel = new ChangeRequestModel();
        $pendingRequest = $changeModel->getPendingForTarget(ChangeRequestModel::ENTITY_ASSESSMENT, (int)$id);

        $this->view('assessments/show', [
            'title' => 'Phiếu đánh giá học tập',
            'report' => $report,
            'role' => $role,
            'currentUser' => $this->session->currentUser(),
            'pendingRequest' => $pendingRequest ?: null,
        ], $this->getRoleLayout());
    }

    public function create(): void
    {
        $role = $this->session->get('user_role');
        if ($role !== ROLE_ADMIN && $role !== ROLE_TEACHER) {
            $this->session->flash('error', 'Bạn không có quyền thực hiện chức năng này.');
            $this->redirect('assessments');
            return;
        }

        $userId = (int)$this->session->get('user_id');
        $students = ($role === ROLE_TEACHER) 
            ? $this->getAvailableStudentsForTeacher($userId) 
            : $this->getAllActiveStudents();

        $this->view('assessments/create', [
            'title' => 'Tạo phiếu đánh giá mới',
            'students' => $students,
            'role' => $role,
            'currentUser' => $this->session->currentUser(),
        ], $this->getRoleLayout());
    }

    public function store(): void
    {
        $role = $this->session->get('user_role');
        if ($role !== ROLE_ADMIN && $role !== ROLE_TEACHER) {
            $this->json(['success' => false, 'message' => 'Bạn không có quyền thực hiện.'], 403);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Phương thức không hợp lệ.'], 405);
            return;
        }

        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ (CSRF).'], 403);
            return;
        }

        $studentId = (int)($_POST['student_id'] ?? 0);
        $classId = (int)($_POST['class_id'] ?? 0);

        if (!$studentId || !$classId) {
            $this->json(['success' => false, 'message' => 'Vui lòng chọn học viên và lớp học.'], 422);
            return;
        }

        $data = $this->extractFormData();
        $data['student_id'] = $studentId;
        $data['class_id'] = $classId;
        $data['created_by'] = (int)$this->session->get('user_id');

        $insertedId = $this->assessmentModel->create($data);
        if ($insertedId) {
            audit_log(
                'ASSESSMENT_CREATE',
                'Assessment',
                "Tạo mới phiếu đánh giá học viên ID #{$studentId} (Lớp ID: {$classId})",
                'AssessmentReport',
                (string)$insertedId,
                null,
                $data
            );
            $this->json(['success' => true, 'message' => 'Tạo phiếu đánh giá thành công!', 'id' => $insertedId]);
        } else {
            $this->json(['success' => false, 'message' => 'Không thể tạo phiếu đánh giá.'], 500);
        }
    }

    public function edit(string $id): void
    {
        $role = $this->session->get('user_role');
        if ($role !== ROLE_ADMIN && $role !== ROLE_TEACHER && $role !== ROLE_MANAGER) {
            $this->session->flash('error', 'Bạn không có quyền thực hiện chức năng này.');
            $this->redirect('assessments');
            return;
        }

        $report = $this->assessmentModel->getDetail((int)$id);
        if (!$report) {
            $this->session->flash('error', 'Không tìm thấy phiếu đánh giá.');
            $this->redirect('assessments');
            return;
        }

        $userId = (int)$this->session->get('user_id');
        $students = ($role === ROLE_TEACHER) 
            ? $this->getAvailableStudentsForTeacher($userId) 
            : $this->getAllActiveStudents();

        $changeModel = new ChangeRequestModel();
        $pendingRequest = $changeModel->getPendingForTarget(ChangeRequestModel::ENTITY_ASSESSMENT, (int)$id);

        $this->view('assessments/edit', [
            'title' => 'Chỉnh sửa phiếu đánh giá',
            'report' => $report,
            'students' => $students,
            'role' => $role,
            'currentUser' => $this->session->currentUser(),
            'pendingRequest' => $pendingRequest ?: null,
        ], $this->getRoleLayout());
    }

    public function update(string $id): void
    {
        $role = $this->session->get('user_role');
        if ($role !== ROLE_ADMIN && $role !== ROLE_TEACHER && $role !== ROLE_MANAGER) {
            $this->json(['success' => false, 'message' => 'Bạn không có quyền thực hiện.'], 403);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Phương thức không hợp lệ.'], 405);
            return;
        }

        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ (CSRF).'], 403);
            return;
        }

        $report = $this->assessmentModel->getDetail((int)$id);
        if (!$report) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy phiếu đánh giá.'], 404);
            return;
        }

        $changeModel = new ChangeRequestModel();
        if ($changeModel->hasPendingForTarget(ChangeRequestModel::ENTITY_ASSESSMENT, (int)$id)) {
            $this->json([
                'success' => false, 
                'message' => 'Phiếu đánh giá này hiện đang có một yêu cầu thay đổi chờ Manager phê duyệt. Vui lòng đợi quản lý xử lý trước khi gửi yêu cầu mới.'
            ], 400);
            return;
        }

        $data = $this->extractFormData();
        $currentUser = $this->session->currentUser();

        // Nếu người thực hiện là Admin hoặc Teacher -> tạo Change Request gửi Manager duyệt
        if ($role === ROLE_ADMIN || $role === ROLE_TEACHER) {
            $roleName = ($role === ROLE_TEACHER) ? 'Giáo viên' : 'Admin';
            $studentName = $report['student_name'] ?? ('Học viên #' . $report['student_id']);
            $className = $report['class_name'] ?? ('Lớp #' . $report['class_id']);
            $title = "Cập nhật phiếu đánh giá #{$id}: {$studentName} ({$className})";

            $reqId = $changeModel->createRequest(
                ChangeRequestModel::ENTITY_ASSESSMENT,
                ChangeRequestModel::ACTION_UPDATE,
                (int)$id,
                $title,
                $report,
                $data,
                [
                    'student_name' => $studentName,
                    'class_name'   => $className,
                    'role'         => $role,
                    'sender_title' => $roleName,
                ],
                (int)$currentUser['id'],
                $currentUser['full_name'] . " ({$roleName})",
                "Đề xuất chỉnh sửa phiếu đánh giá học viên {$studentName} từ {$roleName} {$currentUser['full_name']}"
            );

            if ($reqId) {
                $this->json([
                    'success' => true, 
                    'message' => 'Yêu cầu cập nhật phiếu đánh giá đã được gửi và đang chờ Manager phê duyệt.',
                    'pending' => true,
                    'request_id' => $reqId
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'Không thể gửi yêu cầu thay đổi.'], 500);
            }
            return;
        }

        // Nếu là Manager -> Áp dụng cập nhật trực tiếp
        $diff = AuditLogger::diff($report, $data);
        $ok = $this->assessmentModel->update((int)$id, $data);

        if ($ok >= 0) {
            audit_log(
                'ASSESSMENT_UPDATE',
                'Assessment',
                "Manager cập nhật trực tiếp phiếu đánh giá #{$id} (Học viên ID: {$report['student_id']})",
                'AssessmentReport',
                (string)$id,
                $diff['old'],
                $diff['new']
            );
            $this->json(['success' => true, 'message' => 'Cập nhật phiếu đánh giá thành công!']);
        } else {
            $this->json(['success' => false, 'message' => 'Không thể cập nhật phiếu đánh giá.'], 500);
        }
    }

    public function destroy(string $id): void
    {
        $role = $this->session->get('user_role');
        if ($role !== ROLE_ADMIN && $role !== ROLE_MANAGER) {
            $this->json(['success' => false, 'message' => 'Chỉ Quản trị viên (Admin) hoặc Quản lý (Manager) mới có quyền yêu cầu xóa phiếu đánh giá.'], 403);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Phương thức không hợp lệ.'], 405);
            return;
        }

        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ (CSRF).'], 403);
            return;
        }

        $report = $this->assessmentModel->getDetail((int)$id);
        if (!$report) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy phiếu đánh giá.'], 404);
            return;
        }

        $changeModel = new ChangeRequestModel();
        if ($changeModel->hasPendingForTarget(ChangeRequestModel::ENTITY_ASSESSMENT, (int)$id)) {
            $this->json([
                'success' => false, 
                'message' => 'Phiếu đánh giá này đang có một yêu cầu thay đổi chờ Manager phê duyệt.'
            ], 400);
            return;
        }

        $currentUser = $this->session->currentUser();

        // Nếu là Admin -> Tạo Change Request xóa gửi Manager duyệt
        if ($role === ROLE_ADMIN) {
            $studentName = $report['student_name'] ?? ('Học viên #' . $report['student_id']);
            $className = $report['class_name'] ?? ('Lớp #' . $report['class_id']);
            $title = "Xóa phiếu đánh giá #{$id}: {$studentName} ({$className})";

            $reqId = $changeModel->createRequest(
                ChangeRequestModel::ENTITY_ASSESSMENT,
                ChangeRequestModel::ACTION_DELETE,
                (int)$id,
                $title,
                $report,
                null,
                [
                    'student_name' => $studentName,
                    'class_name'   => $className,
                    'role'         => $role,
                    'sender_title' => 'Admin',
                ],
                (int)$currentUser['id'],
                $currentUser['full_name'] . " (Admin)",
                "Đề xuất xóa phiếu đánh giá học viên {$studentName} ({$className}) từ Admin {$currentUser['full_name']}"
            );

            if ($reqId) {
                $this->json([
                    'success' => true, 
                    'message' => 'Yêu cầu xóa phiếu đánh giá đã được gửi và đang chờ Manager phê duyệt.',
                    'pending' => true,
                    'request_id' => $reqId
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'Không thể gửi yêu cầu xóa.'], 500);
            }
            return;
        }

        // Nếu là Manager -> Xóa trực tiếp
        audit_log(
            'ASSESSMENT_DELETE',
            'Assessment',
            "Manager xóa trực tiếp phiếu đánh giá #{$id} (Học viên ID: {$report['student_id']})",
            'AssessmentReport',
            (string)$id,
            $report,
            null
        );

        $this->assessmentModel->delete((int)$id);
        $this->json(['success' => true, 'message' => 'Đã xóa phiếu đánh giá thành công.']);
    }

    public function getStudentData(): void
    {
        $studentId = (int)($_GET['student_id'] ?? 0);
        $classId = (int)($_GET['class_id'] ?? 0);

        if (!$studentId || !$classId) {
            $this->json(['success' => false, 'message' => 'Thông tin không hợp lệ.'], 400);
            return;
        }

        $db = Database::getInstance();
        $enrollment = $db->queryOne(
            "SELECT e.*, c.name as course_name, c.level, u.full_name as teacher_name
             FROM enrollments e
             JOIN courses c ON e.course_id = c.id
             JOIN classes cl ON e.class_id = cl.id
             LEFT JOIN users u ON cl.teacher_id = u.id
             WHERE e.student_id = ? AND e.class_id = ? AND e.status = 'active'
             LIMIT 1",
            [$studentId, $classId]
        );

        if (!$enrollment) {
            $this->json(['success' => false, 'message' => 'Học viên không có trong lớp học này.'], 404);
            return;
        }

        // Lấy danh sách các bài tập trắc nghiệm học viên đã làm của lớp này
        $quizzes = $db->query(
            "SELECT q.id, q.title, qs.score, qs.submitted_at
             FROM quiz_attempts qs
             JOIN quizzes q ON qs.quiz_id = q.id
             JOIN quiz_classes qc ON qc.quiz_id = q.id
             WHERE qs.student_id = ? AND qc.class_id = ? AND qs.submitted_at IS NOT NULL
             ORDER BY qs.submitted_at DESC",
            [$studentId, $classId]
        );

        // Thống kê chuyên cần
        $attendance = $db->query(
            "SELECT status, COUNT(*) as count 
             FROM attendances 
             WHERE student_id = ? AND class_id = ?
             GROUP BY status",
            [$studentId, $classId]
        );

        // Lịch sử làm bài tập tự luận (Assignment)
        $submissions = $db->query(
            "SELECT a.title, s.score AS grade, s.score, s.feedback, s.submitted_at
             FROM submissions s
             JOIN assignments a ON s.assignment_id = a.id
             WHERE s.student_id = ? AND a.class_id = ?
             ORDER BY s.submitted_at DESC",
            [$studentId, $classId]
        );

        // Điểm số định kỳ
        $grade = $db->queryOne(
            "SELECT midterm_score, final_score, avg_score, grade_letter
             FROM grades 
             WHERE student_id = ? AND class_id = ?
             LIMIT 1",
            [$studentId, $classId]
        );

        $this->json([
            'success' => true,
            'level' => $enrollment['level'],
            'teacher_name' => $enrollment['teacher_name'] ?? 'Chưa phân công',
            'quizzes' => $quizzes,
            'attendance' => $attendance,
            'submissions' => $submissions,
            'grade' => $grade ?: null
        ]);
    }

    

    private function extractFormData(): array
    {
        return [
            'level' => trim($_POST['level'] ?? ''),
            'teacher_name' => trim($_POST['teacher_name'] ?? ''),
            'examiner_name' => trim($_POST['examiner_name'] ?? ''),
            
            'listening_score' => trim($_POST['listening_score'] ?? ''),
            'listening_ielts' => trim($_POST['listening_ielts'] ?? ''),
            'listening_comment' => trim($_POST['listening_comment'] ?? ''),
            
            'reading_score' => trim($_POST['reading_score'] ?? ''),
            'reading_ielts' => trim($_POST['reading_ielts'] ?? ''),
            'reading_comment' => trim($_POST['reading_comment'] ?? ''),
            
            'speaking_score' => trim($_POST['speaking_score'] ?? ''),
            'speaking_ielts' => trim($_POST['speaking_ielts'] ?? ''),
            'speaking_comment' => trim($_POST['speaking_comment'] ?? ''),
            
            'writing_score' => trim($_POST['writing_score'] ?? ''),
            'writing_ielts' => trim($_POST['writing_ielts'] ?? ''),
            'writing_comment' => trim($_POST['writing_comment'] ?? ''),
            
            'listening_link' => trim($_POST['listening_link'] ?? ''),
            'reading_link' => trim($_POST['reading_link'] ?? ''),
            'speaking_link' => trim($_POST['speaking_link'] ?? ''),
            'writing_link' => trim($_POST['writing_link'] ?? ''),
            
            'listening_strength' => trim($_POST['listening_strength'] ?? ''),
            'reading_strength' => trim($_POST['reading_strength'] ?? ''),
            'speaking_strength' => trim($_POST['speaking_strength'] ?? ''),
            'writing_strength' => trim($_POST['writing_strength'] ?? ''),
            
            'listening_weakness' => trim($_POST['listening_weakness'] ?? ''),
            'reading_weakness' => trim($_POST['reading_weakness'] ?? ''),
            'speaking_weakness' => trim($_POST['speaking_weakness'] ?? ''),
            'writing_weakness' => trim($_POST['writing_weakness'] ?? ''),
            
            'listening_improve' => trim($_POST['listening_improve'] ?? ''),
            'reading_improve' => trim($_POST['reading_improve'] ?? ''),
            'speaking_improve' => trim($_POST['speaking_improve'] ?? ''),
            'writing_improve' => trim($_POST['writing_improve'] ?? ''),
            
            'overall_strength' => trim($_POST['overall_strength'] ?? ''),
            'overall_weakness' => trim($_POST['overall_weakness'] ?? ''),
            'overall_improve' => trim($_POST['overall_improve'] ?? ''),
            
            'speaking_details' => isset($_POST['speaking_details']) ? json_encode($_POST['speaking_details'], JSON_UNESCAPED_UNICODE) : null,
            'writing_task1_details' => isset($_POST['writing_task1_details']) ? json_encode($_POST['writing_task1_details'], JSON_UNESCAPED_UNICODE) : null,
            'writing_task2_details' => isset($_POST['writing_task2_details']) ? json_encode($_POST['writing_task2_details'], JSON_UNESCAPED_UNICODE) : null,
            
            'overall_band' => trim($_POST['overall_band'] ?? ''),
            'rating_result' => trim($_POST['rating_result'] ?? 'Pass'),
            'report_date' => trim($_POST['report_date'] ?? date('Y-m-d')),
        ];
    }

    private function getAvailableStudentsForTeacher(int $teacherId): array
    {
        $db = Database::getInstance();
        return $db->query(
            "SELECT DISTINCT u.id, u.full_name, cl.name as class_name, cl.id as class_id
             FROM enrollments e
             JOIN users u ON e.student_id = u.id
             JOIN classes cl ON e.class_id = cl.id
             WHERE cl.teacher_id = ? AND e.status = 'active'
             ORDER BY u.full_name ASC",
            [$teacherId]
        );
    }

    private function getAllActiveStudents(): array
    {
        $db = Database::getInstance();
        return $db->query(
            "SELECT DISTINCT u.id, u.full_name, cl.name as class_name, cl.id as class_id
             FROM enrollments e
             JOIN users u ON e.student_id = u.id
             JOIN classes cl ON e.class_id = cl.id
             WHERE e.status = 'active'
             ORDER BY u.full_name ASC"
        );
    }
}
