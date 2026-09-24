<?php
/**
 * GradeModel - Xử lý tính toán điểm số tổng hợp
 */
class GradeModel extends Model
{
    protected string $table = 'enrollments';

    // ── Lấy tổng quan các lớp của giáo viên (hoặc tất cả các lớp nếu là Manager/Admin) ───
    public function getTeacherClassesOverview(?int $teacherId = null): array
    {
        // 1. Lấy danh sách lớp đang active
        if ($teacherId !== null && $teacherId > 0) {
            $classes = $this->db->query(
                "SELECT cl.id, cl.name AS class_name, c.name AS course_name, cl.max_students
                 FROM classes cl
                 JOIN courses c ON cl.course_id = c.id
                 WHERE cl.teacher_id = ? AND cl.status = 'active'
                 ORDER BY cl.created_at DESC",
                [$teacherId]
            );
        } else {
            $classes = $this->db->query(
                "SELECT cl.id, cl.name AS class_name, c.name AS course_name, cl.max_students
                 FROM classes cl
                 JOIN courses c ON cl.course_id = c.id
                 WHERE cl.status = 'active'
                 ORDER BY cl.created_at DESC"
            );
        }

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
        // 1. Lấy danh sách học viên active của lớp
        $students = $this->db->query(
            "SELECT 
                u.id AS student_id,
                u.full_name,
                u.email,
                u.avatar
             FROM enrollments e
             JOIN users u ON e.student_id = u.id
             WHERE e.class_id = ? AND e.status = 'active'
             ORDER BY u.full_name ASC",
            [$classId]
        );

        if (empty($students)) {
            return [];
        }

        // 2. Điểm Nghe (Listening) từ Quiz attempts và Bài tập Listening
        $listenRows = $this->db->query(
            "SELECT qa.student_id, qa.score
             FROM quiz_attempts qa
             JOIN quizzes q ON qa.quiz_id = q.id
             JOIN quiz_classes qc ON qc.quiz_id = q.id
             WHERE qc.class_id = ? AND (q.skill_type = 'listening' OR q.title LIKE '%Listening%' OR q.title LIKE '%Nghe%') AND qa.score IS NOT NULL
             UNION ALL
             SELECT s.student_id, s.score
             FROM submissions s
             JOIN assignments a ON s.assignment_id = a.id
             WHERE a.class_id = ? AND (a.title LIKE '%Listening%' OR a.title LIKE '%Nghe%') AND s.score IS NOT NULL",
            [$classId, $classId]
        );

        // 3. Điểm Đọc (Reading) từ Quiz attempts và Bài tập Reading
        $readRows = $this->db->query(
            "SELECT qa.student_id, qa.score
             FROM quiz_attempts qa
             JOIN quizzes q ON qa.quiz_id = q.id
             JOIN quiz_classes qc ON qc.quiz_id = q.id
             WHERE qc.class_id = ? AND (q.skill_type = 'reading' OR q.title LIKE '%Reading%' OR q.title LIKE '%Đọc%') AND qa.score IS NOT NULL
             UNION ALL
             SELECT s.student_id, s.score
             FROM submissions s
             JOIN assignments a ON s.assignment_id = a.id
             WHERE a.class_id = ? AND (a.title LIKE '%Reading%' OR a.title LIKE '%Đọc%') AND s.score IS NOT NULL",
            [$classId, $classId]
        );

        // 4. Điểm Viết (Writing) từ Bài nộp tự luận writing_submissions, Quiz Writing và Bài tập Viết
        $writeRows = $this->db->query(
            "SELECT qa.student_id, ws.score
             FROM writing_submissions ws
             JOIN quiz_attempts qa ON ws.attempt_id = qa.id
             JOIN quiz_classes qc ON qc.quiz_id = qa.quiz_id
             WHERE qc.class_id = ? AND ws.score IS NOT NULL
             UNION ALL
             SELECT qa.student_id, qa.score
             FROM quiz_attempts qa
             JOIN quizzes q ON qa.quiz_id = q.id
             JOIN quiz_classes qc ON qc.quiz_id = q.id
             WHERE qc.class_id = ? AND (q.skill_type = 'writing' OR q.title LIKE '%Writing%' OR q.title LIKE '%Viết%') AND qa.score IS NOT NULL
             UNION ALL
             SELECT s.student_id, s.score
             FROM submissions s
             JOIN assignments a ON s.assignment_id = a.id
             WHERE a.class_id = ? AND (a.title LIKE '%Writing%' OR a.title LIKE '%Viết%' OR (a.title NOT LIKE '%Listening%' AND a.title NOT LIKE '%Nghe%' AND a.title NOT LIKE '%Reading%' AND a.title NOT LIKE '%Đọc%')) AND s.score IS NOT NULL",
            [$classId, $classId, $classId]
        );

        // 5. Dự phòng từ assessment_reports nếu có
        $arRows = $this->db->query(
            "SELECT student_id, listening_ielts, reading_ielts, writing_ielts, speaking_ielts, listening_score, reading_score, writing_score, speaking_score
             FROM assessment_reports
             WHERE class_id = ?",
            [$classId]
        );

        // 6. Điểm Quiz (TB) và Điểm Tự luận (TB) cũ (đảm bảo tương thích ngược)
        $quizRows = $this->db->query(
            "SELECT qa.student_id, qa.score
             FROM quiz_attempts qa
             JOIN quiz_classes qc ON qa.quiz_id = qc.quiz_id
             WHERE qc.class_id = ? AND qa.score IS NOT NULL",
            [$classId]
        );
        $assRows = $this->db->query(
            "SELECT qa.student_id, ws.score
             FROM writing_submissions ws
             JOIN quiz_attempts qa ON ws.attempt_id = qa.id
             JOIN quiz_classes qc ON qa.quiz_id = qc.quiz_id
             WHERE qc.class_id = ? AND ws.score IS NOT NULL
             UNION ALL
             SELECT s.student_id, s.score
             FROM submissions s
             JOIN assignments a ON s.assignment_id = a.id
             WHERE a.class_id = ? AND s.score IS NOT NULL",
            [$classId, $classId]
        );

        // Gom nhóm theo student_id
        $listenMap = [];
        foreach ($listenRows as $r) {
            $listenMap[$r['student_id']][] = (float)$r['score'];
        }
        $readMap = [];
        foreach ($readRows as $r) {
            $readMap[$r['student_id']][] = (float)$r['score'];
        }
        $writeMap = [];
        foreach ($writeRows as $r) {
            $writeMap[$r['student_id']][] = (float)$r['score'];
        }
        $arMap = [];
        foreach ($arRows as $r) {
            $arMap[$r['student_id']] = $r;
        }
        $quizMap = [];
        foreach ($quizRows as $r) {
            $quizMap[$r['student_id']][] = (float)$r['score'];
        }
        $assMap = [];
        foreach ($assRows as $r) {
            $assMap[$r['student_id']][] = (float)$r['score'];
        }

        $result = [];
        foreach ($students as $st) {
            $sId = (int)$st['student_id'];

            // L
            $avgL = isset($listenMap[$sId]) ? round(array_sum($listenMap[$sId]) / count($listenMap[$sId]), 1) : null;
            if ($avgL === null && isset($arMap[$sId])) {
                $val = $arMap[$sId]['listening_ielts'] ?: (is_numeric($arMap[$sId]['listening_score']) ? $arMap[$sId]['listening_score'] : null);
                if ($val !== null) $avgL = round((float)$val, 1);
            }

            // R
            $avgR = isset($readMap[$sId]) ? round(array_sum($readMap[$sId]) / count($readMap[$sId]), 1) : null;
            if ($avgR === null && isset($arMap[$sId])) {
                $val = $arMap[$sId]['reading_ielts'] ?: (is_numeric($arMap[$sId]['reading_score']) ? $arMap[$sId]['reading_score'] : null);
                if ($val !== null) $avgR = round((float)$val, 1);
            }

            // W
            $avgW = isset($writeMap[$sId]) ? round(array_sum($writeMap[$sId]) / count($writeMap[$sId]), 1) : null;
            if ($avgW === null && isset($arMap[$sId])) {
                $val = $arMap[$sId]['writing_ielts'] ?: (is_numeric($arMap[$sId]['writing_score']) ? $arMap[$sId]['writing_score'] : null);
                if ($val !== null) $avgW = round((float)$val, 1);
            }

            // S
            $avgS = null;
            if (isset($arMap[$sId])) {
                $val = $arMap[$sId]['speaking_ielts'] ?: (is_numeric($arMap[$sId]['speaking_score']) ? $arMap[$sId]['speaking_score'] : null);
                if ($val !== null) $avgS = round((float)$val, 1);
            }

            // Tương thích ngược: avg_quiz_score, avg_assignment_score
            $avgQuiz = isset($quizMap[$sId]) ? round(array_sum($quizMap[$sId]) / count($quizMap[$sId]), 1) : null;
            $avgAss = isset($assMap[$sId]) ? round(array_sum($assMap[$sId]) / count($assMap[$sId]), 1) : null;

            // Tính điểm trung bình tổng hợp
            $activeSkills = array_filter([$avgL, $avgR, $avgW, $avgS], fn($v) => $v !== null);
            if (!empty($activeSkills)) {
                $avgTotal = round(array_sum($activeSkills) / count($activeSkills), 1);
            } elseif ($avgQuiz !== null && $avgAss !== null) {
                $avgTotal = round(($avgQuiz + $avgAss) / 2, 1);
            } elseif ($avgQuiz !== null) {
                $avgTotal = $avgQuiz;
            } elseif ($avgAss !== null) {
                $avgTotal = $avgAss;
            } else {
                $avgTotal = null;
            }

            $st['avg_listening']        = $avgL;
            $st['avg_reading']          = $avgR;
            $st['avg_writing']          = $avgW;
            $st['avg_speaking']         = $avgS;
            $st['avg_quiz_score']       = $avgQuiz;
            $st['avg_assignment_score'] = $avgAss;
            $st['avg_total_score']      = $avgTotal;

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
