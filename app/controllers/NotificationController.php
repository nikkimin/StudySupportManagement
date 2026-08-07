<?php
/**
 * NotificationController – API endpoints cho hệ thống thông báo
 *
 * Routes:
 *  GET  api/notifications           → index()      : Lấy danh sách thông báo gần đây + unread count
 *  POST api/notifications/read      → markRead()   : Đánh dấu 1 thông báo đã đọc
 *  POST api/notifications/read-all  → markAllRead(): Đánh dấu tất cả đã đọc
 */
class NotificationController extends Controller
{
    private NotificationModel $notifModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->notifModel = new NotificationModel();
    }

    /**
     * GET api/notifications
     * Trả về JSON: { unread_count, notifications[] }
     */
    public function index(): void
    {
        $userId = (int) $this->session->get('user_id');
        $notifications = $this->notifModel->getRecent($userId, 20);
        $unreadCount   = $this->notifModel->countUnread($userId);

        require_once 'app/models/SupportRequestModel.php';
        $supportModel = new SupportRequestModel();

        // Format thời gian hiển thị thân thiện và kiểm tra quyền xóa
        foreach ($notifications as &$n) {
            $n['time_ago'] = $this->timeAgo($n['created_at']);
            
            // Mặc định tất cả đều xóa được
            $n['is_deletable'] = true;
            
            // Nếu là thông báo support, kiểm tra trạng thái
            if ($n['type'] === 'support' && !empty($n['link'])) {
                // Link có dạng: /support/show?id=123 hoặc tương tự, lấy id
                preg_match('/id=(\d+)/', $n['link'], $matches);
                if (!empty($matches[1])) {
                    $supportId = (int)$matches[1];
                    $supportReq = $supportModel->getById($supportId);
                    if ($supportReq && $supportReq['status'] !== 'completed') {
                        $n['is_deletable'] = false;
                    }
                }
            }
        }
        unset($n);

        $this->json([
            'success'       => true,
            'unread_count'  => $unreadCount,
            'notifications' => $notifications,
        ]);
    }

    /**
     * POST api/notifications/delete
     * Xóa 1 thông báo
     */
    public function delete(): void
    {
        $userId  = (int) $this->session->get('user_id');
        $notifId = (int) ($_POST['id'] ?? 0);

        if ($notifId <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid ID'], 400);
            return;
        }

        $notif = $this->notifModel->getById($notifId);
        if (!$notif || $notif['user_id'] != $userId) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy thông báo'], 404);
            return;
        }

        // Kiểm tra quyền xóa nếu là support
        if ($notif['type'] === 'support' && !empty($notif['link'])) {
            require_once 'app/models/SupportRequestModel.php';
            $supportModel = new SupportRequestModel();
            preg_match('/id=(\d+)/', $notif['link'], $matches);
            if (!empty($matches[1])) {
                $supportId = (int)$matches[1];
                $supportReq = $supportModel->getById($supportId);
                if ($supportReq && $supportReq['status'] !== 'completed') {
                    $this->json(['success' => false, 'message' => 'Không thể xóa yêu cầu hỗ trợ chưa hoàn thành'], 403);
                    return;
                }
            }
        }

        $this->notifModel->deleteNotification($notifId, $userId);
        $unreadCount = $this->notifModel->countUnread($userId);

        $this->json([
            'success'      => true,
            'unread_count' => $unreadCount,
            'message'      => 'Đã xóa thông báo'
        ]);
    }

    /**
     * POST api/notifications/read
     * Body: { id: int }
     * Đánh dấu 1 thông báo đã đọc.
     */
    public function markRead(): void
    {
        $userId  = (int) $this->session->get('user_id');
        $notifId = (int) ($_POST['id'] ?? 0);

        if ($notifId <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid ID'], 400);
            return;
        }

        $this->notifModel->markAsRead($notifId, $userId);
        $unreadCount = $this->notifModel->countUnread($userId);

        $this->json([
            'success'      => true,
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * POST api/notifications/read-all
     * Đánh dấu tất cả thông báo của user hiện tại là đã đọc.
     */
    public function markAllRead(): void
    {
        $userId = (int) $this->session->get('user_id');
        $this->notifModel->markAllAsRead($userId);

        $this->json([
            'success'      => true,
            'unread_count' => 0,
        ]);
    }

    // ─── Helper ───────────────────────────────────────────────────

    /**
     * Chuyển datetime thành chuỗi "X phút trước", "X giờ trước", v.v.
     */
    private function timeAgo(string $datetime): string
    {
        $diff = time() - strtotime($datetime);

        if ($diff < 60)       return 'Vừa xong';
        if ($diff < 3600)     return floor($diff / 60) . ' phút trước';
        if ($diff < 86400)    return floor($diff / 3600) . ' giờ trước';
        if ($diff < 604800)   return floor($diff / 86400) . ' ngày trước';
        return date('d/m/Y', strtotime($datetime));
    }
}
