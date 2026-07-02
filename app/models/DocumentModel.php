<?php

class DocumentModel extends Model
{
    protected string $table = 'documents';

    
    public function getFilteredDocuments(string $keyword = '', string $category = 'all'): array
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

    
    public function getFilteredDocumentsForAdmin(string $keyword = '', string $status = '', string $category = '', string $date = ''): array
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

        if ($category !== '') {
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

    
    public function getBySlug(string $slug): ?array
    {
        $result = $this->db->query(
            "SELECT * FROM `{$this->table}` WHERE `slug` = ? AND `status` = 'published' LIMIT 1",
            [$slug]
        );
        return $result ? $result[0] : null;
    }
}