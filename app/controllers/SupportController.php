<?php

class SupportController extends Controller
{
    private SupportRequestModel $supportModel;

    public function __construct()
    {
        parent::__construct();
        if (!Session::has(CSRF_TOKEN_NAME)) Session::generateCsrf();
        $this->supportModel = new SupportRequestModel();
    }

    /**
     * GET /support/show?id=...
     * Hiển thị chi tiết báo cáo lỗi cho User
     */
    public function show(): void
    {
        $this->requireLogin();
        $role = $this->session->get('user_role');
        if ($role !== ROLE_STUDENT && $role !== ROLE_TEACHER) {
            $this->abort(403, 'Bạn không có quyền truy cập trang này.');
        }
        $id = (int)($_GET['id'] ?? 0);
        $userId = (int)$this->session->get('user_id');

        $request = $this->supportModel->getById($id);
        if (!$request || $request['user_id'] != $userId) {
            $this->session->flash('error', 'Không tìm thấy yêu cầu hỗ trợ hoặc bạn không có quyền xem.');
            $this->redirect('support/requests');
            return;
        }

        $this->view('support/show', [
            'title' => 'Chi tiết yêu cầu hỗ trợ',
            'request' => $request
        ], $role === ROLE_TEACHER ? 'teacher' : 'student');
    }

    /**
     * POST /api/support/submit
     * Gửi yêu cầu hỗ trợ từ Teacher / Student
     */
    public function submit(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid method'], 405);
            return;
        }

        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Phiên gửi không hợp lệ. Vui lòng tải lại trang.'], 419);
        }
        $userId = (int)$this->session->get('user_id');
        if (!$userId) {
            $this->json(['success' => false, 'message' => 'Vui lòng đăng nhập để gửi yêu cầu hỗ trợ.'], 401);
            return;
        }
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if (empty($title) || empty($content)) {
            $this->json(['success' => false, 'message' => 'Vui lòng nhập đầy đủ tiêu đề và nội dung.']);
            return;
        }

        // Tạo support request
        $requestId = $this->supportModel->createRequest($userId, $title, $content);

        $this->json([
            'success' => true,
            'message' => 'Gửi báo cáo lỗi thành công!'
        ]);
    }

    public function form(): void
    {
        $this->requireLogin();
        $role = $this->session->get('user_role');
        if ($role !== ROLE_STUDENT && $role !== ROLE_TEACHER) {
            $this->abort(403, 'Bạn không có quyền truy cập trang này.');
        }
        $this->view('support/form', ['title' => 'Tạo yêu cầu hỗ trợ'], $role === ROLE_TEACHER ? 'teacher' : 'student');
    }

    public function generalSubmit(): void
    {
        $this->requireLogin();
        $role = $this->session->get('user_role');
        if ($role !== ROLE_STUDENT && $role !== ROLE_TEACHER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        if (!$this->isPost()) $this->abort(405, 'Phương thức không hợp lệ.');
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên gửi không hợp lệ. Vui lòng tải lại trang.');
            $this->redirect('support/create');
            return;
        }

        $definitions = [
            'account' => ['account_login', 'account_password', 'account_profile'],
            'technical' => ['technical_website', 'technical_document', 'technical_video', 'technical_quiz'],
            'billing' => ['payment', 'contract'],
            'feedback' => ['feedback_service', 'feedback_teacher', 'feedback_class'],
            'other' => ['other'],
        ];
        $category = trim($_POST['category'] ?? '');
        $requestType = trim($_POST['request_type'] ?? '');
        $content = trim($_POST['content'] ?? '');
        if (!isset($definitions[$category]) || !in_array($requestType, $definitions[$category], true) || $content === '') {
            $this->session->flash('error', 'Vui lòng chọn nhóm, loại yêu cầu và nhập nội dung.');
            $this->redirect('support/create');
            return;
        }

        $attachments = $this->uploadSupportFiles();
        $typeLabels = [
            'account_login' => 'Đăng nhập', 'account_password' => 'Mật khẩu', 'account_profile' => 'Hồ sơ',
            'technical_website' => 'Website', 'technical_document' => 'Tài liệu', 'technical_video' => 'Video',
            'technical_quiz' => 'Quiz', 'payment' => 'Thanh toán', 'contract' => 'Hợp đồng',
            'feedback_service' => 'Dịch vụ', 'feedback_teacher' => 'Giảng viên', 'feedback_class' => 'Lớp học',
            'other' => 'Khác',
        ];
        $this->supportModel->createGeneral((int)$this->session->get('user_id'), [
            'title' => 'Yêu cầu hỗ trợ: ' . ($typeLabels[$requestType] ?? 'Khác'),
            'content' => $content,
            'category' => $category,
            'request_type' => $requestType,
            'page_url' => trim($_POST['page_url'] ?? ''),
            'device_info' => trim($_POST['device_info'] ?? ''),
            'contract_reference' => trim($_POST['contract_reference'] ?? ''),
            'attachments' => json_encode($attachments, JSON_UNESCAPED_SLASHES),
        ]);
        $this->session->flash('success', 'Đã gửi yêu cầu hỗ trợ.');
        $this->redirect('support/requests');
    }

    private function uploadSupportFiles(): array
    {
        if (empty($_FILES['attachments']['name']) || !is_array($_FILES['attachments']['name'])) return [];
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'pdf', 'doc', 'docx'];
        $paths = [];
        $dir = PUBLIC_PATH . '/uploads/support/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        foreach (array_slice($_FILES['attachments']['name'], 0, 5) as $index => $name) {
            if ($_FILES['attachments']['error'][$index] !== UPLOAD_ERR_OK || $_FILES['attachments']['size'][$index] > 10 * 1024 * 1024) continue;
            $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($extension, $allowed, true)) continue;
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['attachments']['tmp_name'][$index]);
            $allowedMime = [
                'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'], 'png' => ['image/png'], 'webp' => ['image/webp'],
                'pdf' => ['application/pdf'], 'doc' => ['application/msword'],
                'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            ];
            if (!in_array($mime, $allowedMime[$extension] ?? [], true)) continue;
            $filename = bin2hex(random_bytes(12)) . '.' . $extension;
            if (move_uploaded_file($_FILES['attachments']['tmp_name'][$index], $dir . $filename)) $paths[] = 'uploads/support/' . $filename;
        }
        return $paths;
    }

    public function courseRegistrationForm(): void
    {
        if (Session::isLoggedIn() && $this->session->get('user_role') === ROLE_TEACHER) {
            $this->abort(403, 'Giáo viên không được phép đăng ký khóa học.');
        }
        $courses = (new CourseModel())->getActive();
        $this->view('support/course_registration', [
            'title' => 'Đăng ký học',
            'courses' => $courses,
            'currentUser' => $this->session->currentUser(),
            'selectedCourseId' => (int)($_GET['course_id'] ?? 0),
        ], Session::isLoggedIn() ? 'student' : 'auth');
    }

    public function courseRegistrationSubmit(): void
    {
        if (Session::isLoggedIn() && $this->session->get('user_role') === ROLE_TEACHER) {
            $this->abort(403, 'Giáo viên không được phép đăng ký khóa học.');
        }
        if (!$this->isPost()) {
            $this->abort(405, 'Phương thức không hợp lệ.');
        }
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên gửi không hợp lệ. Vui lòng tải lại trang.');
            $this->redirect('course-registration');
            return;
        }
        $userId = (int)$this->session->get('user_id');
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'course_id' => (int)($_POST['course_id'] ?? 0),
            'requested_schedule' => trim($_POST['requested_schedule'] ?? ''),
            'reason' => trim($_POST['reason'] ?? ''),
        ];
        $course = (new CourseModel())->find($data['course_id']);
        if (!$course || $course['status'] !== 'active') {
            $this->session->flash('error', 'Khóa học không tồn tại hoặc chưa mở đăng ký.');
            $this->redirect('course-registration');
            return;
        }
        if ($data['name'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL) || $data['course_id'] <= 0) {
            $this->session->flash('error', 'Vui lòng nhập họ tên, email hợp lệ và chọn khóa học.');
            $this->redirect('course-registration');
            return;
        }
        if ($userId && $this->supportModel->hasPending($userId, 'course_registration', $data['course_id'])) {
            $this->session->flash('error', 'Bạn đã có yêu cầu đăng ký khóa học này đang được xử lý.');
            $this->redirect('student/course-registration');
            return;
        }
        $id = $userId
            ? $this->supportModel->createAuthenticatedRegistration($userId, $data)
            : $this->supportModel->createGuestRegistration([
                ...$data,
                'guest_name' => $data['name'],
                'guest_email' => $data['email'],
                'guest_phone' => $data['phone'],
            ]);
        $this->session->flash('success', 'Đã gửi yêu cầu đăng ký học. Trung tâm sẽ phản hồi sau khi xét duyệt.');
        $this->redirect($userId ? 'support/requests' : 'auth/login');
    }

    public function classTransferForm(): void
    {
        $this->requireRole(ROLE_STUDENT);
        $studentId = (int)$this->session->get('user_id');
        $enrollments = (new EnrollmentModel())->getCoursesWithClass($studentId);
        $this->view('support/class_transfer', [
            'title' => 'Yêu cầu chuyển lớp',
            'enrollments' => $enrollments,
        ], 'student');
    }

    public function classTransferSubmit(): void
    {
        $this->requireRole(ROLE_STUDENT);
        $currentClassId = (int)($_POST['current_class_id'] ?? 0);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên gửi không hợp lệ. Vui lòng tải lại trang.');
            $this->redirect('student/class-transfer');
            return;
        }
        $enrollment = (new EnrollmentModel())->getCourseDetail((int)$this->session->get('user_id'), $currentClassId);
        if (!$enrollment) {
            $this->session->flash('error', 'Bạn chỉ được yêu cầu chuyển từ lớp đang học.');
            $this->redirect('student/class-transfer');
            return;
        }
        if ($this->supportModel->hasPendingTransfer((int)$this->session->get('user_id'), $currentClassId)) {
            $this->session->flash('error', 'Bạn đã có yêu cầu chuyển lớp đang được xử lý.');
            $this->redirect('support/requests');
            return;
        }
        $this->supportModel->createClassTransfer((int)$this->session->get('user_id'), [
            'course_id' => (int)$enrollment['course_id'],
            'current_class_id' => $currentClassId,
            'requested_schedule' => trim($_POST['requested_schedule'] ?? ''),
            'reason' => trim($_POST['reason'] ?? ''),
        ]);
        $this->session->flash('success', 'Đã gửi yêu cầu chuyển lớp.');
        $this->redirect('support/requests');
    }

    private function verifyCsrf(): bool
    {
        return $this->session->verifyCsrf((string)($_POST[CSRF_TOKEN_NAME] ?? ''));
    }

    public function requests(): void
    {
        $this->requireLogin();
        $role = $this->session->get('user_role');
        if ($role !== ROLE_STUDENT && $role !== ROLE_TEACHER) {
            $this->abort(403, 'Bạn không có quyền truy cập trang này.');
        }
        $this->view('support/requests', [
            'title' => 'Yêu cầu hỗ trợ',
            'requests' => $this->supportModel->getByRequester((int)$this->session->get('user_id')),
        ], $role === ROLE_TEACHER ? 'teacher' : 'student');
    }
}
