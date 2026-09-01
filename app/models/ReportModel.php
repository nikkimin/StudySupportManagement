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

        return [
            'total_users'          => (int)($userCounts['total_users'] ?? 0),
            'total_students'       => (int)($userCounts['total_students'] ?? 0),
            'total_teachers'       => (int)($userCounts['total_teachers'] ?? 0),
            'total_admins'         => (int)($userCounts['total_admins'] ?? 0),
            'total_courses'        => $totalCourses,
            'total_active_classes' => $totalActiveClasses,
            'total_enrollments'    => $totalEnrollments,
            'total_documents'      => $totalDocuments,
            'total_news'           => $totalNews,
            'pass_rate'            => $this->getCenterWidePassRate($startDate, $endDate),
            'attendance_rate'      => $this->getCenterWideAttendanceRate($startDate, $endDate),
            'capacity'             => $this->getClassCapacityUtilization(),
            'recent_students'      => $this->getRecentStudents(5),
            'active_classes'       => $this->getFeaturedActiveClasses(5),
            'recent_news'          => $this->getRecentNews(5),
            'recent_documents'     => $this->getRecentDocuments(5),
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

    public function getStudentLearningPath(int $studentId): array
    {
        $enrollment = $this->db->queryOne(
            "SELECT e.class_id, cl.course_id, cl.name AS class_name, c.name AS course_name 
             FROM enrollments e
             JOIN classes cl ON e.class_id = cl.id
             JOIN courses c ON cl.course_id = c.id
             WHERE e.student_id = ? AND e.status = 'active'
             LIMIT 1",
            [$studentId]
        );

        if (!$enrollment) {
            return [];
        }

        $classId = (int)$enrollment['class_id'];
        $courseId = (int)$enrollment['course_id'];

        $lessons = $this->db->query(
            "SELECT l.*, cs.room, cs.start_time, cs.end_time
             FROM lessons l
             LEFT JOIN class_sessions cs ON l.class_session_id = cs.id
             WHERE (l.class_id = ? OR (l.course_id = ? AND l.class_id IS NULL))
               AND l.status = 'taught'
             ORDER BY l.order_num ASC, l.lesson_date ASC",
            [$classId, $courseId]
        );

        return [
            'class_name' => $enrollment['class_name'],
            'course_name' => $enrollment['course_name'],
            'lessons' => $lessons
        ];
    }

    public function getStudentProgressPercentage(int $studentId): int
    {
        $enrollment = $this->db->queryOne(
            "SELECT e.class_id, cl.course_id 
             FROM enrollments e
             JOIN classes cl ON e.class_id = cl.id
             WHERE e.student_id = ? AND e.status = 'active'
             LIMIT 1",
            [$studentId]
        );

        if (!$enrollment) {
            return 0;
        }

        $classId = (int)$enrollment['class_id'];
        $courseId = (int)$enrollment['course_id'];

        $stats = $this->db->queryOne(
            "SELECT 
                COUNT(*) AS total_lessons,
                COALESCE(SUM(status = 'taught'), 0) AS completed_lessons
             FROM lessons
             WHERE (class_id = ? OR (course_id = ? AND class_id IS NULL))",
            [$classId, $courseId]
        );

        $total = (int)($stats['total_lessons'] ?? 0);
        $completed = (int)($stats['completed_lessons'] ?? 0);

        return $total > 0 ? (int)round(($completed / $total) * 100) : 0;
    }

    public function getStudentGradeHistory(int $studentId): array
    {
        $quizzes = $this->db->query(
            "SELECT qa.score, qa.submitted_at, q.title 
             FROM quiz_attempts qa
             JOIN quizzes q ON qa.quiz_id = q.id
             WHERE qa.student_id = ? AND qa.score IS NOT NULL
             ORDER BY qa.submitted_at ASC",
            [$studentId]
        );

        $assignments = $this->db->query(
            "SELECT s.score, s.submitted_at, a.title
             FROM submissions s
             JOIN assignments a ON s.assignment_id = a.id
             WHERE s.student_id = ? AND s.score IS NOT NULL
             ORDER BY s.submitted_at ASC",
            [$studentId]
        );

        return [
            'quizzes' => $quizzes,
            'assignments' => $assignments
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
                    (SELECT COUNT(*) FROM submissions s JOIN assignments a ON s.assignment_id = a.id WHERE a.teacher_id = u.id AND s.score IS NOT NULL) as assignments_graded
             FROM users u
             WHERE u.role = 'teacher' AND u.status = 'active'
             ORDER BY sessions_taught DESC, assignments_graded DESC
             LIMIT 4"
        );

        // Pending items needing attention
        $pendingSupport = (int)(($this->db->queryOne("SELECT COUNT(*) as total FROM support_requests WHERE status IN ('pending_approval', 'sent')") ?: [])['total'] ?? 0);
        $pendingContracts = (int)(($this->db->queryOne("SELECT COUNT(*) as total FROM contracts WHERE status = 'draft'") ?: [])['total'] ?? 0);
        $pendingEnrollments = (int)(($this->db->queryOne("SELECT COUNT(*) as total FROM enrollments WHERE status = 'pending' OR (status = 'active' AND (class_id IS NULL OR class_id = 0))") ?: [])['total'] ?? 0);

        // Recent Audit logs
        $recentLogs = $this->db->query("SELECT * FROM audit_logs ORDER BY id DESC LIMIT 5");

        return [
            'compliance' => [
                'not_recorded' => $notRecorded,
                'late_recorded' => $lateRecorded,
                'content_gaps' => $contentGaps,
                'total_alerts' => count($notRecorded) + count($lateRecorded) + count($contentGaps),
            ],
            'grade_distribution' => $gradeDistribution,
            'at_risk_students' => $atRiskStudents,
            'top_teachers' => $topTeachers,
            'pending_support_count' => $pendingSupport,
            'pending_contracts_count' => $pendingContracts,
            'pending_enrollments_count' => $pendingEnrollments,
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
                COUNT(DISTINCT r.class_id) as total_assessed_classes
             FROM assessment_reports r" . $cond,
            $params
        ) ?: [];

        $recent = $this->db->query(
            "SELECT r.id, r.student_id, r.class_id, r.level, r.teacher_name, r.examiner_name,
                    r.listening_ielts, r.reading_ielts, r.speaking_ielts, r.writing_ielts,
                    r.listening_score, r.reading_score, r.speaking_score, r.writing_score,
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
            'recent_reports' => $recent,
        ];
    }
}
