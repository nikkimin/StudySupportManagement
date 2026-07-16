<?php
/**
 * NewsModel - Quản lý tin tức
 */
class NewsModel extends Model
{
    protected string $table = 'news';

    /** Lấy danh sách tin tức kèm tìm kiếm và lọc chuyên đề (published only) */
    public function getFilteredNews(string $keyword = '', array|string $category = 'all'): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `status` = 'published'";
        $params = [];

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

    /** Lấy danh sách tin tức cho admin với lọc keyword, status, category, date */
    public function getFilteredNewsForAdmin(string $keyword = '', array|string $status = '', array|string $category = '', string $date = ''): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (`title` LIKE ? OR `summary` LIKE ?)";
            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
        }

        if (is_array($status) && !empty($status)) {
            $placeholders = implode(',', array_fill(0, count($status), '?'));
            $sql .= " AND `status` IN ($placeholders)";
            foreach ($status as $s) $params[] = $s;
        } elseif (is_string($status) && $status !== '') {
            $sql .= " AND `status` = ?";
            $params[] = $status;
        }

        if (is_array($category) && !empty($category)) {
            $placeholders = implode(',', array_fill(0, count($category), '?'));
            $sql .= " AND `category` IN ($placeholders)";
            foreach ($category as $c) $params[] = $c;
        } elseif (is_string($category) && $category !== '' && $category !== 'all') {
            $sql .= " AND `category` = ?";
            $params[] = $category;
        }

        if ($date !== '') {
            $sql .= " AND DATE(`created_at`) = ?";
            $params[] = $date;
        }

        $sql .= " ORDER BY `created_at` DESC";
        return $this->db->query($sql, $params);
    }

    /** Lấy một bài viết theo slug (published only) */
    public function getBySlug(string $slug): ?array
    {
        $result = $this->db->query(
            "SELECT * FROM `{$this->table}` WHERE `slug` = ? AND `status` = 'published' LIMIT 1",
            [$slug]
        );
        return $result ? $result[0] : null;
    }
}