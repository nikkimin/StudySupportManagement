<?php

class NotificationModel extends Model
{
    protected string $table = 'user_notifications';

    /**
     * Gửi một thông báo / nhắc nhở cho người dùng
     */
    public function sendReminder(
        int $userId,
        int $senderId,
        string $type,
        string $title,
        string $content,
        ?string $linkUrl = null
    ): int {
        $data = [
            'user_id'    => $userId,
            'sender_id'  => $senderId,
            'type'       => $type,
            'title'      => $title,
            'content'    => $content,
            'link_url'   => $linkUrl,
            'is_read'    => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        return (int) $this->create($data);
    }

    /**
     * Lấy danh sách nhắc nhở chưa đọc của giáo viên
     */
    public function getUnreadByTeacher(int $teacherId): array
    {
        return $this->getUnreadByUser($teacherId);
    }

    /**
     * Lấy danh sách thông báo chưa đọc của một người dùng bất kỳ (học sinh, giáo viên, etc.)
     */
    public function getUnreadByUser(int $userId, ?string $type = null): array
    {
        $sql = "SELECT n.*, u.full_name AS sender_name, u.role AS sender_role
                FROM `{$this->table}` n
                LEFT JOIN `users` u ON n.sender_id = u.id
                WHERE n.user_id = ? AND n.is_read = 0";
        $params = [$userId];

        if ($type !== null) {
            $sql .= " AND n.type = ?";
            $params[] = $type;
        }

        $sql .= " ORDER BY n.created_at DESC";

        return $this->db->query($sql, $params);
    }

    /**
     * Lấy các nhắc nhở gần đây (kể cả đã đọc)
     */
    public function getRecentByTeacher(int $teacherId, int $limit = 5): array
    {
        return $this->getRecentByUser($teacherId, $limit);
    }

    /**
     * Lấy các thông báo gần đây của người dùng
     */
    public function getRecentByUser(int $userId, int $limit = 5): array
    {
        return $this->db->query(
            "SELECT n.*, u.full_name AS sender_name, u.role AS sender_role
             FROM `{$this->table}` n
             LEFT JOIN `users` u ON n.sender_id = u.id
             WHERE n.user_id = ?
             ORDER BY n.created_at DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Đánh dấu 1 thông báo là đã đọc
     */
    public function markAsRead(int $notificationId, int $userId): bool
    {
        return $this->db->execute(
            "UPDATE `{$this->table}` SET `is_read` = 1 WHERE `id` = ? AND `user_id` = ?",
            [$notificationId, $userId]
        );
    }

    /**
     * Đánh dấu tất cả thông báo của user là đã đọc
     */
    public function markAllAsRead(int $userId): bool
    {
        return $this->db->execute(
            "UPDATE `{$this->table}` SET `is_read` = 1 WHERE `user_id` = ?",
            [$userId]
        );
    }
}
