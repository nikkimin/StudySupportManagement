<?php
/**
 * Collects the aggregate data used by the admin dashboard and reports pages.
 */
class ReportModel extends Model
{
    protected string $table = 'users';

    /**
     * Return the command-centre metrics and the most recent operational items.
     */
    public function getOverviewStats(?string $startDate = null, ?string $endDate = null): array
    {
        $userCond = "";
        $userParams = [];
        if ($startDate && $endDate) {
            $userCond = " WHERE created_at BETWEEN ? AND ? ";
            $userParams = [$startDate, $endDate];
        }

        $userCounts = $this->db->queryOne(
            "SELECT
                COUNT(*) AS total_users,
                COALESCE(SUM(role = 'student'), 0) AS total_students,
                COALESCE(SUM(role = 'teacher'), 0) AS total_teachers,
                COALESCE(SUM(role = 'admin'), 0) AS total_admins
             FROM users" . $userCond,
             $userParams
        ) ?: [];

        $enrollmentCond = "";
        $enrollmentParams = [];
        if ($startDate && $endDate) {
            $enrollmentCond = " WHERE enrolled_at BETWEEN ? AND ? ";
            $enrollmentParams = [$startDate, $endDate];
        }

        $cCond = ""; $cParams = [];
        $docCond = ""; $docParams = [];
        $newsCond = ""; $newsParams = [];
        if ($startDate && $endDate) {
            $cCond = " WHERE created_at BETWEEN ? AND ? ";
            $cParams = [$startDate, $endDate];
            $docCond = " WHERE created_at BETWEEN ? AND ? ";
            $docParams = [$startDate, $endDate];
            $newsCond = " WHERE created_at BETWEEN ? AND ? ";
            $newsParams = [$startDate, $endDate];
        }

        $totalCourses = (int)(($this->db->queryOne("SELECT COUNT(*) AS total FROM courses" . $cCond, $cParams) ?: [])['total'] ?? 0);
        $totalActiveClasses = (int)(($this->db->queryOne("SELECT COUNT(*) AS total FROM classes WHERE status = 'active'" . ($startDate && $endDate ? " AND created_at BETWEEN ? AND ?" : ""), $startDate && $endDate ? [$startDate, $endDate] : []) ?: [])['total'] ?? 0);
        $totalEnrollments = (int)(($this->db->queryOne("SELECT COUNT(*) AS total FROM enrollments" . $enrollmentCond, $enrollmentParams) ?: [])['total'] ?? 0);
        $totalDocuments = (int)(($this->db->queryOne("SELECT COUNT(*) AS total FROM documents" . $docCond, $docParams) ?: [])['total'] ?? 0);
        $totalNews = (int)(($this->db->queryOne("SELECT COUNT(*) AS total FROM news" . $newsCond, $newsParams) ?: [])['total'] ?? 0);
        $newStudentsThisMonth = (int)(($this->db->queryOne("SELECT COUNT(*) AS total FROM users WHERE role = 'student' AND created_at >= DATE_FORMAT(NOW(), '%Y-%m-01 00:00:00')") ?: [])['total'] ?? 0);
        $passRate = $this->getCenterWidePassRate($startDate, $endDate);
        $attendanceRate = $this->getCenterWideAttendanceRate($startDate, $endDate);

        return [
            'total_users'             => (int)($userCounts['total_users'] ?? 0),
            'total_students'          => (int)($userCounts['total_students'] ?? 0),
            'total_teachers'          => (int)($userCounts['total_teachers'] ?? 0),
            'total_admins'            => (int)($userCounts['total_admins'] ?? 0),
            'total_courses'           => $totalCourses,
            'total_active_classes'    => $totalActiveClasses,
            'total_enrollments'       => $totalEnrollments,
            'total_documents'         => $totalDocuments,
            'total_news'              => $totalNews,
            'new_students_this_month' => $newStudentsThisMonth,
            'pass_rate'               => $passRate,
            'attendance_rate'         => $attendanceRate,
            'stats'                   => [
                'total_students'          => (int)($userCounts['total_students'] ?? 0),
                'new_students_this_month' => $newStudentsThisMonth,
                'average_pass_rate'       => $passRate,
                'average_attendance_rate' => $attendanceRate,
            ],
            'capacity'                => $this->getClassCapacityUtilization(),
            'recent_students'         => $this->getRecentStudents(5),
            'active_classes'          => $this->getFeaturedActiveClasses(5),
            'recent_news'             => $this->getRecentNews(5),
            'recent_documents'        => $this->getRecentDocuments(5),
        ];
    }

    /**
     * Return the datasets needed for the detailed analytics page.
     */
    public function getDetailedReportStats(?string $startDate = null, ?string $endDate = null): array
    {
        $trend = $this->getEnrollmentTrend(6);
        $attendance = ['present' => 0, 'absent' => 0, 'late' => 0];
        $attCond = "";
        $attParams = [];
        if ($startDate && $endDate) {
            $attCond = " WHERE recorded_at BETWEEN ? AND ? ";
            $attParams = [$startDate, $endDate];
        }
        foreach ($this->db->query("SELECT status, COUNT(*) AS total FROM attendances " . $attCond . " GROUP BY status", $attParams) as $row) {
            $attendance[$row['status']] = (int)$row['total'];
        }

        $activeClasses = (int)(($this->db->queryOne(
            "SELECT COUNT(*) AS total FROM classes WHERE status = 'active'"
        ) ?: [])['total'] ?? 0);

        $enrollmentCond = "";
        $enrollmentParams = [];
        if ($startDate && $endDate) {
            $enrollmentCond = " AND enrolled_at BETWEEN ? AND ? ";
            $enrollmentParams = [$startDate, $endDate];
        }
        $activeEnrollments = (int)(($this->db->queryOne(
            "SELECT COUNT(*) AS total FROM enrollments WHERE status = 'active'" . $enrollmentCond,
            $enrollmentParams
        ) ?: [])['total'] ?? 0);

        $quizScores = $this->getScoreStats('quiz_attempts', $startDate, $endDate);
        $submissionScores = $this->getScoreStats('submissions', $startDate, $endDate);
        $skillWriting = $this->getSkillScoreStats('writing', $startDate, $endDate);
        $skillReading = $this->getSkillScoreStats('reading', $startDate, $endDate);
        $skillListening = $this->getSkillScoreStats('listening', $startDate, $endDate);

        return [
            'overview' => $this->getOverviewStats($startDate, $endDate),
            'enrollment_trend' => $trend,
            'enrollment_growth' => $this->calculateGrowth($trend['values']),
            'role_distribution' => $this->getRoleDistribution(),
            'account_status_distribution' => $this->getAccountStatusDistribution(),
            'students' => $this->getStudentsForReport(),
            'teachers_performance' => $this->getTeachersPerformanceForReport($startDate, $endDate),
            'academic' => [
                'quiz' => $quizScores,
                'submission' => $submissionScores,
                'skills' => [
                    'writing'   => $skillWriting,
                    'reading'   => $skillReading,
                    'listening' => $skillListening,
                ],
                'attendance' => [
                    'present' => $attendance['present'],
                    'absent' => $attendance['absent'],
                    'late' => $attendance['late'],
                    'total' => array_sum($attendance),
                    'rate' => $this->getCenterWideAttendanceRate($startDate, $endDate),
                ],
                'alerts' => $this->getAcademicAlerts($quizScores, $submissionScores, $attendance, $startDate, $endDate),
            ],
            'course_analytics' => [
                'top_courses' => $this->getTopCourses(5),
                'active_enrollments' => $activeEnrollments,
                'average_students_per_class' => $activeClasses > 0
                    ? round($activeEnrollments / $activeClasses, 1)
                    : 0,
            ],
            'content_analytics' => [
                'news_by_status' => $this->getNewsStatusDistribution(),
                'documents_by_category' => $this->getDocumentCategoryDistribution(),
            ],
            'compliance' => [
                'attendance_compliance' => $this->getAttendanceComplianceAudit($startDate, $endDate),
                'high_absentee_classes' => $this->getHighAbsenteeClasses($startDate, $endDate),
                'lesson_material_alerts'=> $this->getLessonMaterialAlerts($startDate, $endDate),
            ],
            'assessments' => $this->getAssessmentReportAnalytics($startDate, $endDate),
        ];
    }

    /**
     * Return an uninterrupted month-by-month enrollment series for charting.
     */
    public function getEnrollmentTrend(int $months = 6): array
    {
        $months = max(1, min($months, 24));
        $start = (new DateTimeImmutable('first day of this month'))
            ->sub(new DateInterval('P' . ($months - 1) . 'M'));

        $rows = $this->db->query(
            "SELECT DATE_FORMAT(enrolled_at, '%Y-%m') AS month_key, COUNT(*) AS total
             FROM enrollments
             WHERE enrolled_at >= ?
             GROUP BY month_key
             ORDER BY month_key ASC",
            [$start->format('Y-m-d H:i:s')]
        );
        $totals = [];
        foreach ($rows as $row) {
            $totals[$row['month_key']] = (int)$row['total'];
        }

        $labels = [];
        $values = [];
        for ($i = 0; $i < $months; $i++) {
            $month = $start->add(new DateInterval('P' . $i . 'M'));
            $key = $month->format('Y-m');
            $labels[] = $month->format('m/Y');
            $values[] = $totals[$key] ?? 0;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    /**
     * Get grade distribution categorized by score levels for a specified month range.
     */
    public function getGradeDistributionByRange(int $months = 6): array
    {
        $months = max(1, min($months, 24));
        $start = (new DateTimeImmutable('first day of this month'))
            ->sub(new DateInterval('P' . ($months - 1) . 'M'))
            ->setTime(0, 0, 0)
            ->format('Y-m-d H:i:s');

        try {
            $scoreRows = $this->db->query(
                "SELECT score FROM (
                    SELECT score FROM submissions WHERE score IS NOT NULL AND (graded_at >= ? OR (graded_at IS NULL AND submitted_at >= ?))
                    UNION ALL
                    SELECT score FROM quiz_attempts WHERE score IS NOT NULL AND submitted_at >= ?
                ) as all_scores",
                [$start, $start, $start]
            );
        } catch (\Throwable $e) {
            // Fallback nếu cột không tồn tại hoặc lỗi cú pháp
            $scoreRows = $this->db->query(
                "SELECT score FROM (
                    SELECT score FROM submissions WHERE score IS NOT NULL
                    UNION ALL
                    SELECT score FROM quiz_attempts WHERE score IS NOT NULL
                ) as all_scores"
            );
        }

        $gradeDistribution = ['excellent' => 0, 'good' => 0, 'average' => 0, 'weak' => 0, 'total' => count($scoreRows)];
        foreach ($scoreRows as $r) {
            $s = (float)$r['score'];
            if ($s >= 8.0) $gradeDistribution['excellent']++;
            elseif ($s >= 6.5) $gradeDistribution['good']++;
            elseif ($s >= 5.0) $gradeDistribution['average']++;
            else $gradeDistribution['weak']++;
        }

        return $gradeDistribution;
    }

    /**
     * Percentage of all graded quiz attempts and assignment submissions >= 5.0.
     */
    public function getCenterWidePassRate(?string $startDate = null, ?string $endDate = null): int
    {
        $quiz = $this->getScoreStats('quiz_attempts', $startDate, $endDate);
        $submissions = $this->getScoreStats('submissions', $startDate, $endDate);
        $total = $quiz['graded'] + $submissions['graded'];
        $passed = $quiz['passed'] + $submissions['passed'];

        return $total > 0 ? (int)round(($passed / $total) * 100) : 0;
    }

    /**
     * Percentage of attendance entries recorded as present.
     */
    public function getCenterWideAttendanceRate(?string $startDate = null, ?string $endDate = null): int
    {
        $cond = "";
        $params = [];
        if ($startDate && $endDate) {
            $cond = " WHERE recorded_at BETWEEN ? AND ? ";
            $params = [$startDate, $endDate];
        }
        $row = $this->db->queryOne(
            "SELECT COUNT(*) AS total, COALESCE(SUM(status = 'present'), 0) AS present
             FROM attendances" . $cond,
             $params
        ) ?: [];
        $total = (int)($row['total'] ?? 0);

        return $total > 0 ? (int)round(((int)$row['present'] / $total) * 100) : 0;
    }

    public function getTotalActiveClasses(): int
    {
        $row = $this->db->queryOne("SELECT COUNT(*) AS total FROM classes WHERE status = 'active'");
        return (int)($row['total'] ?? 0);
    }

    private function getRecentStudents(int $limit): array
    {
        return $this->db->query(
            "SELECT id, full_name, email, phone, avatar, role, status, created_at
             FROM users
             WHERE role = 'student'
             ORDER BY created_at DESC, id DESC
             LIMIT " . (int)$limit
        );
    }

    private function getFeaturedActiveClasses(int $limit): array
    {
        return $this->db->query(
            "SELECT cl.id, cl.name, cl.room, cl.schedule, cl.max_students,
                    c.name AS course_name, u.full_name AS teacher_name,
                    (SELECT COUNT(*) FROM enrollments e
                     WHERE e.class_id = cl.id AND e.status = 'active') AS student_count
             FROM classes cl
             LEFT JOIN courses c ON c.id = cl.course_id
             LEFT JOIN users u ON u.id = cl.teacher_id
             WHERE cl.status = 'active'
             ORDER BY student_count DESC, cl.created_at DESC
             LIMIT " . (int)$limit
        );
    }

    private function getRecentNews(int $limit): array
    {
        return $this->db->query(
            "SELECT id, title, category, status, created_at FROM news
             ORDER BY created_at DESC, id DESC
             LIMIT " . (int)$limit
        );
    }

    private function getRecentDocuments(int $limit): array
    {
        return $this->db->query(
            "SELECT id, title, category, status, created_at FROM documents
             ORDER BY created_at DESC, id DESC
             LIMIT " . (int)$limit
        );
    }

    private function getRoleDistribution(): array
    {
        $distribution = ['student' => 0, 'teacher' => 0, 'manager' => 0, 'admin' => 0];
        foreach ($this->db->query("SELECT role, COUNT(*) AS total FROM users GROUP BY role") as $row) {
            $distribution[$row['role']] = (int)$row['total'];
        }
        return $distribution;
    }

    private function getAccountStatusDistribution(): array
    {
        $distribution = ['active' => 0, 'inactive' => 0];
        foreach ($this->db->query("SELECT status, COUNT(*) AS total FROM users GROUP BY status") as $row) {
            $distribution[$row['status']] = (int)$row['total'];
        }
        return $distribution;
    }

    private function getStudentsForReport(): array
    {
        return $this->db->query(
            "SELECT u.id, u.full_name, u.email, u.phone, u.avatar, u.status, u.created_at,
                    COALESCE(
                       (SELECT ROUND((SUM(a.status = 'present') / COUNT(*)) * 100) 
                        FROM attendances a 
                        WHERE a.student_id = u.id), 
                       100
                    ) AS attendance_rate,
                    COALESCE(
                       (SELECT ROUND(AVG(score), 1) 
                        FROM (
                            SELECT student_id, score FROM submissions WHERE score IS NOT NULL
                            UNION ALL
                            SELECT student_id, score FROM quiz_attempts WHERE score IS NOT NULL
                        ) AS scores 
                        WHERE scores.student_id = u.id),
                       0.0
                    ) AS gpa
             FROM users u
             WHERE u.role = 'student'
             ORDER BY u.created_at DESC, u.id DESC"
        );
    }

    private function getScoreStats(string $table, ?string $startDate = null, ?string $endDate = null): array
    {
        if (!in_array($table, ['quiz_attempts', 'submissions'], true)) {
            throw new InvalidArgumentException('Unsupported score table.');
        }
        
        $dateCol = ($table === 'quiz_attempts') ? 'submitted_at' : 'graded_at';
        $cond = " WHERE score IS NOT NULL ";
        $params = [];
        if ($startDate && $endDate) {
            $cond .= " AND {$dateCol} BETWEEN ? AND ? ";
            $params = [$startDate, $endDate];
        }

        $row = $this->db->queryOne(
            "SELECT COUNT(*) AS graded, COALESCE(SUM(score >= 5.0), 0) AS passed
             FROM {$table}" . $cond,
            $params
        ) ?: [];
        $graded = (int)($row['graded'] ?? 0);
        $passed = (int)($row['passed'] ?? 0);

        return [
            'graded' => $graded,
            'passed' => $passed,
            'pass_rate' => $graded > 0 ? (int)round(($passed / $graded) * 100) : 0,
        ];
    }

    public function getSkillScoreStats(string $skill, ?string $startDate = null, ?string $endDate = null): array
    {
        $cond = " WHERE a.score IS NOT NULL AND (q.skill_type = ? OR q.title LIKE ?) ";
        $params = [$skill, '%' . ucfirst($skill) . '%'];
        if ($startDate && $endDate) {
            $cond .= " AND a.submitted_at BETWEEN ? AND ? ";
            $params[] = $startDate;
            $params[] = $endDate;
        }

        $row = $this->db->queryOne(
            "SELECT COUNT(a.id) AS graded, COALESCE(SUM(a.score >= 5.0), 0) AS passed
             FROM quiz_attempts a
             JOIN quizzes q ON a.quiz_id = q.id" . $cond,
            $params
        ) ?: [];
        $graded = (int)($row['graded'] ?? 0);
        $passed = (int)($row['passed'] ?? 0);

        return [
            'graded'    => $graded,
            'passed'    => $passed,
            'pass_rate' => $graded > 0 ? (int)round(($passed / $graded) * 100) : 0,
        ];
    }

    private function getTopCourses(int $limit): array
    {
        return $this->db->query(
            "SELECT c.id, c.name, c.level, c.status,
                    (SELECT GROUP_CONCAT(DISTINCT u.full_name SEPARATOR ', ')
                     FROM classes cl
                     LEFT JOIN users u ON u.id = cl.teacher_id
                     WHERE cl.course_id = c.id AND cl.teacher_id IS NOT NULL) AS teacher_name,
                    (SELECT COUNT(*) FROM enrollments e
                     WHERE e.course_id = c.id AND e.status = 'active') AS student_count
             FROM courses c
             ORDER BY student_count DESC, c.name ASC
             LIMIT " . (int)$limit
        );
    }

    private function getNewsStatusDistribution(): array
    {
        $distribution = ['published' => 0, 'draft' => 0];
        foreach ($this->db->query("SELECT status, COUNT(*) AS total FROM news GROUP BY status") as $row) {
            $distribution[$row['status']] = (int)$row['total'];
        }
        return $distribution;
    }

    private function getDocumentCategoryDistribution(): array
    {
        return $this->db->query(
            "SELECT category, COUNT(*) AS total
             FROM documents
             GROUP BY category
             ORDER BY total DESC, category ASC"
        );
    }

    private function calculateGrowth(array $values): ?float
    {
        if (count($values) < 2) {
            return null;
        }
        $previous = (int)$values[count($values) - 2];
        $current = (int)$values[count($values) - 1];
        if ($previous === 0) {
            return $current > 0 ? 100.0 : 0.0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }

    private function getAcademicAlerts(array $quiz, array $submission, array $attendance, ?string $startDate = null, ?string $endDate = null): array
    {
        $alerts = [];
        $passRate = $this->getCenterWidePassRate($startDate, $endDate);
        if ($quiz['graded'] === 0 && $submission['graded'] === 0) {
            $alerts[] = ['type' => 'info', 'message' => 'Chưa có bài kiểm tra hoặc bài tập nào được chấm điểm trong khoảng thời gian này.'];
        } elseif ($passRate < 50) {
            $alerts[] = ['type' => 'warning', 'message' => 'Tỷ lệ học viên đạt dưới 50%. Hãy rà soát nội dung giảng dạy và hỗ trợ học viên.'];
        }

        $attendanceTotal = array_sum($attendance);
        $attendanceRate = $this->getCenterWideAttendanceRate($startDate, $endDate);
        if ($attendanceTotal === 0) {
            $alerts[] = ['type' => 'info', 'message' => 'Chưa có dữ liệu điểm danh để đánh giá chuyên cần trong khoảng thời gian này.'];
        } elseif ($attendanceRate < 75) {
            $alerts[] = ['type' => 'warning', 'message' => 'Tỷ lệ chuyên cần dưới 75%. Nên liên hệ các học viên có nguy cơ vắng học.'];
        } else {
            $alerts[] = ['type' => 'success', 'message' => 'Chất lượng học tập và chuyên cần đang ở mức ổn định.'];
        }
        return $alerts;
    }

    public function getBentoMiniChartData(string $metricKey = 'students', string $range = '1M'): array
    {
        $labels = $this->buildChartLabels($range);
        $values = array_fill(0, count($labels), 0);

        switch ($metricKey) {
            case 'students':
                $rows = $this->db->query(
                    "SELECT DATE_FORMAT(created_at, '%Y-%m-%d') AS day_key, COUNT(*) AS total
                     FROM users
                     WHERE role = 'student' AND created_at >= ?
                     GROUP BY day_key
                     ORDER BY day_key ASC",
                    [$this->getChartStartDate($range)]
                );
                foreach ($rows as $row) {
                    $idx = $this->getLabelIndex($labels, $row['day_key'], $range);
                    if ($idx !== null) {
                        $values[$idx] = (int)($row['total'] ?? 0);
                    }
                }
                break;

            case 'attendance':
                $rows = $this->db->query(
                    "SELECT DATE_FORMAT(recorded_at, '%Y-%m-%d') AS day_key, COUNT(*) AS total
                     FROM attendances
                     WHERE status = 'present' AND recorded_at >= ?
                     GROUP BY day_key
                     ORDER BY day_key ASC",
                    [$this->getChartStartDate($range)]
                );
                foreach ($rows as $row) {
                    $idx = $this->getLabelIndex($labels, $row['day_key'], $range);
                    if ($idx !== null) {
                        $values[$idx] = (int)($row['total'] ?? 0);
                    }
                }
                break;

            case 'assessments':
                $rows = $this->db->query(
                    "SELECT DATE_FORMAT(submitted_at, '%Y-%m-%d') AS day_key, COUNT(*) AS total
                     FROM quiz_attempts
                     WHERE submitted_at >= ?
                     GROUP BY day_key
                     ORDER BY day_key ASC",
                    [$this->getChartStartDate($range)]
                );
                foreach ($rows as $row) {
                    $idx = $this->getLabelIndex($labels, $row['day_key'], $range);
                    if ($idx !== null) {
                        $values[$idx] = (int)($row['total'] ?? 0);
                    }
                }
                break;

            case 'lessons':
                $rows = $this->db->query(
                    "SELECT DATE_FORMAT(created_at, '%Y-%m-%d') AS day_key, COUNT(*) AS total
                     FROM lessons
                     WHERE created_at >= ?
                     GROUP BY day_key
                     ORDER BY day_key ASC",
                    [$this->getChartStartDate($range)]
                );
                foreach ($rows as $row) {
                    $idx = $this->getLabelIndex($labels, $row['day_key'], $range);
                    if ($idx !== null) {
                        $values[$idx] = (int)($row['total'] ?? 0);
                    }
                }
                break;

            default:
                $rows = $this->db->query(
                    "SELECT DATE_FORMAT(created_at, '%Y-%m-%d') AS day_key, COUNT(*) AS total
                     FROM users
                     WHERE created_at >= ?
                     GROUP BY day_key
                     ORDER BY day_key ASC",
                    [$this->getChartStartDate($range)]
                );
                foreach ($rows as $row) {
                    $idx = $this->getLabelIndex($labels, $row['day_key'], $range);
                    if ($idx !== null) {
                        $values[$idx] = (int)($row['total'] ?? 0);
                    }
                }
                break;
        }

        return ['labels' => $labels, 'values' => $values, 'metric' => $metricKey, 'range' => $range];
    }

    public function getDynamicChartData(string $metricKey = 'students', string $range = '1M'): array
    {
        $data = $this->getBentoMiniChartData($metricKey, $range);
        $type = match ($metricKey) {
            'attendance' => 'line',
            'assessments' => 'bar',
            'lessons' => 'bar',
            default => 'line',
        };

        return [
            'type' => $type,
            'labels' => $data['labels'],
            'values' => $data['values'],
            'metric' => $metricKey,
            'range' => $range,
        ];
    }

    private function buildChartLabels(string $range): array
    {
        $range = strtoupper(trim($range));
        $count = 7;

        if ($range === '1D') {
            $count = 8;
        } elseif ($range === '1W') {
            $count = 7;
        } elseif ($range === '1M') {
            $count = 6;
        } elseif ($range === '3M') {
            $count = 6;
        } elseif ($range === '6M') {
            $count = 6;
        } elseif ($range === '1Y') {
            $count = 12;
        }

        $labels = [];
        $start = new DateTimeImmutable('today');

        switch ($range) {
            case '1D':
                $start = $start->setTime(0, 0, 0);
                for ($i = 0; $i < $count; $i++) {
                    $labels[] = $start->modify('+' . $i . ' hour')->format('H:i');
                }
                break;
            case '1W':
                for ($i = 0; $i < $count; $i++) {
                    $labels[] = $start->modify('-' . (6 - $i) . ' days')->format('d/m');
                }
                break;
            case '1M':
            case '3M':
            case '6M':
                for ($i = 0; $i < $count; $i++) {
                    $labels[] = $start->modify('-' . (5 - $i) . ' days')->format('d/m');
                }
                break;
            case '1Y':
                for ($i = 0; $i < $count; $i++) {
                    $labels[] = $start->modify('-' . (11 - $i) . ' months')->format('M');
                }
                break;
            default:
                for ($i = 0; $i < $count; $i++) {
                    $labels[] = $start->modify('-' . (5 - $i) . ' days')->format('d/m');
                }
                break;
        }

        return $labels;
    }

    private function getChartStartDate(string $range): string
    {
        $date = new DateTimeImmutable('today');
        switch (strtoupper(trim($range))) {
            case '1D':
                return $date->modify('-1 day')->format('Y-m-d H:i:s');
            case '1W':
                return $date->modify('-6 days')->format('Y-m-d H:i:s');
            case '1M':
                return $date->modify('-1 month')->format('Y-m-d H:i:s');
            case '3M':
                return $date->modify('-3 months')->format('Y-m-d H:i:s');
            case '6M':
                return $date->modify('-6 months')->format('Y-m-d H:i:s');
            case '1Y':
                return $date->modify('-1 year')->format('Y-m-d H:i:s');
            default:
                return $date->modify('-1 month')->format('Y-m-d H:i:s');
        }
    }

    private function getLabelIndex(array $labels, string $dayKey, string $range): ?int
    {
        $date = new DateTimeImmutable($dayKey);
        $range = strtoupper(trim($range));

        if ($range === '1D') {
            $formatted = $date->format('H:i');
            foreach ($labels as $index => $label) {
                if ($label === $formatted) {
                    return $index;
                }
            }
            return null;
        }

        if ($range === '1Y') {
            $formatted = $date->format('M');
            foreach ($labels as $index => $label) {
                if ($label === $formatted) {
                    return $index;
                }
            }
            return null;
        }

        $formatted = $date->format('d/m');
        foreach ($labels as $index => $label) {
            if ($label === $formatted) {
                return $index;
            }
        }

        return null;
    }

    public function getTeacherPerformanceStats(int $teacherId, ?string $startDate = null, ?string $endDate = null): array
    {
        $sessionCond = " WHERE cl.teacher_id = ? AND cs.session_date <= CURDATE() ";
        $sessionParams = [$teacherId];
        
        $gradingCond1 = " WHERE a.teacher_id = ? AND s.score IS NOT NULL ";
        $gradingParams1 = [$teacherId];
        
        $gradingCond2 = " WHERE cl.teacher_id = ? AND ws.score IS NOT NULL ";
        $gradingParams2 = [$teacherId];

        if ($startDate && $endDate) {
            $sessionCond .= " AND cs.session_date BETWEEN ? AND ? ";
            $sessionParams[] = $startDate;
            $sessionParams[] = $endDate;

            $gradingCond1 .= " AND s.graded_at BETWEEN ? AND ? ";
            $gradingParams1[] = $startDate;
            $gradingParams1[] = $endDate;

            $gradingCond2 .= " AND ws.graded_at BETWEEN ? AND ? ";
            $gradingParams2[] = $startDate;
            $gradingParams2[] = $endDate;
        }

        // Count sessions
        $sessionCount = (int)(($this->db->queryOne(
            "SELECT COUNT(*) AS total 
             FROM class_sessions cs 
             JOIN classes cl ON cs.class_id = cl.id" . $sessionCond,
            $sessionParams
        ) ?: [])['total'] ?? 0);

        // Count graded assignments (submissions table)
        $gradedAssignments = (int)(($this->db->queryOne(
            "SELECT COUNT(*) AS total 
             FROM submissions s
             JOIN assignments a ON s.assignment_id = a.id" . $gradingCond1,
            $gradingParams1
        ) ?: [])['total'] ?? 0);

        // Count graded quiz writing submissions (writing_submissions table)
        $gradedQuizzes = (int)(($this->db->queryOne(
            "SELECT COUNT(*) AS total 
             FROM writing_submissions ws
             JOIN quiz_attempts qa ON ws.attempt_id = qa.id
             JOIN quizzes q ON qa.quiz_id = q.id
             JOIN quiz_classes qc ON qc.quiz_id = q.id
             JOIN classes cl ON qc.class_id = cl.id" . $gradingCond2,
            $gradingParams2
        ) ?: [])['total'] ?? 0);

        $totalGraded = $gradedAssignments + $gradedQuizzes;

        return [
            'sessions_taught' => $sessionCount,
            'assignments_graded' => $totalGraded,
        ];
    }

    public function getGradebookAnalytics(int $classId): array
    {
        require_once __DIR__ . '/GradeModel.php';
        $gradeModel = new GradeModel();
        $summary = $gradeModel->getClassGradesSummary($classId);

        $distribution = [
            'excellent' => 0, // >= 8.0
            'good' => 0,      // 6.5 - 7.9
            'average' => 0,   // 5.0 - 6.4
            'weak' => 0,      // < 5.0
            'not_graded' => 0 // null
        ];

        foreach ($summary as $student) {
            $score = $student['avg_total_score'];
            if ($score === null) {
                $distribution['not_graded']++;
            } elseif ($score >= 8.0) {
                $distribution['excellent']++;
            } elseif ($score >= 6.5) {
                $distribution['good']++;
            } elseif ($score >= 5.0) {
                $distribution['average']++;
            } else {
                $distribution['weak']++;
            }
        }

        return [
            'students' => $summary,
            'distribution' => $distribution,
            'total' => count($summary)
        ];
    }

    /**
     * Danh sách học viên có nguy cơ (At-risk students) thuộc các lớp của giáo viên
     * (Vắng nhiều >= 20% hoặc điểm trung bình < 5.0)
     */
    public function getTeacherAtRiskStudents(int $teacherId, int $limit = 6): array
    {
        $classes = $this->db->query(
            "SELECT id, name FROM classes WHERE teacher_id = ? AND status = 'active'",
            [$teacherId]
        );

        if (empty($classes)) {
            return [];
        }

        $atRisk = [];
        require_once __DIR__ . '/AttendanceModel.php';
        require_once __DIR__ . '/GradeModel.php';
        $attModel = new AttendanceModel();
        $gradeModel = new GradeModel();

        foreach ($classes as $c) {
            $classId = (int)$c['id'];
            $className = $c['name'];

            // 1. Kiểm tra chuyên cần
            $attSummary = $attModel->getSummaryByClass($classId);
            foreach ($attSummary as $st) {
                $attPct = (int)($st['attendance_pct'] ?? 100);
                $absentCount = (int)($st['absent_count'] ?? 0);
                if ($attPct < 80 || $absentCount >= 2) {
                    $key = 'att_' . $st['student_id'] . '_' . $classId;
                    $atRisk[$key] = [
                        'student_id'   => (int)$st['student_id'],
                        'full_name'    => $st['full_name'],
                        'avatar'       => $st['avatar'] ?? null,
                        'email'        => $st['email'] ?? '',
                        'class_id'     => $classId,
                        'class_name'   => $className,
                        'risk_type'    => 'attendance',
                        'risk_label'   => 'Chuyên cần thấp (' . $attPct . '% - vắng ' . $absentCount . ' buổi)',
                        'severity'     => $attPct < 70 ? 'danger' : 'warning',
                        'metric_val'   => $attPct,
                    ];
                }
            }

            // 2. Kiểm tra điểm số
            $gradeSummary = $gradeModel->getClassGradesSummary($classId);
            foreach ($gradeSummary as $st) {
                $score = $st['avg_total_score'];
                if ($score !== null && $score < 5.0) {
                    $key = 'grade_' . $st['student_id'] . '_' . $classId;
                    if (isset($atRisk['att_' . $st['student_id'] . '_' . $classId])) {
                        $atRisk['att_' . $st['student_id'] . '_' . $classId]['risk_label'] .= ' & Điểm TB yếu (' . $score . ')';
                        $atRisk['att_' . $st['student_id'] . '_' . $classId]['severity'] = 'danger';
                    } else {
                        $atRisk[$key] = [
                            'student_id'   => (int)$st['student_id'],
                            'full_name'    => $st['full_name'],
                            'avatar'       => $st['avatar'] ?? null,
                            'email'        => $st['email'] ?? '',
                            'class_id'     => $classId,
                            'class_name'   => $className,
                            'risk_type'    => 'grade',
                            'risk_label'   => 'Điểm tổng kết dưới chuẩn (' . $score . '/10)',
                            'severity'     => 'danger',
                            'metric_val'   => $score,
                        ];
                    }
                }
            }
        }

        return array_slice(array_values($atRisk), 0, $limit);
    }

    /**
     * Phân tích năng lực 4 kỹ năng IELTS (Listening, Reading, Writing, Speaking) của 1 lớp
     */
    public function getTeacherSkillsAnalytics(int $classId): array
    {
        // 1. Listening average
        $listeningAvg = $this->db->queryOne(
            "SELECT ROUND(AVG(qa.score), 1) AS avg_score
             FROM quiz_attempts qa
             JOIN quizzes q ON qa.quiz_id = q.id
             JOIN quiz_classes qc ON qc.quiz_id = q.id
             WHERE qc.class_id = ? AND (q.skill_type = 'listening' OR q.title LIKE '%Listening%') AND qa.score IS NOT NULL",
            [$classId]
        )['avg_score'] ?? null;

        // 2. Reading average
        $readingAvg = $this->db->queryOne(
            "SELECT ROUND(AVG(qa.score), 1) AS avg_score
             FROM quiz_attempts qa
             JOIN quizzes q ON qa.quiz_id = q.id
             JOIN quiz_classes qc ON qc.quiz_id = q.id
             WHERE qc.class_id = ? AND (q.skill_type = 'reading' OR q.title LIKE '%Reading%') AND qa.score IS NOT NULL",
            [$classId]
        )['avg_score'] ?? null;

        // 3. Writing average & rubrics
        $writingRubrics = $this->db->queryOne(
            "SELECT 
                ROUND(AVG(ws.score), 1) AS avg_score,
                ROUND(AVG(ws.score_task_achievement), 1) AS avg_task_achievement,
                ROUND(AVG(ws.score_coherence), 1) AS avg_coherence,
                ROUND(AVG(ws.score_lexical), 1) AS avg_lexical,
                ROUND(AVG(ws.score_grammar), 1) AS avg_grammar
             FROM writing_submissions ws
             JOIN quiz_attempts qa ON ws.attempt_id = qa.id
             JOIN quizzes q ON qa.quiz_id = q.id
             JOIN quiz_classes qc ON qc.quiz_id = q.id
             WHERE qc.class_id = ? AND ws.score IS NOT NULL",
            [$classId]
        ) ?: [];

        $writingAvg = $writingRubrics['avg_score'] ?? null;

        // 4. Speaking average from assessment_reports
        $speakingAvg = $this->db->queryOne(
            "SELECT ROUND(AVG(CAST(speaking_score AS DECIMAL(4,1))), 1) AS avg_score
             FROM assessment_reports
             WHERE class_id = ? AND speaking_score IS NOT NULL AND speaking_score != ''",
            [$classId]
        )['avg_score'] ?? null;

        // Fallbacks from assessment_reports if quiz attempts are not present
        if ($listeningAvg === null) {
            $listeningAvg = $this->db->queryOne(
                "SELECT ROUND(AVG(CAST(listening_score AS DECIMAL(4,1))), 1) AS avg_score
                 FROM assessment_reports
                 WHERE class_id = ? AND listening_score IS NOT NULL AND listening_score != ''",
                [$classId]
            )['avg_score'] ?? null;
        }
        if ($readingAvg === null) {
            $readingAvg = $this->db->queryOne(
                "SELECT ROUND(AVG(CAST(reading_score AS DECIMAL(4,1))), 1) AS avg_score
                 FROM assessment_reports
                 WHERE class_id = ? AND reading_score IS NOT NULL AND reading_score != ''",
                [$classId]
            )['avg_score'] ?? null;
        }
        if ($writingAvg === null) {
            $writingAvg = $this->db->queryOne(
                "SELECT ROUND(AVG(CAST(writing_score AS DECIMAL(4,1))), 1) AS avg_score
                 FROM assessment_reports
                 WHERE class_id = ? AND writing_score IS NOT NULL AND writing_score != ''",
                [$classId]
            )['avg_score'] ?? null;
        }

        return [
            'listening' => $listeningAvg !== null ? (float)$listeningAvg : 6.0,
            'reading'   => $readingAvg !== null ? (float)$readingAvg : 6.0,
            'writing'   => $writingAvg !== null ? (float)$writingAvg : 5.5,
            'speaking'  => $speakingAvg !== null ? (float)$speakingAvg : 5.5,
            'has_real_data' => ($listeningAvg !== null || $readingAvg !== null || $writingAvg !== null || $speakingAvg !== null),
            'writing_rubrics' => [
                'task_achievement' => (float)($writingRubrics['avg_task_achievement'] ?? 5.5),
                'coherence'        => (float)($writingRubrics['avg_coherence'] ?? 5.5),
                'lexical'          => (float)($writingRubrics['avg_lexical'] ?? 5.5),
                'grammar'          => (float)($writingRubrics['avg_grammar'] ?? 5.5),
            ]
        ];
    }

    public function getStudentAllLearningPaths(int $studentId): array
    {
        $enrollments = $this->db->query(
            "SELECT e.class_id, e.course_id, cl.name AS class_name, c.name AS course_name,
                    c.thumbnail, c.level, u.full_name AS teacher_name, cl.room, cl.schedule
             FROM enrollments e
             JOIN courses c ON e.course_id = c.id
             LEFT JOIN classes cl ON e.class_id = cl.id
             LEFT JOIN users u ON cl.teacher_id = u.id
             WHERE e.student_id = ? AND e.status = 'active'
             ORDER BY e.enrolled_at DESC",
            [$studentId]
        );

        if (empty($enrollments)) {
            return [];
        }

        $results = [];
        foreach ($enrollments as $enr) {
            $classId = !empty($enr['class_id']) ? (int)$enr['class_id'] : 0;
            $courseId = (int)$enr['course_id'];

            if ($classId === 0) {
                $fallbackClass = $this->db->queryOne(
                    "SELECT id, name, room, schedule, teacher_id FROM classes WHERE course_id = ? AND status = 'active' LIMIT 1",
                    [$courseId]
                );
                if ($fallbackClass) {
                    $classId = (int)$fallbackClass['id'];
                    $enr['class_name'] = $fallbackClass['name'];
                    $enr['room'] = $fallbackClass['room'];
                    $enr['schedule'] = $fallbackClass['schedule'];
                }
            }

            $sessions = [];
            if ($classId > 0) {
                $sessions = $this->db->query(
                    "SELECT cs.id AS session_id, cs.session_date, cs.start_time, cs.end_time, 
                            cs.status AS session_status, cs.room, cs.topic,
                            l.id AS lesson_id, l.title AS lesson_title, l.content AS lesson_content, 
                            l.video_url AS lesson_video, l.status AS lesson_status, l.order_num
                     FROM class_sessions cs
                     LEFT JOIN lessons l ON cs.id = l.class_session_id
                     WHERE cs.class_id = ?
                     ORDER BY cs.session_date ASC, cs.start_time ASC",
                    [$classId]
                );
            }

            if (empty($sessions)) {
                $sessions = $this->db->query(
                    "SELECT l.id AS lesson_id, l.title AS lesson_title, l.content AS lesson_content, 
                            l.video_url AS lesson_video, l.status AS lesson_status, l.order_num,
                            l.lesson_date AS session_date, l.class_session_id AS session_id,
                            '' AS start_time, '' AS end_time, '' AS room, '' AS topic, '' AS session_status
                     FROM lessons l
                     WHERE (l.class_id = ? OR (l.course_id = ? AND l.class_id IS NULL))
                     ORDER BY l.order_num ASC, l.lesson_date ASC",
                    [$classId, $courseId]
                );
            }

            $totalSessions = count($sessions);
            $completedCount = 0;
            foreach ($sessions as $s) {
                $st = !empty($s['lesson_status']) ? $s['lesson_status'] : ($s['session_status'] ?? '');
                if ($st === 'taught' || (!empty($s['session_date']) && strtotime($s['session_date']) < time() && $st !== 'cancelled')) {
                    $completedCount++;
                }
            }
            $progressPct = $totalSessions > 0 ? (int)round(($completedCount / $totalSessions) * 100) : 0;

            $results[] = [
                'class_id'       => $classId,
                'course_id'      => $courseId,
                'class_name'     => $enr['class_name'] ?? 'Lớp học',
                'course_name'    => $enr['course_name'] ?? 'Khóa học',
                'teacher_name'   => $enr['teacher_name'] ?? 'Giảng viên',
                'room'           => $enr['room'] ?? '',
                'schedule'       => $enr['schedule'] ?? '',
                'thumbnail'      => $enr['thumbnail'] ?? '',
                'level'          => $enr['level'] ?? '',
                'sessions'       => $sessions,
                'total_sessions' => $totalSessions,
                'completed'      => $completedCount,
                'progress_pct'   => $progressPct,
            ];
        }

        return $results;
    }

    public function getStudentLearningPath(int $studentId): array
    {
        $all = $this->getStudentAllLearningPaths($studentId);
        if (empty($all)) {
            return [];
        }
        $first = $all[0];
        return [
            'class_id'    => $first['class_id'],
            'course_id'   => $first['course_id'],
            'class_name'  => $first['class_name'],
            'course_name' => $first['course_name'],
            'lessons'     => $first['sessions']
        ];
    }

    public function getStudentProgressPercentage(int $studentId, ?int $classId = null): int
    {
        $paths = $this->getStudentAllLearningPaths($studentId);
        if (empty($paths)) {
            return 0;
        }

        if ($classId !== null) {
            foreach ($paths as $p) {
                if ((int)($p['class_id'] ?? 0) === $classId) {
                    return (int)($p['progress_pct'] ?? 0);
                }
            }
        }

        return (int)($paths[0]['progress_pct'] ?? 0);
    }

    public function getStudentGradeHistory(int $studentId): array
    {
        $listening = $this->db->query(
            "SELECT qa.score, qa.submitted_at, q.title 
             FROM quiz_attempts qa
             JOIN quizzes q ON qa.quiz_id = q.id
             WHERE qa.student_id = ? AND qa.score IS NOT NULL 
               AND (q.skill_type = 'listening' OR q.title LIKE '%Listening%' OR q.title LIKE '%Nghe%')
             ORDER BY qa.submitted_at ASC",
            [$studentId]
        );

        $reading = $this->db->query(
            "SELECT qa.score, qa.submitted_at, q.title 
             FROM quiz_attempts qa
             JOIN quizzes q ON qa.quiz_id = q.id
             WHERE qa.student_id = ? AND qa.score IS NOT NULL 
               AND (q.skill_type = 'reading' OR q.title LIKE '%Reading%' OR q.title LIKE '%Đọc%')
             ORDER BY qa.submitted_at ASC",
            [$studentId]
        );

        $quizWriting = $this->db->query(
            "SELECT qa.score, qa.submitted_at, q.title
             FROM quiz_attempts qa
             JOIN quizzes q ON qa.quiz_id = q.id
             WHERE qa.student_id = ? AND qa.score IS NOT NULL 
               AND (q.skill_type = 'writing' OR q.title LIKE '%Writing%' OR q.title LIKE '%Viết%')
             ORDER BY qa.submitted_at ASC",
            [$studentId]
        );

        $assignmentWriting = $this->db->query(
            "SELECT s.score, s.submitted_at, a.title
             FROM submissions s
             JOIN assignments a ON s.assignment_id = a.id
             WHERE s.student_id = ? AND s.score IS NOT NULL
             ORDER BY s.submitted_at ASC",
            [$studentId]
        );

        $writing = array_merge($quizWriting, $assignmentWriting);
        usort($writing, function ($a, $b) {
            return strtotime($a['submitted_at'] ?? '1970-01-01') <=> strtotime($b['submitted_at'] ?? '1970-01-01');
        });

        // Lấy thêm các mốc đánh giá định kỳ từ assessment_reports cho cả 4 kỹ năng
        $assListening = $this->db->query(
            "SELECT CAST(NULLIF(r.listening_ielts, '') AS DECIMAL(4,1)) AS score,
                    COALESCE(r.report_date, r.created_at) AS submitted_at,
                    CONCAT('Đánh giá Nghe (', IFNULL(r.level, 'IELTS'), ')') AS title
             FROM assessment_reports r
             WHERE r.student_id = ? AND (r.listening_ielts IS NOT NULL AND r.listening_ielts != '')
             ORDER BY COALESCE(r.report_date, r.created_at) ASC",
            [$studentId]
        );
        if (!empty($assListening)) {
            $listening = array_merge($listening, $assListening);
            usort($listening, fn($a, $b) => strtotime($a['submitted_at'] ?? '1970-01-01') <=> strtotime($b['submitted_at'] ?? '1970-01-01'));
        }

        $assReading = $this->db->query(
            "SELECT CAST(NULLIF(r.reading_ielts, '') AS DECIMAL(4,1)) AS score,
                    COALESCE(r.report_date, r.created_at) AS submitted_at,
                    CONCAT('Đánh giá Đọc (', IFNULL(r.level, 'IELTS'), ')') AS title
             FROM assessment_reports r
             WHERE r.student_id = ? AND (r.reading_ielts IS NOT NULL AND r.reading_ielts != '')
             ORDER BY COALESCE(r.report_date, r.created_at) ASC",
            [$studentId]
        );
        if (!empty($assReading)) {
            $reading = array_merge($reading, $assReading);
            usort($reading, fn($a, $b) => strtotime($a['submitted_at'] ?? '1970-01-01') <=> strtotime($b['submitted_at'] ?? '1970-01-01'));
        }

        $assWriting = $this->db->query(
            "SELECT CAST(NULLIF(r.writing_ielts, '') AS DECIMAL(4,1)) AS score,
                    COALESCE(r.report_date, r.created_at) AS submitted_at,
                    CONCAT('Đánh giá Viết (', IFNULL(r.level, 'IELTS'), ')') AS title
             FROM assessment_reports r
             WHERE r.student_id = ? AND (r.writing_ielts IS NOT NULL AND r.writing_ielts != '')
             ORDER BY COALESCE(r.report_date, r.created_at) ASC",
            [$studentId]
        );
        if (!empty($assWriting)) {
            $writing = array_merge($writing, $assWriting);
            usort($writing, fn($a, $b) => strtotime($a['submitted_at'] ?? '1970-01-01') <=> strtotime($b['submitted_at'] ?? '1970-01-01'));
        }

        $speaking = $this->db->query(
            "SELECT CAST(NULLIF(r.speaking_ielts, '') AS DECIMAL(4,1)) AS score,
                    COALESCE(r.report_date, r.created_at) AS submitted_at,
                    CONCAT('Đánh giá Speaking (', IFNULL(r.level, 'IELTS'), ')') AS title
             FROM assessment_reports r
             WHERE r.student_id = ? AND (r.speaking_ielts IS NOT NULL AND r.speaking_ielts != '')
             ORDER BY COALESCE(r.report_date, r.created_at) ASC",
            [$studentId]
        );

        return [
            'listening'   => $listening,
            'reading'     => $reading,
            'writing'     => $writing,
            'speaking'    => $speaking,
            'quizzes'     => array_merge($listening, $reading),
            'assignments' => $writing,
        ];
    }

    public function getStudentSkillsBreakdown(int $studentId): array
    {
        $courseInfo = $this->db->queryOne(
            "SELECT c.id, c.name, c.level, c.price
             FROM enrollments e
             JOIN classes cl ON e.class_id = cl.id
             JOIN courses c ON cl.course_id = c.id
             WHERE e.student_id = ? AND e.status = 'active'
             LIMIT 1",
            [$studentId]
        );

        $targetBand = 6.5;
        if (!empty($courseInfo['level'])) {
            $lvl = strtolower($courseInfo['level']);
            if (str_contains($lvl, 'advanced') || str_contains($lvl, 'master')) {
                $targetBand = 7.5;
            } elseif (str_contains($lvl, 'inter') || str_contains($lvl, 'b2')) {
                $targetBand = 6.5;
            } elseif (str_contains($lvl, 'beginner') || str_contains($lvl, 'foundation') || str_contains($lvl, 'pre')) {
                $targetBand = 5.5;
            }
        }

        // Lấy phiếu đánh giá định kỳ (Assessment Report) mới nhất của học viên
        $latestAssessment = $this->db->queryOne(
            "SELECT r.*, cl.name AS class_name
             FROM assessment_reports r
             LEFT JOIN classes cl ON r.class_id = cl.id
             WHERE r.student_id = ?
             ORDER BY COALESCE(r.report_date, r.created_at) DESC, r.id DESC
             LIMIT 1",
            [$studentId]
        );

        $assessmentCountRow = $this->db->queryOne(
            "SELECT COUNT(*) AS total FROM assessment_reports WHERE student_id = ?",
            [$studentId]
        );
        $totalAssessments = (int)($assessmentCountRow['total'] ?? 0);

        $toBand = function(?float $score10) use ($targetBand): float {
            if ($score10 === null) {
                return max(4.0, $targetBand - 0.5);
            }
            $band = round(($score10 / 10) * 9.0 * 2) / 2;
            return max(1.0, min(9.0, $band));
        };

        $parseBand = function($ieltsVal, $scoreVal) use ($toBand): ?float {
            if ($ieltsVal !== null && $ieltsVal !== '' && is_numeric($ieltsVal)) {
                $val = (float)$ieltsVal;
                if ($val >= 0 && $val <= 9.0) {
                    return $val;
                }
            }
            if ($scoreVal !== null && $scoreVal !== '') {
                if (is_numeric($scoreVal)) {
                    $val = (float)$scoreVal;
                    if ($val <= 9.0) {
                        return $val;
                    } elseif ($val <= 40.0) {
                        return $toBand(($val / 40.0) * 10);
                    } elseif ($val <= 100.0) {
                        return $toBand($val / 10.0);
                    }
                } elseif (is_string($scoreVal) && str_contains($scoreVal, '/')) {
                    [$num, $den] = explode('/', $scoreVal, 2);
                    if (is_numeric($num) && is_numeric($den) && (float)$den > 0) {
                        $score10 = ((float)$num / (float)$den) * 10;
                        return $toBand($score10);
                    }
                }
            }
            return null;
        };

        // 1. Kỹ năng Nghe (Listening)
        $listeningRow = $this->db->queryOne(
            "SELECT AVG(qa.score) AS avg_score, COUNT(qa.id) AS test_count
             FROM quiz_attempts qa
             JOIN quizzes q ON qa.quiz_id = q.id
             WHERE qa.student_id = ? AND qa.score IS NOT NULL 
               AND (q.skill_type = 'listening' OR q.title LIKE '%Listening%' OR q.title LIKE '%Nghe%')",
            [$studentId]
        );
        $listeningQuizScore = $listeningRow && $listeningRow['avg_score'] !== null ? round((float)$listeningRow['avg_score'], 1) : null;
        $listeningQuizCount = (int)($listeningRow['test_count'] ?? 0);

        $listeningAssessmentBand = $latestAssessment ? $parseBand($latestAssessment['listening_ielts'] ?? null, $latestAssessment['listening_score'] ?? null) : null;
        if ($listeningAssessmentBand !== null) {
            $listeningBand = $listeningAssessmentBand;
            $listeningScore10 = round(($listeningBand / 9.0) * 10, 1);
            $listeningTestCount = $totalAssessments;
            $listeningSource = 'Phiếu đánh giá định kỳ';
            $listeningSuggestion = !empty($latestAssessment['listening_improve'])
                ? $latestAssessment['listening_improve']
                : (!empty($latestAssessment['listening_comment']) ? $latestAssessment['listening_comment'] : 'Tập trung luyện bắt keyword và nghe ngữ điệu nối âm trong Section 3 & 4.');
        } else {
            $listeningBand = $toBand($listeningQuizScore);
            $listeningScore10 = $listeningQuizScore ?? round(($listeningBand / 9.0) * 10, 1);
            $listeningTestCount = $listeningQuizCount;
            $listeningSource = 'Bài tập & Quiz Nghe';
            $listeningSuggestion = 'Tập trung luyện bắt keyword và nghe ngữ điệu nối âm trong Section 3 & 4.';
        }

        // 2. Kỹ năng Đọc (Reading)
        $readingRow = $this->db->queryOne(
            "SELECT AVG(qa.score) AS avg_score, COUNT(qa.id) AS test_count
             FROM quiz_attempts qa
             JOIN quizzes q ON qa.quiz_id = q.id
             WHERE qa.student_id = ? AND qa.score IS NOT NULL 
               AND (q.skill_type = 'reading' OR q.title LIKE '%Reading%' OR q.title LIKE '%Đọc%')",
            [$studentId]
        );
        $readingQuizScore = $readingRow && $readingRow['avg_score'] !== null ? round((float)$readingRow['avg_score'], 1) : null;
        $readingQuizCount = (int)($readingRow['test_count'] ?? 0);

        $readingAssessmentBand = $latestAssessment ? $parseBand($latestAssessment['reading_ielts'] ?? null, $latestAssessment['reading_score'] ?? null) : null;
        if ($readingAssessmentBand !== null) {
            $readingBand = $readingAssessmentBand;
            $readingScore10 = round(($readingBand / 9.0) * 10, 1);
            $readingTestCount = $totalAssessments;
            $readingSource = 'Phiếu đánh giá định kỳ';
            $readingSuggestion = !empty($latestAssessment['reading_improve'])
                ? $latestAssessment['reading_improve']
                : (!empty($latestAssessment['reading_comment']) ? $latestAssessment['reading_comment'] : 'Cải thiện kỹ năng Skimming & Scanning, tránh bẫy dạng True/False/Not Given.');
        } else {
            $readingBand = $toBand($readingQuizScore);
            $readingScore10 = $readingQuizScore ?? round(($readingBand / 9.0) * 10, 1);
            $readingTestCount = $readingQuizCount;
            $readingSource = 'Bài tập & Test Đọc';
            $readingSuggestion = 'Cải thiện kỹ năng Skimming & Scanning, tránh bẫy dạng True/False/Not Given.';
        }

        // 3. Kỹ năng Viết (Writing)
        $writingQuizRow = $this->db->queryOne(
            "SELECT SUM(qa.score) AS total_score, COUNT(qa.id) AS test_count
             FROM quiz_attempts qa
             JOIN quizzes q ON qa.quiz_id = q.id
             WHERE qa.student_id = ? AND qa.score IS NOT NULL AND (q.skill_type = 'writing' OR q.title LIKE '%Writing%' OR q.title LIKE '%Viết%')",
            [$studentId]
        );
        $writingSubRow = $this->db->queryOne(
            "SELECT SUM(s.score) AS total_score, COUNT(s.id) AS test_count
             FROM submissions s
             WHERE s.student_id = ? AND s.score IS NOT NULL",
            [$studentId]
        );

        $wTotalCount = (int)($writingQuizRow['test_count'] ?? 0) + (int)($writingSubRow['test_count'] ?? 0);
        $wTotalScore = (float)($writingQuizRow['total_score'] ?? 0) + (float)($writingSubRow['total_score'] ?? 0);
        $writingQuizScore = $wTotalCount > 0 ? round($wTotalScore / $wTotalCount, 1) : null;

        $writingAssessmentBand = $latestAssessment ? $parseBand($latestAssessment['writing_ielts'] ?? null, $latestAssessment['writing_score'] ?? null) : null;
        if ($writingAssessmentBand !== null) {
            $writingBand = $writingAssessmentBand;
            $writingScore10 = round(($writingBand / 9.0) * 10, 1);
            $writingTestCount = $totalAssessments;
            $writingSource = 'Phiếu đánh giá định kỳ';
            $writingSuggestion = !empty($latestAssessment['writing_improve'])
                ? $latestAssessment['writing_improve']
                : (!empty($latestAssessment['writing_comment']) ? $latestAssessment['writing_comment'] : 'Nâng cấp từ vựng học thuật (Lexical Resource) và liên kết đoạn văn (Cohesion).');
        } else {
            $writingBand = $toBand($writingQuizScore);
            $writingScore10 = $writingQuizScore ?? round(($writingBand / 9.0) * 10, 1);
            $writingTestCount = $wTotalCount;
            $writingSource = 'Bài viết & Tự luận';
            $writingSuggestion = 'Nâng cấp từ vựng học thuật (Lexical Resource) và liên kết đoạn văn (Cohesion).';
        }

        // 4. Kỹ năng Nói (Speaking)
        $speakingAssessmentBand = $latestAssessment ? $parseBand($latestAssessment['speaking_ielts'] ?? null, $latestAssessment['speaking_score'] ?? null) : null;
        if ($speakingAssessmentBand !== null) {
            $speakingBand = $speakingAssessmentBand;
            $speakingScore10 = round(($speakingBand / 9.0) * 10, 1);
            $speakingTestCount = $totalAssessments;
            $speakingSource = 'Phiếu đánh giá định kỳ';
            $speakingEval = $speakingBand >= $targetBand ? 'Đạt mục tiêu' : 'Cần rèn thêm';
            $speakingSuggestion = !empty($latestAssessment['speaking_improve'])
                ? $latestAssessment['speaking_improve']
                : (!empty($latestAssessment['speaking_comment']) ? $latestAssessment['speaking_comment'] : 'Mở rộng câu trả lời Part 2 bằng kỹ thuật 5W1H và duy trì độ trôi chảy.');
        } else {
            $speakingBand = max(4.0, $targetBand - 0.5);
            $speakingScore10 = round(($speakingBand / 9.0) * 10, 1);
            $speakingTestCount = 0;
            $speakingSource = 'Phiếu đánh giá định kỳ';
            $speakingEval = 'Chờ đánh giá 1-1';
            $speakingSuggestion = 'Kỹ năng Speaking được Giáo viên kiểm tra & chấm điểm trực tiếp qua các buổi đánh giá định kỳ 1-1.';
        }

        if ($latestAssessment && !empty($latestAssessment['overall_band']) && is_numeric($latestAssessment['overall_band'])) {
            $overallBand = (float)$latestAssessment['overall_band'];
        } else {
            $overallBand = round((($listeningBand + $readingBand + $writingBand + $speakingBand) / 4) * 2) / 2;
        }

        return [
            'course'            => $courseInfo,
            'target_band'       => $targetBand,
            'overall_band'      => $overallBand,
            'has_assessment'    => !empty($latestAssessment),
            'latest_assessment' => $latestAssessment,
            'assessment_count'  => $totalAssessments,
            'skills'            => [
                'Listening' => [
                    'key'        => 'listening',
                    'name'       => 'Kỹ năng Nghe (Listening)',
                    'short_name' => 'Nghe (Listening)',
                    'score10'    => $listeningScore10,
                    'band'       => $listeningBand,
                    'target'     => $targetBand,
                    'test_count' => $listeningTestCount,
                    'evaluation' => $listeningBand >= $targetBand ? 'Đạt mục tiêu' : 'Cần rèn thêm',
                    'suggestion' => $listeningSuggestion,
                    'source'     => $listeningSource,
                ],
                'Reading' => [
                    'key'        => 'reading',
                    'name'       => 'Kỹ năng Đọc (Reading)',
                    'short_name' => 'Đọc (Reading)',
                    'score10'    => $readingScore10,
                    'band'       => $readingBand,
                    'target'     => $targetBand,
                    'test_count' => $readingTestCount,
                    'evaluation' => $readingBand >= $targetBand ? 'Đạt mục tiêu' : 'Cần rèn thêm',
                    'suggestion' => $readingSuggestion,
                    'source'     => $readingSource,
                ],
                'Writing' => [
                    'key'        => 'writing',
                    'name'       => 'Kỹ năng Viết (Writing)',
                    'short_name' => 'Viết (Writing)',
                    'score10'    => $writingScore10,
                    'band'       => $writingBand,
                    'target'     => $targetBand,
                    'test_count' => $writingTestCount,
                    'evaluation' => $writingBand >= $targetBand ? 'Đạt mục tiêu' : 'Cần rèn thêm',
                    'suggestion' => $writingSuggestion,
                    'source'     => $writingSource,
                ],
                'Speaking' => [
                    'key'        => 'speaking',
                    'name'       => 'Kỹ năng Nói (Speaking)',
                    'short_name' => 'Nói (Speaking)',
                    'score10'    => $speakingScore10,
                    'band'       => $speakingBand,
                    'target'     => $targetBand,
                    'test_count' => $speakingTestCount,
                    'evaluation' => $speakingEval,
                    'suggestion' => $speakingSuggestion,
                    'source'     => $speakingSource,
                ],
            ]
        ];
    }

    public function getTeachersPerformanceForReport(?string $startDate = null, ?string $endDate = null): array
    {
        $teachers = $this->db->query("SELECT id, full_name, email, avatar FROM users WHERE role = 'teacher'");
        foreach ($teachers as &$t) {
            $perf = $this->getTeacherPerformanceStats((int)$t['id'], $startDate, $endDate);
            $t['sessions_taught'] = $perf['sessions_taught'];
            $t['assignments_graded'] = $perf['assignments_graded'];
        }
        return $teachers;
    }

    public function getAttendanceComplianceAudit(?string $startDate = null, ?string $endDate = null): array
    {
        $cond = "";
        $params = [];
        if ($startDate && $endDate) {
            $cond = " AND cs.session_date BETWEEN ? AND ? ";
            $params = [$startDate, $endDate];
        }

        $results = $this->db->query(
            "SELECT l.id, l.title, l.lesson_date, cl.name as class_name, u.full_name as teacher_name, 
                    cs.start_time, cs.end_time, l.status,
                    (SELECT MAX(recorded_at) FROM attendances a WHERE a.lesson_id = l.id) as recorded_at,
                    CONCAT(cs.session_date, ' ', cs.end_time) as session_end_time
             FROM lessons l
             JOIN classes cl ON l.class_id = cl.id
             JOIN users u ON cl.teacher_id = u.id
             LEFT JOIN class_sessions cs ON l.class_session_id = cs.id
             WHERE cs.session_date IS NOT NULL AND CONCAT(cs.session_date, ' ', cs.end_time) <= NOW() {$cond}
             ORDER BY cs.session_date DESC, cs.start_time DESC",
            $params
        );

        $complianceIssues = [];
        foreach ($results as $row) {
            $sessionEnd = new DateTime($row['session_end_time']);
            if ($row['status'] !== 'taught') {
                $diffSeconds = time() - $sessionEnd->getTimestamp();
                $diffHours = $diffSeconds / 3600;
                $complianceIssues[] = [
                    'class_name' => $row['class_name'],
                    'teacher_name' => $row['teacher_name'],
                    'lesson_title' => $row['title'],
                    'session_time' => date('d/m/Y', strtotime($row['lesson_date'])) . ' ' . substr($row['start_time'], 0, 5) . '-' . substr($row['end_time'], 0, 5),
                    'issue_type' => 'unrecorded',
                    'delay_hours' => round($diffHours),
                    'recorded_at' => null
                ];
            } else if ($row['recorded_at']) {
                $recordedAt = new DateTime($row['recorded_at']);
                $diffSeconds = $recordedAt->getTimestamp() - $sessionEnd->getTimestamp();
                $diffHours = $diffSeconds / 3600;
                if ($diffHours > 24) {
                    $complianceIssues[] = [
                        'class_name' => $row['class_name'],
                        'teacher_name' => $row['teacher_name'],
                        'lesson_title' => $row['title'],
                        'session_time' => date('d/m/Y', strtotime($row['lesson_date'])) . ' ' . substr($row['start_time'], 0, 5) . '-' . substr($row['end_time'], 0, 5),
                        'issue_type' => 'late_recording',
                        'delay_hours' => round($diffHours),
                        'recorded_at' => $row['recorded_at']
                    ];
                }
            }
        }
        return $complianceIssues;
    }

    public function getHighAbsenteeClasses(?string $startDate = null, ?string $endDate = null): array
    {
        $cond = "";
        $params = [];
        if ($startDate && $endDate) {
            $cond = " AND a.recorded_at BETWEEN ? AND ? ";
            $params = [$startDate, $endDate];
        }

        return $this->db->query(
            "SELECT cl.id as class_id, cl.name as class_name, u.full_name as teacher_name,
                    COUNT(a.id) as total_records,
                    SUM(a.status = 'absent') as absent_count,
                    ROUND((SUM(a.status = 'absent') / COUNT(a.id)) * 100, 1) as absent_rate
             FROM attendances a
             JOIN classes cl ON a.class_id = cl.id
             JOIN users u ON cl.teacher_id = u.id
             WHERE 1=1 {$cond}
             GROUP BY cl.id, cl.name, u.full_name
             HAVING absent_count > 0
             ORDER BY absent_rate DESC, absent_count DESC
             LIMIT 10",
            $params
        );
    }

    public function getLessonMaterialAlerts(?string $startDate = null, ?string $endDate = null): array
    {
        $cond = "";
        $params = [];
        if ($startDate && $endDate) {
            $cond = " AND l.lesson_date BETWEEN ? AND ? ";
            $params = [$startDate, $endDate];
        }

        return $this->db->query(
            "SELECT l.id, l.title, l.lesson_date, cl.name as class_name, u.full_name as teacher_name, cs.start_time, cs.end_time
             FROM lessons l
             JOIN classes cl ON l.class_id = cl.id
             JOIN users u ON cl.teacher_id = u.id
             LEFT JOIN class_sessions cs ON l.class_session_id = cs.id
             WHERE l.status = 'taught' AND (l.content IS NULL OR TRIM(l.content) = '') {$cond}
             ORDER BY l.lesson_date DESC
             LIMIT 20",
            $params
        );
    }

    /**
     * Executive Manager Dashboard aggregated dataset.
     */
    public function getManagerDashboardData(?string $startDate = null, ?string $endDate = null): array
    {
        require_once __DIR__ . '/AttendanceModel.php';
        require_once __DIR__ . '/LessonModel.php';

        $attendanceModel = new AttendanceModel();
        $lessonModel     = new LessonModel();

        $complianceAudit = $attendanceModel->getComplianceAudit();
        $notRecorded = array_values(array_filter($complianceAudit, fn($r) => (int) $r['attendance_count'] === 0));
        $lateRecorded = array_values(array_filter($complianceAudit, fn($r) => (int) $r['attendance_count'] > 0));
        $contentGaps  = $lessonModel->getContentGapAlerts(7);

        // Grade distribution from all graded tasks
        $scoreRows = $this->db->query(
            "SELECT score FROM (
                SELECT score FROM submissions WHERE score IS NOT NULL
                UNION ALL
                SELECT score FROM quiz_attempts WHERE score IS NOT NULL
            ) as all_scores"
        );
        $gradeDistribution = ['excellent' => 0, 'good' => 0, 'average' => 0, 'weak' => 0, 'total' => count($scoreRows)];
        foreach ($scoreRows as $r) {
            $s = (float)$r['score'];
            if ($s >= 8.0) $gradeDistribution['excellent']++;
            elseif ($s >= 6.5) $gradeDistribution['good']++;
            elseif ($s >= 5.0) $gradeDistribution['average']++;
            else $gradeDistribution['weak']++;
        }

        // At-risk students (low attendance < 75% or GPA < 5.0)
        $atRiskStudents = $this->db->query(
            "SELECT u.id, u.full_name, u.email, u.phone, u.avatar,
                    COALESCE(
                        (SELECT ROUND((SUM(a.status = 'present') / COUNT(*)) * 100) 
                         FROM attendances a WHERE a.student_id = u.id),
                        100
                    ) AS attendance_rate,
                    COALESCE(
                        (SELECT ROUND(AVG(score), 1) 
                         FROM (
                             SELECT student_id, score FROM submissions WHERE score IS NOT NULL
                             UNION ALL
                             SELECT student_id, score FROM quiz_attempts WHERE score IS NOT NULL
                         ) AS scores WHERE scores.student_id = u.id),
                        0.0
                    ) AS gpa
             FROM users u
             WHERE u.role = 'student' AND u.status = 'active'
             HAVING attendance_rate < 75 OR (gpa > 0 AND gpa < 5.0)
             ORDER BY attendance_rate ASC, gpa ASC
             LIMIT 5"
        );

        // Top teachers
        $topTeachers = $this->db->query(
            "SELECT u.id, u.full_name, u.email, u.avatar,
                    (SELECT COUNT(*) FROM classes cl WHERE cl.teacher_id = u.id AND cl.status = 'active') as active_classes_count,
                    (SELECT COUNT(*) FROM class_sessions cs JOIN classes cl ON cs.class_id = cl.id WHERE cl.teacher_id = u.id AND cs.session_date <= CURDATE()) as sessions_taught,
                    (SELECT COUNT(*) FROM submissions s JOIN assignments a ON s.assignment_id = a.id WHERE a.teacher_id = u.id AND s.score IS NOT NULL) as assignments_graded,
                    COALESCE((SELECT ROUND(AVG(s.score), 1) FROM submissions s JOIN assignments a ON s.assignment_id = a.id WHERE a.teacher_id = u.id AND s.score IS NOT NULL), 0.0) as avg_class_gpa,
                    COALESCE((SELECT ROUND((SUM(att.status = 'present') / COUNT(*)) * 100) FROM attendances att JOIN classes cl ON att.class_id = cl.id WHERE cl.teacher_id = u.id), 0) as avg_attendance_rate
             FROM users u
             WHERE u.role = 'teacher' AND u.status = 'active'
             ORDER BY sessions_taught DESC, assignments_graded DESC
             LIMIT 4"
        );

        // Pending items needing attention
        $pendingSupport = (int)(($this->db->queryOne("SELECT COUNT(*) as total FROM support_requests WHERE status IN ('pending_approval', 'sent', 'processing')") ?: [])['total'] ?? 0);
        $pendingContracts = (int)(($this->db->queryOne("SELECT COUNT(*) as total FROM contracts WHERE status = 'draft'") ?: [])['total'] ?? 0);
        $pendingEnrollments = (int)(($this->db->queryOne("SELECT COUNT(*) as total FROM enrollments WHERE status = 'pending' OR (status = 'active' AND (class_id IS NULL OR class_id = 0))") ?: [])['total'] ?? 0);
        $pendingChangeRequests = (int)(($this->db->queryOne("SELECT COUNT(*) as total FROM change_requests WHERE status = 'pending'") ?: [])['total'] ?? 0);

        // Pending lists for detail tabs in compliance/action command centers
        $pendingSupportList = $this->db->query(
            "SELECT sr.*, u.full_name as user_name, u.role as user_role, c.name as course_name 
             FROM support_requests sr 
             LEFT JOIN users u ON sr.user_id = u.id 
             LEFT JOIN courses c ON sr.course_id = c.id
             WHERE sr.status IN ('pending_approval', 'sent') 
             ORDER BY sr.created_at DESC LIMIT 6"
        );
        $pendingContractsList = $this->db->query(
            "SELECT c.*, u.full_name as user_name, u.role as user_role 
             FROM contracts c 
             LEFT JOIN users u ON c.user_id = u.id 
             WHERE c.status = 'draft' 
             ORDER BY c.id DESC LIMIT 6"
        );
        $pendingEnrollmentsList = $this->db->query(
            "SELECT e.*, u.full_name as student_name, u.email as student_email, c.name as course_name 
             FROM enrollments e 
             LEFT JOIN users u ON e.student_id = u.id 
             LEFT JOIN courses c ON e.course_id = c.id 
             WHERE e.status = 'pending' OR (e.status = 'active' AND (e.class_id IS NULL OR e.class_id = 0)) 
             ORDER BY e.id DESC LIMIT 6"
        );
        $pendingChangeRequestsList = $this->db->query(
            "SELECT * FROM change_requests WHERE status = 'pending' ORDER BY id DESC LIMIT 6"
        );

        // Recent Audit logs
        $recentLogs = $this->db->query("SELECT * FROM audit_logs ORDER BY id DESC LIMIT 5");

        return [
            'compliance' => [
                'not_recorded' => $notRecorded,
                'late_recorded' => $lateRecorded,
                'content_gaps' => $contentGaps,
                'total_alerts' => count($notRecorded) + count($lateRecorded) + count($contentGaps),
            ],
            'alerts' => [
                'unrecorded_sessions_count' => count($notRecorded),
                'late_attendance_count'     => count($lateRecorded),
                'missing_materials_count'   => count($contentGaps),
            ],
            'grade_distribution' => $gradeDistribution,
            'at_risk_students' => $atRiskStudents,
            'top_teachers' => $topTeachers,
            'pending_support_count' => $pendingSupport,
            'pending_support_requests_count' => $pendingSupport,
            'pending_support_list' => $pendingSupportList,
            'pending_contracts_count' => $pendingContracts,
            'pending_contracts_list' => $pendingContractsList,
            'pending_enrollments_count' => $pendingEnrollments,
            'pending_enrollments_list' => $pendingEnrollmentsList,
            'pending_change_requests_count' => $pendingChangeRequests,
            'pending_change_requests_list' => $pendingChangeRequestsList,
            'capacity' => $this->getClassCapacityUtilization(),
            'recent_logs' => $recentLogs,
        ];
    }

    /**
     * Calculate room / seat capacity utilization across all active classes.
     */
    public function getClassCapacityUtilization(): array
    {
        $row = $this->db->queryOne(
            "SELECT 
                COUNT(cl.id) as total_active_classes,
                COALESCE(SUM(cl.max_students), 0) as total_max_capacity,
                COALESCE((SELECT COUNT(*) FROM enrollments e JOIN classes c2 ON e.class_id = c2.id WHERE c2.status = 'active' AND e.status = 'active'), 0) as total_active_enrolled
             FROM classes cl
             WHERE cl.status = 'active'"
        ) ?: [];

        $totalMax = (int)($row['total_max_capacity'] ?? 0);
        $totalEnrolled = (int)($row['total_active_enrolled'] ?? 0);
        $utilizationRate = $totalMax > 0 ? (int)round(($totalEnrolled / $totalMax) * 100) : 0;

        return [
            'total_active_classes' => (int)($row['total_active_classes'] ?? 0),
            'total_max_capacity' => $totalMax,
            'total_active_enrolled' => $totalEnrolled,
            'utilization_rate' => $utilizationRate,
        ];
    }

    /**
     * Return aggregate statistics from 4-skill mock tests & assessment reports.
     */
    public function getAssessmentReportAnalytics(?string $startDate = null, ?string $endDate = null): array
    {
        $cond = "";
        $params = [];
        if ($startDate && $endDate) {
            $cond = " WHERE r.created_at BETWEEN ? AND ? ";
            $params = [$startDate, $endDate];
        }

        $summary = $this->db->queryOne(
            "SELECT 
                COUNT(*) as total_reports,
                COUNT(DISTINCT r.student_id) as total_assessed_students,
                COUNT(DISTINCT r.class_id) as total_assessed_classes,
                COALESCE(AVG(NULLIF(CAST(r.listening_ielts AS DECIMAL(3,1)), 0)), 0) as avg_listening,
                COALESCE(AVG(NULLIF(CAST(r.reading_ielts AS DECIMAL(3,1)), 0)), 0) as avg_reading,
                COALESCE(AVG(NULLIF(CAST(r.speaking_ielts AS DECIMAL(3,1)), 0)), 0) as avg_speaking,
                COALESCE(AVG(NULLIF(CAST(r.writing_ielts AS DECIMAL(3,1)), 0)), 0) as avg_writing
             FROM assessment_reports r" . $cond,
            $params
        ) ?: [];

        $recent = $this->db->query(
            "SELECT r.id, r.student_id, r.class_id, r.level, r.teacher_name, r.examiner_name,
                    r.listening_ielts, r.reading_ielts, r.speaking_ielts, r.writing_ielts,
                    r.listening_score, r.reading_score, r.speaking_score, r.writing_score,
                    r.overall_band, r.overall_band as overall_ielts, r.rating_result,
                    r.created_at,
                    u.full_name as student_name, u.email as student_email, u.avatar as student_avatar,
                    c.name as class_name
             FROM assessment_reports r
             JOIN users u ON r.student_id = u.id
             JOIN classes c ON r.class_id = c.id
             {$cond}
             ORDER BY r.created_at DESC
             LIMIT 6",
            $params
        );

        return [
            'total_reports' => (int)($summary['total_reports'] ?? 0),
            'total_assessed_students' => (int)($summary['total_assessed_students'] ?? 0),
            'total_assessed_classes' => (int)($summary['total_assessed_classes'] ?? 0),
            'stats' => [
                'avg_listening' => round((float)($summary['avg_listening'] ?? 0), 1),
                'avg_reading'   => round((float)($summary['avg_reading'] ?? 0), 1),
                'avg_speaking'  => round((float)($summary['avg_speaking'] ?? 0), 1),
                'avg_writing'   => round((float)($summary['avg_writing'] ?? 0), 1),
            ],
            'recent_reports' => $recent,
            'recent_mock_tests' => $recent,
        ];
    }
}
