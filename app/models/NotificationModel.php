<?php
/**
 * NotificationModel – CRUD thông báo hệ thống
 *
 * Types:
 *  new_lesson           → học sinh nhận khi GV tạo bài học mới
 *  new_quiz             → học sinh nhận khi GV tạo bài kiểm tra mới
 *  new_assignment       → học sinh nhận khi GV tạo bài tập mới
 *  assignment_submitted → giáo viên nhận khi học sinh nộp bài tập
 *  quiz_submitted       → giáo viên nhận khi học sinh nộp quiz writing
 *  quiz_graded          → học sinh nhận khi giáo viên chấm bài writing
 */
class NotificationModel extends Model
{
    protected string $table = 'notifications';

    // ─── Tạo thông báo ────────────────────────────────────────────

    /**
     * Tạo 1 thông báo cho 1 user.
     */
    public function createNotification(
        int    $userId,
        string $type,
        string $title,
        string $message = '',
        string $link    = ''
    ): int {
        return (int) $this->db->execute(
            "INSERT INTO notifications (user_id, type, title, message, link)
             VALUES (?, ?, ?, ?, ?)",
            [$userId, $type, $title, $message ?: null, $link ?: null]
        );
    }

    /**
     * Tạo thông báo hàng loạt cho nhiều user cùng lúc.
     * Dùng cho trường hợp: tạo bài học mới → thông báo tất cả học sinh trong lớp.
     *
     * @param int[]  $userIds  Danh sách user_id nhận thông báo
     */
    public function createBulk(
        array  $userIds,
        string $type,
        string $title,
        string $message = '',
        string $link    = ''
    ): void {
        if (empty($userIds)) return;

        $now     = date('Y-m-d H:i:s');
        $msgVal  = $message ?: null;
        $linkVal = $link    ?: null;

        // Build batch INSERT để tối ưu performance
        $placeholders = implode(',', array_fill(0, count($userIds), '(?,?,?,?,?,?)'));
        $params = [];
        foreach ($userIds as $uid) {
            $params[] = (int) $uid;
            $params[] = $type;
            $params[] = $title;
            $params[] = $msgVal;
            $params[] = $linkVal;
            $params[] = $now;
        }

        $this->db->execute(
            "INSERT INTO notifications (user_id, type, title, message, link, created_at)
             VALUES {$placeholders}",
            $params
        );
    }

    // ─── Đọc thông báo ────────────────────────────────────────────

    /**
     * Lấy danh sách thông báo gần đây (đọc + chưa đọc) của 1 user.
     */
    public function getRecent(int $userId, int $limit = 20): array
    {
        return $this->db->query(
            "SELECT * FROM notifications
             WHERE user_id = ?
             ORDER BY created_at DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Lấy thông báo chưa đọc của 1 user.
     */
    public function getUnread(int $userId, int $limit = 20): array
    {
        return $this->db->query(
            "SELECT * FROM notifications
             WHERE user_id = ? AND is_read = 0
             ORDER BY created_at DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Đếm số thông báo chưa đọc (dùng cho badge trên icon chuông).
     */
    public function countUnread(int $userId): int
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*) AS cnt FROM notifications
             WHERE user_id = ? AND is_read = 0",
            [$userId]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    // ─── Đánh dấu đã đọc ──────────────────────────────────────────

    /**
     * Đánh dấu 1 thông báo là đã đọc (chỉ cho phép user sở hữu thông báo đó).
     */
    public function markAsRead(int $notifId, int $userId): void
    {
        $this->db->execute(
            "UPDATE notifications SET is_read = 1
             WHERE id = ? AND user_id = ?",
            [$notifId, $userId]
        );
    }

    /**
     * Đánh dấu tất cả thông báo chưa đọc của 1 user là đã đọc.
     */
    public function markAllAsRead(int $userId): void
    {
        $this->db->execute(
            "UPDATE notifications SET is_read = 1
             WHERE user_id = ? AND is_read = 0",
            [$userId]
        );
    }

    // ─── Xóa thông báo ────────────────────────────────────────────

    /**
     * Xóa 1 thông báo
     */
    public function deleteNotification(int $notifId, int $userId): bool
    {
        return (bool) $this->db->execute(
            "DELETE FROM notifications WHERE id = ? AND user_id = ?",
            [$notifId, $userId]
        );
    }

    /**
     * Lấy 1 thông báo
     */
    public function getById(int $notifId): ?array
    {
        return $this->db->queryOne(
            "SELECT * FROM notifications WHERE id = ?",
            [$notifId]
        );
    }

    // ─── Dọn dẹp ──────────────────────────────────────────────────

    /**
     * Xóa thông báo đã đọc cũ hơn $days ngày.
     * Có thể gọi định kỳ để giữ bảng gọn.
     */
    public function purgeOld(int $days = 30): void
    {
        $this->db->execute(
            "DELETE FROM notifications
             WHERE is_read = 1
               AND created_at < DATE_SUB(NOW(), INTERVAL ? DAY)",
            [$days]
        );
    }

    // ─── Helper lấy học sinh theo lớp ─────────────────────────────

    /**
     * Lấy danh sách student_id đang active trong 1 lớp học.
     * Dùng để gửi thông báo hàng loạt khi GV tạo bài học / quiz mới.
     *
     * @return int[]
     */
    public function getStudentIdsByClass(int $classId): array
    {
        $rows = $this->db->query(
            "SELECT e.student_id
             FROM enrollments e
             WHERE e.class_id = ? AND e.status = 'active'",
            [$classId]
        );
        return array_column($rows, 'student_id');
    }

    /**
     * Lấy teacher_id của 1 lớp (để gửi thông báo khi học sinh nộp bài).
     */
    public function getTeacherIdByClass(int $classId): ?int
    {
        $row = $this->db->queryOne(
            "SELECT teacher_id FROM classes WHERE id = ?",
            [$classId]
        );
        return $row ? (int) $row['teacher_id'] : null;
    }
}
