<?php

class DocumentModel extends Model
{
    protected string $table = 'documents';

    public function getFilteredDocuments(string $keyword = '', string $category = 'all', bool $excludeNoiBo = true): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `status` = 'published'";
        $params = [];

        if ($excludeNoiBo) {
            $sql .= " AND `category` != 'noi-bo'";
        }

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

    public function getFilteredDocumentsForManagement(string $keyword = '', string $status = '', string $category = '', string $date = '', ?int $createdBy = null): array
    {
        $sql = "SELECT d.*, u.full_name as created_by_name FROM `{$this->table}` d LEFT JOIN `users` u ON d.created_by = u.id WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (d.`title` LIKE ? OR d.`summary` LIKE ?)";
            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
        }

        if ($status !== '') {
            $sql .= " AND d.`status` = ?";
            $params[] = $status;
        }

        if ($category !== '') {
            $sql .= " AND d.`category` = ?";
            $params[] = $category;
        }

        if ($date !== '') {
            $sql .= " AND DATE(d.`created_at`) = ?";
            $params[] = $date;
        }

        if ($createdBy !== null) {
            $sql .= " AND d.`created_by` = ?";
            $params[] = $createdBy;
        }

        $sql .= " ORDER BY d.`created_at` DESC";
        return $this->db->query($sql, $params);
    }

    public function getBySlug(string $slug, bool $excludeNoiBo = true): ?array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `slug` = ? AND `status` = 'published'";
        if ($excludeNoiBo) {
            $sql .= " AND `category` != 'noi-bo'";
        }
        $sql .= " LIMIT 1";
        
        $result = $this->db->query($sql, [$slug]);
        return $result ? $result[0] : null;
    }
}