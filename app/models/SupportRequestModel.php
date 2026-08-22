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
            "INSERT INTO support_requests (user_id, title, content, request_type, category) VALUES (?, ?, ?, 'system', 'system')",
            [$userId, $title, $content]
        );
        return (int) $this->db->lastInsertId();
    }

    public function createGuestRegistration(array $data): int
    {
        return $this->insertRegistration(null, $data);
    }

    public function createAuthenticatedRegistration(int $userId, array $data): int
    {
        return $this->insertRegistration($userId, $data);
    }

    public function createClassTransfer(int $userId, array $data): int
    {
        $title = trim((string)($data['title'] ?? 'Yêu cầu chuyển lớp'));
        $reason = trim((string)($data['reason'] ?? ''));
        $this->db->execute(
            "INSERT INTO support_requests
                     (user_id, title, content, reason, request_type, category, course_id, current_class_id, requested_schedule)
                 VALUES (?, ?, ?, ?, 'class_transfer', 'training', ?, ?, ?)",
                [$userId, $title, $reason, $reason, $data['course_id'] ?? null,
                 $data['current_class_id'] ?? null, $data['requested_schedule'] ?? null]
        );
        return (int)$this->db->lastInsertId();
    }

    public function createGeneral(int $userId, array $data): int
    {
        $this->db->execute(
            "INSERT INTO support_requests
                (user_id, title, content, reason, request_type, category,
                 page_url, device_info, contract_reference, attachments)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [$userId, $data['title'], $data['content'], $data['content'], $data['request_type'],
             $data['category'], $data['page_url'] ?? null, $data['device_info'] ?? null,
             $data['contract_reference'] ?? null, $data['attachments'] ?? null]
        );
        return (int)$this->db->lastInsertId();
    }

    private function insertRegistration(?int $userId, array $data): int
    {
        $name = trim((string)($data['guest_name'] ?? $data['name'] ?? ''));
        $email = trim((string)($data['guest_email'] ?? $data['email'] ?? ''));
        $phone = trim((string)($data['guest_phone'] ?? $data['phone'] ?? ''));
        $reason = trim((string)($data['reason'] ?? $data['content'] ?? ''));
        $title = trim((string)($data['title'] ?? 'Yêu cầu đăng ký học'));

        $this->db->execute(
            "INSERT INTO support_requests
                (user_id, title, content, reason, request_type, category,
                 guest_name, guest_email, guest_phone, course_id, requested_schedule)
             VALUES (?, ?, ?, ?, 'course_registration', 'training', ?, ?, ?, ?, ?)",
            [$userId, $title, $reason, $reason, $name, $email, $phone,
             $data['course_id'] ?? null, $data['requested_schedule'] ?? null]
        );
        return (int)$this->db->lastInsertId();
    }

    public function getById(int $id): ?array
    {
        return $this->db->queryOne(
            "SELECT sr.*, c.name AS course_name, cl.name AS current_class_name
             FROM support_requests sr
             LEFT JOIN courses c ON sr.course_id = c.id
             LEFT JOIN classes cl ON sr.current_class_id = cl.id
             WHERE sr.id = ?",
            [$id]
        ) ?: null;
    }

    public function getAllWithUser(string $sort = 'DESC'): array
    {
        // Chỉ cho phép ASC hoặc DESC để tránh SQL injection
        $direction = strtoupper($sort) === 'ASC' ? 'ASC' : 'DESC';

        return $this->db->query(
            "SELECT sr.*, u.full_name, u.email, u.role
             FROM support_requests sr
             LEFT JOIN users u ON sr.user_id = u.id
             ORDER BY sr.created_at {$direction}"
        );
    }

    public function getByRequester(int $userId): array
    {
        return $this->db->query(
            "SELECT sr.*, c.name AS course_name, cl.name AS current_class_name
             FROM support_requests sr
             LEFT JOIN courses c ON sr.course_id = c.id
             LEFT JOIN classes cl ON sr.current_class_id = cl.id
             WHERE sr.user_id = ? ORDER BY sr.created_at DESC",
            [$userId]
        );
    }

    public function hasPending(int $userId, string $requestType, ?int $courseId = null): bool
    {
        $sql = "SELECT id FROM support_requests
                WHERE user_id = ? AND request_type = ? AND status IN ('pending', 'approved')";
        $params = [$userId, $requestType];
        if ($courseId !== null) {
            $sql .= ' AND course_id = ?';
            $params[] = $courseId;
        }
        return (bool)$this->db->queryOne($sql . ' LIMIT 1', $params);
    }

    public function hasPendingTransfer(int $userId, int $currentClassId): bool
    {
        return (bool)$this->db->queryOne(
            "SELECT id FROM support_requests
             WHERE user_id = ? AND request_type = 'class_transfer'
               AND current_class_id = ? AND status IN ('pending', 'approved', 'in_progress')
             LIMIT 1",
            [$userId, $currentClassId]
        );
    }

    public function getAllWithFilters(array $filters = []): array
    {
        $sql = "SELECT sr.*, u.full_name, u.email, u.phone, u.role,
                       c.name AS course_name, cl.name AS current_class_name
                FROM support_requests sr
                LEFT JOIN users u ON sr.user_id = u.id
                LEFT JOIN courses c ON sr.course_id = c.id
                LEFT JOIN classes cl ON sr.current_class_id = cl.id
                WHERE 1=1";
        $params = [];

        foreach (['status', 'request_type', 'category'] as $filter) {
            if (($filters[$filter] ?? '') !== '') {
                $sql .= " AND sr.`{$filter}` = ?";
                $params[] = $filters[$filter];
            }
        }
        return $this->db->query($sql . ' ORDER BY sr.created_at DESC', $params);
    }

    public function approve(int $id, int $managerId): bool
    {
        return (bool)$this->db->execute(
            "UPDATE support_requests
             SET status = 'approved', reviewed_by = ?, reviewed_at = NOW()
             WHERE id = ? AND status = 'pending'",
            [$managerId, $id]
        );
    }

    public function reject(int $id, int $managerId, string $reason): bool
    {
        return (bool)$this->db->execute(
            "UPDATE support_requests
             SET status = 'rejected', rejection_reason = ?, reviewed_by = ?, reviewed_at = NOW()
             WHERE id = ? AND status = 'pending'",
            [$reason, $managerId, $id]
        );
    }
        public function startProcessing(int $id, int $adminId): bool
        {
            return (bool)$this->db->execute(
                "UPDATE support_requests
                 SET status = 'in_progress', completed_by = NULL
                 WHERE id = ? AND status = 'pending' AND category IN ('account', 'technical')",
                [$id]
            );
        }

    public function canComplete(int $id): bool
    {
        $request = $this->getById($id);
        if (!$request || $request['status'] === 'rejected' || $request['status'] === 'completed') return false;
        if ($request['category'] === 'training') return $request['status'] === 'approved';
        if (in_array($request['category'], ['account', 'technical'], true)) return $request['status'] === 'in_progress';
        return in_array($request['status'], ['pending', 'in_progress'], true);
    }

    public function linkRequester(int $id, int $userId): bool
    {
        return (bool)$this->db->execute(
            "UPDATE support_requests SET user_id = ? WHERE id = ? AND user_id IS NULL",
            [$userId, $id]
        );
    }

    public function complete(int $id, int $adminId, string $adminNote = ''): bool
    {
        if (!$this->canComplete($id)) return false;
        return (bool)$this->db->execute(
            "UPDATE support_requests
             SET status = 'completed', admin_note = ?, completed_by = ?, completed_at = NOW()
             WHERE id = ?",
            [$adminNote, $adminId > 0 ? $adminId : null, $id]
        );
    }

    public function markCompleted(int $id): bool
    {
        return $this->complete($id, 0);
    }

    public function deleteRequest(int $id): bool
    {
        return (bool) $this->db->execute(
            "DELETE FROM support_requests WHERE id = ?",
            [$id]
        );
    }
}
