<?php
/**
 * AttendanceModel - Quản lý điểm danh
 */
class AttendanceModel extends Model
{
    protected string $table = 'attendances';

    // ── Lấy điểm danh 1 buổi ─────────────────────────────────────

    public function getByLesson(int $lessonId): array
    {
        return $this->db->query(
            "SELECT a.*, u.full_name, u.email, u.avatar
             FROM `attendances` a
             JOIN `users` u ON a.student_id = u.id
             WHERE a.lesson_id = ?
             ORDER BY u.full_name ASC",
            [$lessonId]
        );
    }

    // ── Lưu điểm danh hàng loạt ──────────────────────────────────
    // $records = [['student_id'=>1,'status'=>'present'], ...]

    public function saveAll(int $classId, int $lessonId, array $records): void
    {
        foreach ($records as $rec) {
            $this->db->execute(
                "INSERT INTO `attendances` (class_id, lesson_id, student_id, status, note, is_completed, recorded_at)
                 VALUES (?, ?, ?, ?, ?, ?, NOW())
                 ON DUPLICATE KEY UPDATE status = VALUES(status), note = VALUES(note), is_completed = VALUES(is_completed), recorded_at = NOW()",
                [
                    $classId,
                    $lessonId,
                    (int) $rec['student_id'],
                    $rec['status'] ?? 'present',
                    $rec['note'] ?? null,
                    (int) ($rec['is_completed'] ?? 0),
                ]
            );
        }
    }

    // ── Kiểm tra buổi đã điểm danh chưa ─────────────────────────

    public function isRecorded(int $lessonId): bool
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as total FROM `attendances` WHERE lesson_id = ?",
            [$lessonId]
        );
        return (int) ($row['total'] ?? 0) > 0;
    }

    // ── Lấy tất cả điểm danh của 1 lớp (cho ma trận báo cáo) ─────

    public function getByClass(int $classId): array
    {
        return $this->db->query(
            "SELECT student_id, lesson_id, status FROM `attendances` WHERE class_id = ?",
            [$classId]
        );
    }

    // ── Lịch sử điểm danh của 1 học sinh (tất cả lớp) ───────────

    public function getByStudent(int $studentId): array
    {
        return $this->db->query(
            "SELECT a.status, a.recorded_at,
                    l.lesson_date, l.title AS lesson_title,
                    c.name AS class_name
             FROM `attendances` a
             JOIN `lessons` l  ON a.lesson_id = l.id
             JOIN `classes` c  ON a.class_id  = c.id
             WHERE a.student_id = ?
             ORDER BY l.lesson_date DESC",
            [$studentId]
        );
    }

    // ── Thống kê chuyên cần của 1 học sinh (tất cả lớp) ─────────

    public function getStudentSummary(int $studentId): array
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*)                       AS total,
                    SUM(status = 'present')        AS present_count,
                    SUM(status = 'absent')         AS absent_count,
                    SUM(status = 'late')           AS late_count
             FROM `attendances`
             WHERE student_id = ?",
            [$studentId]
        );
        return $row ?: ['total' => 0, 'present_count' => 0, 'absent_count' => 0, 'late_count' => 0];
    }

    // ── Thống kê chuyên cần của 1 lớp ────────────────────────────

    public function getSummaryByClass(int $classId): array
    {
        return $this->db->query(
            "SELECT
                u.id AS student_id,
                u.full_name,
                u.email,
                u.avatar,
                COUNT(a.id)                                            AS total_recorded,
                SUM(a.status = 'present')                             AS present_count,
                SUM(a.status = 'absent')                              AS absent_count,
                SUM(a.status = 'late')                                AS late_count,
                ROUND(SUM(a.status = 'present') / COUNT(a.id) * 100) AS attendance_pct
             FROM `enrollments` e
             JOIN `users` u        ON e.student_id = u.id
             LEFT JOIN `attendances` a ON a.student_id = u.id AND a.class_id = ?
             WHERE e.class_id = ? AND e.status = 'active'
             GROUP BY u.id, u.full_name, u.email, u.avatar
             ORDER BY u.full_name ASC",
            [$classId, $classId]
        );
    }
}
