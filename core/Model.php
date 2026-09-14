<?php
abstract class Model
{
    protected Database $db;
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getDb(): Database
    {
        return $this->db;
    }

    public function all(string $orderBy = 'id', string $dir = 'ASC'): array
    {
        $cleanOrder = preg_replace('/[^a-zA-Z0-9_]/', '', $orderBy) ?: 'id';
        $cleanDir   = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';
        return $this->db->query(
            "SELECT * FROM `{$this->table}` ORDER BY `{$cleanOrder}` {$cleanDir}"
        );
    }

    public function find(int|string $id): array|false
    {
        return $this->db->queryOne(
            "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ? LIMIT 1",
            [$id]
        );
    }

    public function findBy(string $column, mixed $value): array|false
    {
        $cleanCol = preg_replace('/[^a-zA-Z0-9_]/', '', $column) ?: 'id';
        return $this->db->queryOne(
            "SELECT * FROM `{$this->table}` WHERE `{$cleanCol}` = ? LIMIT 1",
            [$value]
        );
    }

    public function where(string $column, mixed $value): array
    {
        $cleanCol = preg_replace('/[^a-zA-Z0-9_]/', '', $column) ?: 'id';
        return $this->db->query(
            "SELECT * FROM `{$this->table}` WHERE `{$cleanCol}` = ?",
            [$value]
        );
    }

    public function create(array $data): string
    {
        $cleanKeys = array_map(fn($k) => preg_replace('/[^a-zA-Z0-9_]/', '', (string)$k), array_keys($data));
        $columns = implode('`, `', $cleanKeys);
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $this->db->execute(
            "INSERT INTO `{$this->table}` (`{$columns}`) VALUES ({$placeholders})",
            array_values($data)
        );
        return $this->db->lastInsertId();
    }

    public function update(int|string $id, array $data): int
    {
        $cleanKeys = array_map(fn($k) => preg_replace('/[^a-zA-Z0-9_]/', '', (string)$k), array_keys($data));
        $set = implode(' = ?, ', array_map(fn($k) => "`{$k}`", $cleanKeys)) . ' = ?';
        return $this->db->execute(
            "UPDATE `{$this->table}` SET {$set} WHERE `{$this->primaryKey}` = ?",
            [...array_values($data), $id]
        );
    }

    public function delete(int|string $id): int
    {
        return $this->db->execute(
            "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?",
            [$id]
        );
    }

    public function softDelete(int|string $id): int
    {
        return $this->db->execute(
            "UPDATE `{$this->table}` SET `deleted_at` = NOW() WHERE `{$this->primaryKey}` = ?",
            [$id]
        );
    }

    public function restore(int|string $id): int
    {
        return $this->db->execute(
            "UPDATE `{$this->table}` SET `deleted_at` = NULL WHERE `{$this->primaryKey}` = ?",
            [$id]
        );
    }

    public function forceDelete(int|string $id): int
    {
        return $this->delete($id);
    }

    public function allTrash(string $orderBy = 'id', string $dir = 'DESC'): array
    {
        $cleanOrder = preg_replace('/[^a-zA-Z0-9_]/', '', $orderBy) ?: 'id';
        $cleanDir   = strtoupper($dir) === 'ASC' ? 'ASC' : 'DESC';
        return $this->db->query(
            "SELECT * FROM `{$this->table}` WHERE `deleted_at` IS NOT NULL ORDER BY `{$cleanOrder}` {$cleanDir}"
        );
    }

    public function countTrash(): int
    {
        try {
            $row = $this->db->queryOne("SELECT COUNT(*) as total FROM `{$this->table}` WHERE `deleted_at` IS NOT NULL");
            return (int) ($row['total'] ?? 0);
        } catch (Throwable) {
            return 0;
        }
    }

    public function count(): int
    {
        $row = $this->db->queryOne("SELECT COUNT(*) as total FROM `{$this->table}`");
        return (int) ($row['total'] ?? 0);
    }
}
