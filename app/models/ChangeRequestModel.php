<?php

class ChangeRequestModel extends Model
{
    protected string $table = 'change_requests';

    public const STATUS_PENDING  = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const ENTITY_CONTRACT   = 'contract';
    public const ENTITY_COURSE     = 'course';
    public const ENTITY_CLASS      = 'class';
    public const ENTITY_ENROLLMENT = 'enrollment';
    public const ENTITY_ASSESSMENT = 'assessment';
    public const ENTITY_GRADE_APPEAL = 'grade_appeal';

    public const ACTION_CREATE         = 'create';
    public const ACTION_UPDATE         = 'update';
    public const ACTION_DELETE         = 'delete';
    public const ACTION_ADD_STUDENT    = 'add_student';
    public const ACTION_REMOVE_STUDENT = 'remove_student';
    public const ACTION_APPEAL         = 'appeal';

    /**
     * Tạo một yêu cầu thay đổi mới
     */
    public function createRequest(
        string $entityType,
        string $actionType,
        ?int $targetId,
        string $title,
        ?array $beforeData,
        ?array $afterData,
        ?array $extraData,
        int $adminId,
        string $adminName,
        ?string $description = null
    ): int {
        $data = [
            'entity_type'       => $entityType,
            'action_type'       => $actionType,
            'target_id'         => $targetId,
            'title'             => $title,
            'description'       => $description,
            'before_data'       => $beforeData !== null ? json_encode($beforeData, JSON_UNESCAPED_UNICODE) : null,
            'after_data'        => $afterData !== null ? json_encode($afterData, JSON_UNESCAPED_UNICODE) : null,
            'extra_data'        => $extraData !== null ? json_encode($extraData, JSON_UNESCAPED_UNICODE) : null,
            'status'            => self::STATUS_PENDING,
            'requested_by'      => $adminId,
            'requested_by_name' => $adminName,
            'created_at'        => date('Y-m-d H:i:s'),
        ];

        return (int) $this->create($data);
    }

    /**
     * Đếm số lượng yêu cầu đang chờ duyệt
     */
    public function countPending(?string $entityType = null): int
    {
        $sql = "SELECT COUNT(*) as total FROM `{$this->table}` WHERE `status` = 'pending'";
        $params = [];
        if ($entityType) {
            $sql .= " AND `entity_type` = ?";
            $params[] = $entityType;
        }
        $row = $this->db->queryOne($sql, $params);
        return (int) ($row['total'] ?? 0);
    }

    /**
     * Đếm số yêu cầu của Admin đang chờ duyệt
     */
    public function countPendingForAdmin(int $adminId): int
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as total FROM `{$this->table}` WHERE `status` = 'pending' AND `requested_by` = ?",
            [$adminId]
        );
        return (int) ($row['total'] ?? 0);
    }

    /**
     * Đếm số yêu cầu của Admin bị Manager từ chối (cần sửa lại)
     */
    public function countRejectedForAdmin(int $adminId): int
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as total FROM `{$this->table}` WHERE `status` = 'rejected' AND `requested_by` = ?",
            [$adminId]
        );
        return (int) ($row['total'] ?? 0);
    }

    /**
     * Lấy các yêu cầu gần đây do Admin này tạo (bao gồm cả chờ duyệt và bị từ chối)
     */
    public function getMyRequests(int $adminId, int $limit = 20): array
    {
        return $this->db->query(
            "SELECT cr.*, u.full_name AS reviewer_name 
             FROM `{$this->table}` cr
             LEFT JOIN `users` u ON cr.reviewed_by = u.id
             WHERE cr.requested_by = ? 
             ORDER BY CASE WHEN cr.`status` = 'rejected' THEN 1 WHEN cr.`status` = 'pending' THEN 2 ELSE 3 END, cr.`created_at` DESC
             LIMIT ?",
            [$adminId, $limit]
        );
    }

    /**
     * Lấy danh sách yêu cầu có bộ lọc và phân trang
     */
    public function getFilteredRequests(array $filters = [], int $page = 1, int $perPage = 15): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND `status` = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['entity_type'])) {
            $sql .= " AND `entity_type` = ?";
            $params[] = $filters['entity_type'];
        }

        if (!empty($filters['action_type'])) {
            $sql .= " AND `action_type` = ?";
            $params[] = $filters['action_type'];
        }

        if (!empty($filters['requested_by'])) {
            $sql .= " AND `requested_by` = ?";
            $params[] = (int) $filters['requested_by'];
        }

        if (!empty($filters['keyword'])) {
            $kw = '%' . trim($filters['keyword']) . '%';
            $sql .= " AND (`title` LIKE ? OR `requested_by_name` LIKE ? OR `review_note` LIKE ?)";
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        $sql .= " ORDER BY `id` DESC LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = ($page - 1) * $perPage;

        $rows = $this->db->query($sql, $params);
        foreach ($rows as &$r) {
            $r['before_data_array'] = !empty($r['before_data']) ? json_decode($r['before_data'], true) : null;
            $r['after_data_array']  = !empty($r['after_data']) ? json_decode($r['after_data'], true) : null;
            $r['extra_data_array']  = !empty($r['extra_data']) ? json_decode($r['extra_data'], true) : null;
        }
        unset($r);

        return $rows;
    }

    /**
     * Đếm tổng số bản ghi khớp bộ lọc
     */
    public function countFilteredRequests(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) as total FROM `{$this->table}` WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND `status` = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['entity_type'])) {
            $sql .= " AND `entity_type` = ?";
            $params[] = $filters['entity_type'];
        }

        if (!empty($filters['action_type'])) {
            $sql .= " AND `action_type` = ?";
            $params[] = $filters['action_type'];
        }

        if (!empty($filters['requested_by'])) {
            $sql .= " AND `requested_by` = ?";
            $params[] = (int) $filters['requested_by'];
        }

        if (!empty($filters['keyword'])) {
            $kw = '%' . trim($filters['keyword']) . '%';
            $sql .= " AND (`title` LIKE ? OR `requested_by_name` LIKE ? OR `review_note` LIKE ?)";
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        $row = $this->db->queryOne($sql, $params);
        return (int) ($row['total'] ?? 0);
    }

    /**
     * Lấy thống kê số lượng theo trạng thái
     */
    public function getStats(?int $requestedBy = null): array
    {
        $sql = "SELECT `status`, COUNT(*) as total FROM `{$this->table}`";
        $params = [];
        if ($requestedBy) {
            $sql .= " WHERE `requested_by` = ?";
            $params[] = $requestedBy;
        }
        $sql .= " GROUP BY `status`";
        $rows = $this->db->query($sql, $params);

        $stats = [
            'total'    => 0,
            'pending'  => 0,
            'approved' => 0,
            'rejected' => 0
        ];
        foreach ($rows as $r) {
            $s = $r['status'];
            $cnt = (int) $r['total'];
            $stats[$s] = $cnt;
            $stats['total'] += $cnt;
        }
        return $stats;
    }

    /**
     * Lấy chi tiết một yêu cầu
     */
    public function getDetail(int $id): ?array
    {
        $row = $this->find($id);
        if (!$row) return null;

        $row['before_data_array'] = !empty($row['before_data']) ? json_decode($row['before_data'], true) : null;
        $row['after_data_array']  = !empty($row['after_data']) ? json_decode($row['after_data'], true) : null;
        $row['extra_data_array']  = !empty($row['extra_data']) ? json_decode($row['extra_data'], true) : null;

        return $row;
    }

    /**
     * Kiểm tra một bản ghi cụ thể có yêu cầu pending nào không
     */
    public function hasPendingForTarget(string $entityType, int $targetId): bool
    {
        $sql = "SELECT COUNT(*) as total FROM `{$this->table}` 
                WHERE `entity_type` = ? AND `target_id` = ? AND `status` = 'pending'";
        $row = $this->db->queryOne($sql, [$entityType, $targetId]);
        return (int) ($row['total'] ?? 0) > 0;
    }

    /**
     * Lấy yêu cầu pending của một target cụ thể
     */
    public function getPendingForTarget(string $entityType, int $targetId): ?array
    {
        $sql = "SELECT * FROM `{$this->table}` 
                WHERE `entity_type` = ? AND `target_id` = ? AND `status` = 'pending' 
                ORDER BY `id` DESC LIMIT 1";
        $row = $this->db->queryOne($sql, [$entityType, $targetId]);
        return $row ?: null;
    }

    /**
     * Lấy yêu cầu mới nhất của một target cụ thể (bất kể trạng thái)
     */
    public function getLatestRequestForTarget(string $entityType, int $targetId): ?array
    {
        $sql = "SELECT * FROM `{$this->table}` 
                WHERE `entity_type` = ? AND `target_id` = ? 
                ORDER BY `id` DESC LIMIT 1";
        $row = $this->db->queryOne($sql, [$entityType, $targetId]);
        return $row ?: null;
    }

    /**
     * Lấy danh sách map [target_id => request] các yêu cầu pending theo entity_type
     */
    public function getPendingMap(string $entityType): array
    {
        $sql = "SELECT id, target_id, action_type, requested_by_name FROM `{$this->table}` 
                WHERE `entity_type` = ? AND `status` = 'pending'";
        $rows = $this->db->query($sql, [$entityType]);
        $map = [];
        foreach ($rows as $r) {
            if (!empty($r['target_id'])) {
                $map[(int)$r['target_id']] = $r;
            }
        }
        return $map;
    }

    /**
     * Manager Phê duyệt và Thực thi Yêu cầu (Database Transaction)
     */
    public function executeApprovedAction(int $id, int $managerId, string $managerName, ?string $note = null, ?array $overrideAfterData = null): array
    {
        $request = $this->getDetail($id);
        if (!$request) {
            return ['success' => false, 'message' => 'Yêu cầu không tồn tại.'];
        }

        if ($request['status'] !== self::STATUS_PENDING) {
            return ['success' => false, 'message' => 'Yêu cầu này không ở trạng thái chờ duyệt (Trạng thái hiện tại: ' . $request['status'] . ').'];
        }

        $entityType = $request['entity_type'];
        $actionType = $request['action_type'];
        $targetId   = !empty($request['target_id']) ? (int) $request['target_id'] : null;
        $afterData  = $request['after_data_array'] ?? [];
        if ($overrideAfterData !== null && !empty($overrideAfterData)) {
            $afterData = array_merge($afterData, $overrideAfterData);
        }
        $beforeData = $request['before_data_array'] ?? [];
        $extraData  = $request['extra_data_array'] ?? [];

        $pdo = $this->db->getConnection();

        try {
            $pdo->beginTransaction();

            $executedTargetId = $targetId;

            switch ($entityType) {
                case self::ENTITY_COURSE:
                    $courseModel = new CourseModel();
                    if ($actionType === self::ACTION_CREATE) {
                        $executedTargetId = (int) $courseModel->create($afterData);
                        audit_log(
                            'COURSE_CREATE',
                            'Course',
                            "Manager [{$managerName}] phê duyệt tạo khóa học mới: {$afterData['name']} (Đề xuất bởi Admin: {$request['requested_by_name']})",
                            'Course',
                            (string)$executedTargetId,
                            null,
                            $afterData
                        );
                    } elseif ($actionType === self::ACTION_UPDATE) {
                        $courseModel->update($targetId, $afterData);
                        audit_log(
                            'COURSE_UPDATE',
                            'Course',
                            "Manager [{$managerName}] phê duyệt cập nhật khóa học #{$targetId} - {$afterData['name']} (Đề xuất bởi Admin: {$request['requested_by_name']})",
                            'Course',
                            (string)$targetId,
                            $beforeData,
                            $afterData
                        );
                    } elseif ($actionType === self::ACTION_DELETE) {
                        $studentCount = $courseModel->countStudents($targetId);
                        if ($studentCount > 0) {
                            throw new RuntimeException("Không thể xóa khóa học vì hiện có {$studentCount} học viên đang theo học.");
                        }
                        $courseModel->delete($targetId);
                        audit_log(
                            'COURSE_DELETE',
                            'Course',
                            "Manager [{$managerName}] phê duyệt xóa khóa học #{$targetId} (Đề xuất bởi Admin: {$request['requested_by_name']})",
                            'Course',
                            (string)$targetId,
                            $beforeData,
                            null
                        );
                    }
                    break;

                case self::ENTITY_CLASS:
                    $classModel = new ClassModel();
                    if ($actionType === self::ACTION_CREATE) {
                        $executedTargetId = (int) $classModel->create($afterData);
                        $classModel->generateSessions($executedTargetId);

                        // Áp dụng tài liệu đính kèm khi tạo lớp mới
                        $newMaterials = $extraData['new_materials'] ?? [];
                        if (!empty($newMaterials)) {
                            $classDir = BASE_PATH . '/public/uploads/classes/' . $executedTargetId . '/';
                            if (!is_dir($classDir)) mkdir($classDir, 0755, true);

                            foreach ($newMaterials as $mat) {
                                $oldPath = BASE_PATH . '/public/' . $mat['file_path'];
                                $fileName = basename($mat['file_path']);
                                $newRelPath = 'uploads/classes/' . $executedTargetId . '/' . $fileName;
                                $newFullPath = BASE_PATH . '/public/' . $newRelPath;

                                if (file_exists($oldPath)) {
                                    rename($oldPath, $newFullPath);
                                }
                                $classModel->addMaterial(
                                    $executedTargetId,
                                    $mat['title'],
                                    $newRelPath,
                                    $mat['file_type'] ?? 'application/octet-stream',
                                    (int)($mat['file_size'] ?? 0)
                                );
                            }
                        }

                        audit_log(
                            'CLASS_CREATE',
                            'Class',
                            "Manager [{$managerName}] phê duyệt tạo lớp học mới: {$afterData['name']} (Đề xuất bởi Admin: {$request['requested_by_name']})",
                            'Class',
                            (string)$executedTargetId,
                            null,
                            $afterData
                        );
                    } elseif ($actionType === self::ACTION_UPDATE) {
                        $classModel->update($targetId, $afterData);
                        $classModel->generateSessions($targetId);

                        // Thêm tài liệu mới được duyệt
                        $newMaterials = $extraData['new_materials'] ?? [];
                        if (!empty($newMaterials)) {
                            foreach ($newMaterials as $mat) {
                                $classModel->addMaterial(
                                    $targetId,
                                    $mat['title'],
                                    $mat['file_path'],
                                    $mat['file_type'] ?? 'application/octet-stream',
                                    (int)($mat['file_size'] ?? 0)
                                );
                            }
                        }

                        // Xóa tài liệu theo yêu cầu
                        $deleteMaterialIds = $extraData['delete_material_ids'] ?? [];
                        if (!empty($deleteMaterialIds)) {
                            foreach ($deleteMaterialIds as $mid) {
                                $filePath = $classModel->deleteMaterial((int)$mid);
                                if ($filePath) {
                                    $fullPath = BASE_PATH . '/public/' . $filePath;
                                    if (file_exists($fullPath)) @unlink($fullPath);
                                }
                            }
                        }

                        audit_log(
                            'CLASS_UPDATE',
                            'Class',
                            "Manager [{$managerName}] phê duyệt cập nhật lớp học #{$targetId} - {$afterData['name']} (Đề xuất bởi Admin: {$request['requested_by_name']})",
                            'Class',
                            (string)$targetId,
                            $beforeData,
                            $afterData
                        );
                    } elseif ($actionType === self::ACTION_DELETE) {
                        $studentCount = $classModel->countStudents($targetId);
                        if ($studentCount > 0) {
                            throw new RuntimeException("Không thể xóa lớp học vì hiện có {$studentCount} học viên trong lớp.");
                        }
                        $materials = $classModel->getMaterials($targetId);
                        foreach ($materials as $mat) {
                            $fullPath = BASE_PATH . '/public/' . $mat['file_path'];
                            if (file_exists($fullPath)) @unlink($fullPath);
                        }
                        $classModel->delete($targetId);
                        audit_log(
                            'CLASS_DELETE',
                            'Class',
                            "Manager [{$managerName}] phê duyệt xóa lớp học #{$targetId} (Đề xuất bởi Admin: {$request['requested_by_name']})",
                            'Class',
                            (string)$targetId,
                            $beforeData,
                            null
                        );
                    } elseif ($actionType === self::ACTION_ADD_STUDENT) {
                        $studentIds = $afterData['student_ids'] ?? [];
                        $class = $classModel->find($targetId);
                        if (!$class) throw new RuntimeException("Lớp học không tồn tại.");
                        $enrollmentModel = new EnrollmentModel();
                        $current = $classModel->countStudents($targetId);
                        $maxLeft = (int)($class['max_students'] ?? 30) - $current;
                        if ($maxLeft <= 0) {
                            throw new RuntimeException("Lớp học đã đạt sĩ số tối đa.");
                        }

                        $added = 0;
                        foreach ($studentIds as $sid) {
                            $sid = (int) $sid;
                            if (!$sid || $classModel->isStudentEnrolled($targetId, $sid) || $added >= $maxLeft) continue;
                            if ($enrollmentModel->validateEnrollment($sid, (int)$class['course_id'], $targetId)) continue;
                            if ($classModel->addStudent($targetId, $sid, (int)$class['course_id'])) {
                                $added++;
                            }
                        }
                        audit_log(
                            'CLASS_ADD_STUDENT',
                            'Class',
                            "Manager [{$managerName}] phê duyệt thêm {$added} học viên vào lớp #{$targetId} - {$class['name']}",
                            'Class',
                            (string)$targetId,
                            null,
                            $afterData
                        );
                    } elseif ($actionType === self::ACTION_REMOVE_STUDENT) {
                        $enrollmentId = (int)($afterData['enrollment_id'] ?? $targetId);
                        $classModel->removeStudent($enrollmentId);
                        audit_log(
                            'CLASS_REMOVE_STUDENT',
                            'Class',
                            "Manager [{$managerName}] phê duyệt xóa học viên khỏi lớp (Mã ghi danh #{$enrollmentId})",
                            'Class',
                            (string)$targetId,
                            $beforeData,
                            null
                        );
                    }
                    break;

                case self::ENTITY_CONTRACT:
                    $contractModel = new ContractModel();
                    if ($actionType === self::ACTION_CREATE) {
                        $executedTargetId = (int) $contractModel->create($afterData);
                        audit_log(
                            'CONTRACT_CREATE',
                            'Contract',
                            "Manager [{$managerName}] phê duyệt tạo hợp đồng mới cho User #{$afterData['user_id']} (Đề xuất bởi Admin: {$request['requested_by_name']})",
                            'Contract',
                            (string)$executedTargetId,
                            null,
                            $afterData
                        );
                    } elseif ($actionType === self::ACTION_UPDATE) {
                        $contractModel->update($targetId, $afterData);
                        audit_log(
                            'CONTRACT_UPDATE',
                            'Contract',
                            "Manager [{$managerName}] phê duyệt cập nhật hợp đồng #{$targetId} (Đề xuất bởi Admin: {$request['requested_by_name']})",
                            'Contract',
                            (string)$targetId,
                            $beforeData,
                            $afterData
                        );
                    } elseif ($actionType === self::ACTION_DELETE) {
                        $contractModel->delete($targetId);
                        audit_log(
                            'CONTRACT_DELETE',
                            'Contract',
                            "Manager [{$managerName}] phê duyệt xóa hợp đồng #{$targetId} (Đề xuất bởi Admin: {$request['requested_by_name']})",
                            'Contract',
                            (string)$targetId,
                            $beforeData,
                            null
                        );
                    }
                    break;

                case self::ENTITY_ENROLLMENT:
                    $enrollmentModel = new EnrollmentModel();
                    if ($actionType === self::ACTION_UPDATE) {
                        $enrollmentModel->update($targetId, $afterData);
                        audit_log(
                            'ENROLLMENT_UPDATE',
                            'Enrollment',
                            "Manager [{$managerName}] phê duyệt cập nhật ghi danh #{$targetId} (Đề xuất bởi Admin: {$request['requested_by_name']})",
                            'Enrollment',
                            (string)$targetId,
                            $beforeData,
                            $afterData
                        );
                    } elseif ($actionType === self::ACTION_DELETE) {
                        $enrollmentModel->delete($targetId);
                        audit_log(
                            'ENROLLMENT_DELETE',
                            'Enrollment',
                            "Manager [{$managerName}] phê duyệt hủy/xóa ghi danh #{$targetId} (Đề xuất bởi Admin: {$request['requested_by_name']})",
                            'Enrollment',
                            (string)$targetId,
                            $beforeData,
                            null
                        );
                    }
                    break;

                case self::ENTITY_ASSESSMENT:
                    $assessmentModel = new AssessmentReportModel();
                    if ($actionType === self::ACTION_UPDATE) {
                        $assessmentModel->update($targetId, $afterData);
                        audit_log(
                            'ASSESSMENT_UPDATE',
                            'Assessment',
                            "Manager [{$managerName}] phê duyệt cập nhật phiếu đánh giá #{$targetId} (Đề xuất bởi: {$request['requested_by_name']})",
                            'AssessmentReport',
                            (string)$targetId,
                            $beforeData,
                            $afterData
                        );
                    } elseif ($actionType === self::ACTION_DELETE) {
                        $assessmentModel->delete($targetId);
                        audit_log(
                            'ASSESSMENT_DELETE',
                            'Assessment',
                            "Manager [{$managerName}] phê duyệt xóa phiếu đánh giá #{$targetId} (Đề xuất bởi: {$request['requested_by_name']})",
                            'AssessmentReport',
                            (string)$targetId,
                            $beforeData,
                            null
                        );
                    }
                    break;

                case self::ENTITY_GRADE_APPEAL:
                    $attemptId = (int)$targetId;
                    $newScore = isset($afterData['score']) ? (float)$afterData['score'] : (isset($afterData['desired_score']) ? (float)$afterData['desired_score'] : null);
                    if ($newScore !== null) {
                        $this->db->execute(
                            "UPDATE quiz_attempts SET score = ? WHERE id = ?",
                            [$newScore, $attemptId]
                        );

                        // Nếu là bài writing, cập nhật writing_submissions tương ứng
                        $this->db->execute(
                            "UPDATE writing_submissions SET score = ? WHERE attempt_id = ?",
                            [$newScore, $attemptId]
                        );

                        // Lấy thông tin student_id và quiz_title
                        $attemptInfo = $this->db->queryOne(
                            "SELECT a.student_id, q.title AS quiz_title 
                             FROM quiz_attempts a 
                             JOIN quizzes q ON a.quiz_id = q.id 
                             WHERE a.id = ?",
                            [$attemptId]
                        );
                        $studentId = (int)($attemptInfo['student_id'] ?? ($afterData['student_id'] ?? 0));
                        $quizTitle = $attemptInfo['quiz_title'] ?? ($afterData['quiz_title'] ?? 'Bài kiểm tra');

                        // Đồng bộ cập nhật trạng thái trong support_requests sang completed
                        $syncNote = "Phúc khảo được phê duyệt. Điểm mới: " . number_format($newScore, 1) . "/9.0." . ($note ? " Ghi chú: {$note}" : "");
                        $this->db->execute(
                            "UPDATE support_requests 
                             SET status = 'completed',
                                 reviewed_by = ?,
                                 reviewed_at = NOW(),
                                 completed_by = ?,
                                 completed_at = NOW(),
                                 admin_note = ?
                             WHERE request_type = 'grade_appeal' AND contract_reference = ? AND status IN ('sent', 'pending_approval', 'processing')",
                            [$managerId, $managerId, $syncNote, "ATTEMPT-{$attemptId}"]
                        );

                        // Tự động bắn thông báo cho Học sinh (user_notifications)
                        if ($studentId > 0) {
                            require_once __DIR__ . '/NotificationModel.php';
                            $notifModel = new NotificationModel();
                            $notifModel->sendReminder(
                                $studentId,
                                $managerId,
                                'grade_appeal_result',
                                "Kết quả phúc khảo: Bài thi {$quizTitle} đã được cập nhật điểm",
                                "Điểm bài thi {$quizTitle} của bạn đã được cập nhật thành " . number_format($newScore, 1) . "/9.0 sau phúc khảo. Nhấn để xem chi tiết.",
                                "student/quizzes/result/{$attemptId}"
                            );
                        }
                    }

                    audit_log(
                        'GRADE_APPEAL_APPROVE',
                        'Grade',
                        "Manager [{$managerName}] phê duyệt phúc khảo điểm bài thi attempt #{$attemptId}: Điểm mới {$newScore} (Đề xuất: {$request['requested_by_name']})",
                        'QuizAttempt',
                        (string)$attemptId,
                        $beforeData,
                        $afterData
                    );
                    break;

                default:
                    throw new RuntimeException("Phân hệ '{$entityType}' không được hỗ trợ phê duyệt.");
            }

            // Cập nhật trạng thái yêu cầu
            $updateData = [
                'status'            => self::STATUS_APPROVED,
                'target_id'         => $executedTargetId,
                'reviewed_by'       => $managerId,
                'reviewed_by_name'  => $managerName,
                'reviewed_at'       => date('Y-m-d H:i:s'),
                'review_note'       => $note,
            ];
            if ($overrideAfterData !== null && !empty($overrideAfterData)) {
                $updateData['after_data'] = json_encode($afterData, JSON_UNESCAPED_UNICODE);
            }
            $this->update($id, $updateData);

            $pdo->commit();

            return ['success' => true, 'message' => 'Phê duyệt và áp dụng thay đổi thành công!'];

        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['success' => false, 'message' => 'Lỗi khi thực thi: ' . $e->getMessage()];
        }
    }

    /**
     * Manager Từ chối Yêu cầu
     */
    public function rejectRequest(int $id, int $managerId, string $managerName, string $reason): array
    {
        $request = $this->getDetail($id);
        if (!$request) {
            return ['success' => false, 'message' => 'Yêu cầu không tồn tại.'];
        }

        if ($request['status'] !== self::STATUS_PENDING) {
            return ['success' => false, 'message' => 'Yêu cầu này không ở trạng thái chờ duyệt.'];
        }

        $reason = trim($reason);
        if ($reason === '') {
            return ['success' => false, 'message' => 'Vui lòng nhập lý do từ chối yêu cầu.'];
        }

        $updateData = [
            'status'            => self::STATUS_REJECTED,
            'reviewed_by'       => $managerId,
            'reviewed_by_name'  => $managerName,
            'reviewed_at'       => date('Y-m-d H:i:s'),
            'review_note'       => $reason,
        ];

        $this->update($id, $updateData);

        // Xóa các file tài liệu tạm nếu yêu cầu lớp học bị từ chối
        if ($request['entity_type'] === self::ENTITY_CLASS) {
            $extraData = $request['extra_data_array'] ?? [];
            $newMaterials = $extraData['new_materials'] ?? [];
            foreach ($newMaterials as $mat) {
                if (!empty($mat['file_path'])) {
                    $fullPath = BASE_PATH . '/public/' . $mat['file_path'];
                    if (file_exists($fullPath)) @unlink($fullPath);
                }
            }
        }

        // Đồng bộ cập nhật trạng thái rejected trong support_requests nếu là grade_appeal
        if ($request['entity_type'] === self::ENTITY_GRADE_APPEAL) {
            $attemptId = (int)$request['target_id'];
            $this->db->execute(
                "UPDATE support_requests 
                 SET status = 'rejected',
                     reviewed_by = ?,
                     reviewed_at = NOW(),
                     rejection_reason = ?
                 WHERE request_type = 'grade_appeal' AND contract_reference = ? AND status IN ('sent', 'pending_approval', 'processing')",
                [$managerId, $reason, "ATTEMPT-{$attemptId}"]
            );

            // Lấy thông tin học sinh để gửi thông báo từ chối
            $attemptInfo = $this->db->queryOne(
                "SELECT a.student_id, q.title AS quiz_title 
                 FROM quiz_attempts a 
                 JOIN quizzes q ON a.quiz_id = q.id 
                 WHERE a.id = ?",
                [$attemptId]
            );
            $studentId = (int)($attemptInfo['student_id'] ?? 0);
            $quizTitle = $attemptInfo['quiz_title'] ?? 'Bài kiểm tra';
            if ($studentId > 0) {
                require_once __DIR__ . '/NotificationModel.php';
                $notifModel = new NotificationModel();
                $notifModel->sendReminder(
                    $studentId,
                    $managerId,
                    'grade_appeal_result',
                    "Kết quả phúc khảo: Đơn phúc khảo bài thi {$quizTitle} không được chấp thuận",
                    "Đơn phúc khảo bài thi {$quizTitle} của bạn đã bị từ chối với lý do: {$reason}.",
                    "student/quizzes/result/{$attemptId}"
                );
            }
        }

        audit_log(
            'APPROVAL_REJECT',
            'Manager',
            "Manager [{$managerName}] từ chối yêu cầu #{$id} [{$request['title']}] từ Admin: {$request['requested_by_name']}. Lý do: {$reason}",
            'ChangeRequest',
            (string)$id,
            ['status' => 'pending'],
            ['status' => 'rejected', 'review_note' => $reason]
        );

        return ['success' => true, 'message' => 'Đã từ chối yêu cầu thay đổi thành công.'];
    }

    /**
     * Từ điển nhãn tiếng Việt & icon cho các trường dữ liệu của từng phân hệ
     */
    public static function getFieldLabels(string $entityType): array
    {
        $common = [
            'id'          => ['label' => 'Mã bản ghi (ID)', 'icon' => 'tag'],
            'created_at'  => ['label' => 'Thời gian tạo', 'icon' => 'calendar_today'],
            'updated_at'  => ['label' => 'Cập nhật lần cuối', 'icon' => 'update'],
            'status'      => ['label' => 'Trạng thái', 'icon' => 'toggle_on'],
        ];

        switch ($entityType) {
            case self::ENTITY_COURSE:
                return array_merge($common, [
                    'name'         => ['label' => 'Tên khóa học', 'icon' => 'school'],
                    'thumbnail'    => ['label' => 'Ảnh bìa khóa học', 'icon' => 'image'],
                    'level'        => ['label' => 'Trình độ khóa học', 'icon' => 'bar_chart'],
                    'price'        => ['label' => 'Học phí', 'icon' => 'payments'],
                    'duration'     => ['label' => 'Thời lượng / Số buổi', 'icon' => 'schedule'],
                    'start_date'   => ['label' => 'Ngày khai giảng', 'icon' => 'calendar_month'],
                    'end_date'     => ['label' => 'Ngày kết thúc', 'icon' => 'calendar_month'],
                    'entry_score'  => ['label' => 'Điểm đầu vào yêu cầu', 'icon' => 'flag'],
                    'target_score' => ['label' => 'Mục tiêu đầu ra', 'icon' => 'sports_score'],
                    'description'  => ['label' => 'Mô tả khóa học', 'icon' => 'description'],
                ]);

            case self::ENTITY_CLASS:
                return array_merge($common, [
                    'name'         => ['label' => 'Tên lớp học', 'icon' => 'local_library'],
                    'course_id'    => ['label' => 'Khóa học', 'icon' => 'auto_stories'],
                    'course_name'  => ['label' => 'Tên khóa học', 'icon' => 'auto_stories'],
                    'teacher_id'   => ['label' => 'Giảng viên phụ trách', 'icon' => 'person'],
                    'teacher_name' => ['label' => 'Tên giảng viên', 'icon' => 'person'],
                    'room'         => ['label' => 'Phòng học', 'icon' => 'meeting_room'],
                    'schedule'     => ['label' => 'Lịch học', 'icon' => 'calendar_month'],
                    'max_students' => ['label' => 'Số lượng học viên (Sĩ số)', 'icon' => 'groups'],
                    'student_ids'  => ['label' => 'Danh sách học viên', 'icon' => 'people'],
                ]);

            case self::ENTITY_CONTRACT:
                return array_merge($common, [
                    'user_id'      => ['label' => 'Khách hàng / Học viên', 'icon' => 'person'],
                    'user_name'    => ['label' => 'Họ tên khách hàng', 'icon' => 'person'],
                    'type'         => ['label' => 'Loại hợp đồng', 'icon' => 'category'],
                    'note'         => ['label' => 'Ghi chú hợp đồng', 'icon' => 'notes'],
                    'content'      => ['label' => 'Nội dung & Điều khoản', 'icon' => 'article'],
                ]);

            case self::ENTITY_ENROLLMENT:
                return array_merge($common, [
                    'student_id'   => ['label' => 'Học viên', 'icon' => 'person'],
                    'student_name' => ['label' => 'Họ tên học viên', 'icon' => 'person'],
                    'course_id'    => ['label' => 'Khóa học', 'icon' => 'auto_stories'],
                    'course_name'  => ['label' => 'Tên khóa học', 'icon' => 'auto_stories'],
                    'class_id'     => ['label' => 'Lớp học xếp vào', 'icon' => 'local_library'],
                    'class_name'   => ['label' => 'Tên lớp học', 'icon' => 'local_library'],
                    'enrolled_at'  => ['label' => 'Ngày ghi danh', 'icon' => 'event'],
                ]);

            case self::ENTITY_ASSESSMENT:
                return array_merge($common, [
                    'student_id'            => ['label' => 'Học viên', 'icon' => 'person'],
                    'student_name'          => ['label' => 'Tên học viên', 'icon' => 'person'],
                    'class_id'              => ['label' => 'Lớp học', 'icon' => 'local_library'],
                    'class_name'            => ['label' => 'Tên lớp học', 'icon' => 'local_library'],
                    'level'                 => ['label' => 'Trình độ', 'icon' => 'trending_up'],
                    'teacher_name'          => ['label' => 'Giáo viên chủ nhiệm', 'icon' => 'school'],
                    'examiner_name'         => ['label' => 'Giám khảo chấm thi', 'icon' => 'assignment_ind'],
                    'overall_band'          => ['label' => 'Band điểm Overall', 'icon' => 'military_tech'],
                    'rating_result'         => ['label' => 'Kết quả xếp loại', 'icon' => 'verified'],
                    'report_date'           => ['label' => 'Ngày đánh giá', 'icon' => 'calendar_month'],
                    'listening_score'       => ['label' => 'Điểm Nghe (Listening)', 'icon' => 'hearing'],
                    'listening_ielts'       => ['label' => 'Band Nghe IELTS', 'icon' => 'hearing'],
                    'listening_comment'     => ['label' => 'Nhận xét Nghe', 'icon' => 'comment'],
                    'listening_link'        => ['label' => 'Link bài Nghe', 'icon' => 'link'],
                    'listening_strength'    => ['label' => 'Điểm mạnh Nghe', 'icon' => 'thumb_up'],
                    'listening_weakness'    => ['label' => 'Điểm yếu Nghe', 'icon' => 'thumb_down'],
                    'listening_improve'     => ['label' => 'Cải thiện Nghe', 'icon' => 'trending_up'],
                    'reading_score'         => ['label' => 'Điểm Đọc (Reading)', 'icon' => 'menu_book'],
                    'reading_ielts'         => ['label' => 'Band Đọc IELTS', 'icon' => 'menu_book'],
                    'reading_comment'       => ['label' => 'Nhận xét Đọc', 'icon' => 'comment'],
                    'reading_link'          => ['label' => 'Link bài Đọc', 'icon' => 'link'],
                    'reading_strength'      => ['label' => 'Điểm mạnh Đọc', 'icon' => 'thumb_up'],
                    'reading_weakness'      => ['label' => 'Điểm yếu Đọc', 'icon' => 'thumb_down'],
                    'reading_improve'       => ['label' => 'Cải thiện Đọc', 'icon' => 'trending_up'],
                    'writing_score'         => ['label' => 'Điểm Viết (Writing)', 'icon' => 'edit'],
                    'writing_ielts'         => ['label' => 'Band Viết IELTS', 'icon' => 'edit'],
                    'writing_comment'       => ['label' => 'Nhận xét Viết', 'icon' => 'comment'],
                    'writing_link'          => ['label' => 'Link bài Viết', 'icon' => 'link'],
                    'writing_strength'      => ['label' => 'Điểm mạnh Viết', 'icon' => 'thumb_up'],
                    'writing_weakness'      => ['label' => 'Điểm yếu Viết', 'icon' => 'thumb_down'],
                    'writing_improve'       => ['label' => 'Cải thiện Viết', 'icon' => 'trending_up'],
                    'speaking_score'        => ['label' => 'Điểm Nói (Speaking)', 'icon' => 'record_voice_over'],
                    'speaking_ielts'        => ['label' => 'Band Nói IELTS', 'icon' => 'record_voice_over'],
                    'speaking_comment'      => ['label' => 'Nhận xét Nói', 'icon' => 'comment'],
                    'speaking_link'         => ['label' => 'Link bài Nói', 'icon' => 'link'],
                    'speaking_strength'     => ['label' => 'Điểm mạnh Nói', 'icon' => 'thumb_up'],
                    'speaking_weakness'     => ['label' => 'Điểm yếu Nói', 'icon' => 'thumb_down'],
                    'speaking_improve'      => ['label' => 'Cải thiện Nói', 'icon' => 'trending_up'],
                    'overall_strength'      => ['label' => 'Tổng quan điểm mạnh', 'icon' => 'stars'],
                    'overall_weakness'      => ['label' => 'Tổng quan điểm yếu', 'icon' => 'warning'],
                    'overall_improve'       => ['label' => 'Tổng quan hướng cải thiện', 'icon' => 'lightbulb'],
                    'speaking_details'      => ['label' => 'Tiêu chí chi tiết Speaking', 'icon' => 'rule'],
                    'writing_task1_details' => ['label' => 'Tiêu chí Task 1 Writing', 'icon' => 'rule'],
                    'writing_task2_details' => ['label' => 'Tiêu chí Task 2 Writing', 'icon' => 'rule'],
                ]);

            case self::ENTITY_GRADE_APPEAL:
                return array_merge($common, [
                    'student_id'    => ['label' => 'Mã học viên', 'icon' => 'person'],
                    'student_name'  => ['label' => 'Họ tên học viên', 'icon' => 'person'],
                    'quiz_id'       => ['label' => 'Mã bài thi', 'icon' => 'quiz'],
                    'quiz_title'    => ['label' => 'Tên bài kiểm tra', 'icon' => 'quiz'],
                    'attempt_id'    => ['label' => 'Mã lượt thi (Attempt ID)', 'icon' => 'pin'],
                    'current_score' => ['label' => 'Điểm hiện tại', 'icon' => 'grade'],
                    'desired_score' => ['label' => 'Điểm mong muốn / Đề xuất', 'icon' => 'military_tech'],
                    'reason'        => ['label' => 'Lý do khiếu nại của học viên', 'icon' => 'chat_bubble'],
                    'skill_type'    => ['label' => 'Kỹ năng kiểm tra', 'icon' => 'psychology'],
                    'score'         => ['label' => 'Điểm số phê duyệt', 'icon' => 'grade'],
                ]);

            default:
                return $common;
        }
    }

    /**
     * Định dạng giá trị hiển thị thân thiện trên Diff View (chuẩn người dùng, không code hóa)
     */
    public static function formatDisplayValue(string $field, mixed $value, string $entityType, ?array $extra = null): string
    {
        if ($value === null || $value === '' || (is_array($value) && empty($value))) {
            return '<span class="text-muted fst-italic">(trống)</span>';
        }

        // Mô tả / Ghi chú / Nội dung văn bản (loại bỏ thẻ HTML và decode entities, tránh hiển thị code thô <h4>)
        if (in_array($field, ['description', 'note', 'reason', 'reject_reason'])) {
            $clean = trim(strip_tags(html_entity_decode((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            $clean = preg_replace('/\s+/', ' ', $clean);
            if (empty($clean)) {
                return '<span class="text-muted fst-italic">(trống)</span>';
            }
            if (mb_strlen($clean) > 220) {
                return '<div class="small text-body" style="max-height: 120px; overflow-y: auto; line-height: 1.5;">' . htmlspecialchars($clean) . '</div>';
            }
            return '<div class="small text-body">' . htmlspecialchars($clean) . '</div>';
        }

        // Ảnh đại diện / Thumbnail
        if (in_array($field, ['thumbnail', 'avatar'])) {
            if (empty($value)) {
                return '<span class="text-muted fst-italic">(trống)</span>';
            }
            $imgUrl = asset((string)$value);
            $fileName = basename((string)$value);
            return '<div class="d-inline-flex align-items-center gap-2 p-1.5 rounded-3 bg-white border shadow-xs">'
                 . '<img src="' . htmlspecialchars($imgUrl) . '" alt="Thumbnail" class="rounded object-fit-cover" style="width: 44px; height: 44px;" onerror="this.src=\'' . asset('default_images/default.jpg') . '\'">'
                 . '<div class="small"><span class="fw-semibold text-dark d-block text-truncate" style="max-width: 180px;" title="' . htmlspecialchars($fileName) . '">' . htmlspecialchars($fileName) . '</span><span class="text-muted extra-small">Hình ảnh</span></div>'
                 . '</div>';
        }

        // Trình độ khóa học (Level)
        if ($field === 'level') {
            $levelMap = [
                'beginner'     => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Cơ bản (Beginner)</span>',
                'intermediate' => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle">Trung cấp (Intermediate)</span>',
                'advanced'     => '<span class="badge bg-purple-subtle text-purple border border-purple-subtle">Nâng cao (Advanced)</span>',
            ];
            return $levelMap[$value] ?? htmlspecialchars((string)$value);
        }

        // Ngày tháng
        if (in_array($field, ['start_date', 'end_date', 'birthday', 'lesson_date'])) {
            $ts = strtotime((string)$value);
            if ($ts) {
                return '<span class="fw-medium text-dark">' . date('d/m/Y', $ts) . '</span>';
            }
        }

        // Thời lượng
        if ($field === 'duration' && $entityType === self::ENTITY_COURSE) {
            return '<strong>' . (int)$value . ' buổi</strong>';
        }
        if ($field === 'duration_minutes') {
            return '<strong>' . (int)$value . ' phút</strong>';
        }

        // Điểm đầu vào / Điểm mục tiêu
        if (in_array($field, ['target_score', 'entry_score'])) {
            return '<span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-bold px-2.5 py-1">' . htmlspecialchars((string)$value) . '</span>';
        }

        // Tiêu chuẩn tiền tệ
        if ($field === 'price' || $field === 'original_price') {
            return '<strong class="text-success">' . formatCurrency((float)$value) . '</strong>';
        }

        // Sĩ số học viên
        if ($field === 'max_students') {
            return '<strong>' . (int)$value . ' học viên</strong>';
        }

        // Định dạng trạng thái
        if ($field === 'status') {
            $statusMap = [
                'active'    => '<span class="badge bg-success-subtle text-success border border-success-subtle">Đang hoạt động</span>',
                'inactive'  => '<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Ngừng hoạt động</span>',
                'draft'     => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Bản nháp</span>',
                'completed' => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Đã hoàn thành</span>',
                'pending'   => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Chờ xếp lớp / Chờ xử lý</span>',
            ];
            return $statusMap[$value] ?? '<span class="badge bg-light text-dark border">' . htmlspecialchars((string)$value) . '</span>';
        }

        // Loại hợp đồng
        if ($field === 'type' && $entityType === self::ENTITY_CONTRACT) {
            $typeMap = [
                'application' => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle">Đơn đăng ký học</span>',
                'service'     => '<span class="badge bg-success-subtle text-success border border-success-subtle">Hợp đồng đào tạo</span>',
                'labor'       => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Hợp đồng giảng dạy</span>',
            ];
            return $typeMap[$value] ?? htmlspecialchars((string)$value);
        }

        // Kết quả đánh giá
        if ($field === 'rating_result' && $entityType === self::ENTITY_ASSESSMENT) {
            $isPass = (strtoupper((string)$value) === 'PASS');
            return '<span class="badge ' . ($isPass ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle') . '">' . ($isPass ? 'ĐẠT (Pass)' : 'CHƯA ĐẠT (Fail)') . '</span>';
        }

        // Overall Band
        if ($field === 'overall_band' && $entityType === self::ENTITY_ASSESSMENT) {
            return '<strong class="text-primary fs-6">' . htmlspecialchars((string)$value) . '</strong>';
        }

        // Tiêu chí chi tiết chấm thi IELTS (Speaking & Writing) - hiển thị thân thiện không dùng JSON/bảng code
        if (in_array($field, ['speaking_details', 'writing_task1_details', 'writing_task2_details']) && $entityType === self::ENTITY_ASSESSMENT) {
            $decoded = is_string($value) ? json_decode($value, true) : (is_array($value) ? $value : null);
            if (is_array($decoded)) {
                $criteriaNames = [
                    'fluency_coherence'   => 'Độ lưu loát & Mạch lạc',
                    'lexical_resource'    => 'Vốn từ vựng',
                    'grammatical_range'   => 'Ngữ pháp & Độ chính xác',
                    'grammar'             => 'Ngữ pháp & Cấu trúc câu',
                    'pronunciation'       => 'Phát âm & Ngữ điệu',
                    'task_achievement'    => 'Đáp ứng yêu cầu (Task 1)',
                    'task_response'       => 'Đáp ứng yêu cầu (Task 2)',
                    'coherence_cohesion'  => 'Tính liên kết & Mạch lạc',
                ];
                $itemsHtml = [];
                foreach ($decoded as $k => $v) {
                    $critLabel = $criteriaNames[$k] ?? ucfirst(str_replace('_', ' ', $k));
                    $valStr = is_array($v) ? implode(', ', $v) : (string)$v;
                    $itemsHtml[] = '<div class="d-inline-flex align-items-center gap-1 bg-light border rounded-pill px-2.5 py-1 small me-1 mb-1">'
                                 . '<span class="text-muted">' . htmlspecialchars($critLabel) . ':</span> '
                                 . '<strong class="text-primary">' . htmlspecialchars($valStr) . '</strong>'
                                 . '</div>';
                }
                return '<div class="d-flex flex-wrap gap-1 mt-1">' . implode('', $itemsHtml) . '</div>';
            }
        }

        // ID giảng viên / user / học viên
        if (in_array($field, ['user_id', 'student_id', 'teacher_id'])) {
            $nameKey = str_replace('_id', '_name', $field);
            $name = $extra[$nameKey] ?? null;
            if ($name) {
                return '<strong>' . htmlspecialchars($name) . '</strong> <span class="text-muted small">(ID: #' . (int)$value . ')</span>';
            }
            return 'ID: #' . (int)$value;
        }

        // ID khóa học / lớp học
        if (in_array($field, ['course_id', 'class_id'])) {
            $nameKey = str_replace('_id', '_name', $field);
            $name = $extra[$nameKey] ?? null;
            if ($name) {
                return '<strong>' . htmlspecialchars($name) . '</strong> <span class="text-muted small">(#' . (int)$value . ')</span>';
            }
            return 'ID: #' . (int)$value;
        }

        // Nội dung hợp đồng (JSON -> danh sách thân thiện)
        if ($field === 'content') {
            $decoded = is_string($value) ? json_decode($value, true) : (is_array($value) ? $value : null);
            if (is_array($decoded)) {
                $itemsHtml = [];
                foreach ($decoded as $k => $v) {
                    $valStr = is_array($v) ? implode(', ', array_map(fn($item) => is_array($item) ? json_encode($item, JSON_UNESCAPED_UNICODE) : (string)$item, $v)) : (string)$v;
                    $itemsHtml[] = '<div class="mb-1 small"><span class="fw-semibold text-secondary">• ' . htmlspecialchars((string)$k) . ':</span> ' . htmlspecialchars($valStr) . '</div>';
                }
                return '<div class="p-2 bg-light rounded-3 border mt-1">' . implode('', $itemsHtml) . '</div>';
            }
        }

        // Danh sách học viên (mảng)
        if ($field === 'student_ids' && is_array($value)) {
            $studentNames = $extra['student_names'] ?? [];
            if (!empty($studentNames)) {
                $items = array_map(fn($n) => '<span class="badge bg-light text-body border me-1 mb-1 px-2 py-1"><span class="material-symbols-outlined fs-6 align-middle me-0.5 text-primary">person</span>' . htmlspecialchars($n) . '</span>', $studentNames);
                return '<div class="d-flex flex-wrap align-items-center gap-1">' . implode(' ', $items) . '</div>';
            }
            return '<strong>' . count($value) . ' học viên</strong>';
        }

        // Nếu là mảng thông thường
        if (is_array($value)) {
            $cleanItems = array_map(fn($item) => is_scalar($item) ? (string)$item : json_encode($item, JSON_UNESCAPED_UNICODE), $value);
            return htmlspecialchars(implode(', ', $cleanItems));
        }

        return htmlspecialchars((string)$value);
    }

    /**
     * So sánh 2 giá trị một cách thông minh (bỏ qua khác biệt định dạng kỹ thuật số/HTML entity)
     */
    public static function isValuesEqual(mixed $valBefore, mixed $valAfter, string $key): bool
    {
        $emptyBefore = ($valBefore === null || $valBefore === '' || (is_array($valBefore) && empty($valBefore)));
        $emptyAfter  = ($valAfter === null || $valAfter === '' || (is_array($valAfter) && empty($valAfter)));
        if ($emptyBefore && $emptyAfter) return true;
        if ($emptyBefore !== $emptyAfter) return false;

        // So sánh số (ví dụ: price '2000000.00' vs 2000000, target_score '1.5' vs 1.5)
        if (is_numeric($valBefore) && is_numeric($valAfter)) {
            return (float)$valBefore == (float)$valAfter;
        }

        // So sánh mảng
        if (is_array($valBefore) || is_array($valAfter)) {
            return json_encode($valBefore) === json_encode($valAfter);
        }

        // So sánh văn bản phong phú / rich text / HTML (loại bỏ thẻ và khoảng trắng thừa để tránh báo sai do & vs &amp;)
        if (in_array($key, ['description', 'content', 'note', 'reason', 'reject_reason'])) {
            $cleanB = trim(strip_tags(html_entity_decode((string)$valBefore, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            $cleanA = trim(strip_tags(html_entity_decode((string)$valAfter, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            $cleanB = preg_replace('/\s+/', ' ', $cleanB);
            $cleanA = preg_replace('/\s+/', ' ', $cleanA);
            return $cleanB === $cleanA;
        }

        return (string)$valBefore === (string)$valAfter;
    }

    /**
     * Tạo danh sách tóm tắt các thay đổi trực quan (Visual Diff Summary)
     * Thân thiện với người dùng thường: "Số lượng học viên: 18 → 30"
     */
    public static function getHumanReadableDiffSummary(array|string|null $before, array|string|null $after, string $action, string $entityType, ?array $extra = null): array
    {
        if (is_string($before)) {
            $before = json_decode($before, true) ?: [];
        }
        if (is_string($after)) {
            $after = json_decode($after, true) ?: [];
        }
        $before = is_array($before) ? $before : [];
        $after  = is_array($after) ? $after : [];

        $fieldLabels = self::getFieldLabels($entityType);

        // Với hành động Cập nhật (Update), chỉ so sánh các trường dữ liệu có mặt trong $after
        // để tránh hiển thị sai các cột DB không nằm trong form cập nhật (như start_date, level,...)
        if ($action === self::ACTION_UPDATE && !empty($after)) {
            $allKeys = array_keys($after);
        } else {
            $allKeys = array_unique(array_merge(
                array_keys($fieldLabels),
                array_keys($before ?: []),
                array_keys($after ?: [])
            ));
        }

        $ignoredKeys = [
            'password', 'created_at', 'updated_at', 'enrolled_month', 'id', 'deleted_at',
            'remember_token', 'token', 'email_verified_at', 'user_id', '_csrf_token'
        ];
        $allKeys = array_diff($allKeys, $ignoredKeys);

        $summary = [];

        foreach ($allKeys as $key) {
            $valBefore = $before[$key] ?? null;
            $valAfter  = $after[$key] ?? null;

            $isChanged = false;
            if ($action === self::ACTION_CREATE || $action === self::ACTION_DELETE) {
                $isChanged = true;
            } elseif ($action === self::ACTION_ADD_STUDENT || $action === self::ACTION_REMOVE_STUDENT) {
                $isChanged = !empty($valAfter) || !empty($valBefore);
            } else {
                $isChanged = !self::isValuesEqual($valBefore, $valAfter, $key);
            }

            if (!$isChanged) {
                continue;
            }

            $fInfo = $fieldLabels[$key] ?? [
                'label' => ucfirst(str_replace('_', ' ', $key)),
                'icon'  => 'label'
            ];

            // Render trước và sau
            $beforeHtml = ($valBefore === null || $valBefore === '' || (is_array($valBefore) && empty($valBefore)))
                ? '<span class="text-muted fst-italic">(trống)</span>'
                : self::formatDisplayValue($key, $valBefore, $entityType, $extra);

            $afterHtml = ($valAfter === null || $valAfter === '' || (is_array($valAfter) && empty($valAfter)))
                ? '<span class="text-muted fst-italic">(trống)</span>'
                : self::formatDisplayValue($key, $valAfter, $entityType, $extra);

            // Plain text cho tóm tắt & kiểm tra đối soát trực quan (Visual Diff Check)
            $cleanBefore = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string)$beforeHtml, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
            $cleanAfter  = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string)$afterHtml, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));

            // Nếu giá trị trực quan trước và sau đều giống nhau (hoặc cùng rỗng): KHÔNG HIỂN THỊ
            if ($action !== self::ACTION_CREATE && $action !== self::ACTION_DELETE) {
                if ($cleanBefore === $cleanAfter || $beforeHtml === $afterHtml) {
                    continue;
                }
            }

            $beforePlain = strip_tags($beforeHtml);
            $afterPlain  = strip_tags($afterHtml);

            if ($action === 'create') {
                $diffText = "{$fInfo['label']}: (trống) → {$afterPlain}";
            } elseif ($action === 'delete') {
                $diffText = "{$fInfo['label']}: {$beforePlain} → (Đã xóa)";
            } else {
                $diffText = "{$fInfo['label']}: {$beforePlain} → {$afterPlain}";
            }

            $summary[] = [
                'key'          => $key,
                'label'        => $fInfo['label'],
                'icon'         => $fInfo['icon'],
                'before_html'  => $beforeHtml,
                'after_html'   => $afterHtml,
                'before_plain' => $beforePlain,
                'after_plain'  => $afterPlain,
                'diff_text'    => $diffText,
            ];
        }

        return $summary;
    }
}

