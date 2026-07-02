<?php
class AssignmentModel extends Model
{
    protected string $table = 'assignments';

    /** Bài tập của 1 giáo viên (kèm số đã nộp / chờ chấm) */
    public function getByTeacher(int $teacherId): array
    {
        return $this->db->query(
            "SELECT a.*,
                    cl.name AS class_name,
                    COUNT(s.id)                                      AS total_submissions,
                    SUM(s.score IS NULL AND s.submitted_at IS NOT NULL) AS pending_grading
             FROM `assignments` a
             JOIN `classes` cl ON cl.id = a.class_id
             LEFT JOIN `submissions` s ON s.assignment_id = a.id
             WHERE a.teacher_id = ?
             GROUP BY a.id
             ORDER BY a.created_at DESC",
            [$teacherId]
        );
    }

    /** Bài tập theo lớp */
    public function getByClass(int $classId): array
    {
        return $this->db->query(
            "SELECT a.*,
                    COUNT(s.id)                                      AS total_submissions,
                    SUM(s.score IS NULL AND s.submitted_at IS NOT NULL) AS pending_grading
             FROM `assignments` a
             LEFT JOIN `submissions` s ON s.assignment_id = a.id
             WHERE a.class_id = ?
             GROUP BY a.id
             ORDER BY a.due_date ASC",
            [$classId]
        );
    }

    /** Danh sách bài nộp của 1 bài tập */
    public function getSubmissions(int $assignmentId): array
    {
        return $this->db->query(
            "SELECT s.*, u.full_name AS student_name, u.email AS student_email
             FROM `submissions` s
             JOIN `users` u ON u.id = s.student_id
             WHERE s.assignment_id = ?
             ORDER BY s.submitted_at DESC",
            [$assignmentId]
        );
    }

    /** Chấm điểm 1 bài nộp */
    public function gradeSubmission(int $submissionId, float $score, string $feedback): void
    {
        $this->db->execute(
            "UPDATE `submissions`
             SET `score` = ?, `feedback` = ?, `graded_at` = NOW()
             WHERE `id` = ?",
            [$score, $feedback, $submissionId]
        );
    }

    /** Bài tập chờ chấm của 1 giáo viên */
    public function getPendingGrading(int $teacherId): array
    {
        return $this->db->query(
            "SELECT a.id, a.title, cl.name AS class_name,
                    COUNT(s.id) AS pending_count
             FROM `assignments` a
             JOIN `classes` cl ON cl.id = a.class_id
             JOIN `submissions` s ON s.assignment_id = a.id
             WHERE a.teacher_id = ? AND s.score IS NULL
             GROUP BY a.id
             ORDER BY a.due_date ASC",
            [$teacherId]
        );
    }

    /** Đếm bài tập đang mở */
    public function countOpen(int $teacherId): int
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as total FROM `assignments`
             WHERE teacher_id = ? AND (due_date IS NULL OR due_date > NOW())",
            [$teacherId]
        );
        return (int) ($row['total'] ?? 0);
    }
}
