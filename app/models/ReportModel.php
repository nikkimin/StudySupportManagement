<?php
/**
 * ReportModel - Xử lý tính toán thống kê cho toàn bộ hệ thống (Admin Dashboard)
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
        // MySQL query để đếm số học viên đăng ký theo tháng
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
            return 0; // Chưa có bài nào được chấm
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
            return 100; // Mặc định 100% nếu chưa có dữ liệu điểm danh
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
}
