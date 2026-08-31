<?php
/**
 * LessonModel - Quản lý bài học
 */
class LessonModel extends Model
{
    protected string $table = 'lessons';

    // ── Lấy tất cả bài học của 1 lớp ─────────────────────────────

    public function getByClass(int $classId): array
    {
        return $this->db->query(//lấy danh sách bài học của 1 lớp, kèm số lượng điểm danh và tài liệu đính kèm
            "SELECT l.*,
                    (SELECT COUNT(*) FROM `attendances` a WHERE a.lesson_id = l.id) AS attendance_count, 
                    (SELECT COUNT(*) FROM `materials`   m WHERE m.class_id = l.class_id) AS material_count
             FROM `lessons` l
             WHERE l.class_id = ?
             ORDER BY l.order_num ASC, l.lesson_date ASC",
            [$classId]
        );
    }

    // ═══════════════════════════════════════════════════════════
    // CẢNH BÁO GIÁO ÁN CHƯA CẬP NHẬT (Admin/Manager)
    // ═══════════════════════════════════════════════════════════

    /**
     * Danh sách buổi học sắp tới trong $daysAhead ngày (mặc định 7) mà
     * giáo viên chưa soạn nội dung (content rỗng) và chưa gắn video/tài
     * liệu (video_url rỗng) — dùng để cảnh báo giáo viên/quản lý.
     */
    public function getContentGapAlerts(int $daysAhead = 7): array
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
                DATEDIFF(l.lesson_date, CURDATE()) AS days_until
             FROM `lessons` l
             JOIN `classes` cl ON l.class_id = cl.id
             LEFT JOIN `users` u ON cl.teacher_id = u.id
             WHERE l.status != 'cancelled'
               AND l.lesson_date IS NOT NULL
               AND l.lesson_date <= DATE_ADD(CURDATE(), INTERVAL ? DAY)
               AND (l.content IS NULL OR TRIM(l.content) = '')
               AND (l.video_url IS NULL OR TRIM(l.video_url) = '')
             ORDER BY l.lesson_date ASC",
            [$daysAhead]
        );
    }

    // ── Lấy bài học của giáo viên (tất cả lớp) ───────────────────

    public function getByTeacher(int $teacherId): array
    {
                $lessons = $this->db->query(
            "SELECT l.*,
                    cl.name  AS class_name,
                      c.name   AS course_name,
                                            cs.status AS class_session_status,
                                            cs.start_time AS class_session_start,
                                            cs.end_time AS class_session_end
             FROM `lessons` l
             JOIN `classes` cl ON l.class_id = cl.id
             JOIN `courses` c  ON cl.course_id = c.id
                  LEFT JOIN `class_sessions` cs ON cs.id = l.class_session_id
             WHERE cl.teacher_id = ?
             ORDER BY l.lesson_date DESC, l.order_num DESC",
            [$teacherId]
        );

        return $this->collapseDisplayDuplicates($lessons);
    }

    public function getAllWithDetails(): array
    {
                $lessons = $this->db->query(
            "SELECT l.*,
                    cl.name  AS class_name,
                      c.name   AS course_name,
                                            cs.status AS class_session_status,
                                            cs.start_time AS class_session_start,
                                            cs.end_time AS class_session_end
             FROM `lessons` l
             LEFT JOIN `classes` cl ON l.class_id = cl.id
             LEFT JOIN `courses` c  ON cl.course_id = c.id
                  LEFT JOIN `class_sessions` cs ON cs.id = l.class_session_id
             ORDER BY l.lesson_date DESC, l.order_num DESC"
        );

            return $this->collapseDisplayDuplicates($lessons);
    }

        /**
         * The current schema stores one row per class. Keep one card for lessons
         * created in the same batch and expose all of their class/session data.
         */
        private function collapseDisplayDuplicates(array $lessons): array
        {
            $grouped = [];
            foreach ($lessons as $lesson) {
                $key = implode('|', [
                    $lesson['course_id'] ?? '',
                    $lesson['title'] ?? '',
                    $lesson['content'] ?? '',
                    $lesson['video_url'] ?? '',
                    $lesson['created_at'] ?? '',
                ]);

                if (!isset($grouped[$key])) {
                    $lesson['display_classes'] = [];
                    $lesson['display_class_ids'] = [];
                    $grouped[$key] = $lesson;
                }

                $grouped[$key]['display_classes'][] = [
                    'id' => $lesson['id'] ?? null,
                    'class_id' => $lesson['class_id'] ?? null,
                    'class_name' => $lesson['class_name'] ?? null,
                    'class_session_id' => $lesson['class_session_id'] ?? null,
                    'lesson_date' => $lesson['lesson_date'] ?? null,
                    'status' => $lesson['status'] ?? 'upcoming',
                    'class_session_start' => $lesson['class_session_start'] ?? null,
                    'class_session_end' => $lesson['class_session_end'] ?? null,
                ];
                if (!empty($lesson['class_id'])) {
                    $grouped[$key]['display_class_ids'][] = (int) $lesson['class_id'];
                }
            }

            return array_values($grouped);
        }

        public function getDisplayGroup(int $lessonId): array
        {
            $lesson = $this->find($lessonId);
            if (!$lesson) {
                return [];
            }

            $lessons = $this->db->query(
                "SELECT l.*,
                        cl.name AS class_name,
                        cs.status AS class_session_status,
                        cs.start_time AS class_session_start,
                        cs.end_time AS class_session_end
                 FROM lessons l
                 LEFT JOIN classes cl ON cl.id = l.class_id
                 LEFT JOIN class_sessions cs ON cs.id = l.class_session_id
                 WHERE l.course_id = ?
                   AND l.title = ?
                   AND COALESCE(l.content, '') = COALESCE(?, '')
                   AND COALESCE(l.video_url, '') = COALESCE(?, '')
                   AND l.created_at = ?
                 ORDER BY l.id ASC",
                [$lesson['course_id'], $lesson['title'], $lesson['content'], $lesson['video_url'], $lesson['created_at']]
            );

            return $this->collapseDisplayDuplicates($lessons)[0] ?? $lesson;
        }

    // ── Đếm theo giáo viên ────────────────────────────────────────

    public function countByTeacher(int $teacherId): int
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as total FROM `lessons` l
             JOIN `classes` cl ON l.class_id = cl.id
             WHERE cl.teacher_id = ?",
            [$teacherId]
        );
        return (int) ($row['total'] ?? 0);
    }

    // ── Số thứ tự tiếp theo trong lớp ────────────────────────────
    // Hàm này giúp xác định số thứ tự (order_num) tiếp theo cho bài học mới trong một lớp, đảm bảo rằng bài học được sắp xếp đúng thứ tự khi hiển thị
    public function nextOrderNum(int $classId): int
    {
        $row = $this->db->queryOne(
            "SELECT COALESCE(MAX(order_num), 0) + 1 AS next_num
             FROM `lessons` WHERE class_id = ?",
            [$classId]
        );
        return (int) ($row['next_num'] ?? 1);
    }
}
