<?php
/**
 * AuditLogModel — Model truy vấn dữ liệu Nhật ký kiểm toán
 */
class AuditLogModel extends Model
{
    protected string $table = 'audit_logs';
    protected string $primaryKey = 'id';

    /**
     * Lấy danh sách log có phân trang và bộ lọc
     */
    public function paginate(array $filters = [], int $page = 1, int $perPage = 20): array
    {
        $page    = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset  = ($page - 1) * $perPage;

        [$whereSql, $params] = $this->buildFilterQuery($filters);

        // Đếm tổng số bản ghi
        $countSql = "SELECT COUNT(*) as total FROM `{$this->table}` {$whereSql}";
        $countRow = $this->db->queryOne($countSql, $params);
        $total    = (int) ($countRow['total'] ?? 0);
        $lastPage = max(1, (int) ceil($total / $perPage));

        // Lấy dữ liệu
        $sql = "SELECT * FROM `{$this->table}` {$whereSql} ORDER BY `id` DESC LIMIT {$perPage} OFFSET {$offset}";
        $items = $this->db->query($sql, $params);

        return [
            'data'         => $items,
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => $lastPage,
            'from'         => $total > 0 ? $offset + 1 : 0,
            'to'           => min($offset + $perPage, $total),
        ];
    }

    /**
     * Lấy toàn bộ dữ liệu theo bộ lọc để xuất Excel / CSV
     */
    public function exportRows(array $filters = []): array
    {
        [$whereSql, $params] = $this->buildFilterQuery($filters);
        $sql = "SELECT * FROM `{$this->table}` {$whereSql} ORDER BY `id` DESC LIMIT 5000";
        return $this->db->query($sql, $params);
    }

    /**
     * Thống kê KPI tổng quan cho trang Audit Logs
     */
    public function getStats(): array
    {
        $today = date('Y-m-d');
        
        // Tổng số logs
        $totalRow = $this->db->queryOne("SELECT COUNT(*) as cnt FROM `{$this->table}`");
        $total = (int) ($totalRow['cnt'] ?? 0);

        // Số logs hôm nay
        $todayRow = $this->db->queryOne(
            "SELECT COUNT(*) as cnt FROM `{$this->table}` WHERE DATE(`created_at`) = ?",
            [$today]
        );
        $todayCount = (int) ($todayRow['cnt'] ?? 0);

        // Số lần đăng nhập thất bại cảnh báo
        $failedLoginRow = $this->db->queryOne(
            "SELECT COUNT(*) as cnt FROM `{$this->table}` WHERE `action` LIKE 'LOGIN_FAIL%'"
        );
        $failedLoginCount = (int) ($failedLoginRow['cnt'] ?? 0);

        // Số thao tác can thiệp dữ liệu quan trọng (Điểm số, Phân quyền, Điểm danh)
        $criticalRow = $this->db->queryOne(
            "SELECT COUNT(*) as cnt FROM `{$this->table}` WHERE `action` IN (
                'ATTENDANCE_UPDATE', 'GRADE_UPDATE', 'USER_UPDATE_ROLE', 'USER_TOGGLE_STATUS', 'USER_DELETE', 'USER_RESET_PASSWORD'
            )"
        );
        $criticalCount = (int) ($criticalRow['cnt'] ?? 0);

        return [
            'total'        => $total,
            'today'        => $todayCount,
            'failed_logins'=> $failedLoginCount,
            'critical'     => $criticalCount,
        ];
    }

    /**
     * Lấy danh sách các Modules đang có trong log
     */
    public function getDistinctModules(): array
    {
        $rows = $this->db->query("SELECT DISTINCT `module` FROM `{$this->table}` WHERE `module` IS NOT NULL AND `module` != '' ORDER BY `module` ASC");
        return array_column($rows, 'module');
    }

    /**
     * Lấy danh sách các Actions đang có trong log
     */
    public function getDistinctActions(): array
    {
        $rows = $this->db->query("SELECT DISTINCT `action` FROM `{$this->table}` WHERE `action` IS NOT NULL AND `action` != '' ORDER BY `action` ASC");
        return array_column($rows, 'action');
    }

    /**
     * Lấy danh sách các Roles đang có trong log
     */
    public function getDistinctRoles(): array
    {
        $rows = $this->db->query("SELECT DISTINCT `user_role` FROM `{$this->table}` WHERE `user_role` IS NOT NULL AND `user_role` != '' ORDER BY `user_role` ASC");
        return array_column($rows, 'user_role');
    }

    /**
     * Xây dựng câu truy vấn WHERE từ bộ lọc
     */
    private function buildFilterQuery(array $filters): array
    {
        $conditions = [];
        $params     = [];

        if (!empty($filters['role'])) {
            $conditions[] = "`user_role` = ?";
            $params[]     = $filters['role'];
        }

        if (!empty($filters['module'])) {
            $conditions[] = "`module` = ?";
            $params[]     = $filters['module'];
        }

        if (!empty($filters['action'])) {
            $conditions[] = "`action` = ?";
            $params[]     = $filters['action'];
        }

        if (!empty($filters['quick_filter'])) {
            if ($filters['quick_filter'] === 'failed_logins') {
                $conditions[] = "`action` LIKE 'LOGIN_FAIL%'";
            } elseif ($filters['quick_filter'] === 'critical') {
                $conditions[] = "`action` IN ('ATTENDANCE_UPDATE', 'GRADE_UPDATE', 'USER_UPDATE_ROLE', 'USER_TOGGLE_STATUS', 'USER_DELETE', 'USER_RESET_PASSWORD', 'COURSE_DELETE', 'CLASS_DELETE')";
            }
        }

        if (!empty($filters['user_id'])) {
            $conditions[] = "`user_id` = ?";
            $params[]     = (int) $filters['user_id'];
        }

        if (!empty($filters['from_date'])) {
            $conditions[] = "DATE(`created_at`) >= ?";
            $params[]     = $filters['from_date'];
        }

        if (!empty($filters['to_date'])) {
            $conditions[] = "DATE(`created_at`) <= ?";
            $params[]     = $filters['to_date'];
        }

        if (!empty($filters['search'])) {
            $kw = '%' . trim($filters['search']) . '%';
            $conditions[] = "(`user_name` LIKE ? OR `description` LIKE ? OR `ip_address` LIKE ? OR `target_id` LIKE ?)";
            $params[]     = $kw;
            $params[]     = $kw;
            $params[]     = $kw;
            $params[]     = $kw;
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return [$whereSql, $params];
    }

    /**
     * Đếm số lượng log cũ hơn số ngày quy định (mặc định 90 ngày)
     */
    public function countOldLogs(int $days = 90): int
    {
        $cutoffDate = date('Y-m-d 23:59:59', strtotime("-{$days} days"));
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as cnt FROM `{$this->table}` WHERE `created_at` < ?",
            [$cutoffDate]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    /**
     * Dọn dẹp/xóa các bản ghi log cũ hơn số ngày quy định (chỉ do Admin chủ động kích hoạt)
     */
    public function pruneOldLogs(int $days = 90): int
    {
        $cutoffDate = date('Y-m-d 23:59:59', strtotime("-{$days} days"));
        return (int) $this->db->execute(
            "DELETE FROM `{$this->table}` WHERE `created_at` < ?",
            [$cutoffDate]
        );
    }
}
