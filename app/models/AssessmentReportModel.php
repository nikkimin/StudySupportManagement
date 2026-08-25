<?php
class AssessmentReportModel extends Model
{
    protected string $table = 'assessment_reports';

    public function getFiltered(string $keyword = '', int $studentId = 0, int $classId = 0): array
    {
        $sql = "SELECT r.*, u.full_name AS student_name, u.email AS student_email, c.name AS class_name
                FROM assessment_reports r
                JOIN users u ON r.student_id = u.id
                JOIN classes c ON r.class_id = c.id
                WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (u.full_name LIKE ? OR c.name LIKE ?)";
            $kw = "%{$keyword}%";
            $params[] = $kw;
            $params[] = $kw;
        }

        if ($studentId > 0) {
            $sql .= " AND r.student_id = ?";
            $params[] = $studentId;
        }

        if ($classId > 0) {
            $sql .= " AND r.class_id = ?";
            $params[] = $classId;
        }

        $sql .= " ORDER BY r.created_at DESC";
        return $this->db->query($sql, $params);
    }

    public function getDetail(int $id): array|false
    {
        return $this->db->queryOne(
            "SELECT r.*, u.full_name AS student_name, u.email AS student_email, c.name AS class_name, c.course_id
             FROM assessment_reports r
             JOIN users u ON r.student_id = u.id
             JOIN classes c ON r.class_id = c.id
             WHERE r.id = ? LIMIT 1",
            [$id]
        );
    }
}
