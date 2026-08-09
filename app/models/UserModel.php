<?php
class UserModel extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): array|false
    {
        return $this->db->queryOne(
            "SELECT * FROM `users` WHERE `email` = ? LIMIT 1",
            [strtolower(trim($email))]
        );
    }

    public function touchLastLogin(int $id): void
    {
        $this->db->execute(
            "UPDATE `users` SET `last_login_at` = NOW() WHERE `id` = ?",
            [$id]
        );
    }

    public function saveRememberToken(int $id, string $tokenHash, int $expiryTs): void
    {
        $this->db->execute(
            "UPDATE `users`
             SET `remember_token` = ?, `remember_expires` = ?
             WHERE `id` = ?",
            [$tokenHash, date('Y-m-d H:i:s', $expiryTs), $id]
        );
    }

    public function findByRememberToken(string $tokenHash): array|false
    {
        return $this->db->queryOne(
            "SELECT * FROM `users`
             WHERE `remember_token` = ?
               AND `remember_expires` > NOW()
               AND `status` = 'active'
             LIMIT 1",
            [$tokenHash]
        );
    }

    public function clearRememberToken(int $id): void
    {
        $this->db->execute(
            "UPDATE `users`
             SET `remember_token` = NULL, `remember_expires` = NULL
             WHERE `id` = ?",
            [$id]
        );
    }

    /** Xóa token ghi nhớ hết hạn >30 ngày — chống phình dữ liệu (Data Bloating) */
    public function deleteExpiredRememberTokens(): void
    {
        $this->db->execute(
            "UPDATE `users`
             SET `remember_token` = NULL, `remember_expires` = NULL
             WHERE `remember_expires` IS NOT NULL
               AND `remember_expires` < NOW() - INTERVAL 30 DAY"
        );
    }

    public function getFilteredUsers(
        string $keyword = '',
        array|string $role    = '',
        array|string $status  = '',
        int $loginTime = 0,
        string $loginUnit = '',
        string $sort    = 'id_desc',
        int    $page    = 1,
        int    $perPage = 15
    ): array {
        [$sql, $params] = $this->buildWhere($keyword, $role, $status, $loginTime, $loginUnit);

        $orderBy = match ($sort) {
            'name_asc'  => '`full_name` ASC',
            'name_desc' => '`full_name` DESC',
            'id_asc'    => '`id` ASC',
            default     => '`id` DESC',
        };

        $offset   = ($page - 1) * $perPage;
        $sql     .= " ORDER BY {$orderBy} LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;

        return $this->db->query($sql, $params);
    }

    public function countFiltered(
        string $keyword = '', 
        array|string $role = '',
        array|string $status = '',
        int $loginTime = 0,
        string $loginUnit = ''
    ): int {
        [$sql, $params] = $this->buildWhere($keyword, $role, $status, $loginTime, $loginUnit);
        $row = $this->db->queryOne(
            str_replace('SELECT *', 'SELECT COUNT(*) as total', $sql),
            $params
        );
        return (int) ($row['total'] ?? 0);
    }

    private function buildWhere(
        string $keyword, 
        array|string $role,
        array|string $status = '',
        int $loginTime = 0,
        string $loginUnit = ''
    ): array {
        $sql    = "SELECT * FROM `{$this->table}` WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql     .= " AND (`full_name` LIKE ? OR `email` LIKE ? OR `phone` LIKE ?)";
            $kw       = "%{$keyword}%";
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        if (is_array($role) && !empty($role)) {
            $placeholders = implode(',', array_fill(0, count($role), '?'));
            $sql .= " AND `role` IN ($placeholders)";
            foreach ($role as $r) $params[] = $r;
        } elseif (is_string($role) && $role !== '') {
            $sql     .= " AND `role` = ?";
            $params[] = $role;
        }

        if (is_array($status) && !empty($status)) {
            $placeholders = implode(',', array_fill(0, count($status), '?'));
            $sql .= " AND `status` IN ($placeholders)";
            foreach ($status as $s) $params[] = $s;
        } elseif (is_string($status) && $status !== '') {
            $sql     .= " AND `status` = ?";
            $params[] = $status;
        }

        if ($loginTime > 0 && in_array($loginUnit, ['MINUTE', 'HOUR', 'DAY'])) {
            $sql .= " AND `last_login_at` >= NOW() - INTERVAL ? {$loginUnit}";
            $params[] = $loginTime;
        }

        return [$sql, $params];
    }

    public function getStats(): array
    {
        $row = $this->db->queryOne("
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admin_count,
                SUM(CASE WHEN role = 'teacher' THEN 1 ELSE 0 END) as teacher_count,
                SUM(CASE WHEN role = 'student' THEN 1 ELSE 0 END) as student_count,
                SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active
            FROM `users`
        ");
        return [
            'total'         => (int)($row['total'] ?? 0),
            'admin_count'   => (int)($row['admin_count'] ?? 0),
            'teacher_count' => (int)($row['teacher_count'] ?? 0),
            'student_count' => (int)($row['student_count'] ?? 0),
            'active'        => (int)($row['active'] ?? 0),
        ];
    }

    public function countByRole(): array
    {
        return $this->db->query(
            "SELECT `role`, COUNT(*) as total FROM `users` GROUP BY `role`"
        );
    }

    public function getByRole(string $role): array
    {
        return $this->db->query(
            "SELECT * FROM `users` WHERE `role` = ? ORDER BY `full_name` ASC",
            [$role]
        );
    }

    public function getTeachers(): array { return $this->getByRole(ROLE_TEACHER); }
    public function getStudents(): array { return $this->getByRole(ROLE_STUDENT); }

    public function updatePassword(int $id, string $hashedPassword): void
    {
        $this->update($id, [
            'password'   => $hashedPassword,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function updateAvatar(int $id, string $path): void
    {
        $this->update($id, [
            'avatar'     => $path,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    // ── Hỗ trợ quên mật khẩu (Reset Password) ───────────────────────

    public function saveResetToken(int $id, string $tokenHash, int $expiryTs): void
    {
        $this->db->execute(
            "UPDATE `users`
             SET `password_reset_token` = ?, `password_reset_expires` = ?
             WHERE `id` = ?",
            [$tokenHash, date('Y-m-d H:i:s', $expiryTs), $id]
        );
    }

    public function findByResetToken(string $tokenHash): array|false
    {
        return $this->db->queryOne(
            "SELECT * FROM `users`
             WHERE `password_reset_token` = ?
               AND `password_reset_expires` > NOW()
               AND `status` = 'active'
             LIMIT 1",
            [$tokenHash]
        );
    }

    public function clearResetToken(int $id): void
    {
        $this->db->execute(
            "UPDATE `users`
             SET `password_reset_token` = NULL, `password_reset_expires` = NULL
             WHERE `id` = ?",
            [$id]
        );
    }


}
