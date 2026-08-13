<?php

class DocumentModel extends Model
{
    protected string $table = 'documents';

    public function getFilteredDocuments(string $keyword = '', array|string $category = 'all', bool $excludeNoiBo = true): array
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

    public function getFilteredDocumentsForManagement(
        string $keyword = '', 
        array|string $status = '', 
        array|string $category = '', 
        string $date = '', 
        ?int $createdBy = null,
        string $creatorName = '',
        ?int $currentUserId = null
    ): array {
        $sql = "SELECT d.*, u.full_name as created_by_name FROM `{$this->table}` d LEFT JOIN `users` u ON d.created_by = u.id WHERE 1=1";
        $params = [];

        if ($currentUserId !== null) {
            $sql .= " AND (d.`status` != 'draft' OR d.`created_by` = ?)";
            $params[] = $currentUserId;
        }

        if ($keyword !== '') {
            $sql .= " AND (d.`title` LIKE ? OR d.`summary` LIKE ?)";
            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
        }

        if (is_array($status) && !empty($status)) {
            $placeholders = implode(',', array_fill(0, count($status), '?'));
            $sql .= " AND d.`status` IN ($placeholders)";
            foreach ($status as $s) $params[] = $s;
        } elseif (is_string($status) && $status !== '') {
            $sql .= " AND d.`status` = ?";
            $params[] = $status;
        }

        if (is_array($category) && !empty($category)) {
            $placeholders = implode(',', array_fill(0, count($category), '?'));
            $sql .= " AND d.`category` IN ($placeholders)";
            foreach ($category as $c) $params[] = $c;
        } elseif (is_string($category) && $category !== '') {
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

        if ($creatorName !== '') {
            $sql .= " AND u.`full_name` LIKE ?";
            $params[] = "%{$creatorName}%";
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