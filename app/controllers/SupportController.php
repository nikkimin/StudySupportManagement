<?php

class SupportController extends Controller
{
    private SupportRequestModel $supportModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->supportModel = new SupportRequestModel();
    }

    /**
     * GET /support/show?id=...
     * Hiển thị chi tiết báo cáo lỗi cho User
     */
    public function show(): void
    {
        $this->requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $this->session->flash('error', 'ID yêu cầu hỗ trợ không hợp lệ.');
            $this->redirect('');
            return;
        }

        $userId = (int)$this->session->get('user_id');

        $request = $this->supportModel->getById($id);
        if (!$request || $request['user_id'] != $userId) {
            $this->session->flash('error', 'Không tìm thấy yêu cầu hỗ trợ hoặc bạn không có quyền xem.');
            $this->redirect('');
            return;
        }

        $this->view('support/show', [
            'title' => 'Chi tiết yêu cầu hỗ trợ',
            'request' => $request
        ]);
    }

    /**
     * POST /api/support/submit
     * Gửi yêu cầu hỗ trợ từ Teacher / Student
     */
    public function submit(): void
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid method'], 405);
            return;
        }

        $userId = (int)$this->session->get('user_id');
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

    /**
     * POST /api/support/register
     * Guest (or logged in user) registers for a course
     */
    public function registerCourse(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid method'], 405);
            return;
        }

        $userId = $this->session->get('user_id') ? (int)$this->session->get('user_id') : null;
        
        $guestName = trim($_POST['guest_name'] ?? '');
        $guestEmail = trim($_POST['guest_email'] ?? '');
        $guestPhone = trim($_POST['guest_phone'] ?? '');
        $courseId = (int)($_POST['course_id'] ?? 0);
        $shift = trim($_POST['shift'] ?? '');

        if (!$userId && (empty($guestName) || empty($guestEmail) || empty($guestPhone))) {
            $this->json(['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin cá nhân.']);
            return;
        }

        if (!$courseId || empty($shift)) {
            $this->json(['success' => false, 'message' => 'Vui lòng chọn khóa học và ca học.']);
            return;
        }

        $title = "Đăng ký học khóa học ID: " . $courseId;
        $content = "Học viên đăng ký mới khóa học ID: {$courseId}, Ca học: {$shift}.";
        
        $extra = [
            'guest_name' => $userId ? null : $guestName,
            'guest_email' => $userId ? null : $guestEmail,
            'guest_phone' => $userId ? null : $guestPhone,
            'course_id' => $courseId,
            'shift' => $shift
        ];

        $requestId = $this->supportModel->createRequest($userId, $title, $content, 'course_registration', $extra);

        $this->json([
            'success' => true,
            'message' => 'Gửi yêu cầu đăng ký học thành công! Trung tâm sẽ liên hệ với bạn sớm.'
        ]);
    }

    /**
     * POST /api/support/transfer-class
     * Student requests class transfer
     */
    public function transferClass(): void
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid method'], 405);
            return;
        }

        $userId = (int)$this->session->get('user_id');
        $shift = trim($_POST['shift'] ?? '');
        $reason = trim($_POST['reason'] ?? '');

        if (empty($shift) || empty($reason)) {
            $this->json(['success' => false, 'message' => 'Vui lòng chọn ca học mong muốn và nhập lý do.']);
            return;
        }

        $title = "Yêu cầu chuyển lớp";
        $content = "Học viên muốn chuyển sang ca học: {$shift}. Lý do: {$reason}";

        $extra = [
            'shift' => $shift,
            'reason' => $reason
        ];

        $requestId = $this->supportModel->createRequest($userId, $title, $content, 'class_transfer', $extra);

        $this->json([
            'success' => true,
            'message' => 'Gửi yêu cầu chuyển lớp thành công!'
        ]);
    }
}
