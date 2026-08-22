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
    public function getOverviewStats(): array
    {
        $userCounts = $this->db->queryOne(
            "SELECT
                COUNT(*) AS total_users,
                COALESCE(SUM(role = 'student'), 0) AS total_students,
                COALESCE(SUM(role = 'teacher'), 0) AS total_teachers,
                COALESCE(SUM(role = 'admin'), 0) AS total_admins
             FROM users"
        ) ?: [];

        $contentCounts = $this->db->queryOne(
            "SELECT
                (SELECT COUNT(*) FROM courses) AS total_courses,
                (SELECT COUNT(*) FROM classes WHERE status = 'active') AS total_active_classes,
                (SELECT COUNT(*) FROM enrollments) AS total_enrollments,
                (SELECT COUNT(*) FROM documents) AS total_documents,
                (SELECT COUNT(*) FROM news) AS total_news"
        ) ?: [];

        return [
            'total_users'          => (int)($userCounts['total_users'] ?? 0),
            'total_students'       => (int)($userCounts['total_students'] ?? 0),
            'total_teachers'       => (int)($userCounts['total_teachers'] ?? 0),
            'total_admins'         => (int)($userCounts['total_admins'] ?? 0),
            'total_courses'        => (int)($contentCounts['total_courses'] ?? 0),
            'total_active_classes' => (int)($contentCounts['total_active_classes'] ?? 0),
            'total_enrollments'    => (int)($contentCounts['total_enrollments'] ?? 0),
            'total_documents'      => (int)($contentCounts['total_documents'] ?? 0),
            'total_news'           => (int)($contentCounts['total_news'] ?? 0),
            'pass_rate'            => $this->getCenterWidePassRate(),
            'attendance_rate'      => $this->getCenterWideAttendanceRate(),
            'recent_students'      => $this->getRecentStudents(5),
            'active_classes'       => $this->getFeaturedActiveClasses(5),
            'recent_news'          => $this->getRecentNews(5),
            'recent_documents'     => $this->getRecentDocuments(5),
        ];
    }

    /**
     * Return the datasets needed for the detailed analytics page.
     */
    public function getDetailedReportStats(): array
    {
        $trend = $this->getEnrollmentTrend(6);
        $attendance = ['present' => 0, 'absent' => 0, 'late' => 0];
        foreach ($this->db->query("SELECT status, COUNT(*) AS total FROM attendances GROUP BY status") as $row) {
            $attendance[$row['status']] = (int)$row['total'];
        }

        $activeClasses = (int)(($this->db->queryOne(
            "SELECT COUNT(*) AS total FROM classes WHERE status = 'active'"
        ) ?: [])['total'] ?? 0);
        $activeEnrollments = (int)(($this->db->queryOne(
            "SELECT COUNT(*) AS total FROM enrollments WHERE status = 'active'"
        ) ?: [])['total'] ?? 0);

        $quizScores = $this->getScoreStats('quiz_attempts');
        $submissionScores = $this->getScoreStats('submissions');

        return [
            'overview' => $this->getOverviewStats(),
            'enrollment_trend' => $trend,
            'enrollment_growth' => $this->calculateGrowth($trend['values']),
            'role_distribution' => $this->getRoleDistribution(),
            'account_status_distribution' => $this->getAccountStatusDistribution(),
            'students' => $this->getStudentsForReport(),
            'academic' => [
                'quiz' => $quizScores,
                'submission' => $submissionScores,
                'attendance' => [
                    'present' => $attendance['present'],
                    'absent' => $attendance['absent'],
                    'late' => $attendance['late'],
                    'total' => array_sum($attendance),
                    'rate' => $this->getCenterWideAttendanceRate(),
                ],
                'alerts' => $this->getAcademicAlerts($quizScores, $submissionScores, $attendance),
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
     * Percentage of all graded quiz attempts and assignment submissions >= 5.0.
     */
    public function getCenterWidePassRate(): int
    {
        $quiz = $this->getScoreStats('quiz_attempts');
        $submissions = $this->getScoreStats('submissions');
        $total = $quiz['graded'] + $submissions['graded'];
        $passed = $quiz['passed'] + $submissions['passed'];

        return $total > 0 ? (int)round(($passed / $total) * 100) : 0;
    }

    /**
     * Percentage of attendance entries recorded as present.
     */
    public function getCenterWideAttendanceRate(): int
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*) AS total, COALESCE(SUM(status = 'present'), 0) AS present
             FROM attendances"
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
            "SELECT id, full_name, email, phone, avatar, status, created_at
             FROM users
             WHERE role = 'student'
             ORDER BY created_at DESC, id DESC"
        );
    }

    private function getScoreStats(string $table): array
    {
        if (!in_array($table, ['quiz_attempts', 'submissions'], true)) {
            throw new InvalidArgumentException('Unsupported score table.');
        }
        $row = $this->db->queryOne(
            "SELECT COUNT(*) AS graded, COALESCE(SUM(score >= 5.0), 0) AS passed
             FROM {$table}
             WHERE score IS NOT NULL"
        ) ?: [];
        $graded = (int)($row['graded'] ?? 0);
        $passed = (int)($row['passed'] ?? 0);

        return [
            'graded' => $graded,
            'passed' => $passed,
            'pass_rate' => $graded > 0 ? (int)round(($passed / $graded) * 100) : 0,
        ];
    }

    private function getTopCourses(int $limit): array
    {
        return $this->db->query(
            "SELECT c.id, c.name, c.level, c.status, u.full_name AS teacher_name,
                    (SELECT COUNT(*) FROM enrollments e
                     WHERE e.course_id = c.id AND e.status = 'active') AS student_count
             FROM courses c
             LEFT JOIN users u ON u.id = c.teacher_id
            "SELECT c.id, c.name, c.level, c.status,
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

    private function getAcademicAlerts(array $quiz, array $submission, array $attendance): array
    {
        $alerts = [];
        if ($quiz['graded'] === 0 && $submission['graded'] === 0) {
            $alerts[] = ['type' => 'info', 'message' => 'Chưa có bài kiểm tra hoặc bài tập nào được chấm điểm.'];
        } elseif ($this->getCenterWidePassRate() < 50) {
            $alerts[] = ['type' => 'warning', 'message' => 'Tỷ lệ học viên đạt dưới 50%. Hãy rà soát nội dung giảng dạy và hỗ trợ học viên.'];
        }

        $attendanceTotal = array_sum($attendance);
        if ($attendanceTotal === 0) {
            $alerts[] = ['type' => 'info', 'message' => 'Chưa có dữ liệu điểm danh để đánh giá chuyên cần.'];
        } elseif ($this->getCenterWideAttendanceRate() < 75) {
            $alerts[] = ['type' => 'warning', 'message' => 'Tỷ lệ chuyên cần dưới 75%. Nên liên hệ các học viên có nguy cơ vắng học.'];
        } else {
            $alerts[] = ['type' => 'success', 'message' => 'Chất lượng học tập và chuyên cần đang ở mức ổn định.'];
        }
        return $alerts;
    }
}
