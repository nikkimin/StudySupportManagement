<?php
/**
 * CourseModel - Quản lý khóa học
 *
 * THÊM MỚI: getFiltered() để hỗ trợ filter + sort ở trang index
 */
class CourseModel extends Model
{
    protected string $table = 'courses';

    // ── Lấy danh sách có filter ───────────────────────────────────

    public function getFiltered(
        string $keyword = '',
        array|string $status  = '',
        string $teacherName = '',
        string $priceRange = '',
        int $maxStudent = 0,
        string $sort    = 'newest'
    ): array {
        $sql    = "SELECT c.*, 
                          (SELECT COUNT(*) FROM `enrollments` e WHERE e.course_id = c.id AND e.status = 'active') as student_count,
                          (SELECT COUNT(*) FROM `classes` cl WHERE cl.course_id = c.id) AS class_count,
                          (SELECT COUNT(DISTINCT cl.teacher_id) FROM `classes` cl WHERE cl.course_id = c.id AND cl.teacher_id IS NOT NULL AND cl.teacher_id > 0) AS teacher_count
                    FROM `courses` c
                    WHERE c.`deleted_at` IS NULL";
        $params = [];

        if ($keyword !== '') {
            $sql     .= " AND (c.`name` LIKE ? OR c.`description` LIKE ?)";
            $kw       = "%{$keyword}%";
            $params[] = $kw;
            $params[] = $kw;
        }

        if (is_array($status) && !empty($status)) {
            $placeholders = implode(',', array_fill(0, count($status), '?'));
            $sql .= " AND c.`status` IN ($placeholders)";
            foreach ($status as $s) $params[] = $s;
        } elseif (is_string($status) && $status !== '') {
            $sql     .= " AND c.`status` = ?";
            $params[] = $status;
        }

        if ($priceRange !== '') {
            if ($priceRange === 'under_500') {
                $sql .= " AND c.`price` < 500000";
            } elseif ($priceRange === '500_1000') {
                $sql .= " AND c.`price` BETWEEN 500000 AND 1000000";
            } elseif ($priceRange === 'over_1000') {
                $sql .= " AND c.`price` > 1000000";
            }
        }

        if ($maxStudent > 0) {
            $sql .= " HAVING student_count <= ?";
            $params[] = $maxStudent;
        }

        $orderBy = match ($sort) {
            'oldest'     => 'c.`created_at` ASC',
            'name_asc'   => 'c.`name` ASC',
            'name_desc'  => 'c.`name` DESC',
            'price_asc'  => 'c.`price` ASC',
            'price_desc' => 'c.`price` DESC',
            default      => 'c.`created_at` DESC',
        };

        return $this->db->query("{$sql} ORDER BY {$orderBy}", $params);
    }

    // ── Lấy thống kê ─────────────────────────────────────────────

    public function getStats(): array
    {
        $row = $this->db->queryOne("
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active,
                SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) as inactive,
                SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft
            FROM `courses`
            WHERE `deleted_at` IS NULL
        ");
        return [
            'total'    => (int)($row['total'] ?? 0),
            'active'   => (int)($row['active'] ?? 0),
            'inactive' => (int)($row['inactive'] ?? 0),
            'draft'    => (int)($row['draft'] ?? 0),
        ];
    }

    // ── Các hàm cũ giữ nguyên ────────────────────────────────────

    public function getAllWithTeacher(): array
    {
        return $this->db->query(
            "SELECT c.*
             FROM `courses` c
             WHERE c.`deleted_at` IS NULL
             ORDER BY c.created_at DESC"
        );
    }

    public function getTrashCourses(): array
    {
        return $this->db->query(
            "SELECT * FROM `courses` WHERE `deleted_at` IS NOT NULL ORDER BY `deleted_at` DESC"
        );
    }

    public function getByStudent(int $studentId): array
    {
        return $this->db->query(
            "SELECT c.*, e.enrolled_at, e.status AS enroll_status
             FROM `enrollments` e
             JOIN `courses` c ON e.course_id = c.id
             WHERE e.student_id = ?
             ORDER BY e.enrolled_at DESC",
            [$studentId]
        );
    }

    public function getActive(): array
    {
        return $this->db->query(
            "SELECT c.*
             FROM `courses` c
             WHERE c.`status` = 'active' AND c.`deleted_at` IS NULL
             ORDER BY c.`name` ASC"
        );
    }

    /**
     * Danh sách khóa học active, sắp xếp theo lộ trình tăng dần điểm số
     * (dùng cho trang chủ & trang "Góc lộ trình").
     * Ưu tiên sắp theo entry_score, sau đó theo giá — trùng khớp thứ tự
     * Beginner -> Pre-IELTS -> ... -> Master trong dữ liệu hiện tại.
     */
    public function getRoadmap(): array
    {
        return $this->db->query(
            "SELECT c.*
             FROM `courses` c
             WHERE c.`status` = 'active' AND c.`deleted_at` IS NULL
             ORDER BY (c.`entry_score` + 0) ASC, c.`price` ASC, c.`id` ASC"
        );
    }

    public function search(string $keyword): array
    {
        $kw = "%{$keyword}%";
        return $this->db->query(
            "SELECT c.*
             FROM `courses` c
             WHERE c.name LIKE ? OR c.description LIKE ?
             ORDER BY c.created_at DESC",
            [$kw, $kw]
        );
    }

    public function countStudents(int $courseId): int
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as total FROM `enrollments`
             WHERE `course_id` = ? AND `status` = 'active'",
            [$courseId]
        );
        return (int) ($row['total'] ?? 0);
    }
}
