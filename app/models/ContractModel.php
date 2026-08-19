<?php
class ContractModel extends Model
{
    protected string $table = 'contracts';

    public function getAllWithUser(string $keyword = '', string $type = '', int $page = 1, int $perPage = 15): array
    {
        $sql = "SELECT c.*, u.full_name as user_name, u.role as user_role 
                FROM `{$this->table}` c
                JOIN `users` u ON c.user_id = u.id
                WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (c.note LIKE ? OR u.full_name LIKE ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }

        if ($type !== '') {
            $sql .= " AND c.type = ?";
            $params[] = $type;
        }

        $sql .= " ORDER BY c.id DESC LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = ($page - 1) * $perPage;

        return $this->db->query($sql, $params);
    }

    public function countAllWithUser(string $keyword = '', string $type = ''): int
    {
        $sql = "SELECT COUNT(*) as total 
                FROM `{$this->table}` c
                JOIN `users` u ON c.user_id = u.id
                WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (c.note LIKE ? OR u.full_name LIKE ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }

        if ($type !== '') {
            $sql .= " AND c.type = ?";
            $params[] = $type;
        }

        $row = $this->db->queryOne($sql, $params);
        return (int)($row['total'] ?? 0);
    }
}
