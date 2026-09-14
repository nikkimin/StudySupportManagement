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
     * Kiểm tra xem điểm danh của buổi học có bị khóa theo quy tắc cuốn chiếu 7 ngày (Rolling 7-day Lock) hay không.
     * - ROLE_TEACHER: Bị khóa nếu ngày học diễn ra quá 7 ngày trước.
     * - ROLE_ADMIN & ROLE_MANAGER: Luôn được phép override điều chỉnh (kèm audit log).
     */
    public static function isAttendanceLocked(?string $sessionDate, string $role = ROLE_TEACHER): bool
    {
        if (in_array($role, [ROLE_ADMIN, ROLE_MANAGER], true)) {
            return false;
        }
        if (empty($sessionDate)) {
            return false;
        }
        $cutoff = strtotime('-7 days 00:00:00');
        $sessionTs = strtotime($sessionDate . ' 23:59:59');
        return $sessionTs < $cutoff;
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

        // Đúng ngày hôm nay nhưng chưa tới khung giờ cho phép điểm danh (trước giờ dạy 15 phút)
        $bufferSeconds = 15 * 60;
        if ($sessionDate === $todayStr && $now < ($sessionStartTs - $bufferSeconds)) {
            $formattedTime = !empty($startTime) ? date('H:i', strtotime($startTime)) : '00:00';
            return [
                'allowed'      => false,
                'reason'       => 'not_yet_time',
                'session_date' => $sessionDate,
                'start_time'   => $startTime,
                'message'      => "Chưa tới giờ dạy buổi học (bắt đầu lúc {$formattedTime} hôm nay). Hệ thống cho phép điểm danh trước giờ học 15 phút."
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

    /**
     * Tự động xác định trạng thái hiển thị của buổi học dựa trên lịch học:
     * - 'cancelled': Buổi học đã bị Admin hủy
     * - 'taught': Buổi học đã đến giờ bắt đầu hoặc đã có điểm danh
     * - 'upcoming': Buổi học chưa đến giờ
     */
    public static function determineStatus(array|object $session): string
    {
        $arr = (array)$session;
        $dbStatus = $arr['status'] ?? ($arr['session_status'] ?? 'upcoming');
        if ($dbStatus === 'cancelled') {
            return 'cancelled';
        }

        $sessionDate = $arr['session_date'] ?? '';
        $startTime = $arr['start_time'] ?? '00:00:00';
        if (!empty($sessionDate)) {
            $sessionStart = strtotime($sessionDate . ' ' . $startTime);
            if ($sessionStart <= time()) {
                return 'taught';
            }
        }

        return 'upcoming';
    }

    public function syncOverdueSessions(?int $classId = null): void
    {
        $whereClass = $classId !== null ? " AND cs.class_id = " . (int)$classId : "";
        // Tự động đồng bộ các ca học đã đến giờ bắt đầu sang 'taught' nếu đang là 'upcoming'
        $this->db->execute(
            "UPDATE class_sessions cs
             SET cs.status = 'taught'
             WHERE CONCAT(cs.session_date, ' ', COALESCE(cs.start_time, '00:00:00')) <= NOW()
               AND cs.status = 'upcoming'
               {$whereClass}"
        );
    }

    /**
     * Chỉ Admin mới có quyền hủy buổi học
     */
    public function cancelSessionByAdmin(int $sessionId, string $reason, int $adminId = 0): array
    {
        $session = $this->db->queryOne("SELECT * FROM class_sessions WHERE id = ?", [$sessionId]);
        if (!$session) {
            return ['success' => false, 'message' => 'Buổi học không tồn tại.'];
        }

        $note = trim($reason);
        $this->db->execute(
            "UPDATE class_sessions SET status = 'cancelled', note = ? WHERE id = ?",
            [$note, $sessionId]
        );
        $this->db->execute("UPDATE lessons SET status = 'cancelled' WHERE class_session_id = ?", [$sessionId]);

        return ['success' => true, 'message' => 'Đã hủy buổi học thành công.'];
    }

    /**
     * Khôi phục buổi học đã bị hủy (Chỉ Admin)
     */
    public function restoreSessionByAdmin(int $sessionId, int $adminId = 0): array
    {
        $session = $this->db->queryOne("SELECT * FROM class_sessions WHERE id = ?", [$sessionId]);
        if (!$session) {
            return ['success' => false, 'message' => 'Buổi học không tồn tại.'];
        }

        $autoStatus = self::determineStatus(['session_date' => $session['session_date'], 'start_time' => $session['start_time'], 'status' => 'upcoming']);
        $this->db->execute("UPDATE class_sessions SET status = ? WHERE id = ?", [$autoStatus, $sessionId]);
        $this->db->execute("UPDATE lessons SET status = ? WHERE class_session_id = ?", [$autoStatus, $sessionId]);

        return ['success' => true, 'status' => $autoStatus, 'message' => 'Đã khôi phục buổi học thành công.'];
    }

    public function updateSessionStatus(int $sessionId, string $status, ?string $lessonTitle = null, ?string $lessonContent = null): array
    {
        $session = $this->db->queryOne("SELECT * FROM class_sessions WHERE id = ?", [$sessionId]);
        if (!$session) {
            return ['success' => false, 'message' => 'Buổi học không tồn tại.'];
        }

        // Giáo viên không được phép hủy buổi học
        if ($status === 'cancelled') {
            return [
                'success' => false,
                'message' => 'Giáo viên không được phép hủy buổi học. Vui lòng liên hệ Quản trị viên (Admin) để hủy ca học!'
            ];
        }

        // Lấy thông tin bài học của buổi này nếu có
        $lesson = $this->db->queryOne("SELECT * FROM lessons WHERE class_session_id = ? LIMIT 1", [$sessionId]);
        if (!$lesson && !empty($lessonTitle)) {
            // Tự động tạo bài học nếu chưa có và có truyền title
            $class = $this->db->queryOne("SELECT course_id FROM classes WHERE id = ?", [(int)$session['class_id']]);
            $courseId = $class['course_id'] ?? 0;
            $this->db->execute(
                "INSERT INTO lessons (class_id, course_id, class_session_id, title, content, lesson_date, status) VALUES (?, ?, ?, ?, ?, ?, ?)",
                [(int)$session['class_id'], (int)$courseId, $sessionId, $lessonTitle, $lessonContent ?? '', $session['session_date'], 'upcoming']
            );
            $lesson = $this->db->queryOne("SELECT * FROM lessons WHERE class_session_id = ? LIMIT 1", [$sessionId]);
        } elseif ($lesson && (!empty($lessonTitle) || !empty($lessonContent))) {
            $updateSql = "UPDATE lessons SET ";
            $updates = [];
            $params = [];
            if (!empty($lessonTitle)) {
                $updates[] = "title = ?";
                $params[] = $lessonTitle;
            }
            if (!empty($lessonContent)) {
                $updates[] = "content = ?";
                $params[] = $lessonContent;
            }
            if (!empty($updates)) {
                $params[] = (int)$lesson['id'];
                $this->db->execute($updateSql . implode(', ', $updates) . " WHERE id = ?", $params);
                $lesson = $this->db->queryOne("SELECT * FROM lessons WHERE id = ?", [(int)$lesson['id']]);
            }
        }

        $hasLesson = $lesson && !empty(trim($lesson['title'] ?? ''));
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
        // Tổng số buổi chuẩn (không tính buổi học bù để giữ nguyên cam kết thời lượng)
        $total = $this->db->queryOne("SELECT COUNT(*) as cnt FROM class_sessions WHERE class_id = ? AND is_makeup = 0", [$classId])['cnt'] ?? 0;
        
        // Số buổi đã dạy (không tính các buổi bị hủy, chỉ tính các ca đã có dữ liệu thực dạy hoặc hoàn thành)
        $taught = $this->db->queryOne(
            "SELECT COUNT(DISTINCT cs.id) as cnt 
             FROM class_sessions cs 
             LEFT JOIN lessons l ON (l.class_session_id = cs.id OR (l.class_id = cs.class_id AND l.lesson_date = cs.session_date))
             WHERE cs.class_id = ? 
               AND cs.status != 'cancelled'
               AND (cs.status IN ('completed', 'taught') OR l.status = 'taught' OR (SELECT COUNT(*) FROM attendances a WHERE a.class_id = cs.class_id AND a.lesson_id = cs.id) > 0)",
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
