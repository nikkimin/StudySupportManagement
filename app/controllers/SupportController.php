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
            'leave_request' => 'Xin nghỉ học',
            'other' => 'Khác',
        ];
        
        $roleMapping = [
            'guest' => ['course_registration', 'account_support', 'error_report'],
            ROLE_STUDENT => ['class_transfer', 'course_registration', 'account_support', 'error_report', 'contract_support', 'feedback', 'leave_request', 'other'],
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
            'leave_request' => 'Xin nghỉ học',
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

        $newReqId = $this->supportModel->createGeneral($userId, [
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

        audit_log(
            'SUPPORT_CREATE',
            'Support',
            "Gửi yêu cầu hỗ trợ mới: {$title} (Loại: {$requestType})",
            'SupportRequest',
            (string)$newReqId,
            null,
            ['type' => $requestType, 'title' => $title, 'content' => truncate($content, 100)],
            $userId ?: null,
            $userId ? ($this->session->currentUser()['full_name'] ?? null) : $guestName,
            $role
        );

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
            $_SESSION['_old_input'] = $_POST;
            $this->redirect('support/edit?id=' . $id);
            return;
        }

        // Kiểm tra tính hợp lệ của tệp đính kèm
        $fileError = $this->validateUploadedFiles();
        if ($fileError) {
            $this->session->flash('error', $fileError);
            $_SESSION['_old_input'] = $_POST;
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

        if ($requestType === 'class_transfer') {
            if (!$currentClassId) {
                $this->session->flash('error', 'Vui lòng chọn lớp học đang theo học.');
                $_SESSION['_old_input'] = $_POST;
                $this->redirect('support/edit?id=' . $id);
                return;
            }
            $enrollment = (new EnrollmentModel())->getCourseDetail($userId, $currentClassId);
            if (!$enrollment) {
                $this->session->flash('error', 'bạn chỉ được yêu cầu chuyển từ lớp đang học.');
                $_SESSION['_old_input'] = $_POST;
                $this->redirect('support/edit?id=' . $id);
                return;
            }
            $courseId = (int)$enrollment['course_id'];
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

    private function validateUploadedFiles(): ?string
    {
        if (empty($_FILES['attachments']['name']) || !is_array($_FILES['attachments']['name'])) {
            return null;
        }
        
        $filesCount = 0;
        foreach ($_FILES['attachments']['name'] as $name) {
            if (!empty($name)) {
                $filesCount++;
            }
        }
        
        if ($filesCount === 0) {
            return null;
        }
        
        if ($filesCount > 5) {
            return 'Vui lòng tải lên tối đa 5 tệp tin đính kèm.';
        }
        
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'pdf', 'doc', 'docx'];
        $allowedMime = [
            'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'], 'png' => ['image/png'], 'webp' => ['image/webp'],
            'pdf' => ['application/pdf'], 'doc' => ['application/msword'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/x-zip-compressed'],
        ];
        
        foreach ($_FILES['attachments']['name'] as $index => $name) {
            if (empty($name)) {
                continue;
            }
            
            if ($_FILES['attachments']['error'][$index] !== UPLOAD_ERR_OK) {
                return 'Có lỗi xảy ra khi tải lên tệp ' . htmlspecialchars($name) . '.';
            }
            
            if ($_FILES['attachments']['size'][$index] > 10 * 1024 * 1024) {
                return 'Tệp tin ' . htmlspecialchars($name) . ' vượt quá dung lượng tối đa cho phép (10MB).';
            }
            
            $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($extension, $allowed, true)) {
                return 'Định dạng tệp ' . htmlspecialchars($name) . ' không hợp lệ. Chỉ chấp nhận tệp hình ảnh, pdf, word.';
            }
            
            // Double check MIME-type
            $tmpFile = $_FILES['attachments']['tmp_name'][$index];
            if (file_exists($tmpFile)) {
                $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmpFile);
                if (!in_array($mime, $allowedMime[$extension] ?? [], true)) {
                    return 'Kiểu nội dung tệp ' . htmlspecialchars($name) . ' không khớp với định dạng đuôi tệp.';
                }
            }
        }
        
        return null;
    }

    private function uploadSupportFiles(): array
    {
        if (empty($_FILES['attachments']['name']) || !is_array($_FILES['attachments']['name'])) return [];
        $paths = [];
        $dir = PUBLIC_PATH . '/uploads/support/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        foreach ($_FILES['attachments']['name'] as $index => $name) {
            if (empty($name) || $_FILES['attachments']['error'][$index] !== UPLOAD_ERR_OK) continue;
            $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $filename = bin2hex(random_bytes(12)) . '.' . $extension;
            if (move_uploaded_file($_FILES['attachments']['tmp_name'][$index], $dir . $filename)) {
                $paths[] = 'uploads/support/' . $filename;
            }
        }
        return $paths;
    }

    public function courseRegistrationForm(): void
    {
        if (Session::isLoggedIn() && $this->session->get('user_role') === ROLE_TEACHER) {
            $this->abort(403, 'Giáo viên không được phép đăng ký khóa học.');
        }
        $courses = (new CourseModel())->getActive();
        
        $old = $_SESSION['_old_input'] ?? [];
        unset($_SESSION['_old_input']);

        $currentUser = $this->session->currentUser() ?: [];
        if (!empty($old)) {
            $currentUser = array_merge($currentUser, $old);
        }

        $this->view('support/course_registration', [
            'title' => 'Đăng ký học',
            'courses' => $courses,
            'currentUser' => $currentUser,
            'selectedCourseId' => (int)($old['course_id'] ?? $_GET['course_id'] ?? 0),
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
            $_SESSION['_old_input'] = $_POST;
            $this->redirect('course-registration');
            return;
        }

        if (!$userId) {
            if ($data['name'] === '' || $data['email'] === '' || $data['phone'] === '') {
                $this->session->flash('error', 'Vui lòng nhập đầy đủ họ tên, email và số điện thoại.');
                $_SESSION['_old_input'] = $_POST;
                $this->redirect('course-registration');
                return;
            }
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $this->session->flash('error', 'Email không đúng định dạng.');
                $_SESSION['_old_input'] = $_POST;
                $this->redirect('course-registration');
                return;
            }
        } else {
            if ($data['name'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL) || $data['course_id'] <= 0) {
                $this->session->flash('error', 'Vui lòng nhập họ tên, email hợp lệ và chọn khóa học.');
                $_SESSION['_old_input'] = $_POST;
                $this->redirect('course-registration');
                return;
            }
        }

        if ($userId && $this->supportModel->hasPending($userId, 'course_registration')) {
            $this->session->flash('error', 'bạn đã có một yêu cầu đang được xử lý. Nếu muốn thay đổi, vui lòng sử dụng nút sửa trên yêu cầu cũ.');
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
                $_SESSION['registered_guest_name']  = $data['name'];
                $_SESSION['registered_course_name'] = $course['name'] ?? '';
                $_SESSION['registered_phone']       = $data['phone'];
                $_SESSION['registered_email']       = $data['email'];
                $this->session->flash('success', 'Đã ghi đè yêu cầu đăng ký học cũ bằng yêu cầu mới.');
                $this->redirect('support/thank-you');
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

        if (!$userId) {
            $_SESSION['registered_guest_name']  = $data['name'];
            $_SESSION['registered_course_name'] = $course['name'] ?? '';
            $_SESSION['registered_phone']       = $data['phone'];
            $_SESSION['registered_email']       = $data['email'];
            $this->session->flash('success', 'Đã gửi yêu cầu đăng ký học. Trung tâm sẽ phản hồi sau khi xét duyệt.');
            $this->redirect('support/thank-you');
            return;
        }

        $this->session->flash('success', 'Đã gửi yêu cầu đăng ký học. Trung tâm sẽ phản hồi sau khi xét duyệt.');
        $this->redirect('support/requests');
    }

    /**
     * GET /support/thank-you
     * Màn hình cảm ơn sau khi khách gửi form đăng ký tư vấn thành công
     */
    public function thankYou(): void
    {
        $courseName = $_SESSION['registered_course_name'] ?? '';
        $guestName  = $_SESSION['registered_guest_name'] ?? '';
        $phone      = $_SESSION['registered_phone'] ?? '';
        $email      = $_SESSION['registered_email'] ?? '';

        $this->view('support/thank_you', [
            'title'      => 'Đăng ký tư vấn thành công | English Center',
            'courseName' => $courseName,
            'guestName'  => $guestName,
            'phone'      => $phone,
            'email'      => $email,
        ], Session::isLoggedIn() ? 'student' : 'auth');
    }

    public function classTransferForm(): void
    {
        $this->requireRole(ROLE_STUDENT);
        $studentId = (int)$this->session->get('user_id');
        $enrollments = (new EnrollmentModel())->getCoursesWithClass($studentId);
        
        $old = $_SESSION['_old_input'] ?? [];
        unset($_SESSION['_old_input']);

        $this->view('support/class_transfer', [
            'title' => 'Yêu cầu chuyển lớp',
            'enrollments' => $enrollments,
            'request' => $old,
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

        if (!$currentClassId) {
            $this->session->flash('error', 'bạn chỉ được yêu cầu chuyển từ lớp đang học.');
            $_SESSION['_old_input'] = $_POST;
            $this->redirect('student/class-transfer');
            return;
        }

        $enrollment = (new EnrollmentModel())->getCourseDetail((int)$this->session->get('user_id'), $currentClassId);
        if (!$enrollment) {
            $this->session->flash('error', 'bạn chỉ được yêu cầu chuyển từ lớp đang học.');
            $_SESSION['_old_input'] = $_POST;
            $this->redirect('student/class-transfer');
            return;
        }

        if ($this->supportModel->hasPending((int)$this->session->get('user_id'), 'class_transfer')) {
            $this->session->flash('error', 'bạn đã có một yêu cầu đang được xử lý. Nếu muốn thay đổi, vui lòng sử dụng nút sửa trên yêu cầu cũ.');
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

    protected function verifyCsrf(?string $token = null): bool
    {
        return parent::verifyCsrf($token);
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
        }
        if (!$userId) {
            if ($guestName === '' || $guestEmail === '' || $guestPhone === '' || $courseId <= 0) {
                $this->json(['success' => false, 'message' => 'Vui lòng nhập đầy đủ họ tên, email, số điện thoại và chọn khóa học.'], 422);
                return;
            }
            if (!filter_var($guestEmail, FILTER_VALIDATE_EMAIL)) {
                $this->json(['success' => false, 'message' => 'Email không đúng định dạng.'], 422);
                return;
            }
        } else {
            if ($guestName === '' || ($guestEmail === '' && $guestPhone === '') || $courseId <= 0) {
                $this->json(['success' => false, 'message' => 'Vui lòng nhập đầy đủ họ tên, khóa học và email/số điện thoại.'], 422);
                return;
            }
        }

        if ($userId && $this->supportModel->hasPending($userId, 'course_registration')) {
            $this->json(['success' => false, 'message' => 'bạn đã có một yêu cầu đang được xử lý. Nếu muốn thay đổi, vui lòng sử dụng nút sửa trên yêu cầu cũ.'], 422);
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
