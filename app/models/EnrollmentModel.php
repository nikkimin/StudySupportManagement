<?php
class EnrollmentModel extends Model
// EnrollmentModel - Quản lý đăng ký học
{
    protected string $table = 'enrollments';

    public function getCoursesWithClass(int $studentId, ?string $status = 'active'): array
    {
        $sql = "SELECT e.id as enrollment_id, e.enrolled_at, e.status as enroll_status,
                    c.id as course_id, c.name as course_name, c.description, c.thumbnail as course_thumbnail,
                    c.level, c.duration, c.entry_score, c.target_score,
                    cl.id as class_id, cl.name as class_name, cl.schedule, cl.room, cl.image as class_image,
                    u.full_name as teacher_name,
                    (SELECT COUNT(*) FROM attendances a WHERE a.student_id = e.student_id AND a.class_id = cl.id AND a.is_completed = 1) AS completed_count
             FROM enrollments e
             JOIN courses c  ON e.course_id = c.id
             LEFT JOIN classes cl ON e.class_id = cl.id
             LEFT JOIN users u   ON cl.teacher_id = u.id
             WHERE e.student_id = ?";
        $params = [$studentId];
        if ($status !== null && $status !== 'all') {
            $sql .= " AND e.status = ?";
            $params[] = $status;
        } elseif ($status === 'all') {
            $sql .= " AND e.status != 'dropped'";
        } else {
            $sql .= " AND e.status = 'active'";
        }
        $sql .= " ORDER BY e.enrolled_at DESC";
        return $this->db->query($sql, $params);
    }

    public function countActive(int $studentId): int
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as total FROM enrollments WHERE student_id = ? AND status = 'active'",
            [$studentId]
        );
        return (int)($row['total'] ?? 0);
    }

    public function getCourseDetail(int $studentId, int $classId): array|false
    {
        return $this->db->queryOne(
            "SELECT e.id as enrollment_id, e.enrolled_at, e.status as enroll_status,
                    c.id as course_id, c.name as course_name, c.description, c.level, c.thumbnail as course_thumbnail,
                    c.price, c.duration, c.entry_score, c.target_score,
                    cl.id as class_id, cl.name as class_name, cl.schedule, cl.room, cl.image as class_image,
                    cl.max_students, cl.status as class_status,
                    u.full_name as teacher_name, u.email as teacher_email, u.phone as teacher_phone
             FROM enrollments e
             JOIN courses c  ON e.course_id = c.id
             LEFT JOIN classes cl ON e.class_id = cl.id
             LEFT JOIN users u   ON cl.teacher_id = u.id
             WHERE e.student_id = ? AND e.class_id = ? AND e.status = 'active'
             LIMIT 1",
            [$studentId, $classId]
        );
    }

    public function getFilteredEnrollments(
        string $keyword = '',
        array|string $status = '',
        array|string $courseIds = '',
        array|string $classIds = '',
        int $recentTime = 0,
        string $recentUnit = 'days',
        string $enrolledMonth = '',
        string $fromDate = '',
        string $toDate = ''
    ): array {
        $sql = "SELECT e.*, c.name as course_name, cl.name as class_name, u.full_name as student_name, u.email as student_email
                FROM enrollments e
                JOIN users u ON e.student_id = u.id
                LEFT JOIN courses c ON e.course_id = c.id
                LEFT JOIN classes cl ON e.class_id = cl.id
                WHERE 1=1";
        $params = [];

        if ($fromDate !== '') {
            $sql .= " AND DATE(e.enrolled_at) >= ?";
            $params[] = $fromDate;
        }

        if ($toDate !== '') {
            $sql .= " AND DATE(e.enrolled_at) <= ?";
            $params[] = $toDate;
        }

        if ($enrolledMonth !== '') {
            $sql .= " AND DATE_FORMAT(e.enrolled_at, '%Y-%m') = ?";
            $params[] = $enrolledMonth;
        }

        if ($keyword !== '') {
            $sql .= " AND (u.full_name LIKE ? OR u.email LIKE ? OR c.name LIKE ?)";
            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
        }

        if (is_array($status) && !empty($status)) {
            $hasEmpty = in_array('empty', $status);
            $sList = array_filter($status, fn($s) => $s !== 'empty');
            if (in_array('dropped', $sList, true) && !in_array('cancelled', $sList, true)) {
                $sList[] = 'cancelled';
            }
            $sList = array_values(array_unique($sList));
            
            $statusConds = [];
            if (!empty($sList)) {
                $placeholders = implode(',', array_fill(0, count($sList), '?'));
                $statusConds[] = "e.status IN ($placeholders)";
                foreach ($sList as $s) $params[] = $s;
            }
            if ($hasEmpty) {
                $statusConds[] = "e.status IS NULL OR e.status = ''";
            }
            if (!empty($statusConds)) {
                $sql .= " AND (" . implode(" OR ", $statusConds) . ")";
            }
        } elseif (is_string($status) && $status !== '') {
            if ($status === 'dropped') {
                $sql .= " AND (e.status = 'dropped' OR e.status = 'cancelled')";
            } else {
                $sql .= " AND e.status = ?";
                $params[] = $status;
            }
        }

        if ($recentTime > 0 && $fromDate === '' && $toDate === '') {
            $unitMap = ['days' => 'DAY', 'months' => 'MONTH', 'years' => 'YEAR'];
            $unit = $unitMap[$recentUnit] ?? 'DAY';
            $sql .= " AND DATE(e.enrolled_at) >= DATE_SUB(CURDATE(), INTERVAL ? $unit)";
            $params[] = $recentTime;
        }

        if (is_array($courseIds) && !empty($courseIds)) {
            $hasEmpty = in_array('empty', $courseIds) || in_array('0', $courseIds) || in_array('unassigned', $courseIds);
            $validCourseIds = array_map('intval', array_filter($courseIds, fn($v) => is_numeric($v) && (int)$v > 0));
            $courseConds = [];
            if (!empty($validCourseIds)) {
                $placeholders = implode(',', array_fill(0, count($validCourseIds), '?'));
                $courseConds[] = "e.course_id IN ($placeholders)";
                foreach ($validCourseIds as $cid) $params[] = $cid;
            }
            if ($hasEmpty) {
                $courseConds[] = "e.course_id IS NULL OR e.course_id = 0";
            }
            if (!empty($courseConds)) {
                $sql .= " AND (" . implode(" OR ", $courseConds) . ")";
            }
        } elseif (is_string($courseIds) && $courseIds !== '') {
            if ($courseIds === 'empty' || $courseIds === '0' || $courseIds === 'unassigned') {
                $sql .= " AND (e.course_id IS NULL OR e.course_id = 0)";
            } elseif (is_numeric($courseIds)) {
                $sql .= " AND e.course_id = ?";
                $params[] = (int) $courseIds;
            }
        }

        if (is_array($classIds) && !empty($classIds)) {
            $hasEmpty = in_array('empty', $classIds) || in_array('0', $classIds) || in_array('unassigned', $classIds);
            $validClassIds = array_map('intval', array_filter($classIds, fn($v) => is_numeric($v) && (int)$v > 0));
            $classConds = [];
            if (!empty($validClassIds)) {
                $placeholders = implode(',', array_fill(0, count($validClassIds), '?'));
                $classConds[] = "e.class_id IN ($placeholders)";
                foreach ($validClassIds as $clid) $params[] = $clid;
            }
            if ($hasEmpty) {
                $classConds[] = "e.class_id IS NULL OR e.class_id = 0";
            }
            if (!empty($classConds)) {
                $sql .= " AND (" . implode(" OR ", $classConds) . ")";
            }
        } elseif (is_string($classIds) && $classIds !== '') {
            if ($classIds === 'empty' || $classIds === '0' || $classIds === 'unassigned') {
                $sql .= " AND (e.class_id IS NULL OR e.class_id = 0)";
            } elseif (is_numeric($classIds)) {
                $sql .= " AND e.class_id = ?";
                $params[] = (int) $classIds;
            }
        }

        $sql .= " ORDER BY e.enrolled_at DESC";
        return $this->db->query($sql, $params);
    }

    public function checkCourseConflict(int $studentId, int $courseId, int $excludeEnrollmentId = 0): bool
    {
        if ($courseId <= 0) return false;
        // Kiểm tra nếu học viên đã có bản ghi đăng ký active khác trong CHÍNH khóa học này
        $row = $this->db->queryOne(
            "SELECT id FROM enrollments
             WHERE student_id = ? AND course_id = ? AND id != ? AND status = 'active'
             LIMIT 1",
            [$studentId, $courseId, $excludeEnrollmentId]
        );
        return (bool) $row;
    }

    public function checkClassConflict(int $studentId, int $classId, int $excludeEnrollmentId = 0): bool
    {
        if ($classId <= 0) return false;
        
        $class = $this->db->queryOne("SELECT course_id FROM classes WHERE id = ?", [$classId]);
        if (!$class) return false;
        $courseId = $class['course_id'];

        // Học viên chỉ được học 1 lớp trong khóa học đó
        $row = $this->db->queryOne(
            "SELECT id FROM enrollments 
             WHERE student_id = ? AND course_id = ? AND class_id != ? AND id != ? AND status = 'active'
             LIMIT 1",
            [$studentId, $courseId, $classId, $excludeEnrollmentId]
        );
        return (bool) $row;
    }

    public function checkLevelRequirement(int $studentId, int $courseId): ?string
    {
        $course = $this->db->queryOne(
            "SELECT level, entry_score FROM courses WHERE id = ?",
            [$courseId]
        );
        if (!$course) return 'Khóa học không tồn tại.';

        $requiredScore = $this->scoreLowerBound($course['entry_score'] ?? null);
        if ($requiredScore !== null) {
            $student = $this->db->queryOne("SELECT current_score, entry_score FROM users WHERE id = ?", [$studentId]);
            $currentScore = $this->scoreLowerBound($student['current_score'] ?? null);
            $entryScore = $this->scoreLowerBound($student['entry_score'] ?? null);
            
            $maxScore = null;
            if ($currentScore !== null && $entryScore !== null) {
                $maxScore = max($currentScore, $entryScore);
            } elseif ($currentScore !== null) {
                $maxScore = $currentScore;
            } elseif ($entryScore !== null) {
                $maxScore = $entryScore;
            }

            if ($maxScore === null || $maxScore < $requiredScore) {
                return "Điểm của học viên (Đầu vào: " . ($entryScore ?? '—') . ", Hiện tại: " . ($currentScore ?? '—') . ") chưa đạt điều kiện đầu vào của khóa học (Yêu cầu: " . $requiredScore . ").";
            }
        }

        $levels = ['beginner' => 0, 'intermediate' => 1, 'advanced' => 2];
        $level = $course['level'] ?? 'beginner';
        $requiredLevel = array_search($levels[$level] - 1, $levels, true);
        if ($requiredLevel === false) return null;

        $completed = $this->db->queryOne(
            "SELECT e.id FROM enrollments e
             JOIN courses c ON c.id = e.course_id
             JOIN classes cl ON cl.id = e.class_id
             WHERE e.student_id = ? AND c.level = ? AND cl.status = 'completed'
             LIMIT 1",
            [$studentId, $requiredLevel]
        );
        return $completed ? null : 'Học viên phải hoàn thành khóa học cấp độ thấp hơn trước.';
    }

    private function scoreLowerBound(?string $score): ?float
    {
        if ($score === null || trim($score) === '') return null;
        if (!preg_match('/\d+(?:\.\d+)?/', $score, $matches)) return null;
        return (float)$matches[0];
    }

    public function validateEnrollment(int $studentId, int $courseId, int $classId, int $excludeEnrollmentId = 0): ?string
    {
        $class = $this->db->queryOne(
            "SELECT cl.*, c.level FROM classes cl JOIN courses c ON c.id = cl.course_id WHERE cl.id = ? AND cl.course_id = ?",
            [$classId, $courseId]
        );
        if (!$class || $class['status'] !== 'active') return 'Lớp học không hợp lệ hoặc chưa được mở.';

        // Check if student has active enrollment in another class of the same course
        $activeSameCourse = $this->db->queryOne(
            "SELECT e.id, cl.name as class_name FROM enrollments e
             LEFT JOIN classes cl ON cl.id = e.class_id
             WHERE e.student_id = ? AND e.course_id = ? AND e.status = 'active' AND e.id != ?
               AND (e.class_id IS NULL OR cl.status <> 'completed')
             LIMIT 1",
            [$studentId, $courseId, $excludeEnrollmentId]
        );
        if ($activeSameCourse) {
            return "Học viên chỉ được phép học 1 lớp trong khóa học này (Đang tham gia lớp: " . $activeSameCourse['class_name'] . ").";
        }

        // Kiểm tra trùng lịch học với các lớp đang học khác
        if (!empty($class['schedule'])) {
            $activeClash = $this->db->queryOne(
                "SELECT cl.id, cl.name as class_name, cl.schedule
                 FROM enrollments e
                 JOIN classes cl ON e.class_id = cl.id
                 WHERE e.student_id = ? AND e.status = 'active' AND e.class_id != ?
                   AND cl.schedule IS NOT NULL AND cl.schedule != '' AND cl.schedule = ?
                 LIMIT 1",
                [$studentId, $classId, $class['schedule']]
            );
            if ($activeClash) {
                return "Lịch học của lớp này ({$class['schedule']}) bị trùng với lớp '{$activeClash['class_name']}' mà học viên đang theo học.";
            }
        }

        $count = $this->db->queryOne(
            "SELECT COUNT(*) AS total FROM enrollments WHERE class_id = ? AND status = 'active' AND id != ?",
            [$classId, $excludeEnrollmentId]
        );
        if ((int)($count['total'] ?? 0) >= (int)$class['max_students']) return 'Lớp học đã đạt sĩ số tối đa.';

        return $this->checkLevelRequirement($studentId, $courseId);
    }

    public function findActiveByClass(int $studentId, int $classId): array|false
    {
        return $this->db->queryOne(
            "SELECT * FROM enrollments WHERE student_id = ? AND class_id = ? AND status = 'active' LIMIT 1",
            [$studentId, $classId]
        );
    }

    public function ensureDefaultEnrollment(int $studentId): ?int
    {
        $existing = $this->db->queryOne(
            "SELECT id FROM enrollments WHERE student_id = ? LIMIT 1",
            [$studentId]
        );
        if ($existing) {
            return (int)$existing['id'];
        }
        return (int)$this->create([
            'student_id'  => $studentId,
            'course_id'   => null,
            'class_id'    => null,
            'status'      => 'active',
            'enrolled_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function syncMissingStudentEnrollments(): int
    {
        $missingStudents = $this->db->query(
            "SELECT u.id FROM users u
             LEFT JOIN enrollments e ON u.id = e.student_id
             WHERE u.role = 'student' AND e.id IS NULL"
        );
        $count = 0;
        foreach ($missingStudents as $s) {
            $this->create([
                'student_id'  => (int)$s['id'],
                'course_id'   => null,
                'class_id'    => null,
                'status'      => 'active',
                'enrolled_at' => date('Y-m-d H:i:s'),
            ]);
            $count++;
        }
        return $count;
    }
}