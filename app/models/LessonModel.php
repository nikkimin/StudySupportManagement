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

    // ── Lấy bài học của giáo viên (tất cả lớp) ───────────────────

    public function getByTeacher(int $teacherId): array
    {
        return $this->db->query(
            "SELECT l.*,
                    cl.name  AS class_name,
                      c.name   AS course_name,
                      cs.status AS class_session_status
             FROM `lessons` l
             JOIN `classes` cl ON l.class_id = cl.id
             JOIN `courses` c  ON cl.course_id = c.id
                  LEFT JOIN `class_sessions` cs ON cs.id = l.class_session_id
             WHERE cl.teacher_id = ?
             ORDER BY l.lesson_date DESC, l.order_num DESC",
            [$teacherId]
        );
    }

    public function getAllWithDetails(): array
    {
        return $this->db->query(
            "SELECT l.*,
                    cl.name  AS class_name,
                      c.name   AS course_name,
                      cs.status AS class_session_status
             FROM `lessons` l
             LEFT JOIN `classes` cl ON l.class_id = cl.id
             LEFT JOIN `courses` c  ON cl.course_id = c.id
                  LEFT JOIN `class_sessions` cs ON cs.id = l.class_session_id
             ORDER BY l.lesson_date DESC, l.order_num DESC"
        );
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
