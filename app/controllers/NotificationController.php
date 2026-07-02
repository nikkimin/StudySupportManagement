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

        // Format thời gian hiển thị thân thiện
        foreach ($notifications as &$n) {
            $n['time_ago'] = $this->timeAgo($n['created_at']);
        }
        unset($n);

        $this->json([
            'success'       => true,
            'unread_count'  => $unreadCount,
            'notifications' => $notifications,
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
