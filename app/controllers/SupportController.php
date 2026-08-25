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
        $id = (int)($_GET['id'] ?? 0);
        $userId = (int)$this->session->get('user_id');

        $request = $this->supportModel->getById($id);
        if (!$request || $request['user_id'] != $userId) {
            $this->session->flash('error', 'Không tìm thấy yêu cầu hỗ trợ hoặc bạn không có quyền xem.');
            $this->redirect('support/requests');
            return;
        }

        $layout = 'student';
        if ($role === ROLE_TEACHER) $layout = 'teacher';
        elseif ($role === ROLE_ADMIN || $role === ROLE_MANAGER) $layout = 'admin';

        $this->view('support/show', [
            'title' => 'Chi tiết yêu cầu hỗ trợ',
            'request' => $request
        ], $layout);
    }

    /**
     * POST /api/support/submit
     * Gửi yêu cầu hỗ trợ từ Teacher / Student (Old route for quick feedback, map to other)
     */
    public function submit(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid method'], 405);
            return;
        }

        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Phiên gửi không hợp lệ. Vui lòng tải lại trang.'], 419);
            return;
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

        $role = $this->session->get('user_role') ?: 'student';
        $requestId = $this->supportModel->createRequest($userId, $title, $content, 'other', [
            'account_type' => $role
        ]);

        $this->json([
            'success' => true,
            'message' => 'Gửi báo cáo lỗi thành công!'
        ]);
    }

    private function getAllowedTypesByRole(string $role): array
    {
        $types = [
            'class_transfer' => 'Chuyển lớp',
            'course_registration' => 'Đăng ký học',
            'account_support' => 'Hỗ trợ tài khoản',
            'error_report' => 'Báo lỗi',
            'contract_support' => 'Hỗ trợ hợp đồng',
            'class_opening' => 'Khai giảng khóa/lớp học',
            'feedback' => 'Góp ý',
            'other' => 'Khác',
        ];
        
        $roleMapping = [
            'guest' => ['course_registration', 'account_support', 'error_report'],
            ROLE_STUDENT => ['class_transfer', 'course_registration', 'account_support', 'error_report', 'contract_support', 'feedback', 'other'],
            ROLE_TEACHER => ['account_support', 'error_report', 'contract_support', 'feedback', 'other'],
            ROLE_ADMIN => ['contract_support', 'class_opening', 'feedback', 'other'],
            ROLE_MANAGER => ['feedback', 'other']
        ];
        
        $allowedKeys = $roleMapping[$role] ?? [];
        $result = [];
        foreach ($allowedKeys as $key) {
            if (isset($types[$key])) {
                $result[$key] = $types[$key];
            }
        }
        return $result;
    }

    public function form(): void
    {
        $role = $this->session->get('user_role') ?: 'guest';
        $allowedTypes = $this->getAllowedTypesByRole($role);
        
        $courses = (new CourseModel())->getActive();
        $enrollments = [];
        if ($role === ROLE_STUDENT) {
            $enrollments = (new EnrollmentModel())->getCoursesWithClass((int)$this->session->get('user_id'));
        }
        
        $layout = 'student';
        if ($role === ROLE_TEACHER) $layout = 'teacher';
        elseif ($role === ROLE_ADMIN || $role === ROLE_MANAGER) $layout = 'admin';
        elseif ($role === 'guest') $layout = 'auth';
        
        $this->view('support/form', [
            'title' => 'Tạo yêu cầu hỗ trợ',
            'allowedTypes' => $allowedTypes,
            'role' => $role,
            'courses' => $courses,
            'enrollments' => $enrollments,
        ], $layout);
    }

    public function generalSubmit(): void
    {
        $role = $this->session->get('user_role') ?: 'guest';
        $userId = $this->session->get('user_id') ? (int)$this->session->get('user_id') : null;

        if (!$this->isPost()) $this->abort(405, 'Phương thức không hợp lệ.');
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên gửi không hợp lệ. Vui lòng tải lại trang.');
            $this->redirect('support/create');
            return;
        }

        $requestType = trim($_POST['request_type'] ?? '');
        $content = trim($_POST['content'] ?? '');

        $allowedTypes = $this->getAllowedTypesByRole($role);
        if (!isset($allowedTypes[$requestType]) || $content === '') {
            $this->session->flash('error', 'Vui lòng chọn loại yêu cầu và nhập nội dung.');
            $this->redirect('support/create');
            return;
        }

        $guestName = null;
        $guestEmail = null;
        $guestPhone = null;
        if ($role === 'guest') {
            $guestName = trim($_POST['name'] ?? '');
            $guestEmail = trim($_POST['email'] ?? '');
            $guestPhone = trim($_POST['phone'] ?? '');
            if ($guestName === '' || ($guestEmail === '' && $guestPhone === '')) {
                $this->session->flash('error', 'Vui lòng nhập Họ tên và Email hoặc Số điện thoại.');
                $this->redirect('support/create');
                return;
            }
        }

        $typeLabels = [
            'class_transfer' => 'Yêu cầu chuyển lớp',
            'course_registration' => 'Đăng ký học',
            'account_support' => 'Hỗ trợ tài khoản',
            'error_report' => 'Báo lỗi',
            'contract_support' => 'Hỗ trợ hợp đồng',
            'class_opening' => 'Khai giảng khóa/lớp học',
            'feedback' => 'Góp ý',
            'other' => 'Khác',
        ];

        // Lấy tiêu đề động cho feedback & other, các loại khác dùng nhãn mặc định
        if (in_array($requestType, ['feedback', 'other'], true)) {
            $title = trim($_POST['title'] ?? '');
            if ($title === '') $title = $typeLabels[$requestType];
        } else {
            $title = $typeLabels[$requestType] ?? 'Yêu cầu hỗ trợ';
        }

        $courseId = (!empty($_POST['course_id']) && is_numeric($_POST['course_id'])) ? (int)$_POST['course_id'] : null;
        $currentClassId = (!empty($_POST['current_class_id']) && is_numeric($_POST['current_class_id'])) ? (int)$_POST['current_class_id'] : null;
        $requestedSchedule = trim($_POST['requested_schedule'] ?? '');

        if ($requestType === 'class_transfer' && $currentClassId && $userId) {
            $enrollment = (new EnrollmentModel())->getCourseDetail($userId, $currentClassId);
            if ($enrollment) {
                $courseId = (int)$enrollment['course_id'];
            }
        }

        // Thực hiện các kiểm tra nghiệp vụ nếu là Đăng ký học hoặc Chuyển lớp
        if ($requestType === 'course_registration' && $courseId) {
            $course = (new CourseModel())->find($courseId);
            if (!$course || $course['status'] !== 'active') {
                $this->session->flash('error', 'Khóa học không tồn tại hoặc chưa mở đăng ký.');
                $this->redirect('support/create');
                return;
            }
            if ($userId && $this->supportModel->hasPending($userId, 'course_registration')) {
                $this->session->flash('error', 'Bạn đã có một yêu cầu đăng ký khóa học đang được xử lý. Nếu muốn thay đổi, vui lòng sử dụng nút sửa trên yêu cầu cũ.');
                $this->redirect('support/requests');
                return;
            }
        }

        if ($requestType === 'class_transfer' && $currentClassId && $userId) {
            $enrollment = (new EnrollmentModel())->getCourseDetail($userId, $currentClassId);
            if (!$enrollment) {
                $this->session->flash('error', 'Bạn chỉ được yêu cầu chuyển từ lớp đang học.');
                $this->redirect('support/create');
                return;
            }
            if ($this->supportModel->hasPending($userId, 'class_transfer')) {
                $this->session->flash('error', 'Bạn đã có một yêu cầu chuyển lớp đang được xử lý. Nếu muốn thay đổi, vui lòng sử dụng nút sửa trên yêu cầu cũ.');
                $this->redirect('support/requests');
                return;
            }
        }

        // Kiểm tra và ghi đè yêu cầu cũ của khách vãng lai
        if (!$userId && $requestType === 'course_registration') {
            $existing = $this->supportModel->findPendingGuestRegistration($guestEmail, $guestPhone);
            if ($existing) {
                $attachments = $this->uploadSupportFiles();
                $oldAttachments = $existing['attachments'] ? json_decode($existing['attachments'], true) : [];
                $attachments = array_merge($oldAttachments, $attachments);

                $this->supportModel->updateGuestRegistration((int)$existing['id'], [
                    'guest_name' => $guestName,
                    'guest_email' => $guestEmail,
                    'guest_phone' => $guestPhone,
                    'course_id' => $courseId,
                    'requested_schedule' => $requestedSchedule,
                    'content' => $content,
                    'reason' => $content,
                    'title' => $title . " (Khách: $guestName)",
                    'attachments' => json_encode($attachments, JSON_UNESCAPED_SLASHES),
                    'page_url' => trim($_POST['page_url'] ?? ''),
                    'device_info' => trim($_POST['device_info'] ?? ''),
                ]);

                $this->session->flash('success', 'Đã ghi đè yêu cầu đăng ký học cũ bằng yêu cầu mới.');
                $this->redirect('auth/login');
                return;
            }
        }

        $attachments = $this->uploadSupportFiles();

        $this->supportModel->createGeneral($userId, [
            'account_type' => $role,
            'title' => $title . ($role === 'guest' ? " (Khách: $guestName)" : ''),
            'content' => $content,
            'request_type' => $requestType,
            'course_id' => $courseId,
            'current_class_id' => $currentClassId,
            'requested_schedule' => $requestedSchedule,
            'page_url' => trim($_POST['page_url'] ?? ''),
            'device_info' => trim($_POST['device_info'] ?? ''),
            'contract_reference' => trim($_POST['contract_reference'] ?? ''),
            'attachments' => json_encode($attachments, JSON_UNESCAPED_SLASHES),
            'guest_name' => $guestName,
            'guest_email' => $guestEmail,
            'guest_phone' => $guestPhone,
        ]);

        $this->session->flash('success', 'Đã gửi yêu cầu hỗ trợ.');
        
        if ($userId) {
            $this->redirect('support/requests');
        } else {
            $this->session->flash('success', 'Đã gửi yêu cầu hỗ trợ thành công. Trung tâm sẽ phản hồi sớm nhất qua email/SĐT của bạn.');
            $this->redirect('auth/login');
        }
    }

    public function editForm(): void
    {
        $this->requireLogin();
        $role = $this->session->get('user_role');
        $id = (int)($_GET['id'] ?? 0);
        $userId = (int)$this->session->get('user_id');

        $request = $this->supportModel->getById($id);
        if (!$request || $request['user_id'] != $userId) {
            $this->session->flash('error', 'Không tìm thấy yêu cầu hỗ trợ hoặc bạn không có quyền chỉnh sửa.');
            $this->redirect('support/requests');
            return;
        }

        if (!in_array($request['status'], ['sent', 'pending_approval', 'rejected'], true)) {
            $this->session->flash('error', 'Không thể chỉnh sửa yêu cầu ở trạng thái này.');
            $this->redirect('support/requests');
            return;
        }

        $allowedTypes = $this->getAllowedTypesByRole($role);
        $courses = (new CourseModel())->getActive();
        $enrollments = [];
        if ($role === ROLE_STUDENT) {
            $enrollments = (new EnrollmentModel())->getCoursesWithClass($userId);
        }

        $layout = 'student';
        if ($role === ROLE_TEACHER) $layout = 'teacher';
        elseif ($role === ROLE_ADMIN || $role === ROLE_MANAGER) $layout = 'admin';

        $this->view('support/form', [
            'title' => 'Chỉnh sửa yêu cầu hỗ trợ',
            'allowedTypes' => $allowedTypes,
            'role' => $role,
            'courses' => $courses,
            'enrollments' => $enrollments,
            'request' => $request,
            'isEdit' => true
        ], $layout);
    }

    public function editSubmit(): void
    {
        $this->requireLogin();
        $role = $this->session->get('user_role');
        $userId = (int)$this->session->get('user_id');
        $id = (int)($_POST['id'] ?? 0);

        if (!$this->isPost()) $this->abort(405, 'Phương thức không hợp lệ.');
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên gửi không hợp lệ. Vui lòng tải lại trang.');
            $this->redirect('support/requests');
            return;
        }

        $request = $this->supportModel->getById($id);
        if (!$request || $request['user_id'] != $userId) {
            $this->session->flash('error', 'Không tìm thấy yêu cầu hỗ trợ hoặc bạn không có quyền chỉnh sửa.');
            $this->redirect('support/requests');
            return;
        }

        if (!in_array($request['status'], ['sent', 'pending_approval', 'rejected'], true)) {
            $this->session->flash('error', 'Không thể chỉnh sửa yêu cầu ở trạng thái này.');
            $this->redirect('support/requests');
            return;
        }

        $requestType = trim($_POST['request_type'] ?? '');
        $content = trim($_POST['content'] ?? '');

        $allowedTypes = $this->getAllowedTypesByRole($role);
        if (!isset($allowedTypes[$requestType]) || $content === '') {
            $this->session->flash('error', 'Vui lòng chọn loại yêu cầu và nhập nội dung.');
            $this->redirect('support/edit?id=' . $id);
            return;
        }

        $typeLabels = [
            'class_transfer' => 'Yêu cầu chuyển lớp',
            'course_registration' => 'Đăng ký học',
            'account_support' => 'Hỗ trợ tài khoản',
            'error_report' => 'Báo lỗi',
            'contract_support' => 'Hỗ trợ hợp đồng',
            'class_opening' => 'Khai giảng khóa/lớp học',
            'feedback' => 'Góp ý',
            'other' => 'Khác',
        ];

        if (in_array($requestType, ['feedback', 'other'], true)) {
            $title = trim($_POST['title'] ?? '');
            if ($title === '') $title = $typeLabels[$requestType];
        } else {
            $title = $typeLabels[$requestType] ?? 'Yêu cầu hỗ trợ';
        }

        $courseId = (!empty($_POST['course_id']) && is_numeric($_POST['course_id'])) ? (int)$_POST['course_id'] : null;
        $currentClassId = (!empty($_POST['current_class_id']) && is_numeric($_POST['current_class_id'])) ? (int)$_POST['current_class_id'] : null;
        $requestedSchedule = trim($_POST['requested_schedule'] ?? '');

        if ($requestType === 'class_transfer' && $currentClassId) {
            $enrollment = (new EnrollmentModel())->getCourseDetail($userId, $currentClassId);
            if ($enrollment) {
                $courseId = (int)$enrollment['course_id'];
            }
        }

        $attachments = $request['attachments'] ? json_decode($request['attachments'], true) : [];
        if (!empty($_FILES['attachments']['name'][0])) {
            $newAttachments = $this->uploadSupportFiles();
            $attachments = array_merge($attachments, $newAttachments);
        }

        $this->supportModel->updateRequest($id, [
            'title' => $title,
            'content' => $content,
            'request_type' => $requestType,
            'course_id' => $courseId,
            'current_class_id' => $currentClassId,
            'requested_schedule' => $requestedSchedule,
            'page_url' => trim($_POST['page_url'] ?? ''),
            'device_info' => trim($_POST['device_info'] ?? ''),
            'contract_reference' => trim($_POST['contract_reference'] ?? ''),
            'attachments' => json_encode($attachments, JSON_UNESCAPED_SLASHES),
        ]);

        $this->session->flash('success', 'Đã cập nhật và gửi lại yêu cầu hỗ trợ.');
        $this->redirect('support/requests');
    }

    public function clientDelete(): void
    {
        $this->requireLogin();
        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Phiên gửi không hợp lệ. Vui lòng tải lại trang.'], 419);
            return;
        }
        if (!$this->isPost()) $this->json(['success' => false, 'message' => 'Invalid method'], 405);

        $id = (int)($_POST['id'] ?? 0);
        $userId = (int)$this->session->get('user_id');

        $request = $this->supportModel->getById($id);
        if (!$request || $request['user_id'] != $userId) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy yêu cầu hoặc bạn không có quyền xóa.'], 403);
            return;
        }

        if (!in_array($request['status'], ['sent', 'pending_approval', 'rejected'], true)) {
            $this->json(['success' => false, 'message' => 'Không thể xóa yêu cầu ở trạng thái này.'], 422);
            return;
        }

        $ok = $this->supportModel->deleteRequest($id);
        $this->json(['success' => $ok, 'message' => $ok ? 'Đã xóa yêu cầu hỗ trợ.' : 'Không thể xóa yêu cầu.'], $ok ? 200 : 422);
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
        if ($userId && $this->supportModel->hasPending($userId, 'course_registration')) {
            $this->session->flash('error', 'Bạn đã có một yêu cầu đăng ký khóa học đang được xử lý. Nếu muốn thay đổi, vui lòng sử dụng nút sửa trên yêu cầu cũ.');
            $this->redirect('support/requests');
            return;
        }
        if (!$userId) {
            $existing = $this->supportModel->findPendingGuestRegistration($data['email'], $data['phone']);
            if ($existing) {
                $this->supportModel->updateGuestRegistration((int)$existing['id'], array_merge($data, [
                    'guest_name' => $data['name'],
                    'guest_email' => $data['email'],
                    'guest_phone' => $data['phone'],
                ]));
                $this->session->flash('success', 'Đã ghi đè yêu cầu đăng ký học cũ bằng yêu cầu mới.');
                $this->redirect('auth/login');
                return;
            }
        }
        $id = $userId
            ? $this->supportModel->createAuthenticatedRegistration($userId, $data)
            : $this->supportModel->createGuestRegistration(array_merge($data, [
                'guest_name' => $data['name'],
                'guest_email' => $data['email'],
                'guest_phone' => $data['phone'],
            ]));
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
        if ($this->supportModel->hasPending((int)$this->session->get('user_id'), 'class_transfer')) {
            $this->session->flash('error', 'Bạn đã có một yêu cầu chuyển lớp đang được xử lý. Nếu muốn thay đổi, vui lòng sử dụng nút sửa trên yêu cầu cũ.');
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
        
        $layout = 'student';
        if ($role === ROLE_TEACHER) $layout = 'teacher';
        elseif ($role === ROLE_ADMIN || $role === ROLE_MANAGER) $layout = 'admin';

        $this->view('support/requests', [
            'title' => 'Yêu cầu hỗ trợ',
            'requests' => $this->supportModel->getByRequester((int)$this->session->get('user_id')),
            'currentUser' => $this->session->currentUser(),
        ], $layout);
    }

    public function apiRegister(): void
    {
        if (Session::isLoggedIn() && $this->session->get('user_role') === ROLE_TEACHER) {
            $this->json(['success' => false, 'message' => 'Giáo viên không được phép đăng ký khóa học.'], 403);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Phương thức không hợp lệ.'], 405);
            return;
        }

        $userId = $this->session->get('user_id') ? (int)$this->session->get('user_id') : null;
        
        $guestName  = trim($_POST['guest_name'] ?? $_POST['name'] ?? '');
        $guestEmail = trim($_POST['guest_email'] ?? $_POST['email'] ?? '');
        $guestPhone = trim($_POST['guest_phone'] ?? $_POST['phone'] ?? '');
        $courseId   = (int)($_POST['course_id'] ?? 0);
        $shift      = trim($_POST['shift'] ?? $_POST['requested_schedule'] ?? '');

        if ($userId) {
            $user = $this->session->currentUser();
            $guestName  = $user['full_name'] ?? $user['name'] ?? $guestName;
            $guestEmail = $user['email'] ?? $guestEmail;
            $guestPhone = $user['phone'] ?? $guestPhone;
        }

        $course = (new CourseModel())->find($courseId);
        if (!$course || $course['status'] !== 'active') {
            $this->json(['success' => false, 'message' => 'Khóa học không tồn tại hoặc chưa mở đăng ký.'], 422);
            return;
        }

        if ($guestName === '' || ($guestEmail === '' && $guestPhone === '') || $courseId <= 0) {
            $this->json(['success' => false, 'message' => 'Vui lòng nhập đầy đủ họ tên, khóa học và email/số điện thoại.'], 422);
            return;
        }

        if ($userId && $this->supportModel->hasPending($userId, 'course_registration')) {
            $this->json(['success' => false, 'message' => 'Bạn đã có một yêu cầu đăng ký học đang chờ xử lý.'], 422);
            return;
        }

        if (!$userId) {
            $existing = $this->supportModel->findPendingGuestRegistration($guestEmail, $guestPhone);
            if ($existing) {
                $this->supportModel->updateGuestRegistration((int)$existing['id'], [
                    'guest_name' => $guestName,
                    'guest_email' => $guestEmail,
                    'guest_phone' => $guestPhone,
                    'course_id' => $courseId,
                    'requested_schedule' => $shift,
                    'reason' => 'Đăng ký học từ footer',
                    'title' => 'Yêu cầu đăng ký học',
                ]);
                $this->json(['success' => true, 'message' => 'Đăng ký thành công! Đã cập nhật yêu cầu cũ của bạn.']);
                return;
            }
        }

        $data = [
            'guest_name' => $guestName,
            'guest_email' => $guestEmail,
            'guest_phone' => $guestPhone,
            'course_id' => $courseId,
            'requested_schedule' => $shift,
            'reason' => 'Đăng ký học từ footer',
            'title' => 'Yêu cầu đăng ký học',
        ];

        $id = $userId
            ? $this->supportModel->createAuthenticatedRegistration($userId, $data)
            : $this->supportModel->createGuestRegistration($data);

        if ($id > 0) {
            $this->json(['success' => true, 'message' => 'Đăng ký thành công! Trung tâm sẽ liên hệ lại sớm.']);
        } else {
            $this->json(['success' => false, 'message' => 'Không thể gửi yêu cầu đăng ký học.'], 500);
        }
    }
}
