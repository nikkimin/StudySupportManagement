<?php
class UserModel extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): array|false//tìm người dùng theo email, trả về false nếu không tìm thấy
    {
        return $this->db->queryOne(
            "SELECT * FROM `users` WHERE `email` = ? LIMIT 1",
            [strtolower(trim($email))]
        );
    }

    public function touchLastLogin(int $id): void //cập nhật thời gian đăng nhập cuối cùng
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
    }//lưu hash token nhớ đăng nhập và thời gian hết hạn vào database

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
    }//tìm người dùng theo hash token nhớ đăng nhập, chỉ trả về nếu token còn hiệu lực và tài khoản đang active

    public function clearRememberToken(int $id): void
    {
        $this->db->execute(
            "UPDATE `users`
             SET `remember_token` = NULL, `remember_expires` = NULL
             WHERE `id` = ?",
            [$id]
        );
    }//xóa token nhớ đăng nhập khỏi database

    public function getFilteredUsers(//lấy danh sách người dùng theo bộ lọc và phân trang
        string $keyword = '',
        string $role    = '',
        string $sort    = 'id_desc',
        int    $page    = 1,
        int    $perPage = 15
    ): array {
        [$sql, $params] = $this->buildWhere($keyword, $role);//xây dựng phần WHERE của câu SQL dựa trên từ khóa tìm kiếm và vai trò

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

    public function countFiltered(string $keyword = '', string $role = ''): int
    {
        [$sql, $params] = $this->buildWhere($keyword, $role);
        $row = $this->db->queryOne(
            str_replace('SELECT *', 'SELECT COUNT(*) as total', $sql),
            $params
        );
        return (int) ($row['total'] ?? 0);
    }

    private function buildWhere(string $keyword, string $role): array
    {
        $sql    = "SELECT * FROM `{$this->table}` WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql     .= " AND (`full_name` LIKE ? OR `email` LIKE ? OR `phone` LIKE ?)";
            $kw       = "%{$keyword}%";
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        if ($role !== '') {
            $sql     .= " AND `role` = ?";
            $params[] = $role;
        }

        return [$sql, $params];
    }

    public function getStats(): array //lấy thống kê tổng số người dùng và số lượng theo từng vai trò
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



}
