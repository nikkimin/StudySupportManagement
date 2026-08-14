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


    public function getFilteredUsers(
        string $keyword = '',
        array|string $role    = '',
        array|string $status  = '',
        int $loginTime = 0,
        string $loginUnit = '',
        string $sort    = 'id_desc',
        int    $page    = 1,
        int    $perPage = 15,
        array|string $gender = '',
        array|string $mxh = '',
        string $address = '',
        string $birthDate = ''
    ): array {
        [$sql, $params] = $this->buildWhere($keyword, $role, $status, $loginTime, $loginUnit, $gender, $mxh, $address, $birthDate);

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
        string $loginUnit = '',
        array|string $gender = '',
        array|string $mxh = '',
        string $address = '',
        string $birthDate = ''
    ): int {
        [$sql, $params] = $this->buildWhere($keyword, $role, $status, $loginTime, $loginUnit, $gender, $mxh, $address, $birthDate);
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
        string $loginUnit = '',
        array|string $gender = '',
        array|string $mxh = '',
        string $address = '',
        string $birthDate = ''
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

        if (is_array($gender) && !empty($gender)) {
            $hasEmpty = in_array('empty', $gender);
            $cleanGender = array_filter($gender, fn($g) => $g !== 'empty');
            
            $conds = [];
            if (!empty($cleanGender)) {
                $placeholders = implode(',', array_fill(0, count($cleanGender), '?'));
                $conds[] = "`gender` IN ($placeholders)";
                foreach ($cleanGender as $g) $params[] = $g;
            }
            if ($hasEmpty) {
                $conds[] = "(`gender` IS NULL OR `gender` = '')";
            }
            if (!empty($conds)) {
                $sql .= " AND (" . implode(' OR ', $conds) . ")";
            }
        } elseif (is_string($gender) && $gender !== '') {
            if ($gender === 'empty') {
                $sql .= " AND (`gender` IS NULL OR `gender` = '')";
            } else {
                $sql .= " AND `gender` = ?";
                $params[] = $gender;
            }
        }

        if (is_array($mxh) && !empty($mxh)) {
            $hasEmpty = in_array('empty', $mxh);
            $cleanMxh = array_filter($mxh, fn($m) => $m !== 'empty');
            
            $conds = [];
            foreach ($cleanMxh as $m) {
                if ($m === 'facebook') $conds[] = "`social_link` LIKE '%facebook.com%'";
                elseif ($m === 'zalo') $conds[] = "`social_link` LIKE '%zalo.me%'";
                elseif ($m === 'discord') $conds[] = "(`social_link` LIKE '%discord.com%' OR `social_link` LIKE '%discord.gg%')";
                elseif ($m === 'x') $conds[] = "(`social_link` LIKE '%x.com%' OR `social_link` LIKE '%twitter.com%')";
            }
            if ($hasEmpty) {
                $conds[] = "(`social_link` IS NULL OR `social_link` = '')";
            }
            
            if (!empty($conds)) {
                $sql .= " AND (" . implode(' OR ', $conds) . ")";
            }
        }

        if ($address !== '') {
            if ($address === 'empty') {
                $sql .= " AND (`address` IS NULL OR `address` = '')";
            } else {
                $sql .= " AND `address` LIKE ?";
                $params[] = "%{$address}%";
            }
        }

        if ($birthDate !== '') {
            if ($birthDate === 'empty') {
                $sql .= " AND (`birth_date` IS NULL OR `birth_date` = '')";
            } else {
                // If it's a specific date YYYY-MM-DD
                $sql .= " AND `birth_date` = ?";
                $params[] = $birthDate;
            }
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
    public function getAdminsAndTeachers(): array {
        return $this->db->query("SELECT id, full_name, email, role FROM users WHERE role IN ('admin', 'teacher') ORDER BY full_name ASC");
    }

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
