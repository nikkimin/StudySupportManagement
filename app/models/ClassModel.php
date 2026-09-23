<?php
/**
 * ClassModel - Quản lý lớp học
 */
class ClassModel extends Model
{
    protected string $table = 'classes';

    // ── Danh sách có filter ───────────────────────────────────────

    public function getFiltered(
        string $keyword = '',
        array|string $status = '',
        string $room = '',
        string $schedule = '',
        int $maxCapacity = 0,
        string $sort = 'newest',
        array $teacherIds = []
    ): array {
        $sql = "SELECT cl.*,
                       c.name  AS course_name,
                       c.level AS course_level,
                       u.full_name AS teacher_name,
                       COUNT(e.id) AS student_count,
                       (SELECT COUNT(*) FROM `lessons` l WHERE l.class_id = cl.id) AS lesson_count
                FROM `classes` cl
                LEFT JOIN `courses`     c ON cl.course_id  = c.id
                LEFT JOIN `users`       u ON cl.teacher_id = u.id
                LEFT JOIN `enrollments` e ON e.class_id    = cl.id
                                         AND e.status = 'active'
                WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql     .= " AND (cl.`name` LIKE ? OR c.`name` LIKE ? OR u.`full_name` LIKE ?)";
            $kw       = "%{$keyword}%";
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        if (is_array($status) && !empty($status)) {
            $hasEmpty = in_array('empty', $status);
            $sList = array_filter($status, fn($s) => $s !== 'empty');
            
            $statusConds = [];
            if (!empty($sList)) {
                $placeholders = implode(',', array_fill(0, count($sList), '?'));
                $statusConds[] = "cl.`status` IN ($placeholders)";
                foreach ($sList as $s) {
                    $params[] = $s;
                }
            }
            if ($hasEmpty) {
                $statusConds[] = "cl.`status` IS NULL OR cl.`status` = ''";
            }
            
            if (!empty($statusConds)) {
                $sql .= " AND (" . implode(" OR ", $statusConds) . ")";
            }
        } elseif (is_string($status) && $status !== '') {
            $sql     .= " AND cl.`status` = ?";
            $params[] = $status;
        }

        if (!empty($teacherIds)) {
            $hasEmpty = in_array('empty', $teacherIds);
            $tList = array_filter($teacherIds, fn($t) => $t !== 'empty');
            
            $teacherConds = [];
            if (!empty($tList)) {
                $placeholders = implode(',', array_fill(0, count($tList), '?'));
                $teacherConds[] = "cl.`teacher_id` IN ($placeholders)";
                foreach ($tList as $t) {
                    $params[] = (int)$t;
                }
            }
            if ($hasEmpty) {
                $teacherConds[] = "cl.`teacher_id` IS NULL OR cl.`teacher_id` = 0";
            }
            
            if (!empty($teacherConds)) {
                $sql .= " AND (" . implode(" OR ", $teacherConds) . ")";
            }
        }

        if ($room !== '') {
            if ($room === 'empty') {
                $sql .= " AND (cl.`room` IS NULL OR cl.`room` = '')";
            } else {
                $sql .= " AND cl.`room` LIKE ?";
                $params[] = "%{$room}%";
            }
        }

        if ($schedule !== '') {
            if ($schedule === 'empty') {
                $sql .= " AND (cl.`schedule` IS NULL OR cl.`schedule` = '')";
            } else {
                $sql .= " AND cl.`schedule` LIKE ?";
                $params[] = "%{$schedule}%";
            }
        }

        $sql .= " GROUP BY cl.id";
        
        if ($maxCapacity > 0) {
            $sql .= " HAVING COUNT(e.id) <= ?";
            $params[] = $maxCapacity;
        }

        $orderBy = match ($sort) {
            'oldest'     => 'cl.`created_at` ASC',
            'name_asc'   => 'cl.`name` ASC',
            'name_desc'  => 'cl.`name` DESC',
            default      => 'cl.`created_at` DESC',
        };

        return $this->db->query("{$sql} ORDER BY {$orderBy}", $params);
    }

    // ── Chi tiết lớp (kèm thông tin liên quan) ───────────────────

    public function getDetail(int $id): array|false
    {
        return $this->db->queryOne(
            "SELECT cl.*,
                    c.name  AS course_name,
                    c.level AS course_level,
                    c.price AS course_price,
                    u.full_name  AS teacher_name,
                    u.email      AS teacher_email,
                    u.phone      AS teacher_phone
             FROM `classes` cl
             LEFT JOIN `courses` c ON cl.course_id  = c.id 
             LEFT JOIN `users`   u ON cl.teacher_id = u.id
             WHERE cl.id = ?",
            [$id]
        );
    }

    // ── Danh sách học viên trong lớp ─────────────────────────────

    public function getStudents(int $classId): array
    {
        return $this->db->query(
            "SELECT u.id, u.full_name, u.email, u.phone, u.avatar, u.status,
                    e.id AS enrollment_id,
                    e.enrolled_at,
                    e.status AS enrollment_status,
                    (SELECT COUNT(*) FROM attendances a WHERE a.student_id = u.id AND a.class_id = e.class_id AND a.is_completed = 1) AS completed_count,
                    (SELECT co.duration FROM courses co WHERE co.id = e.course_id) AS course_duration
             FROM `enrollments` e
             JOIN `users` u ON e.student_id = u.id
             WHERE e.class_id = ?
             ORDER BY e.enrolled_at DESC",
            [$classId]
        );
    }

    // ── Kiểm tra học viên đã trong lớp chưa ──────────────────────

    public function isStudentEnrolled(int $classId, int $studentId): bool
    {
        $row = $this->db->queryOne(
            "SELECT id FROM `enrollments`
             WHERE class_id = ? AND student_id = ? AND status = 'active'
             LIMIT 1",
            [$classId, $studentId]
        );
        return (bool) $row;
    }

    // ── Thêm học viên vào lớp ────────────────────────────────────

    public function addStudent(int $classId, int $studentId, int $courseId): bool
    {
        // Kiểm tra sĩ số (chỉ đếm học viên active)
        $class = $this->find($classId);
        if (!$class) return false;

        $current = $this->countStudents($classId);
        if ($current >= (int) $class['max_students']) return false;

        // Nếu học viên có bản ghi placeholder chưa gán khóa học, tận dụng bản ghi đó
        $emptyRow = $this->db->queryOne(
            "SELECT id FROM `enrollments` WHERE student_id = ? AND course_id IS NULL LIMIT 1",
            [$studentId]
        );
        if ($emptyRow) {
            $this->db->execute(
                "UPDATE `enrollments` SET course_id = ?, class_id = ?, status = 'active', enrolled_at = NOW() WHERE id = ?",
                [$courseId, $classId, (int)$emptyRow['id']]
            );
            return true;
        }

        $this->db->execute(
            "INSERT INTO `enrollments` (student_id, course_id, class_id, status, enrolled_at)
             VALUES (?, ?, ?, 'active', NOW())
             ON DUPLICATE KEY UPDATE class_id = VALUES(class_id), status = 'active', enrolled_at = NOW()",
            [$studentId, $courseId, $classId]
        );
        return true;
    }

    // ── Xóa học viên khỏi lớp ────────────────────────────────────

    public function removeStudent(int $enrollmentId): void
    {
        $this->db->execute(
            "DELETE FROM `enrollments` WHERE id = ?",
            [$enrollmentId]
        );
    }

    // ── Đổi trạng thái enrollment ─────────────────────────────────

    public function updateEnrollmentStatus(int $enrollmentId, string $status): void
    {
        $this->db->execute(
            "UPDATE `enrollments` SET `status` = ? WHERE `id` = ?",
            [$status, $enrollmentId]
        );
    }

    // ── Đếm lớp theo trạng thái ──────────────────────────────────

    public function countByStatus(): array
    {
        return $this->db->query(
            "SELECT `status`, COUNT(*) AS total FROM `classes` GROUP BY `status`"
        );
    }

    // ── Đếm học viên ─────────────────────────────────────────────

    public function countStudents(int $classId): int
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as total FROM `enrollments`
             WHERE class_id = ? AND status = 'active'",
            [$classId]
        );
        return (int) ($row['total'] ?? 0);
    }

    // ── Lấy lớp theo giáo viên ────────────────────────────────────

    public function getActiveByCourse(int $courseId): array
    {
        return $this->db->query(
            "SELECT id, name, course_id, schedule, room, max_students
             FROM classes WHERE course_id = ? AND status = 'active' ORDER BY name ASC",
            [$courseId]
        );
    }

    public function getByTeacher(int $teacherId): array
    {
        return $this->db->query(
            "SELECT cl.*, c.name AS course_name, c.level AS course_level, c.thumbnail AS course_thumbnail,
                    (SELECT COUNT(*) FROM `enrollments` e WHERE e.class_id = cl.id AND e.status = 'active') AS student_count
             FROM `classes` cl
             JOIN `courses` c ON cl.course_id = c.id
             WHERE cl.teacher_id = ? AND cl.status = 'active'
             ORDER BY cl.name ASC",
            [$teacherId]
        );
    }

    public function getAllWithCourse(): array
    {
        return $this->db->query(
            "SELECT cl.*, c.name AS course_name, c.level AS course_level
             FROM `classes` cl
             JOIN `courses` c ON cl.course_id = c.id
             ORDER BY cl.name ASC"
        );
    }

    public function getAllWithStudentCount(): array
    {
        return $this->db->query(
            "SELECT cl.*, 
                    (SELECT COUNT(*) FROM `enrollments` e WHERE e.class_id = cl.id AND e.status = 'active') AS student_count
             FROM `classes` cl
             ORDER BY cl.name ASC"
        );
    }

    // ── Tài liệu đính kèm ─────────────────────────────────────────

    public function getMaterials(int $classId): array
    {
        return $this->db->query(
            "SELECT * FROM `materials` WHERE class_id = ? ORDER BY created_at ASC",
            [$classId]
        );
    }

    public function addMaterial(int $classId, string $title, string $filePath, string $fileType, int $fileSize): void
    {
        $this->db->execute(
            "INSERT INTO `materials` (class_id, title, file_path, file_type, file_size, created_at)
             VALUES (?, ?, ?, ?, ?, NOW())",
            [$classId, $title, $filePath, $fileType, $fileSize]
        );
    }

    public function deleteMaterial(int $materialId): ?string
    {
        $mat = $this->db->queryOne(
            "SELECT file_path FROM `materials` WHERE id = ?", [$materialId]
        );
        if ($mat) {
            $this->db->execute("DELETE FROM `materials` WHERE id = ?", [$materialId]);
            return $mat['file_path'];
        }
        return null;
    }

    // ── Tự động tạo ca học/buổi học từ lịch học ─────────────────────

    public function generateSessions(int $classId): void
    {
        $class = $this->getDetail($classId);
        if (!$class) return;

        $scheduleStr = $class['schedule'];
        if (empty($scheduleStr)) return;

        $course = $this->db->queryOne("SELECT duration, start_date FROM courses WHERE id = ?", [$class['course_id']]);
        if (!$course) return;

        $totalSessions = (int)($course['duration'] ?? 20);
        $startDateStr = $course['start_date'] ?: date('Y-m-d');

        $rules = explode(';', $scheduleStr);
        $activeDays = [];
        
        $dayMap = [
            '2' => 1,
            '3' => 2,
            '4' => 3,
            '5' => 4,
            '6' => 5,
            '7' => 6,
            'CN' => 7,
            'Chủ nhật' => 7
        ];

        foreach ($rules as $rule) {
            $rule = trim($rule);
            if (empty($rule)) continue;
            
            $parts = explode('|', $rule);
            if (count($parts) < 2) continue;
            
            $daysPart = trim($parts[0]);
            $timePart = trim($parts[1]);
            
            $times = explode('-', $timePart);
            $startTime = trim($times[0] ?? '18:00');
            $endTime = trim($times[1] ?? '21:00');
            
            if (strlen($startTime) === 5) $startTime .= ':00';
            if (strlen($endTime) === 5) $endTime .= ':00';
            
            foreach ($dayMap as $key => $num) {
                if ($key === 'CN') {
                    if (stripos($daysPart, 'CN') !== false || stripos($daysPart, 'Chủ nhật') !== false) {
                        $activeDays[$num][] = ['start' => $startTime, 'end' => $endTime];
                    }
                } else {
                    if (stripos($daysPart, $key) !== false) {
                        $activeDays[$num][] = ['start' => $startTime, 'end' => $endTime];
                    }
                }
            }
        }

        if (empty($activeDays)) return;

        // 1. Xóa các bài học (lessons) của lớp này có trạng thái 'upcoming' (chưa dạy)
        $this->db->execute(
            "DELETE FROM lessons WHERE class_id = ? AND status = 'upcoming'",
            [$classId]
        );

        // 2. Xóa các ca học (class_sessions) của lớp này mà không có bài học liên kết
        $this->db->execute(
            "DELETE FROM class_sessions 
             WHERE class_id = ? 
               AND id NOT IN (SELECT DISTINCT class_session_id FROM lessons WHERE class_session_id IS NOT NULL)",
            [$classId]
        );

        $existingSessionsCount = (int)$this->db->queryOne(
            "SELECT COUNT(*) AS total FROM class_sessions WHERE class_id = ?",
            [$classId]
        )['total'];

        $sessionsToGenerate = $totalSessions - $existingSessionsCount;
        if ($sessionsToGenerate <= 0) return;

        // Lấy số thứ tự bài học tiếp theo (order_num) của các bài học cũ còn giữ lại
        $maxOrderNumRow = $this->db->queryOne(
            "SELECT COALESCE(MAX(order_num), 0) AS max_order FROM lessons WHERE class_id = ?",
            [$classId]
        );
        $startOrderNum = (int)($maxOrderNumRow['max_order'] ?? 0) + 1;

        $currentDate = new DateTime($startDateStr);
        $generatedCount = 0;
        $searchLimit = 365;
        $searchDay = 0;

        while ($generatedCount < $sessionsToGenerate && $searchDay < $searchLimit) {
            $dayOfWeek = (int)$currentDate->format('N');
            
            if (isset($activeDays[$dayOfWeek])) {
                foreach ($activeDays[$dayOfWeek] as $slot) {
                    if ($generatedCount >= $sessionsToGenerate) break;
                    
                    // Kiểm tra xem ca học tại ngày này, giờ này đã có trong CSDL chưa (tránh tạo đè các ca cũ)
                    $exists = $this->db->queryOne(
                        "SELECT id FROM class_sessions WHERE class_id = ? AND session_date = ? AND start_time = ?",
                        [$classId, $currentDate->format('Y-m-d'), $slot['start']]
                    );
                    if ($exists) {
                        continue;
                    }

                    $this->db->execute(
                        "INSERT INTO class_sessions (class_id, session_date, start_time, end_time, room, status)
                         VALUES (?, ?, ?, ?, ?, 'upcoming')",
                        [
                            $classId,
                            $currentDate->format('Y-m-d'),
                            $slot['start'],
                            $slot['end'],
                            $class['room'] ?: null
                        ]
                    );
                    $classSessionId = $this->db->lastInsertId();

                    $generatedCount++;
                }
            }
            
            $currentDate->modify('+1 day');
            $searchDay++;
        }
    }

    public function getDisplayName(array $class): string
    {
        $name = trim($class['name'] ?? '');
        $room = trim($class['room'] ?? '');
        
        if ($room !== '') {
            return "{$name} - {$room}";
        }
        return $name;
    }
}