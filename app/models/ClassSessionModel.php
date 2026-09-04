<?php
class ClassSessionModel extends Model
{
    protected string $table = 'class_sessions';

    public static function hasValidLesson(?string $title, ?string $content): bool
    {
        $title = trim((string)$title);
        $content = trim((string)$content);
        if ($title === '') {
            return false;
        }
        // Placeholder like 'Lesson 1', 'Lesson 2' with empty content is not a real lesson
        if (preg_match('/^Lesson\s+\d+$/i', $title) && $content === '') {
            return false;
        }
        return true;
    }

    public static function getShiftInfo(?string $startTime, ?string $endTime): array
    {
        $startH = 0;
        if ($startTime) {
            $parts = explode(':', $startTime);
            $startH = (int)$parts[0];
        }
        if ($startH < 12) {
            $shiftName = 'Ca sáng';
        } elseif ($startH < 17) {
            $shiftName = 'Ca chiều';
        } else {
            $shiftName = 'Ca tối';
        }

        $timeStr = '';
        if ($startTime && $endTime) {
            $timeStr = substr($startTime, 0, 5) . ' - ' . substr($endTime, 0, 5);
        } elseif ($startTime) {
            $timeStr = substr($startTime, 0, 5);
        }

        return [
            'shift_name'  => $shiftName,
            'shift_time'  => $timeStr,
            'full_label'  => $shiftName . ($timeStr ? ': ' . $timeStr : '')
        ];
    }

    /**
     * Kiểm tra xem ca học đã đến giờ dạy để điểm danh hay chưa.
     * Quy tắc:
     * - Chưa tới ngày học => Không cho điểm danh.
     * - Đúng ngày học nhưng chưa tới giờ bắt đầu dạy => Không cho điểm danh.
     * - Đã đến đúng giờ bắt đầu dạy (hoặc các buổi trong quá khứ) => Cho phép điểm danh.
     */
    public static function canTakeAttendance(?string $sessionDate, ?string $startTime, ?int $now = null): array
    {
        if (empty($sessionDate)) {
            return [
                'allowed'      => false,
                'reason'       => 'no_date',
                'session_date' => null,
                'start_time'   => null,
                'message'      => 'Buổi học chưa có ngày học được xếp lịch.'
            ];
        }

        $now = $now ?? time();
        $todayStr = date('Y-m-d', $now);
        $timeStr = !empty($startTime) ? $startTime : '00:00:00';
        $sessionStartTs = strtotime($sessionDate . ' ' . $timeStr);

        // Chưa tới ngày học
        if ($sessionDate > $todayStr) {
            $formattedDate = date('d/m/Y', strtotime($sessionDate));
            $formattedTime = !empty($startTime) ? date('H:i', strtotime($startTime)) : '';
            $timeText = $formattedTime ? " lúc {$formattedTime}" : '';
            return [
                'allowed'      => false,
                'reason'       => 'not_yet_date',
                'session_date' => $sessionDate,
                'start_time'   => $startTime,
                'message'      => "Chưa tới ngày học (buổi học diễn ra vào {$formattedDate}{$timeText}). Chưa thể điểm danh buổi này."
            ];
        }

        // Đúng ngày hôm nay nhưng chưa tới giờ bắt đầu dạy
        if ($sessionDate === $todayStr && $now < $sessionStartTs) {
            $formattedTime = !empty($startTime) ? date('H:i', strtotime($startTime)) : '00:00';
            return [
                'allowed'      => false,
                'reason'       => 'not_yet_time',
                'session_date' => $sessionDate,
                'start_time'   => $startTime,
                'message'      => "Chưa tới giờ dạy buổi học (bắt đầu lúc {$formattedTime} hôm nay). Chỉ cho phép điểm danh khi đến đúng giờ dạy."
            ];
        }

        return [
            'allowed'      => true,
            'reason'       => '',
            'session_date' => $sessionDate,
            'start_time'   => $startTime,
            'message'      => ''
        ];
    }

    public function syncOverdueSessions(?int $classId = null): void
    {
        $whereClass = $classId !== null ? " AND cs.class_id = " . (int)$classId : "";
        $sessions = $this->db->query(
            "SELECT cs.id, cs.session_date, cs.end_time, cs.status AS session_status,
                    l.id AS lesson_id, l.title AS lesson_title, l.content AS lesson_content, l.status AS lesson_status
             FROM class_sessions cs
             LEFT JOIN lessons l ON cs.id = l.class_session_id
             WHERE CONCAT(cs.session_date, ' ', COALESCE(cs.end_time, '23:59:59')) < NOW()
               AND (cs.status != 'cancelled' OR (l.id IS NOT NULL AND l.status != 'cancelled'))
               {$whereClass}"
        );

        foreach ($sessions as $s) {
            $hasLesson = self::hasValidLesson($s['lesson_title'], $s['lesson_content']);
            if (!$hasLesson) {
                // Buổi học quá hạn mà không có bài học -> Đặt trạng thái là đã hủy
                $this->db->execute("UPDATE class_sessions SET status = 'cancelled' WHERE id = ?", [(int)$s['id']]);
                if (!empty($s['lesson_id'])) {
                    $this->db->execute("UPDATE lessons SET status = 'cancelled' WHERE id = ?", [(int)$s['lesson_id']]);
                }
            }
        }
    }

    public function updateSessionStatus(int $sessionId, string $status, ?string $lessonTitle = null, ?string $lessonContent = null): array
    {
        $session = $this->db->queryOne("SELECT * FROM class_sessions WHERE id = ?", [$sessionId]);
        if (!$session) {
            return ['success' => false, 'message' => 'Buổi học không tồn tại.'];
        }

        $lesson = $this->db->queryOne("SELECT * FROM lessons WHERE class_session_id = ? LIMIT 1", [$sessionId]);

        $effectiveTitle = $lessonTitle !== null ? trim($lessonTitle) : ($lesson['title'] ?? '');
        $effectiveContent = $lessonContent !== null ? trim($lessonContent) : ($lesson['content'] ?? '');
        $hasLesson = self::hasValidLesson($effectiveTitle, $effectiveContent);

        $warningMessage = null;

        if ($status === 'taught' || $status === 'completed') {
            $attCheck = self::canTakeAttendance($session['session_date'] ?? null, $session['start_time'] ?? null);
            if (!$attCheck['allowed']) {
                return [
                    'success' => false,
                    'status'  => $session['status'] ?? 'upcoming',
                    'message' => 'Không thể chuyển sang trạng thái "Đã dạy" do chưa tới giờ học của buổi này (' . $attCheck['message'] . ').'
                ];
            }

            if (!$hasLesson) {
                $status = 'upcoming';
                $warningMessage = 'Không thể đặt trạng thái "Đã dạy" do buổi học chưa có nội dung bài học. Đã chuyển về "Sắp dạy".';
            } else {
                $status = 'taught';
            }
        } elseif ($status !== 'cancelled') {
            $status = 'upcoming';
        }

        // Cập nhật class_sessions
        $this->db->execute("UPDATE class_sessions SET status = ? WHERE id = ?", [$status, $sessionId]);

        // Cập nhật lessons nếu có
        if ($lesson) {
            $this->db->execute("UPDATE lessons SET status = ? WHERE id = ?", [$status, (int)$lesson['id']]);
        }

        $labels = [
            'upcoming'  => 'Sắp dạy',
            'taught'    => 'Đã dạy',
            'completed' => 'Đã dạy',
            'cancelled' => 'Đã hủy'
        ];

        $styles = [
            'upcoming'  => ['bg' => '#E3F2FD', 'color' => '#1565C0'],
            'taught'    => ['bg' => '#E8F5E9', 'color' => '#2E7D32'],
            'completed' => ['bg' => '#E8F5E9', 'color' => '#2E7D32'],
            'cancelled' => ['bg' => '#FFEBEE', 'color' => '#C62828'],
        ];

        return [
            'success'     => true,
            'status'      => $status,
            'label'       => $labels[$status] ?? $status,
            'badge_bg'    => $styles[$status]['bg'] ?? '#f5f5f5',
            'badge_color' => $styles[$status]['color'] ?? '#333333',
            'warning'     => $warningMessage,
            'message'     => $warningMessage ?: 'Cập nhật trạng thái buổi học thành công.'
        ];
    }

    public function getByStudent(int $studentId): array
    {
        $this->syncOverdueSessions();
        return $this->db->query(
            "SELECT cs.*, cl.name AS class_name, COALESCE(cs.room, cl.room) AS room, cl.schedule AS class_schedule,
                    c.name AS course_name, c.entry_score, c.target_score, u.full_name AS teacher_name,
                    l.id AS lesson_id, l.title AS lesson_title, l.content AS lesson_content,
                    l.status AS lesson_status,
                    (SELECT COUNT(*) FROM class_sessions cs2 
                     WHERE cs2.class_id = cs.class_id 
                       AND (cs2.session_date < cs.session_date OR (cs2.session_date = cs.session_date AND cs2.id <= cs.id))
                    ) AS session_num
             FROM class_sessions cs
             JOIN classes cl ON cs.class_id = cl.id
             JOIN courses c  ON cl.course_id = c.id
             JOIN enrollments e ON e.class_id = cl.id AND e.student_id = ?
             LEFT JOIN users u ON cl.teacher_id = u.id
             LEFT JOIN lessons l ON l.class_session_id = cs.id
             WHERE e.status = 'active'
             ORDER BY cs.session_date ASC, cs.start_time ASC",
            [$studentId]
        );
    }

    public function getUpcomingByStudent(int $studentId, int $days = 14): array
    {
        return $this->db->query(
            "SELECT cs.*, cl.name AS class_name, cl.room,
                    c.name AS course_name, u.full_name AS teacher_name
             FROM class_sessions cs
             JOIN classes cl ON cs.class_id = cl.id
             JOIN courses c  ON cl.course_id = c.id
             JOIN enrollments e ON e.class_id = cl.id AND e.student_id = ?
             LEFT JOIN users u ON cl.teacher_id = u.id
             WHERE e.status = 'active'
               AND cs.session_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
             ORDER BY cs.session_date ASC, cs.start_time ASC",
            [$studentId, $days]
        );
    }

    public function getNextSession(int $studentId): array|false
    {
        return $this->db->queryOne(
            "SELECT cs.*, cl.name AS class_name, c.name AS course_name, 
                    COALESCE(cs.room, cl.room) AS room,
                    u.full_name AS teacher_name, u.avatar AS teacher_avatar,
                    l.id AS lesson_id, l.title AS lesson_title
             FROM class_sessions cs
             JOIN classes cl ON cs.class_id = cl.id
             JOIN courses c  ON cl.course_id = c.id
             JOIN enrollments e ON e.class_id = cl.id AND e.student_id = ?
             LEFT JOIN users u ON cl.teacher_id = u.id
             LEFT JOIN lessons l ON l.class_session_id = cs.id
             WHERE e.status = 'active' AND cs.session_date >= CURDATE() AND cs.status = 'upcoming'
             ORDER BY cs.session_date ASC, cs.start_time ASC
             LIMIT 1",
            [$studentId]
        );
    }

    public function getTodayByTeacher(int $teacherId): array
    {
        return $this->db->query(
            "SELECT cs.id AS session_id, cs.class_id, cs.start_time, cs.end_time, cl.name AS class_name, 
                    COALESCE(cs.room, cl.room) AS room, 
                    cs.topic AS lesson_title,
                    (SELECT l.id FROM lessons l WHERE l.class_session_id = cs.id OR (l.class_id = cl.id AND l.lesson_date = cs.session_date) LIMIT 1) AS lesson_id
             FROM class_sessions cs
             JOIN classes cl ON cs.class_id = cl.id
             WHERE cl.teacher_id = ? AND cs.session_date = CURDATE()
             ORDER BY cs.start_time ASC",
            [$teacherId]
        );
    }

    public function getByTeacher(int $teacherId): array
    {
        $this->syncOverdueSessions();
        return $this->db->query(
            "SELECT cs.*, cl.name AS class_name, 
                    COALESCE(cs.room, cl.room) AS room, cl.schedule AS class_schedule,
                    c.name AS course_name, c.entry_score, c.target_score,
                    l.id AS lesson_id, l.title AS lesson_title, l.content AS lesson_content,
                    l.status AS lesson_status,
                    (SELECT COUNT(*) FROM class_sessions cs2 
                     WHERE cs2.class_id = cs.class_id 
                       AND (cs2.session_date < cs.session_date OR (cs2.session_date = cs.session_date AND cs2.id <= cs.id))
                    ) AS session_num
             FROM class_sessions cs
             JOIN classes cl ON cs.class_id = cl.id
             JOIN courses c  ON cl.course_id = c.id
             LEFT JOIN lessons l ON l.class_session_id = cs.id
             WHERE cl.teacher_id = ?
             ORDER BY cs.session_date ASC, cs.start_time ASC",
            [$teacherId]
        );
    }

    public function getProgress(int $classId): array
    {
        $total = $this->db->queryOne("SELECT COUNT(*) as cnt FROM class_sessions WHERE class_id = ?", [$classId])['cnt'] ?? 0;
        $taught = $this->db->queryOne(
            "SELECT COUNT(DISTINCT cs.id) as cnt 
             FROM class_sessions cs 
             LEFT JOIN lessons l ON (l.class_session_id = cs.id OR (l.class_id = cs.class_id AND l.lesson_date = cs.session_date))
             WHERE cs.class_id = ? AND (cs.status = 'completed' OR cs.status = 'taught' OR l.status = 'taught' OR CONCAT(cs.session_date, ' ', cs.end_time) < NOW())",
            [$classId]
        )['cnt'] ?? 0;
        return ['total' => (int)$total, 'taught' => (int)$taught];
    }

    public function getMissingLessonSession(int $classId): ?string
    {
        $row = $this->db->queryOne(
            "SELECT cs.session_date 
             FROM class_sessions cs 
             LEFT JOIN lessons l ON cs.id = l.class_session_id 
             WHERE cs.class_id = ? 
               AND cs.session_date <= CURDATE() 
               AND (l.id IS NULL OR TRIM(COALESCE(l.title, '')) = '')
             ORDER BY cs.session_date ASC 
             LIMIT 1",
            [$classId]
        );
        return $row ? $row['session_date'] : null;
    }
}
