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
                CASE WHEN COUNT(a.id) > 0 THEN ROUND(SUM(a.status = 'present') / COUNT(a.id) * 100) ELSE 100 END AS attendance_pct
             FROM `enrollments` e
             JOIN `users` u        ON e.student_id = u.id
             LEFT JOIN `attendances` a ON a.student_id = u.id AND a.class_id = ?
             WHERE e.class_id = ? AND e.status = 'active'
             GROUP BY u.id, u.full_name, u.email, u.avatar
             ORDER BY u.full_name ASC",
            [$classId, $classId]
        );
    }

    // ═══════════════════════════════════════════════════════════
    // GIÁM SÁT & ĐÁNH GIÁ TUÂN THỦ GIẢNG VIÊN (Admin/Manager)
    // ═══════════════════════════════════════════════════════════

    /**
     * Audit điểm danh: với mỗi buổi học đã tới ngày dạy (lesson_date <= hôm nay),
     * xác định buổi đó:
     *  - 'not_recorded' : chưa có bản ghi điểm danh nào
     *  - 'late'         : có điểm danh nhưng ghi nhận (recorded_at) trễ hơn 24h
     *                     so với giờ kết thúc buổi học (class_session.end_time,
     *                     nếu buổi học không gắn session cụ thể thì coi như
     *                     kết thúc lúc 23:59:59 ngày lesson_date)
     *  - 'ontime'       : điểm danh đúng hạn
     *
     * @return array Danh sách buổi học kèm cờ audit, chỉ trả về các buổi
     *                thuộc diện 'not_recorded' hoặc 'late' (dùng cho cảnh báo).
     */
    public function getComplianceAudit(): array
    {
        return $this->db->query(
            "SELECT
                l.id            AS lesson_id,
                l.title         AS lesson_title,
                l.lesson_date,
                l.status        AS lesson_status,
                cl.id           AS class_id,
                cl.name         AS class_name,
                u.id            AS teacher_id,
                u.full_name     AS teacher_name,
                cs.end_time     AS session_end_time,
                COALESCE(
                    TIMESTAMP(cs.session_date, cs.end_time),
                    TIMESTAMP(l.lesson_date, '23:59:59')
                )               AS expected_end_at,
                MAX(a.recorded_at) AS last_recorded_at,
                COUNT(a.id)        AS attendance_count,
                TIMESTAMPDIFF(
                    HOUR,
                    COALESCE(TIMESTAMP(cs.session_date, cs.end_time), TIMESTAMP(l.lesson_date, '23:59:59')),
                    MAX(a.recorded_at)
                )               AS hours_late
             FROM `lessons` l
             JOIN `classes` cl ON l.class_id = cl.id
             LEFT JOIN `users` u ON cl.teacher_id = u.id
             LEFT JOIN `class_sessions` cs ON cs.id = l.class_session_id
             LEFT JOIN `attendances` a ON a.lesson_id = l.id
             WHERE l.status != 'cancelled'
               AND l.lesson_date <= CURDATE()
             GROUP BY l.id
             HAVING attendance_count = 0
                 OR hours_late > 24
             ORDER BY l.lesson_date DESC"
        );
    }

    /**
     * Thống kê tỷ lệ vắng theo lớp/giáo viên trong khoảng thời gian
     * (dựa trên lesson_date của buổi học, không phải recorded_at).
     * Sắp xếp giảm dần theo tỷ lệ vắng để lộ ra lớp/GV cần nhắc nhở trước.
     */
    public function getAbsenceStatsByClass(?string $startDate = null, ?string $endDate = null): array
    {
        $dateCond = '';
        $params = [];
        if ($startDate && $endDate) {
            $dateCond = ' AND l.lesson_date BETWEEN ? AND ? ';
            $params = [$startDate, $endDate];
        }

        return $this->db->query(
            "SELECT
                cl.id            AS class_id,
                cl.name          AS class_name,
                u.id             AS teacher_id,
                u.full_name      AS teacher_name,
                COUNT(a.id)                        AS total_records,
                SUM(a.status = 'absent')            AS absent_count,
                SUM(a.status = 'late')              AS late_count,
                SUM(a.status = 'present')           AS present_count,
                ROUND(SUM(a.status = 'absent') / COUNT(a.id) * 100, 1) AS absent_rate
             FROM `attendances` a
             JOIN `lessons` l  ON a.lesson_id = l.id {$dateCond}
             JOIN `classes` cl ON a.class_id = cl.id
             LEFT JOIN `users` u ON cl.teacher_id = u.id
             GROUP BY cl.id
             HAVING total_records > 0
             ORDER BY absent_rate DESC",
            $params
        );
    }
}
