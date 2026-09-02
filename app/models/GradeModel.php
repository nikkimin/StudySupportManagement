<?php
/**
 * GradeModel - Xử lý tính toán điểm số tổng hợp
 */
class GradeModel extends Model
{
    protected string $table = 'enrollments';

    // ── Lấy tổng quan các lớp của giáo viên ─────────────────────────
    public function getTeacherClassesOverview(int $teacherId): array
    {
        // 1. Lấy danh sách lớp đang active của giáo viên
        $classes = $this->db->query(
            "SELECT cl.id, cl.name AS class_name, c.name AS course_name, cl.max_students
             FROM classes cl
             JOIN courses c ON cl.course_id = c.id
             WHERE cl.teacher_id = ? AND cl.status = 'active'
             ORDER BY cl.created_at DESC",
            [$teacherId]
        );

        $overview = [];
        foreach ($classes as $class) {
            $classId = (int)$class['id'];
            
            // Lấy sĩ số
            $studentCount = (int)$this->db->queryOne(
                "SELECT COUNT(*) AS total FROM enrollments WHERE class_id = ? AND status = 'active'",
                [$classId]
            )['total'];

            // Lấy bảng điểm chi tiết của lớp này để tính toán
            $studentsData = $this->getClassGradesSummary($classId);

            $totalAvg = 0;
            $passCount = 0;
            $gradedStudentsCount = 0;

            foreach ($studentsData as $st) {
                if ($st['avg_total_score'] !== null) {
                    $totalAvg += $st['avg_total_score'];
                    $gradedStudentsCount++;
                    if ($st['avg_total_score'] >= 5.0) { // Threshold 5.0
                        $passCount++;
                    }
                }
            }

            $classAvg = $gradedStudentsCount > 0 ? round($totalAvg / $gradedStudentsCount, 1) : 0;
            $passRate = $gradedStudentsCount > 0 ? round(($passCount / $gradedStudentsCount) * 100) : 0;

            $overview[] = [
                'class_id' => $classId,
                'class_name' => $class['class_name'],
                'course_name' => $class['course_name'],
                'student_count' => $studentCount,
                'max_students' => $class['max_students'],
                'class_avg' => $classAvg,
                'pass_rate' => $passRate,
                'graded_count' => $gradedStudentsCount,
            ];
        }

        return $overview;
    }

    // ── Lấy chi tiết điểm số của 1 lớp ──────────────────────────────
    public function getClassGradesSummary(int $classId): array
    {
        $students = $this->db->query(
            "SELECT 
                u.id AS student_id,
                u.full_name,
                u.email,
                u.avatar,
                (SELECT AVG(qa.score) FROM quiz_attempts qa 
                 JOIN quiz_classes qc ON qa.quiz_id = qc.quiz_id 
                 WHERE qc.class_id = ? AND qa.student_id = u.id AND qa.score IS NOT NULL) AS avg_quiz_score,
                (SELECT AVG(score_val) FROM (
                    SELECT ws.score AS score_val, qa.student_id, qc.class_id
                    FROM writing_submissions ws 
                    JOIN quiz_attempts qa ON ws.attempt_id = qa.id 
                    JOIN quiz_classes qc ON qa.quiz_id = qc.quiz_id 
                    WHERE ws.score IS NOT NULL
                    UNION ALL
                    SELECT s.score AS score_val, s.student_id, a.class_id
                    FROM submissions s
                    JOIN assignments a ON s.assignment_id = a.id
                    WHERE s.score IS NOT NULL
                ) AS all_ass WHERE all_ass.class_id = ? AND all_ass.student_id = u.id) AS avg_assignment_score
             FROM enrollments e
             JOIN users u ON e.student_id = u.id
             WHERE e.class_id = ? AND e.status = 'active'",
            [$classId, $classId, $classId]
        );

        $result = [];
        foreach ($students as $st) {
            $quizScore = $st['avg_quiz_score'] !== null ? (float)$st['avg_quiz_score'] : null;
            $assScore = $st['avg_assignment_score'] !== null ? (float)$st['avg_assignment_score'] : null;

            // Tính điểm trung bình tổng hợp
            if ($quizScore !== null && $assScore !== null) {
                $avgTotal = ($quizScore + $assScore) / 2;
            } elseif ($quizScore !== null) {
                $avgTotal = $quizScore;
            } elseif ($assScore !== null) {
                $avgTotal = $assScore;
            } else {
                $avgTotal = null;
            }

            $st['avg_total_score'] = $avgTotal !== null ? round($avgTotal, 1) : null;
            
            // Xếp hạng sẽ được xử lý trên mảng này
            $result[] = $st;
        }

        // Sắp xếp theo điểm tổng hợp giảm dần để gán hạng (Ranking)
        usort($result, function($a, $b) {
            $scoreA = $a['avg_total_score'] ?? -1;
            $scoreB = $b['avg_total_score'] ?? -1;
            return $scoreB <=> $scoreA;
        });

        $rank = 1;
        foreach ($result as &$item) {
            $item['rank'] = $item['avg_total_score'] !== null ? $rank++ : '-';
        }

        return $result;
    }
}
