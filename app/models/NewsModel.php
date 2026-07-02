<?php
/**
 * NewsModel - Quản lý tin tức
 */
class NewsModel extends Model
{
    protected string $table = 'news';

    /** Lấy danh sách tin tức kèm tìm kiếm và lọc chuyên đề (published only) */
    public function getFilteredNews(string $keyword = '', string $category = 'all'): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `status` = 'published'";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (`title` LIKE ? OR `summary` LIKE ?)";
            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
        }

        if ($category !== 'all' && $category !== '') {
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
    public function getFilteredNewsForAdmin(string $keyword = '', string $status = '', string $category = '', string $date = ''): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (`title` LIKE ? OR `summary` LIKE ?)";
            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
        }

        if ($status !== '') {
            $sql .= " AND `status` = ?";
            $params[] = $status;
        }

        if ($category !== '' && $category !== 'all') {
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