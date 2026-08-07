<?php
class ClassSessionModel extends Model
{
    protected string $table = 'class_sessions';

    public function getByStudent(int $studentId): array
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
            "SELECT cs.*, cl.name AS class_name, c.name AS course_name, cl.room
             FROM class_sessions cs
             JOIN classes cl ON cs.class_id = cl.id
             JOIN courses c  ON cl.course_id = c.id
             JOIN enrollments e ON e.class_id = cl.id AND e.student_id = ?
             WHERE e.status = 'active' AND cs.session_date >= CURDATE() AND cs.status = 'upcoming'
             ORDER BY cs.session_date ASC, cs.start_time ASC
             LIMIT 1",
            [$studentId]
        );
    }

    public function getTodayByTeacher(int $teacherId): array
    {
        return $this->db->query(
            "SELECT cs.start_time, cl.name AS class_name, 
                    COALESCE(cs.room, cl.room) AS room, 
                    cs.topic AS lesson_title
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
                    COALESCE(cs.room, cl.room) AS room,
                    c.name AS course_name
             FROM class_sessions cs
             JOIN classes cl ON cs.class_id = cl.id
             JOIN courses c  ON cl.course_id = c.id
             WHERE cl.teacher_id = ?
             ORDER BY cs.session_date ASC, cs.start_time ASC",
            [$teacherId]
        );
    }
    //lich học 7 ngày tới của học sinh
    public static function getUpcoming7DaysByStudent($student_id) {
    global $db;
    
    // Câu truy vấn lấy lịch học từ hôm nay đến 7 ngày tới
    $sql = "SELECT cs.*, c.class_name, c.room, u.fullname AS teacher_name
            FROM class_sessions cs
            JOIN classes c ON cs.class_id = c.id
            JOIN enrollments e ON c.id = e.class_id
            LEFT JOIN users u ON c.teacher_id = u.id
            WHERE e.student_id = :student_id
              AND cs.session_date >= CURRENT_DATE()
              AND cs.session_date <= DATE_ADD(CURRENT_DATE(), INTERVAL 7 DAY)
            ORDER BY cs.session_date ASC, cs.start_time ASC";

    $stmt = $db->prepare($sql);
    $stmt->execute(['student_id' => $student_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
