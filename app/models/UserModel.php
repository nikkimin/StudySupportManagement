<?php
class UserModel extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): array|false
    {
        return $this->db->queryOne(
            "SELECT * FROM `users` WHERE `email` = ? AND `deleted_at` IS NULL LIMIT 1",
            [strtolower(trim($email))]
        );
    }

    public function findByPhone(string $phone): array|false
    {
        return $this->db->queryOne(
            "SELECT * FROM `users` WHERE `phone` = ? LIMIT 1",
            [trim($phone)]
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
        string $address = '',
        string $birthDate = ''
    ): array {
        [$sql, $params] = $this->buildWhere($keyword, $role, $status, $loginTime, $loginUnit, $gender, $address, $birthDate);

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
        string $address = '',
        string $birthDate = ''
    ): int {
        [$sql, $params] = $this->buildWhere($keyword, $role, $status, $loginTime, $loginUnit, $gender, $address, $birthDate);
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
        string $address = '',
        string $birthDate = ''
    ): array {
        $sql    = "SELECT * FROM `{$this->table}` WHERE `deleted_at` IS NULL";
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
                SUM(CASE WHEN role = 'manager' THEN 1 ELSE 0 END) as manager_count,
                SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active
            FROM `users`
            WHERE `deleted_at` IS NULL
        ");
        return [
            'total'         => (int)($row['total'] ?? 0),
            'admin_count'   => (int)($row['admin_count'] ?? 0),
            'teacher_count' => (int)($row['teacher_count'] ?? 0),
            'student_count' => (int)($row['student_count'] ?? 0),
            'manager_count' => (int)($row['manager_count'] ?? 0),
            'active'        => (int)($row['active'] ?? 0),
        ];
    }

    public function countByRole(): array
    {
        return $this->db->query(
            "SELECT `role`, COUNT(*) as total FROM `users` WHERE `deleted_at` IS NULL GROUP BY `role`"
        );
    }

    public function getByRole(string $role): array
    {
        return $this->db->query(
            "SELECT * FROM `users` WHERE `role` = ? AND `deleted_at` IS NULL ORDER BY `full_name` ASC",
            [$role]
        );
    }

    public function getTrashUsers(): array
    {
        return $this->db->query(
            "SELECT * FROM `users` WHERE `deleted_at` IS NOT NULL ORDER BY `deleted_at` DESC"
        );
    }

    public function getTeachers(): array { return $this->getByRole(ROLE_TEACHER); }

    /**
     * Danh sách giáo viên hiển thị công khai ở trang "Góc giảng viên".
     * Chỉ lấy tài khoản đang hoạt động và các trường thông tin phù hợp để công khai.
     */
    public function getPublicTeachers(): array
    {
        return $this->db->query(
            "SELECT `id`, `full_name`, `avatar`, `gender`, `specialization`,
                    `experience_years`, `certificates`
             FROM `users`
             WHERE `role` = ? AND `status` = 'active'
             ORDER BY `experience_years` DESC, `full_name` ASC",
            [ROLE_TEACHER]
        );
    }
    public function getStudents(): array { return $this->getByRole(ROLE_STUDENT); }
    public function getAdminsAndTeachers(): array {
        return $this->db->query("SELECT id, full_name, email, role FROM users WHERE role IN ('admin', 'teacher', 'manager') ORDER BY full_name ASC");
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

    public function create(array $data): string
    {
        $userId = parent::create($data);
        if (($data['role'] ?? '') === ROLE_STUDENT || ($data['role'] ?? '') === 'student') {
            require_once __DIR__ . '/EnrollmentModel.php';
            (new EnrollmentModel())->ensureDefaultEnrollment((int)$userId);
        }
        return $userId;
    }
}
