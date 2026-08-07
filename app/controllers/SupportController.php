<?php

class SupportController extends Controller
{
    private SupportRequestModel $supportModel;
    private NotificationModel $notifModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->supportModel = new SupportRequestModel();
        $this->notifModel = new NotificationModel();
    }

    /**
     * GET /support/show?id=...
     * Hiển thị chi tiết báo cáo lỗi cho User
     */
    public function show(): void
    {
        $id = (int)($_GET['id'] ?? 0);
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

        // Tạo thông báo cho chính user đó, với type 'support'
        $this->notifModel->createNotification(
            $userId,
            'support',
            'Đã gửi báo cáo lỗi',
            'Yêu cầu hỗ trợ của bạn đang được xử lý.',
            url("support/show?id={$requestId}")
        );

        // Tạo thông báo cho tất cả admin
        require_once APP_PATH . '/models/UserModel.php';
        $userModel = new UserModel();
        $admins = $userModel->getByRole('admin');
        if (!empty($admins)) {
            $adminIds = array_column($admins, 'id');
            $this->notifModel->createBulk(
                $adminIds,
                'support',
                'Yêu cầu hỗ trợ mới',
                'Có một yêu cầu hỗ trợ mới cần xử lý.',
                url("admin/support")
            );
        }

        $this->json([
            'success' => true,
            'message' => 'Gửi báo cáo lỗi thành công! Vui lòng kiểm tra thông báo.'
        ]);
    }
}
