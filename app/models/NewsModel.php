<?php
/**
 * NewsModel - Quản lý tin tức
 */
class NewsModel extends Model
{
    protected string $table = 'news';

    /** Lấy danh sách tin tức kèm tìm kiếm và lọc chuyên đề (published only) */
    public function getFilteredNews(string $keyword = '', array|string $category = 'all', bool $isInternalOnly = false, bool $canViewInternal = false): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `status` = 'published'";
        $params = [];

        if (!$canViewInternal) {
            $sql .= " AND `is_internal` = 0";
        } elseif ($isInternalOnly) {
            $sql .= " AND `is_internal` = 1";
        }

        if ($keyword !== '') {
            $sql .= " AND (`title` LIKE ? OR `summary` LIKE ?)";
            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
        }

        if (is_array($category) && !empty($category)) {
            $placeholders = implode(',', array_fill(0, count($category), '?'));
            $sql .= " AND `category` IN ($placeholders)";
            foreach ($category as $c) $params[] = $c;
        } elseif (is_string($category) && $category !== 'all' && $category !== '') {
            $sql .= " AND `category` = ?";
            $params[] = $category;
        }

        $sql .= " ORDER BY `created_at` DESC";
        return $this->db->query($sql, $params);
    }

    /** Lấy tất cả tin tức cho admin (include all statuses) */
    public function getAllNewsForAdmin(): array
    {
        return $this->all('created_at', 'DESC');
    }

    public function getFilteredNewsForAdmin(
        string $keyword = '', 
        array|string $status = '', 
        array|string $category = '', 
        string $date = '',
        int $updatedTime = 0,
        string $updatedUnit = '',
        int $isInternal = 0
    ): array {
        $sql = "SELECT * FROM `{$this->table}` WHERE 1=1";
        $params = [];

        if ($isInternal === 1) {
            $sql .= " AND `is_internal` = 1";
        $sql = "SELECT n.*, u.full_name as creator_name 
                FROM `{$this->table}` n
                LEFT JOIN `users` u ON n.created_by = u.id 
                WHERE 1=1";
        $params = [];

        if ($isInternal === 1) {
            $sql .= " AND n.`is_internal` = 1";
        }

        if ($keyword !== '') {
            $sql .= " AND (n.`title` LIKE ? OR n.`summary` LIKE ?)";
            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
        }

        if (is_array($status) && !empty($status)) {
            $hasEmpty = in_array('empty', $status);
            $cleanStatus = array_filter($status, fn($s) => $s !== 'empty');
            
            $conds = [];
            if (!empty($cleanStatus)) {
                $placeholders = implode(',', array_fill(0, count($cleanStatus), '?'));
                $conds[] = "`status` IN ($placeholders)";
                foreach ($cleanStatus as $s) $params[] = $s;
            }
            if ($hasEmpty) {
                $conds[] = "(`status` IS NULL OR `status` = '')";
                $conds[] = "n.`status` IN ($placeholders)";
                foreach ($cleanStatus as $s) $params[] = $s;
            }
            if ($hasEmpty) {
                $conds[] = "(n.`status` IS NULL OR n.`status` = '')";
            }
            if (!empty($conds)) {
                $sql .= " AND (" . implode(' OR ', $conds) . ")";
            }
        } elseif (is_string($status) && $status !== '') {
            if ($status === 'empty') {
                $sql .= " AND (`status` IS NULL OR `status` = '')";
            } else {
                $sql .= " AND `status` = ?";
                $sql .= " AND (n.`status` IS NULL OR n.`status` = '')";
            } else {
                $sql .= " AND n.`status` = ?";
                $params[] = $status;
            }
        }

        if (is_array($category) && !empty($category)) {
            $hasEmpty = in_array('empty', $category);
            $cleanCategory = array_filter($category, fn($c) => $c !== 'empty');
            
            $conds = [];
            if (!empty($cleanCategory)) {
                $placeholders = implode(',', array_fill(0, count($cleanCategory), '?'));
                $conds[] = "`category` IN ($placeholders)";
                foreach ($cleanCategory as $c) $params[] = $c;
            }
            if ($hasEmpty) {
                $conds[] = "(`category` IS NULL OR `category` = '')";
                $conds[] = "n.`category` IN ($placeholders)";
                foreach ($cleanCategory as $c) $params[] = $c;
            }
            if ($hasEmpty) {
                $conds[] = "(n.`category` IS NULL OR n.`category` = '')";
            }
            if (!empty($conds)) {
                $sql .= " AND (" . implode(' OR ', $conds) . ")";
            }
        } elseif (is_string($category) && $category !== '' && $category !== 'all') {
            if ($category === 'empty') {
                $sql .= " AND (`category` IS NULL OR `category` = '')";
            } else {
                $sql .= " AND `category` = ?";
                $sql .= " AND (n.`category` IS NULL OR n.`category` = '')";
            } else {
                $sql .= " AND n.`category` = ?";
                $params[] = $category;
            }
        }

        if ($updatedTime > 0 && in_array($updatedUnit, ['DAY', 'MONTH', 'YEAR'])) {
            $sql .= " AND (`created_at` >= NOW() - INTERVAL ? {$updatedUnit} OR `updated_at` >= NOW() - INTERVAL ? {$updatedUnit})";
            $sql .= " AND (n.`created_at` >= NOW() - INTERVAL ? {$updatedUnit} OR n.`updated_at` >= NOW() - INTERVAL ? {$updatedUnit})";
            $params[] = $updatedTime;
            $params[] = $updatedTime;
        }

        if ($date !== '') {
            if ($date === 'empty') {
                $sql .= " AND (`created_at` IS NULL OR `created_at` = '')";
            } else {
                $sql .= " AND (DATE(`created_at`) = ? OR DATE(`updated_at`) = ?)";
                $sql .= " AND (n.`created_at` IS NULL OR n.`created_at` = '')";
            } else {
                $sql .= " AND (DATE(n.`created_at`) = ? OR DATE(n.`updated_at`) = ?)";
                $params[] = $date;
                $params[] = $date;
            }
        }

        $sql .= " ORDER BY n.`created_at` DESC";
        return $this->db->query($sql, $params);
    }

    /** Lấy một bài viết theo slug (published only) */
    public function getBySlug(string $slug, bool $canViewInternal = false): ?array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `slug` = ? AND `status` = 'published'";
        
        if (!$canViewInternal) {
            $sql .= " AND `is_internal` = 0";
        }
        $sql .= " LIMIT 1";

        $result = $this->db->query($sql, [$slug]);
        return $result ? $result[0] : null;
    }
}