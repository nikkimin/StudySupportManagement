<?php

class SupportRequestModel extends Model
{
    protected string $table = 'support_requests';

    public function createRequest(?int $userId, string $title, string $content, string $requestType = 'support', array $extra = []): int
    {
        $guestName = $extra['guest_name'] ?? null;
        $guestEmail = $extra['guest_email'] ?? null;
        $guestPhone = $extra['guest_phone'] ?? null;
        $courseId = $extra['course_id'] ?? null;
        $shift = $extra['shift'] ?? null;
        $reason = $extra['reason'] ?? null;

        $this->db->execute(
            "INSERT INTO support_requests 
            (user_id, title, content, request_type, guest_name, guest_email, guest_phone, course_id, shift, reason) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [$userId, $title, $content, $requestType, $guestName, $guestEmail, $guestPhone, $courseId, $shift, $reason]
    public function createRequest(int $userId, string $title, string $content): int
    {
        $this->db->execute(
            "INSERT INTO support_requests (user_id, title, content) VALUES (?, ?, ?)",
            [$userId, $title, $content]
        );
        return (int) $this->db->lastInsertId();
    }

    public function getById(int $id): ?array
    {
        return $this->db->queryOne(
            "SELECT * FROM support_requests WHERE id = ?",
            [$id]
        );
    }

    public function getAllWithUser(string $sort = 'DESC'): array
    {
        // Chỉ cho phép ASC hoặc DESC để tránh SQL injection
        $direction = strtoupper($sort) === 'ASC' ? 'ASC' : 'DESC';

        return $this->db->query(
            "SELECT sr.*, u.full_name, u.email, u.role
             FROM support_requests sr
             LEFT JOIN users u ON sr.user_id = u.id
             JOIN users u ON sr.user_id = u.id
             ORDER BY sr.created_at {$direction}"
        );
    }

    public function markCompleted(int $id): bool
    {
        return (bool) $this->db->execute(
            "UPDATE support_requests SET status = 'completed' WHERE id = ?",
            [$id]
        );
    }

    public function deleteRequest(int $id): bool
    {
        return (bool) $this->db->execute(
            "DELETE FROM support_requests WHERE id = ?",
            [$id]
        );
    }
}
