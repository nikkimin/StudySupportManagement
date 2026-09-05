<?php

class ReminderController extends Controller
{
    private NotificationModel $notificationModel;
    private UserModel $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->notificationModel = new NotificationModel();
        $this->userModel = new UserModel();
    }

    /**
     * Gửi nhắc nhở khẩn cấp từ Admin/Manager đến Giáo viên
     */
    public function send(): void
    {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Phương thức không được hỗ trợ'], 405);
            return;
        }

        // Nhận dữ liệu từ POST hoặc JSON input
        $teacherId = (int) ($this->input('teacher_id') ?? 0);
        $type      = trim((string) ($this->input('type') ?? 'general'));
        $title     = trim((string) ($this->input('title') ?? ''));
        $content   = trim((string) ($this->input('content') ?? ''));
        $linkUrl   = trim((string) ($this->input('link_url') ?? ''));

        // Hỗ trợ nếu gửi dạng JSON payload
        if ($teacherId === 0 && empty($title)) {
            $raw = file_get_contents('php://input');
            if ($raw) {
                $jsonData = json_decode($raw, true);
                if (is_array($jsonData)) {
                    $teacherId = (int) ($jsonData['teacher_id'] ?? 0);
                    $type      = trim((string) ($jsonData['type'] ?? 'general'));
                    $title     = trim((string) ($jsonData['title'] ?? ''));
                    $content   = trim((string) ($jsonData['content'] ?? ''));
                    $linkUrl   = trim((string) ($jsonData['link_url'] ?? ''));
                }
            }
        }

        if ($teacherId <= 0 || empty($title) || empty($content)) {
            $this->json(['success' => false, 'message' => 'Dữ liệu nhắc nhở không hợp lệ (thiếu giáo viên, tiêu đề hoặc nội dung).'], 400);
            return;
        }

        // Kiểm tra giáo viên tồn tại
        $teacher = $this->userModel->find($teacherId);
        if (!$teacher || $teacher['role'] !== ROLE_TEACHER) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy thông tin Giáo viên được chỉ định.'], 404);
            return;
        }

        $currentUser = $this->session->currentUser();
        $senderId    = (int) $currentUser['id'];

        $notifId = $this->notificationModel->sendReminder(
            $teacherId,
            $senderId,
            $type,
            $title,
            $content,
            !empty($linkUrl) ? $linkUrl : null
        );

        if (!$notifId) {
            $this->json(['success' => false, 'message' => 'Lỗi hệ thống khi lưu nhắc nhở.'], 500);
            return;
        }

        // Ghi nhật ký kiểm toán
        audit_log(
            'SEND_REMINDER',
            'reminders',
            "Gửi nhắc nhở khẩn cấp cho GV {$teacher['full_name']} (#{$teacherId}): {$title}",
            'user_notifications',
            (string) $notifId,
            null,
            [
                'teacher_id'   => $teacherId,
                'teacher_name' => $teacher['full_name'],
                'type'         => $type,
                'title'        => $title,
                'content'      => $content,
                'link_url'     => $linkUrl
            ]
        );

        $this->json([
            'success' => true,
            'message' => 'Đã gửi nhắc nhở khẩn cấp thành công đến GV ' . htmlspecialchars($teacher['full_name']) . '!'
        ]);
    }
}
