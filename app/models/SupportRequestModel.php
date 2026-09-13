<?php

class SupportRequestModel extends Model
{
    protected string $table = 'support_requests';

    public function createRequest(?int $userId, string $title, string $content, string $requestType = 'other', array $extra = []): int
    {
        $managerTypes = ['class_transfer', 'course_registration', 'contract_support', 'class_opening', 'leave_request'];
        $status = in_array($requestType, $managerTypes, true) ? 'pending_approval' : 'sent';
        $accountType = $extra['account_type'] ?? null;

        $this->db->execute(
            "INSERT INTO support_requests (user_id, account_type, title, content, request_type, status) VALUES (?, ?, ?, ?, ?, ?)",
            [$userId, $accountType, $title, $content, $requestType, $status]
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
        $courseId = (!empty($data['course_id']) && (int)$data['course_id'] > 0) ? (int)$data['course_id'] : null;
        $currentClassId = (!empty($data['current_class_id']) && (int)$data['current_class_id'] > 0) ? (int)$data['current_class_id'] : null;
        $this->db->execute(
            "INSERT INTO support_requests
                      (user_id, account_type, title, content, reason, request_type, status, course_id, current_class_id, requested_schedule)
                  VALUES (?, 'student', ?, ?, ?, 'class_transfer', 'pending_approval', ?, ?, ?)",
                [$userId, $title, $reason, $reason, $courseId, $currentClassId, $data['requested_schedule'] ?? null]
        );
        return (int)$this->db->lastInsertId();
    }
    public function createGeneral(?int $userId, array $data): int
    {
        $managerTypes = ['class_transfer', 'course_registration', 'contract_support', 'class_opening', 'leave_request'];
        $status = in_array($data['request_type'], $managerTypes, true) ? 'pending_approval' : 'sent';

        $courseId = (!empty($data['course_id']) && (int)$data['course_id'] > 0) ? (int)$data['course_id'] : null;
        $currentClassId = (!empty($data['current_class_id']) && (int)$data['current_class_id'] > 0) ? (int)$data['current_class_id'] : null;

        $this->db->execute(
            "INSERT INTO support_requests
                (user_id, account_type, title, content, reason, request_type, status,
                 page_url, device_info, contract_reference, attachments,
                 guest_name, guest_email, guest_phone, course_id, current_class_id, requested_schedule)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $userId, 
                $data['account_type'] ?? null,
                $data['title'], 
                $data['content'], 
                $data['content'], 
                $data['request_type'],
                $status,
                $data['page_url'] ?? null, 
                $data['device_info'] ?? null,
                $data['contract_reference'] ?? null, 
                $data['attachments'] ?? null,
                $data['guest_name'] ?? null,
                $data['guest_email'] ?? null,
                $data['guest_phone'] ?? null,
                $courseId,
                $currentClassId,
                $data['requested_schedule'] ?? null
            ]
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
                (user_id, account_type, title, content, reason, request_type, status,
                 guest_name, guest_email, guest_phone, course_id, requested_schedule)
             VALUES (?, ?, ?, ?, ?, 'course_registration', 'pending_approval', ?, ?, ?, ?, ?)",
            [$userId, $userId ? 'student' : 'guest', $title, $reason, $reason, $name, $email, $phone,
             $data['course_id'] ?? null, $data['requested_schedule'] ?? null]
        );
        return (int)$this->db->lastInsertId();
    }

    public function getById(int $id): ?array
    {
        return $this->db->queryOne(
            "SELECT sr.*, c.name AS course_name, cl.name AS current_class_name,
                    u.full_name AS requester_name, u.role AS requester_role,
                    rev.full_name AS reviewer_name, rev.role AS reviewer_role,
                    comp.full_name AS completer_name, comp.role AS completer_role
             FROM support_requests sr
             LEFT JOIN courses c ON sr.course_id = c.id
             LEFT JOIN classes cl ON sr.current_class_id = cl.id
             LEFT JOIN users u ON sr.user_id = u.id
             LEFT JOIN users rev ON sr.reviewed_by = rev.id
             LEFT JOIN users comp ON sr.completed_by = comp.id
             WHERE sr.id = ?",
            [$id]
        ) ?: null;
    }

    public function getAllWithUser(string $sort = 'DESC'): array
    {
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
                WHERE user_id = ? AND request_type = ? AND status IN ('pending_approval', 'processing')";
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
               AND current_class_id = ? AND status IN ('pending_approval', 'processing')
             LIMIT 1",
            [$userId, $currentClassId]
        );
    }

    public function getAllWithFilters(array $filters = []): array
    {
        $sql = "SELECT sr.*, u.full_name, u.email, u.phone, u.role,
                       c.name AS course_name, cl.name AS current_class_name,
                       rev.full_name AS reviewer_name, rev.role AS reviewer_role,
                       comp.full_name AS completer_name, comp.role AS completer_role
                FROM support_requests sr
                LEFT JOIN users u ON sr.user_id = u.id
                LEFT JOIN courses c ON sr.course_id = c.id
                LEFT JOIN classes cl ON sr.current_class_id = cl.id
                LEFT JOIN users rev ON sr.reviewed_by = rev.id
                LEFT JOIN users comp ON sr.completed_by = comp.id
                WHERE 1=1";
        $params = [];

        foreach (['status', 'request_type'] as $filter) {
            if (($filters[$filter] ?? '') !== '') {
                $sql .= " AND sr.`{$filter}` = ?";
                $params[] = $filters[$filter];
            }
        }
        
        if (!empty($filters['q'])) {
            $q = '%' . $filters['q'] . '%';
            $sql .= " AND (u.full_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ? OR sr.guest_name LIKE ? OR sr.guest_email LIKE ? OR sr.guest_phone LIKE ? OR sr.title LIKE ? OR sr.content LIKE ?)";
            array_push($params, $q, $q, $q, $q, $q, $q, $q, $q);
        }
        if (!empty($filters['role'])) {
            if ($filters['role'] === 'guest') {
                $sql .= " AND sr.user_id IS NULL";
            } else {
                $sql .= " AND u.role = ?";
                $params[] = $filters['role'];
            }
        }

        return $this->db->query($sql . ' ORDER BY sr.created_at DESC', $params);
    }

    public function approve(int $id, int $managerId): bool
    {
        return (bool)$this->db->execute(
            "UPDATE support_requests
             SET status = 'processing', reviewed_by = ?, reviewed_at = NOW()
             WHERE id = ? AND status = 'pending_approval'",
            [$managerId, $id]
        );
    }

    public function reject(int $id, int $managerId, string $reason): bool
    {
        return (bool)$this->db->execute(
            "UPDATE support_requests
             SET status = 'rejected', rejection_reason = ?, reviewed_by = ?, reviewed_at = NOW()
             WHERE id = ? AND status = 'pending_approval'",
            [$reason, $managerId, $id]
        );
    }

    public function startProcessing(int $id, int $adminId): bool
    {
        return (bool)$this->db->execute(
            "UPDATE support_requests
             SET status = 'processing', reviewed_by = ?, reviewed_at = NOW()
             WHERE id = ? AND status = 'sent' AND request_type IN ('account_support', 'error_report', 'feedback', 'other', 'grade_appeal')",
            [$adminId, $id]
        );
    }

    /**
     * Lấy đơn phúc khảo theo attemptId
     */
    public function getAppealByAttemptId(int $attemptId): ?array
    {
        $row = $this->db->queryOne(
            "SELECT sr.*, u.full_name AS requester_name
             FROM `{$this->table}` sr
             LEFT JOIN `users` u ON sr.user_id = u.id
             WHERE sr.request_type = 'grade_appeal' AND sr.contract_reference = ?
             ORDER BY sr.id DESC LIMIT 1",
            ["ATTEMPT-{$attemptId}"]
        );
        return $row ?: null;
    }

    /**
     * Lấy map danh sách đơn phúc khảo mới nhất theo danh sách attempt IDs
     */
    public function getAppealsForAttempts(array $attemptIds): array
    {
        if (empty($attemptIds)) return [];
        $placeholders = implode(',', array_fill(0, count($attemptIds), '?'));
        $references = array_map(fn($id) => "ATTEMPT-{$id}", $attemptIds);
        $rows = $this->db->query(
            "SELECT sr.*, u.full_name AS requester_name
             FROM `{$this->table}` sr
             LEFT JOIN `users` u ON sr.user_id = u.id
             WHERE sr.request_type = 'grade_appeal' AND sr.contract_reference IN ({$placeholders})
             ORDER BY sr.id DESC",
            $references
        );

        $result = [];
        foreach ($rows as $r) {
            $ref = $r['contract_reference'];
            $attId = (int)str_replace('ATTEMPT-', '', $ref);
            if (!isset($result[$attId])) {
                $result[$attId] = $r;
            }
        }
        return $result;
    }

    public function canComplete(int $id): bool
    {
        $request = $this->getById($id);
        if (!$request) return false;

        $managerTypes = ['class_transfer', 'course_registration', 'contract_support', 'class_opening', 'leave_request'];
        if (in_array($request['request_type'], $managerTypes, true)) {
            return $request['status'] === 'processing';
        } else {
            return in_array($request['status'], ['sent', 'processing'], true);
        }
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

    public function updateRequest(int $id, array $data): bool
    {
        $managerTypes = ['class_transfer', 'course_registration', 'contract_support', 'class_opening'];
        $requestType = $data['request_type'];
        $status = in_array($requestType, $managerTypes, true) ? 'pending_approval' : 'sent';

        $courseId = (!empty($data['course_id']) && (int)$data['course_id'] > 0) ? (int)$data['course_id'] : null;
        $currentClassId = (!empty($data['current_class_id']) && (int)$data['current_class_id'] > 0) ? (int)$data['current_class_id'] : null;

        return (bool)$this->db->execute(
            "UPDATE support_requests
             SET title = ?, content = ?, reason = ?, request_type = ?, status = ?,
                 course_id = ?, current_class_id = ?, requested_schedule = ?,
                 page_url = ?, device_info = ?, contract_reference = ?, attachments = ?,
                 rejection_reason = NULL, reviewed_by = NULL, reviewed_at = NULL,
                 completed_by = NULL, completed_at = NULL
             WHERE id = ?",
            [
                $data['title'],
                $data['content'],
                $data['content'], // reason
                $requestType,
                $status,
                $courseId,
                $currentClassId,
                $data['requested_schedule'] ?? null,
                $data['page_url'] ?? null,
                $data['device_info'] ?? null,
                $data['contract_reference'] ?? null,
                $data['attachments'] ?? null,
                $id
            ]
        );
    }

    public function changeStatus(int $id, string $status): bool
    {
        return (bool)$this->db->execute(
            "UPDATE support_requests SET status = ? WHERE id = ? AND status != 'pending_approval'",
            [$status, $id]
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

    public function findPendingGuestRegistration(string $email, string $phone): ?array
    {
        $sql = "SELECT id, attachments FROM support_requests 
                WHERE user_id IS NULL 
                  AND request_type = 'course_registration' 
                  AND status IN ('pending_approval', 'processing', 'sent')
                  AND (
                      (guest_email = ? AND guest_email != '') 
                      OR (guest_phone = ? AND guest_phone != '')
                  )
                LIMIT 1";
        return $this->db->queryOne($sql, [$email, $phone]) ?: null;
    }

    public function updateGuestRegistration(int $id, array $data): void
    {
        $existing = $this->getById($id);
        $oldAttachments = ($existing && !empty($existing['attachments'])) ? json_decode($existing['attachments'], true) : [];
        if (!is_array($oldAttachments)) {
            $oldAttachments = [];
        }

        $newAttachments = [];
        if (isset($data['attachments'])) {
            $newAttachments = is_string($data['attachments']) ? json_decode($data['attachments'], true) : $data['attachments'];
        }
        if (!is_array($newAttachments)) {
            $newAttachments = [];
        }

        $mergedAttachments = array_values(array_unique(array_merge($oldAttachments, $newAttachments)));
        $attachmentsJson = !empty($mergedAttachments) ? json_encode($mergedAttachments, JSON_UNESCAPED_SLASHES) : null;

        $name = trim((string)($data['guest_name'] ?? $data['name'] ?? ($existing['guest_name'] ?? '')));
        $email = trim((string)($data['guest_email'] ?? $data['email'] ?? ($existing['guest_email'] ?? '')));
        $phone = trim((string)($data['guest_phone'] ?? $data['phone'] ?? ($existing['guest_phone'] ?? '')));
        $reason = trim((string)($data['reason'] ?? $data['content'] ?? ($existing['content'] ?? '')));
        $title = trim((string)($data['title'] ?? ($existing['title'] ?? 'Yêu cầu đăng ký học')));

        $this->db->execute(
            "UPDATE support_requests
             SET guest_name = ?, guest_email = ?, guest_phone = ?, 
                 course_id = ?, requested_schedule = ?, content = ?, reason = ?, 
                 title = ?, status = 'pending_approval', created_at = NOW(),
                 attachments = ?, page_url = ?, device_info = ?
             WHERE id = ?",
            [
                $name, $email, $phone,
                $data['course_id'] ?? ($existing['course_id'] ?? null), 
                $data['requested_schedule'] ?? ($existing['requested_schedule'] ?? null),
                $reason, $reason, $title,
                $attachmentsJson,
                $data['page_url'] ?? ($existing['page_url'] ?? null),
                $data['device_info'] ?? ($existing['device_info'] ?? null),
                $id
            ]
        );
    }
}
