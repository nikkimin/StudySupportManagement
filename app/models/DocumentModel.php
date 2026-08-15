<?php

class DocumentModel extends Model
{
    protected string $table = 'documents';

    public function getFilteredDocuments(string $keyword = '', array|string $category = 'all', bool $isInternalOnly = false, bool $canViewInternal = false): array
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

    public function getFilteredDocumentsForManagement(
        string $keyword = '', 
        array|string $status = '', 
        array|string $category = '', 
        string $date = '', 
        array|string $creatorIds = '',
        array|string $creatorRoles = '',
        int $updatedTime = 0,
        string $updatedUnit = '',
        ?int $currentUserId = null,
        int $isInternal = 0
    ): array {
        $sql = "SELECT d.*, u.full_name as created_by_name FROM `{$this->table}` d LEFT JOIN `users` u ON d.created_by = u.id WHERE 1=1";
        $params = [];

        if ($currentUserId !== null) {
            $sql .= " AND (d.`status` != 'draft' OR d.`created_by` = ?)";
            $params[] = $currentUserId;
        }

        if ($isInternal === 1) {
            $sql .= " AND d.`is_internal` = 1";
        }

        if ($keyword !== '') {
            $sql .= " AND (d.`title` LIKE ? OR d.`summary` LIKE ?)";
            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
        }

        if (is_array($status) && !empty($status)) {
            $hasEmpty = in_array('empty', $status);
            $cleanStatus = array_filter($status, fn($s) => $s !== 'empty');
            
            $conds = [];
            if (!empty($cleanStatus)) {
                $placeholders = implode(',', array_fill(0, count($cleanStatus), '?'));
                $conds[] = "d.`status` IN ($placeholders)";
                foreach ($cleanStatus as $s) $params[] = $s;
            }
            if ($hasEmpty) {
                $conds[] = "(d.`status` IS NULL OR d.`status` = '')";
            }
            if (!empty($conds)) {
                $sql .= " AND (" . implode(' OR ', $conds) . ")";
            }
        } elseif (is_string($status) && $status !== '') {
            if ($status === 'empty') {
                $sql .= " AND (d.`status` IS NULL OR d.`status` = '')";
            } else {
                $sql .= " AND d.`status` = ?";
                $params[] = $status;
            }
        }

        if (is_array($category) && !empty($category)) {
            $hasEmpty = in_array('empty', $category);
            $cleanCategory = array_filter($category, fn($c) => $c !== 'empty');
            
            $conds = [];
            if (!empty($cleanCategory)) {
                $placeholders = implode(',', array_fill(0, count($cleanCategory), '?'));
                $conds[] = "d.`category` IN ($placeholders)";
                foreach ($cleanCategory as $c) $params[] = $c;
            }
            if ($hasEmpty) {
                $conds[] = "(d.`category` IS NULL OR d.`category` = '')";
            }
            if (!empty($conds)) {
                $sql .= " AND (" . implode(' OR ', $conds) . ")";
            }
        } elseif (is_string($category) && $category !== '') {
            if ($category === 'empty') {
                $sql .= " AND (d.`category` IS NULL OR d.`category` = '')";
            } else {
                $sql .= " AND d.`category` = ?";
                $params[] = $category;
            }
        }

        if (is_array($creatorIds) && !empty($creatorIds)) {
            $hasEmpty = in_array('empty', $creatorIds);
            $cleanIds = array_filter($creatorIds, fn($c) => $c !== 'empty');
            
            $conds = [];
            if (!empty($cleanIds)) {
                $placeholders = implode(',', array_fill(0, count($cleanIds), '?'));
                $conds[] = "d.`created_by` IN ($placeholders)";
                foreach ($cleanIds as $c) $params[] = $c;
            }
            if ($hasEmpty) {
                $conds[] = "(d.`created_by` IS NULL OR d.`created_by` = 0)";
            }
            if (!empty($conds)) {
                $sql .= " AND (" . implode(' OR ', $conds) . ")";
            }
        } elseif (is_string($creatorIds) && $creatorIds !== '') {
            if ($creatorIds === 'empty') {
                $sql .= " AND (d.`created_by` IS NULL OR d.`created_by` = 0)";
            } else {
                $sql .= " AND d.`created_by` = ?";
                $params[] = $creatorIds;
            }
        }

        if (is_array($creatorRoles) && !empty($creatorRoles)) {
            $hasEmpty = in_array('empty', $creatorRoles);
            $cleanRoles = array_filter($creatorRoles, fn($c) => $c !== 'empty');
            
            $conds = [];
            if (!empty($cleanRoles)) {
                $placeholders = implode(',', array_fill(0, count($cleanRoles), '?'));
                $conds[] = "u.`role` IN ($placeholders)";
                foreach ($cleanRoles as $c) $params[] = $c;
            }
            if ($hasEmpty) {
                $conds[] = "(u.`role` IS NULL OR u.`role` = '')";
            }
            if (!empty($conds)) {
                $sql .= " AND (" . implode(' OR ', $conds) . ")";
            }
        } elseif (is_string($creatorRoles) && $creatorRoles !== '') {
            if ($creatorRoles === 'empty') {
                $sql .= " AND (u.`role` IS NULL OR u.`role` = '')";
            } else {
                $sql .= " AND u.`role` = ?";
                $params[] = $creatorRoles;
            }
        }

        if ($updatedTime > 0 && in_array($updatedUnit, ['DAY', 'MONTH', 'YEAR'])) {
            $sql .= " AND (d.`created_at` >= NOW() - INTERVAL ? {$updatedUnit} OR d.`updated_at` >= NOW() - INTERVAL ? {$updatedUnit})";
            $params[] = $updatedTime;
            $params[] = $updatedTime;
        }

        if ($date !== '') {
            if ($date === 'empty') {
                $sql .= " AND (d.`created_at` IS NULL OR d.`created_at` = '')";
            } else {
                $sql .= " AND (DATE(d.`created_at`) = ? OR DATE(d.`updated_at`) = ?)";
                $params[] = $date;
                $params[] = $date;
            }
        }

        $sql .= " ORDER BY d.`created_at` DESC";
        return $this->db->query($sql, $params);
    }

    public function getBySlug(string $slug, bool $canViewInternal = false): ?array
    {
        $sql = "SELECT d.*, u.full_name as author_name 
                FROM `{$this->table}` d 
                LEFT JOIN `users` u ON d.created_by = u.id 
                WHERE d.`slug` = ? AND d.`status` = 'published'";
        
        if (!$canViewInternal) {
            $sql .= " AND d.`is_internal` = 0";
        }
        $sql .= " LIMIT 1";
        
        $result = $this->db->query($sql, [$slug]);
        return $result ? $result[0] : null;
    }
}