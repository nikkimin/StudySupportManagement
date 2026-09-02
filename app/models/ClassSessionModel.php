<?php
class ClassSessionModel extends Model
{
    protected string $table = 'class_sessions';

    public function getByStudent(int $studentId): array
    {
        return $this->db->query(
            "SELECT cs.*, cl.name AS class_name, cl.room, cl.schedule AS class_schedule,
                    c.name AS course_name, c.entry_score, c.target_score, u.full_name AS teacher_name
             FROM class_sessions cs
             JOIN classes cl ON cs.class_id = cl.id
             JOIN courses c  ON cl.course_id = c.id
             JOIN enrollments e ON e.class_id = cl.id AND e.student_id = ?
             LEFT JOIN users u ON cl.teacher_id = u.id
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
        return $this->db->query(
            "SELECT cs.*, cl.name AS class_name, 
                    COALESCE(cs.room, cl.room) AS room, cl.schedule AS class_schedule,
                          c.name AS course_name, c.entry_score, c.target_score,
                          (SELECT l.status FROM lessons l
                        WHERE l.class_session_id = cs.id
                        ORDER BY l.id DESC LIMIT 1) AS lesson_status
             FROM class_sessions cs
             JOIN classes cl ON cs.class_id = cl.id
             JOIN courses c  ON cl.course_id = c.id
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
             WHERE cs.class_id = ? AND (cs.status = 'completed' OR l.status = 'taught' OR CONCAT(cs.session_date, ' ', cs.end_time) < NOW())",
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
               AND l.id IS NULL 
             ORDER BY cs.session_date ASC 
             LIMIT 1",
            [$classId]
        );
        return $row ? $row['session_date'] : null;
    }
}
