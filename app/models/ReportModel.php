<?php
/**
 * ReportModel - Xử lý tính toán thống kê cho toàn bộ hệ thống (Admin Dashboard & Reports)
 */
class ReportModel extends Model
{
    // Bảng mặc định (không bắt buộc do model này chủ yếu chạy custom query)
    protected string $table = 'users';

    /**
     * Lấy xu hướng học viên đăng ký mới trong $months tháng gần nhất
     */
    public function getEnrollmentTrend(int $months = 6): array
    {
        $sql = "
            SELECT 
                DATE_FORMAT(enrolled_at, '%m/%Y') AS month_year,
                DATE_FORMAT(enrolled_at, '%Y-%m') AS sort_key,
                COUNT(DISTINCT student_id) AS total
            FROM enrollments
            WHERE enrolled_at >= DATE_SUB(NOW(), INTERVAL ? MONTH)
            GROUP BY month_year, sort_key
            ORDER BY sort_key ASC
        ";
        $data = $this->db->query($sql, [$months]);

        $labels = [];
        $values = [];
        foreach ($data as $row) {
            $labels[] = $row['month_year'];
            $values[] = (int)$row['total'];
        }

        return [
            'labels' => $labels,
            'values' => $values
        ];
    }

    /**
     * Lấy tỷ lệ đạt (điểm >= 5.0) của toàn bộ học viên trung tâm
     */
    public function getCenterWidePassRate(): int
    {
        $sql = "
            SELECT 
                COUNT(*) as total_graded,
                SUM(CASE WHEN score >= 5.0 THEN 1 ELSE 0 END) as pass_count
            FROM (
                SELECT score FROM quiz_attempts WHERE score IS NOT NULL
                UNION ALL
                SELECT score FROM submissions WHERE score IS NOT NULL
            ) AS all_scores
        ";
        $row = $this->db->queryOne($sql);
        
        $total = (int)($row['total_graded'] ?? 0);
        $pass  = (int)($row['pass_count'] ?? 0);
        
        if ($total === 0) {
            return 0;
        }

        return (int)round(($pass / $total) * 100);
    }

    /**
     * Lấy tỷ lệ đi học chuyên cần toàn trung tâm
     */
    public function getCenterWideAttendanceRate(): int
    {
        $sql = "
            SELECT 
                COUNT(*) as total_attendance,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_count
            FROM attendances
        ";
        $row = $this->db->queryOne($sql);
        
        $total   = (int)($row['total_attendance'] ?? 0);
        $present = (int)($row['present_count'] ?? 0);
        
        if ($total === 0) {
            return 100;
        }

        return (int)round(($present / $total) * 100);
    }

    /**
     * Đếm tổng số lớp học đang mở
     */
    public function getTotalActiveClasses(): int
    {
        $sql = "SELECT COUNT(*) as total FROM classes WHERE status = 'active'";
        $row = $this->db->queryOne($sql);
        return (int)($row['total'] ?? 0);
    }

    /**
     * Thống kê TỔNG QUAN cho trang admin/dashboard (Command Center)
     */
    public function getOverviewStats(): array
    {
        $roleRow = $this->db->queryOne("
            SELECT
                SUM(CASE WHEN role = 'student' THEN 1 ELSE 0 END) AS total_students,
                SUM(CASE WHEN role = 'teacher' THEN 1 ELSE 0 END) AS total_teachers,
                SUM(CASE WHEN role = 'admin'   THEN 1 ELSE 0 END) AS total_admins
            FROM users
        ");

        $courseRow = $this->db->queryOne("SELECT COUNT(*) AS total FROM courses");
        $classRow  = $this->db->queryOne("SELECT COUNT(*) AS total FROM classes WHERE status = 'active'");
        $enrollRow = $this->db->queryOne("SELECT COUNT(*) AS total FROM enrollments");
        $newsRow   = $this->db->queryOne("SELECT COUNT(*) AS total FROM news");
        $docRow    = $this->db->queryOne("SELECT COUNT(*) AS total FROM documents");

        $recentStudents = $this->db->query("
            SELECT id, full_name, email, phone, avatar, created_at, status
            FROM users
            WHERE role = 'student'
            ORDER BY created_at DESC
            LIMIT 5
        ");

        $activeClasses = $this->db->query("
            SELECT
                cl.id,
                cl.name,
                cl.max_students,
                cl.status,
                co.name AS course_name,
                u.full_name AS teacher_name,
                (
                    SELECT COUNT(*)
                    FROM enrollments e
                    WHERE e.class_id = cl.id AND e.status = 'active'
                ) AS student_count
            FROM classes cl
            LEFT JOIN courses co ON cl.course_id = co.id
            LEFT JOIN users u ON cl.teacher_id = u.id
            WHERE cl.status = 'active'
            ORDER BY student_count DESC, cl.name ASC
            LIMIT 5
        ");

        $recentNews = $this->db->query("
            SELECT id, title, category, status, created_at
            FROM news
            ORDER BY COALESCE(updated_at, created_at) DESC
            LIMIT 5
        ");

        $recentDocuments = $this->db->query("
            SELECT id, title, category, status, created_at
            FROM documents
            ORDER BY COALESCE(updated_at, created_at) DESC
            LIMIT 5
        ");

        return [
            'total_students'     => (int)($roleRow['total_students'] ?? 0),
            'total_teachers'     => (int)($roleRow['total_teachers'] ?? 0),
            'total_admins'       => (int)($roleRow['total_admins'] ?? 0),
            'total_courses'      => (int)($courseRow['total'] ?? 0),
            'total_active_classes' => (int)($classRow['total'] ?? 0),
            'total_enrollments'  => (int)($enrollRow['total'] ?? 0),
            'total_news'         => (int)($newsRow['total'] ?? 0),
            'total_documents'    => (int)($docRow['total'] ?? 0),
            'pass_rate'          => $this->getCenterWidePassRate(),
            'attendance_rate'    => $this->getCenterWideAttendanceRate(),
            'recent_students'    => $recentStudents,
            'active_classes'     => $activeClasses,
            'recent_news'        => $recentNews,
            'recent_documents'   => $recentDocuments,
        ];
    }

    /**
     * Thống kê CHI TIẾT cho trang admin/reports (Deep Analytics)
     */
    public function getDetailedReportStats(): array
    {
        $roleDistribution = $this->db->queryOne("
            SELECT
                SUM(CASE WHEN role = 'student' THEN 1 ELSE 0 END) AS students,
                SUM(CASE WHEN role = 'teacher' THEN 1 ELSE 0 END) AS teachers,
                SUM(CASE WHEN role = 'admin'   THEN 1 ELSE 0 END) AS admins,
                COUNT(*) AS total
            FROM users
        ");

        $statusDistribution = $this->db->queryOne("
            SELECT
                SUM(CASE WHEN status = 'active'   THEN 1 ELSE 0 END) AS active,
                SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) AS inactive
            FROM users
        ");

        $enrolledStudents = $this->db->query("
            SELECT
                u.id,
                u.full_name,
                u.email,
                u.phone,
                u.avatar,
                u.status,
                u.created_at,
                COUNT(e.id) AS enrollment_count
            FROM users u
            LEFT JOIN enrollments e ON e.student_id = u.id
            WHERE u.role = 'student'
            GROUP BY u.id, u.full_name, u.email, u.phone, u.avatar, u.status, u.created_at
            ORDER BY u.created_at DESC
        ");

        $trend6  = $this->getEnrollmentTrend(6);
        $trend12 = $this->getEnrollmentTrend(12);
        $growthRate = $this->calculateEnrollmentGrowthRate($trend6['values']);

        $quizPass = $this->db->queryOne("
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN score >= 5.0 THEN 1 ELSE 0 END) AS passed
            FROM quiz_attempts
            WHERE score IS NOT NULL
        ");
        $submissionPass = $this->db->queryOne("
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN score >= 5.0 THEN 1 ELSE 0 END) AS passed
            FROM submissions
            WHERE score IS NOT NULL
        ");

        $quizTotal = (int)($quizPass['total'] ?? 0);
        $quizPassed = (int)($quizPass['passed'] ?? 0);
        $subTotal  = (int)($submissionPass['total'] ?? 0);
        $subPassed = (int)($submissionPass['passed'] ?? 0);

        $attendanceBreakdown = $this->db->queryOne("
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) AS present,
                SUM(CASE WHEN status = 'absent'  THEN 1 ELSE 0 END) AS absent,
                SUM(CASE WHEN status = 'late'    THEN 1 ELSE 0 END) AS late
            FROM attendances
        ");

        $attTotal   = (int)($attendanceBreakdown['total'] ?? 0);
        $attPresent = (int)($attendanceBreakdown['present'] ?? 0);
        $attAbsent  = (int)($attendanceBreakdown['absent'] ?? 0);
        $attLate    = (int)($attendanceBreakdown['late'] ?? 0);

        $passRate       = $this->getCenterWidePassRate();
        $attendanceRate = $this->getCenterWideAttendanceRate();
        $warnings       = $this->buildAcademicWarnings($passRate, $attendanceRate, $attAbsent, $attTotal);

        $topCourses = $this->db->query("
            SELECT
                c.id,
                c.name,
                c.level,
                c.status,
                u.full_name AS teacher_name,
                COUNT(e.id) AS student_count
            FROM courses c
            LEFT JOIN enrollments e ON e.course_id = c.id AND e.status IN ('active', 'pending')
            LEFT JOIN users u ON c.teacher_id = u.id
            GROUP BY c.id, c.name, c.level, c.status, u.full_name
            ORDER BY student_count DESC, c.name ASC
            LIMIT 10
        ");

        $avgClassSizeRow = $this->db->queryOne("
            SELECT AVG(student_count) AS avg_size
            FROM (
                SELECT cl.id, COUNT(e.id) AS student_count
                FROM classes cl
                LEFT JOIN enrollments e ON e.class_id = cl.id AND e.status = 'active'
                WHERE cl.status = 'active'
                GROUP BY cl.id
            ) AS class_sizes
        ");

        $newsByStatus = $this->db->queryOne("
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) AS published,
                SUM(CASE WHEN status = 'draft'     THEN 1 ELSE 0 END) AS draft
            FROM news
        ");

        $documentsByCategory = $this->db->query("
            SELECT category, COUNT(*) AS total
            FROM documents
            GROUP BY category
            ORDER BY total DESC
        ");

        $documentsByStatus = $this->db->queryOne("
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) AS published,
                SUM(CASE WHEN status = 'draft'     THEN 1 ELSE 0 END) AS draft
            FROM documents
        ");

        return [
            'role_distribution' => [
                'students' => (int)($roleDistribution['students'] ?? 0),
                'teachers' => (int)($roleDistribution['teachers'] ?? 0),
                'admins'   => (int)($roleDistribution['admins'] ?? 0),
                'total'    => (int)($roleDistribution['total'] ?? 0),
            ],
            'status_distribution' => [
                'active'   => (int)($statusDistribution['active'] ?? 0),
                'inactive' => (int)($statusDistribution['inactive'] ?? 0),
            ],
            'enrolled_students' => $enrolledStudents,
            'enrollment_trend_6'  => $trend6,
            'enrollment_trend_12' => $trend12,
            'growth_rate'         => $growthRate,
            'pass_rate'           => $passRate,
            'attendance_rate'     => $attendanceRate,
            'pass_by_type' => [
                'quiz' => [
                    'total'  => $quizTotal,
                    'passed' => $quizPassed,
                    'rate'   => $quizTotal > 0 ? (int)round(($quizPassed / $quizTotal) * 100) : 0,
                ],
                'submission' => [
                    'total'  => $subTotal,
                    'passed' => $subPassed,
                    'rate'   => $subTotal > 0 ? (int)round(($subPassed / $subTotal) * 100) : 0,
                ],
            ],
            'attendance_breakdown' => [
                'total'   => $attTotal,
                'present' => $attPresent,
                'absent'  => $attAbsent,
                'late'    => $attLate,
                'present_rate' => $attTotal > 0 ? (int)round(($attPresent / $attTotal) * 100) : 100,
                'absent_rate'  => $attTotal > 0 ? (int)round(($attAbsent / $attTotal) * 100) : 0,
                'late_rate'    => $attTotal > 0 ? (int)round(($attLate / $attTotal) * 100) : 0,
            ],
            'warnings'            => $warnings,
            'top_courses'         => $topCourses,
            'avg_class_size'      => round((float)($avgClassSizeRow['avg_size'] ?? 0), 1),
            'total_active_classes'=> $this->getTotalActiveClasses(),
            'total_courses'       => (int)(($this->db->queryOne("SELECT COUNT(*) AS total FROM courses"))['total'] ?? 0),
            'news_by_status' => [
                'total'     => (int)($newsByStatus['total'] ?? 0),
                'published' => (int)($newsByStatus['published'] ?? 0),
                'draft'     => (int)($newsByStatus['draft'] ?? 0),
            ],
            'documents_by_category' => $documentsByCategory,
            'documents_by_status' => [
                'total'     => (int)($documentsByStatus['total'] ?? 0),
                'published' => (int)($documentsByStatus['published'] ?? 0),
                'draft'     => (int)($documentsByStatus['draft'] ?? 0),
            ],
        ];
    }

    /**
     * Tính tốc độ tăng trưởng tuyển sinh giữa 2 nửa kỳ gần nhất
     */
    private function calculateEnrollmentGrowthRate(array $values): float
    {
        $count = count($values);
        if ($count < 2) {
            return 0.0;
        }

        $half = (int)ceil($count / 2);
        $recent = array_slice($values, -$half);
        $previous = array_slice($values, 0, $count - $half);

        if (empty($previous)) {
            return 0.0;
        }

        $recentAvg = array_sum($recent) / count($recent);
        $previousAvg = array_sum($previous) / count($previous);

        if ($previousAvg <= 0) {
            return $recentAvg > 0 ? 100.0 : 0.0;
        }

        return round((($recentAvg - $previousAvg) / $previousAvg) * 100, 1);
    }

    /**
     * Sinh cảnh báo học vụ và khuyến nghị cải thiện
     */
    private function buildAcademicWarnings(int $passRate, int $attendanceRate, int $absent, int $attTotal): array
    {
        $warnings = [];

        if ($passRate < 50) {
            $warnings[] = [
                'level'   => 'danger',
                'title'   => 'Tỷ lệ đạt thấp',
                'message' => "Tỷ lệ học viên đạt chỉ còn {$passRate}%. Nên rà soát đề bài, giáo án và hỗ trợ học viên yếu.",
            ];
        } elseif ($passRate < 70) {
            $warnings[] = [
                'level'   => 'warning',
                'title'   => 'Tỷ lệ đạt cần cải thiện',
                'message' => "Tỷ lệ đạt hiện tại {$passRate}%. Khuyến nghị tăng buổi ôn tập và theo dõi học viên sát hơn.",
            ];
        }

        if ($attendanceRate < 50) {
            $warnings[] = [
                'level'   => 'danger',
                'title'   => 'Chuyên cần rất thấp',
                'message' => "Tỷ lệ chuyên cần chỉ {$attendanceRate}%. Cần liên hệ phụ huynh/học viên và siết quy định điểm danh.",
            ];
        } elseif ($attendanceRate < 75) {
            $warnings[] = [
                'level'   => 'warning',
                'title'   => 'Chuyên cần dưới mức mong muốn',
                'message' => "Tỷ lệ chuyên cần {$attendanceRate}%. Nên nhắc nhở học viên và tối ưu lịch học.",
            ];
        }

        if ($attTotal > 0 && ($absent / $attTotal) >= 0.2) {
            $absentPct = (int)round(($absent / $attTotal) * 100);
            $warnings[] = [
                'level'   => 'warning',
                'title'   => 'Tỷ lệ vắng cao',
                'message' => "Có {$absentPct}% lượt điểm danh bị vắng mặt. Kiểm tra nguyên nhân và có biện pháp hỗ trợ.",
            ];
        }

        if (empty($warnings)) {
            $warnings[] = [
                'level'   => 'success',
                'title'   => 'Chất lượng học vụ ổn định',
                'message' => 'Các chỉ số đạt và chuyên cần đang ở mức tốt. Tiếp tục duy trì và theo dõi định kỳ.',
            ];
        }

        return $warnings;
    }
}
