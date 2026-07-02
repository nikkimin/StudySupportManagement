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

    public function all(string $orderBy = 'id', string $dir = 'ASC'): array
    {
        return $this->db->query(
            "SELECT * FROM `{$this->table}` ORDER BY `{$orderBy}` {$dir}"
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
        return $this->db->queryOne(
            "SELECT * FROM `{$this->table}` WHERE `{$column}` = ? LIMIT 1",
            [$value]
        );
    }

    public function where(string $column, mixed $value): array
    {
        return $this->db->query(
            "SELECT * FROM `{$this->table}` WHERE `{$column}` = ?",
            [$value]
        );
    }

    public function create(array $data): string
    {
        $columns = implode('`, `', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $this->db->execute(
            "INSERT INTO `{$this->table}` (`{$columns}`) VALUES ({$placeholders})",
            array_values($data)
        );
        return $this->db->lastInsertId();
    }

    public function update(int|string $id, array $data): int
    {
        $set = implode(' = ?, ', array_map(fn($k) => "`{$k}`", array_keys($data))) . ' = ?';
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

    public function count(): int
    {
        $row = $this->db->queryOne("SELECT COUNT(*) as total FROM `{$this->table}`");
        return (int) ($row['total'] ?? 0);
    }
}
