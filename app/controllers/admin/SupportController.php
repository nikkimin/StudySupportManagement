<?php

class SupportController extends Controller
{
    private SupportRequestModel $supportModel;

    public function __construct()
    {
        parent::__construct();
        if (!Session::has(CSRF_TOKEN_NAME)) Session::generateCsrf();
        $this->requireRole('admin', 'manager');
        $this->supportModel = new SupportRequestModel();
    }

    public function index(): void
    {
        $sort = strtolower(trim($_GET['sort'] ?? 'desc'));
        $status = trim($_GET['status'] ?? '');
        $requestType = trim($_GET['request_type'] ?? '');
        $q = trim($_GET['q'] ?? '');
        $role = trim($_GET['role'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;

        $allRequests = $this->supportModel->getAllWithFilters([
            'status' => $status,
            'request_type' => $requestType,
            'q' => $q,
            'role' => $role,
        ]);
        $total = count($allRequests);
        $totalPages = (int)ceil($total / $perPage);
        $requests = array_slice($allRequests, ($page - 1) * $perPage, $perPage);

        $activeClasses = (new ClassModel())->getAllWithCourse();
        $activeClasses = array_values(array_filter($activeClasses, fn($class) => $class['status'] === 'active'));
        
        $this->view('admin/support/index', [
            'title'    => 'Quản lý yêu cầu hỗ trợ',
            'requests' => $requests,
            'sort'     => $sort,
            'status'   => $status,
            'request_type' => $requestType,
            'q'        => $q,
            'role'     => $role,
            'page'     => $page,
            'total'    => $total,
            'totalPages' => $totalPages,
            'currentUser' => $this->session->currentUser(),
            'activeClasses' => $activeClasses,
        ], 'admin');
    }

    public function approve(): void
    {
        $this->requireRole(ROLE_MANAGER);
        $this->requireCsrf();
        if (!$this->isPost()) $this->json(['success' => false, 'message' => 'Invalid method'], 405);
        $id = (int)($_POST['id'] ?? 0);
        $request = $this->supportModel->getById($id);
        $ok = $id > 0 && $this->supportModel->approve($id, (int)$this->session->get('user_id'));

        if ($ok && $request) {
            audit_log(
                'SUPPORT_APPROVE',
                'Support',
                "Quản lý (Manager) phê duyệt đơn yêu cầu hỗ trợ #{$id} - Tiêu đề: {$request['title']}",
                'SupportRequest',
                (string)$id,
                ['status' => $request['status']],
                ['status' => 'approved', 'reviewed_by' => $this->session->get('user_id')]
            );
        }

        $this->json(['success' => $ok, 'message' => $ok ? 'Đã duyệt yêu cầu.' : 'Yêu cầu không ở trạng thái chờ duyệt.'], $ok ? 200 : 422);
    }

    public function reject(): void
    {
        $this->requireRole(ROLE_MANAGER);
        $this->requireCsrf();
        if (!$this->isPost()) $this->json(['success' => false, 'message' => 'Invalid method'], 405);
        $id = (int)($_POST['id'] ?? 0);
        $reason = trim($_POST['reason'] ?? '');
        if ($id <= 0 || $reason === '') $this->json(['success' => false, 'message' => 'Bắt buộc nhập lý do từ chối.'], 422);
        
        $request = $this->supportModel->getById($id);
        $ok = $this->supportModel->reject($id, (int)$this->session->get('user_id'), $reason);

        if ($ok && $request) {
            audit_log(
                'SUPPORT_REJECT',
                'Support',
                "Quản lý (Manager) từ chối đơn yêu cầu hỗ trợ #{$id} - Lý do: {$reason}",
                'SupportRequest',
                (string)$id,
                ['status' => $request['status']],
                ['status' => 'rejected', 'reject_reason' => $reason, 'reviewed_by' => $this->session->get('user_id')]
            );
        }

        $this->json(['success' => $ok, 'message' => $ok ? 'Đã từ chối yêu cầu.' : 'Yêu cầu không ở trạng thái chờ duyệt.'], $ok ? 200 : 422);
    }

    public function start(): void
    {
        $this->requireRole(ROLE_ADMIN);
        $this->requireCsrf();
        if (!$this->isPost()) $this->json(['success' => false, 'message' => 'Invalid method'], 405);
        $id = (int)($_POST['id'] ?? 0);
        
        $request = $this->supportModel->getById($id);
        if (!$request) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy yêu cầu.'], 404);
            return;
        }

        $ok = $this->supportModel->startProcessing($id, (int)$this->session->get('user_id'));

        if ($ok) {
            audit_log(
                'SUPPORT_PROCESS_START',
                'Support',
                "Quản trị viên tiếp nhận xử lý yêu cầu #{$id} - Tiêu đề: {$request['title']}",
                'SupportRequest',
                (string)$id,
                ['status' => $request['status']],
                ['status' => 'in_progress']
            );
        }

        $this->json(['success' => $ok, 'message' => $ok ? 'Đã tiếp nhận yêu cầu.' : 'Yêu cầu không thể tiếp nhận.'], $ok ? 200 : 422);
    }

    public function complete(): void
    {
        $this->requireRole(ROLE_ADMIN);
        $this->requireCsrf();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid method'], 405);
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->json(['success' => false, 'message' => 'ID không hợp lệ']);
            return;
        }

        $request = $this->supportModel->getById($id);
        if (!$request) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy yêu cầu.'], 404);
            return;
        }

        if (!$this->supportModel->canComplete($id)) {
            $this->json(['success' => false, 'message' => 'Yêu cầu chưa được duyệt bởi Manager hoặc không ở trạng thái hợp lệ để hoàn thành.'], 422);
            return;
        }

        $studentId = (int)($request['user_id'] ?? 0);
        $linkedGuest = false;
        if (!$studentId && !empty($request['guest_email'])) {
            $userModel = new UserModel();
            $user = $userModel->findByEmail($request['guest_email']);
            if (!$user && !empty($request['guest_phone'])) $user = $userModel->findByPhone($request['guest_phone']);
            if ($user && $user['role'] !== ROLE_STUDENT) {
                $this->json(['success' => false, 'message' => 'Thông tin khách đang trùng với tài khoản không phải học viên.'], 422);
                return;
            }
            $studentId = (int)($user['id'] ?? 0);
            $linkedGuest = $studentId > 0;
        }

        $enrollmentModel = new EnrollmentModel();
        $db = Database::getInstance();
        try {
            $db->beginTransaction();
        } catch (Throwable $exception) {
            $this->json(['success' => false, 'message' => 'Không thể bắt đầu giao dịch xử lý.'], 500);
            return;
        }
        
        try {
            if ($request['request_type'] === 'course_registration') {
                $classId = (int)($_POST['class_id'] ?? 0);
                if (!$studentId || !$classId) throw new RuntimeException('Cần liên kết tài khoản học viên và chọn lớp trước khi hoàn tất.');
                $error = $enrollmentModel->validateEnrollment($studentId, (int)$request['course_id'], $classId);
                if ($error) throw new RuntimeException($error);
                $enrollmentModel->create(['student_id' => $studentId, 'course_id' => $request['course_id'], 'class_id' => $classId, 'status' => 'active']);
            } elseif ($request['request_type'] === 'class_transfer') {
                $classId = (int)($_POST['class_id'] ?? 0);
                if (!$studentId || !$classId) throw new RuntimeException('Cần chọn lớp mới trước khi hoàn tất.');
                $target = (new ClassModel())->find($classId);
                if (!$target || $target['status'] !== 'active' || (int)$target['course_id'] !== (int)$request['course_id']) {
                    throw new RuntimeException('Lớp mới phải đang mở và thuộc cùng khóa học.');
                }
                $existing = $enrollmentModel->findActiveByClass($studentId, (int)$request['current_class_id']);
                if (!$existing) throw new RuntimeException('Không tìm thấy lớp học cũ đang hoạt động của học viên.');
                $validationError = $enrollmentModel->validateEnrollment($studentId, (int)$request['course_id'], $classId, (int)$existing['id']);
                if ($validationError) throw new RuntimeException($validationError);
                $enrollmentModel->update($existing['id'], ['class_id' => $classId, 'course_id' => $target['course_id']]);
            }

            if ($linkedGuest && !$this->supportModel->linkRequester($id, $studentId)) {
                throw new RuntimeException('Không thể liên kết tài khoản học viên.');
            }
            if (!$this->supportModel->complete($id, (int)$this->session->get('user_id'), trim($_POST['admin_note'] ?? ''))) {
                throw new RuntimeException('Không thể hoàn tất yêu cầu hỗ trợ.');
            }
            $db->commit();
        } catch (Throwable $exception) {
            if ($db->getConnection()->inTransaction()) $db->rollback();
            $this->json(['success' => false, 'message' => $exception->getMessage() ?: 'Không thể hoàn tất yêu cầu. Vui lòng kiểm tra dữ liệu và thử lại.'], 422);
            return;
        }
        
        $this->json([
            'success' => true,
            'message' => 'Đã hoàn tất yêu cầu hỗ trợ'
        ]);
    }

    public function delete(): void
    {
        $this->requireRole('admin');
        $this->requireCsrf();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid method'], 405);
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->json(['success' => false, 'message' => 'ID không hợp lệ']);
            return;
        }

        $this->supportModel->deleteRequest($id);
        
        $this->json([
            'success' => true,
            'message' => 'Đã xóa yêu cầu hỗ trợ'
        ]);
    }

    public function changeStatus(): void
    {
        $this->requireRole(ROLE_ADMIN);
        $this->requireCsrf();
        if (!$this->isPost()) $this->json(['success' => false, 'message' => 'Invalid method'], 405);

        $id = (int)($_POST['id'] ?? 0);
        $status = trim($_POST['status'] ?? '');

        if ($id <= 0 || !in_array($status, ['processing', 'completed'], true)) {
            $this->json(['success' => false, 'message' => 'Dữ liệu không hợp lệ.'], 422);
            return;
        }

        $request = $this->supportModel->getById($id);
        if (!$request) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy yêu cầu.'], 404);
            return;
        }

        if ($request['status'] === 'pending_approval') {
            $this->json(['success' => false, 'message' => 'Admin không thể đổi trạng thái đơn đang chờ duyệt. Trạng thái này phải do Manager duyệt.'], 403);
            return;
        }

        $ok = $this->supportModel->changeStatus($id, $status);
        $this->json(['success' => $ok, 'message' => $ok ? 'Đã đổi trạng thái thành công.' : 'Không thể cập nhật trạng thái.'], $ok ? 200 : 422);
    }

    public function bulkStart(): void
    {
        $this->requireRole(ROLE_ADMIN);
        $this->requireCsrf();
        if (!$this->isPost()) $this->json(['success' => false, 'message' => 'Invalid method'], 405);
        $ids = $_POST['ids'] ?? [];
        if (empty($ids) || !is_array($ids)) {
            $this->json(['success' => false, 'message' => 'Không có yêu cầu nào được chọn.'], 422);
            return;
        }
        
        $userId = (int)$this->session->get('user_id');
        $successCount = 0;
        $errors = [];
        
        foreach ($ids as $id) {
            $id = (int)$id;
            $request = $this->supportModel->getById($id);
            if (!$request) {
                $errors[] = "ID {$id}: Không tìm thấy yêu cầu.";
                continue;
            }
            if ($this->supportModel->startProcessing($id, $userId)) {
                $successCount++;
            } else {
                $errors[] = "ID {$id}: Trạng thái không hợp lệ để tiếp nhận.";
            }
        }
        
        $this->json([
            'success' => $successCount > 0,
            'message' => "Đã tiếp nhận thành công {$successCount}/" . count($ids) . " yêu cầu.",
            'errors' => $errors
        ]);
    }

    public function bulkApprove(): void
    {
        $this->requireRole(ROLE_MANAGER);
        $this->requireCsrf();
        if (!$this->isPost()) $this->json(['success' => false, 'message' => 'Invalid method'], 405);
        $ids = $_POST['ids'] ?? [];
        if (empty($ids) || !is_array($ids)) {
            $this->json(['success' => false, 'message' => 'Không có yêu cầu nào được chọn.'], 422);
            return;
        }
        
        $userId = (int)$this->session->get('user_id');
        $successCount = 0;
        $errors = [];
        
        foreach ($ids as $id) {
            $id = (int)$id;
            if ($this->supportModel->approve($id, $userId)) {
                $successCount++;
            } else {
                $errors[] = "ID {$id}: Không ở trạng thái chờ duyệt.";
            }
        }
        
        $this->json([
            'success' => $successCount > 0,
            'message' => "Đã duyệt thành công {$successCount}/" . count($ids) . " yêu cầu.",
            'errors' => $errors
        ]);
    }

    public function bulkReject(): void
    {
        $this->requireRole(ROLE_MANAGER);
        $this->requireCsrf();
        if (!$this->isPost()) $this->json(['success' => false, 'message' => 'Invalid method'], 405);
        $ids = $_POST['ids'] ?? [];
        $reason = trim($_POST['reason'] ?? '');
        if (empty($ids) || !is_array($ids)) {
            $this->json(['success' => false, 'message' => 'Không có yêu cầu nào được chọn.'], 422);
            return;
        }
        if ($reason === '') {
            $this->json(['success' => false, 'message' => 'Bắt buộc nhập lý do từ chối.'], 422);
            return;
        }
        
        $userId = (int)$this->session->get('user_id');
        $successCount = 0;
        $errors = [];
        
        foreach ($ids as $id) {
            $id = (int)$id;
            if ($this->supportModel->reject($id, $userId, $reason)) {
                $successCount++;
            } else {
                $errors[] = "ID {$id}: Không ở trạng thái chờ duyệt.";
            }
        }
        
        $this->json([
            'success' => $successCount > 0,
            'message' => "Đã từ chối thành công {$successCount}/" . count($ids) . " yêu cầu.",
            'errors' => $errors
        ]);
    }

    public function bulkComplete(): void
    {
        $this->requireRole(ROLE_ADMIN);
        $this->requireCsrf();
        if (!$this->isPost()) $this->json(['success' => false, 'message' => 'Invalid method'], 405);
        $ids = $_POST['ids'] ?? [];
        $adminNote = trim($_POST['admin_note'] ?? '');
        if (empty($ids) || !is_array($ids)) {
            $this->json(['success' => false, 'message' => 'Không có yêu cầu nào được chọn.'], 422);
            return;
        }
        if ($adminNote === '') {
            $this->json(['success' => false, 'message' => 'Vui lòng nhập phản hồi kết quả xử lý.'], 422);
            return;
        }
        
        $role = $this->session->get('user_role');
        $userId = (int)$this->session->get('user_id');
        $successCount = 0;
        $errors = [];
        
        $db = Database::getInstance();
        
        foreach ($ids as $id) {
            $id = (int)$id;
            $request = $this->supportModel->getById($id);
            if (!$request) {
                $errors[] = "ID {$id}: Không tìm thấy yêu cầu.";
                continue;
            }
            
            // Check permissions
            if (!in_array($request['request_type'], ['feedback', 'other'], true) && $role !== ROLE_ADMIN) {
                $errors[] = "ID {$id}: Chỉ Admin mới xử lý được đơn này.";
                continue;
            }
            
            if (!$this->supportModel->canComplete($id)) {
                $errors[] = "ID {$id}: Đơn chưa được duyệt hoặc trạng thái không hợp lệ.";
                continue;
            }
            
            // Don't support class transfer/course registration in bulk complete since they require class select
            if (in_array($request['request_type'], ['course_registration', 'class_transfer'], true)) {
                $errors[] = "ID {$id}: Vui lòng mở chi tiết đơn này để chọn lớp phân bổ.";
                continue;
            }
            
            try {
                $db->beginTransaction();
                if (!$this->supportModel->complete($id, $userId, $adminNote)) {
                    throw new \RuntimeException('Không thể hoàn tất đơn.');
                }
                $db->commit();
                $successCount++;
            } catch (\Throwable $e) {
                if ($db->getConnection()->inTransaction()) $db->rollback();
                $errors[] = "ID {$id}: Lỗi khi hoàn tất: " . $e->getMessage();
            }
        }
        
        $this->json([
            'success' => $successCount > 0,
            'message' => "Đã hoàn tất thành công {$successCount}/" . count($ids) . " yêu cầu.",
            'errors' => $errors
        ]);
    }

    public function proposeGradeChange(): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->requireCsrf();
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Invalid method'], 405);
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $newScore = isset($_POST['new_score']) && is_numeric($_POST['new_score']) ? (float)$_POST['new_score'] : null;
        $note = trim($_POST['admin_note'] ?? '');

        if ($id <= 0 || $newScore === null) {
            $this->json(['success' => false, 'message' => 'Vui lòng nhập điểm mới hợp lệ.'], 422);
            return;
        }

        $request = $this->supportModel->getById($id);
        if (!$request || $request['request_type'] !== 'grade_appeal') {
            $this->json(['success' => false, 'message' => 'Không tìm thấy yêu cầu phúc khảo hợp lệ.'], 404);
            return;
        }

        $attemptId = (int)str_replace('ATTEMPT-', '', $request['contract_reference'] ?? '');
        if ($attemptId <= 0) {
            $this->json(['success' => false, 'message' => 'Không xác định được lượt thi để phúc khảo.'], 422);
            return;
        }

        require_once __DIR__ . '/../../models/QuizModel.php';
        $quizModel = new QuizModel();
        $attempt = $quizModel->getAttemptResult($attemptId);
        if (!$attempt) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy thông tin bài thi trong hệ thống.'], 404);
            return;
        }

        $currentUser = $this->session->currentUser();
        $adminId = (int)$currentUser['id'];
        $adminName = $currentUser['full_name'] ?? 'Admin';

        require_once __DIR__ . '/../../models/ChangeRequestModel.php';
        $changeRequestModel = new ChangeRequestModel();

        $beforeData = [
            'attempt_id'    => $attemptId,
            'student_id'    => (int)$attempt['student_id'],
            'student_name'  => $attempt['student_name'] ?? ($request['requester_name'] ?? 'Học viên'),
            'quiz_id'       => (int)$attempt['quiz_id'],
            'quiz_title'    => $attempt['quiz_title'],
            'skill_type'    => $attempt['skill_type'] ?? '',
            'current_score' => (float)$attempt['score'],
        ];

        $afterData = [
            'attempt_id'    => $attemptId,
            'student_id'    => (int)$attempt['student_id'],
            'student_name'  => $attempt['student_name'] ?? ($request['requester_name'] ?? 'Học viên'),
            'quiz_id'       => (int)$attempt['quiz_id'],
            'quiz_title'    => $attempt['quiz_title'],
            'skill_type'    => $attempt['skill_type'] ?? '',
            'current_score' => (float)$attempt['score'],
            'score'         => $newScore,
            'desired_score' => $newScore,
            'reason'        => $request['reason'] ?? '',
            'proposer_note' => $note,
        ];

        $title = "Đề xuất sửa điểm phúc khảo: {$attempt['quiz_title']} (HV: {$beforeData['student_name']})";

        $reqId = $changeRequestModel->createRequest(
            ChangeRequestModel::ENTITY_GRADE_APPEAL,
            ChangeRequestModel::ACTION_APPEAL,
            $attemptId,
            $title,
            $beforeData,
            $afterData,
            null,
            $adminId,
            $adminName,
            "Đề xuất sửa điểm từ {$beforeData['current_score']} -> {$newScore}. Ghi chú: {$note}"
        );

        // Cập nhật support_requests sang pending_approval (chờ Manager duyệt)
        $db = Database::getInstance();
        $db->execute(
            "UPDATE support_requests 
             SET status = 'pending_approval', 
                 admin_note = ? 
             WHERE id = ?",
            ["Admin [{$adminName}] đề xuất điểm mới: {$newScore}. Ghi chú: {$note}", $id]
        );

        audit_log(
            'GRADE_APPEAL_PROPOSE',
            'Support',
            "Admin [{$adminName}] gửi đề xuất sửa điểm phúc khảo bài thi #{$attemptId}: {$beforeData['current_score']} -> {$newScore} lên Quản lý xét duyệt.",
            'SupportRequest',
            (string)$id,
            $beforeData,
            $afterData
        );

        $this->json([
            'success' => true,
            'message' => 'Đã tạo yêu cầu phê duyệt sửa điểm gửi lên Quản lý (Manager) thành công!',
            'change_request_id' => $reqId
        ]);
    }

    private function requireCsrf(): void
    {
        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Phiên gửi không hợp lệ. Vui lòng tải lại trang.'], 419);
        }
    }
}
