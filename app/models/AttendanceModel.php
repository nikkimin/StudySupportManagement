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
                u.phone         AS teacher_phone,
                u.email         AS teacher_email,
                COALESCE(cs.id, l.class_session_id, 0) AS session_id,
                cs.start_time   AS session_start_time,
                cs.end_time     AS session_end_time,
                cs.room         AS session_room,
                cs.status       AS session_status,
                cs.note         AS session_note,
                (SELECT COUNT(*) FROM `enrollments` e WHERE e.class_id = cl.id AND e.status = 'active') AS enrolled_count,
                COALESCE(
                    TIMESTAMP(cs.session_date, cs.end_time),
                    TIMESTAMP(l.lesson_date, '23:59:59')
                )               AS expected_end_at,
                TIMESTAMPDIFF(
                    MINUTE,
                    COALESCE(TIMESTAMP(cs.session_date, cs.start_time), TIMESTAMP(l.lesson_date, '08:00:00')),
                    NOW()
                )               AS minutes_since_start,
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
     * Giám sát tiến độ điểm danh hôm nay cho trang Tuân thủ giảng dạy
     */
    public function getTodayAttendanceMonitor(): array
    {
        $sql = "SELECT
                    cs.id           AS session_id,
                    cs.class_id,
                    cs.session_date,
                    cs.start_time,
                    cs.end_time,
                    cs.room,
                    cs.status       AS session_status,
                    cs.note         AS session_note,
                    cl.name         AS class_name,
                    u.id            AS teacher_id,
                    u.full_name     AS teacher_name,
                    u.avatar        AS teacher_avatar,
                    u.phone         AS teacher_phone,
                    l.id            AS lesson_id,
                    l.title         AS lesson_title,
                    (SELECT COUNT(*) FROM `enrollments` e WHERE e.class_id = cl.id AND e.status = 'active') AS enrolled_count,
                    COUNT(a.id)                    AS attendance_count,
                    SUM(a.status = 'present')       AS present_count,
                    SUM(a.status = 'late')          AS late_count,
                    SUM(a.status = 'absent')        AS absent_count,
                    SUM(a.status = 'excused')       AS excused_count,
                    MAX(a.recorded_at)             AS last_recorded_at
                FROM `class_sessions` cs
                JOIN `classes` cl ON cs.class_id = cl.id
                LEFT JOIN `users` u ON cl.teacher_id = u.id
                LEFT JOIN `lessons` l ON l.class_session_id = cs.id
                LEFT JOIN `attendances` a ON a.lesson_id = l.id
                WHERE cs.session_date = CURDATE()
                GROUP BY cs.id
                ORDER BY cs.start_time ASC, cl.name ASC";

        $rows = $this->db->query($sql);
        $currentTime = date('H:i:s');

        $totalSessions    = 0;
        $recordedSessions = 0;
        $totalEnrolled    = 0;
        $totalPresent     = 0;
        $totalLate        = 0;
        $totalAbsent      = 0;

        $sessions = [];

        foreach ($rows as $row) {
            $isCancelled = ($row['session_status'] === 'cancelled');
            $attCount = (int)($row['attendance_count'] ?? 0);
            $isRecorded = ($attCount > 0);

            if (!$isCancelled) {
                $totalSessions++;
                if ($isRecorded) {
                    $recordedSessions++;
                }
                $enrolled = (int)($row['enrolled_count'] ?? 0);
                $totalEnrolled += $enrolled;
                $totalPresent  += (int)($row['present_count'] ?? 0);
                $totalLate     += (int)($row['late_count'] ?? 0);
                $totalAbsent   += (int)($row['absent_count'] ?? 0);
            }

            // Phân loại ca học & thời gian
            $shift = 'Ca sáng';
            $stH = (int)substr($row['start_time'] ?? '00', 0, 2);
            if ($stH >= 12 && $stH < 17) {
                $shift = 'Ca chiều';
            } elseif ($stH >= 17) {
                $shift = 'Ca tối';
            }

            // Tính toán độ trễ / tình trạng
            $delayMinutes = 0;
            $statusLabel  = '';
            $statusBadge  = '';
            $severity     = 'normal';

            if ($isCancelled) {
                $statusLabel = 'Ca học bị hủy';
                $statusBadge = 'bg-secondary text-white';
                $severity    = 'cancelled';
            } elseif ($isRecorded) {
                $statusLabel = 'Đã điểm danh (' . (int)($row['present_count'] ?? 0) . '/' . (int)($row['enrolled_count'] ?? 0) . ')';
                $statusBadge = 'bg-success text-white';
                $severity    = 'recorded';
            } else {
                // Chưa điểm danh
                $sessionStartTs = strtotime(date('Y-m-d') . ' ' . $row['start_time']);
                $sessionEndTs   = strtotime(date('Y-m-d') . ' ' . $row['end_time']);
                $nowTs          = time();

                if ($nowTs < $sessionStartTs) {
                    $statusLabel = 'Chưa đến giờ dạy';
                    $statusBadge = 'bg-light text-muted border';
                    $severity    = 'upcoming';
                } elseif ($nowTs >= $sessionStartTs && $nowTs <= $sessionEndTs) {
                    $delayMinutes = max(0, (int)round(($nowTs - $sessionStartTs) / 60));
                    $statusLabel = 'Đang diễn ra (Chưa điểm danh · ' . $delayMinutes . 'p)';
                    $statusBadge = 'bg-warning text-dark';
                    $severity    = 'warning';
                } else {
                    $delayMinutes = max(0, (int)round(($nowTs - $sessionStartTs) / 60));
                    $hoursAfter = round(($nowTs - $sessionEndTs) / 3600, 1);
                    $statusLabel = 'Quá hạn ca dạy (Kết thúc ' . $hoursAfter . 'h trước)';
                    $statusBadge = 'bg-danger text-white';
                    $severity    = 'urgent';
                }
            }

            $row['shift']         = $shift;
            $row['is_recorded']   = $isRecorded;
            $row['is_cancelled']  = $isCancelled;
            $row['delay_minutes'] = $delayMinutes;
            $row['status_label']  = $statusLabel;
            $row['status_badge']  = $statusBadge;
            $row['severity']      = $severity;

            $sessions[] = $row;
        }

        $pendingSessions = max(0, $totalSessions - $recordedSessions);
        $denom = $totalPresent + $totalLate + $totalAbsent;
        $attendanceRate = $denom > 0 ? round(($totalPresent + $totalLate) / $denom * 100, 1) : 0.0;

        return [
            'summary' => [
                'total_sessions'    => $totalSessions,
                'recorded_sessions' => $recordedSessions,
                'pending_sessions'  => $pendingSessions,
                'total_enrolled'    => $totalEnrolled,
                'total_present'     => $totalPresent,
                'total_late'        => $totalLate,
                'total_absent'      => $totalAbsent,
                'attendance_rate'   => $attendanceRate,
            ],
            'sessions' => $sessions
        ];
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
