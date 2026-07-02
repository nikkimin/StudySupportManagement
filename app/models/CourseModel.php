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
        string $level   = '',
        string $status  = '',
        string $sort    = 'newest'
    ): array {
        $sql    = "SELECT c.*, u.full_name AS teacher_name
                   FROM `courses` c
                   LEFT JOIN `users` u ON c.teacher_id = u.id
                   WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql     .= " AND (c.`name` LIKE ? OR c.`description` LIKE ?)";
            $kw       = "%{$keyword}%";
            $params[] = $kw;
            $params[] = $kw;
        }

        if ($level !== '') {
            $sql     .= " AND c.`level` = ?";
            $params[] = $level;
        }

        if ($status !== '') {
            $sql     .= " AND c.`status` = ?";
            $params[] = $status;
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
            "SELECT c.*, u.full_name AS teacher_name
             FROM `courses` c
             LEFT JOIN `users` u ON c.teacher_id = u.id
             ORDER BY c.created_at DESC"
        );
    }

    public function getByTeacher(int $teacherId): array
    {
        return $this->db->query(
            "SELECT * FROM `courses` WHERE `teacher_id` = ? ORDER BY `created_at` DESC",
            [$teacherId]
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
            "SELECT c.*, u.full_name AS teacher_name
             FROM `courses` c
             LEFT JOIN `users` u ON c.teacher_id = u.id
             WHERE c.`status` = 'active'
             ORDER BY c.`name` ASC"
        );
    }

    public function search(string $keyword): array
    {
        $kw = "%{$keyword}%";
        return $this->db->query(
            "SELECT c.*, u.full_name AS teacher_name
             FROM `courses` c
             LEFT JOIN `users` u ON c.teacher_id = u.id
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