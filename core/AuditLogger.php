<?php
/**
 * AuditLogger — Bộ ghi nhật ký kiểm toán hệ thống
 *
 * Ghi lại toàn bộ hoạt động của người dùng (Admin, Manager, Teacher, Student, Guest)
 * Hỗ trợ lưu diff thay đổi dữ liệu, tự động xác định IP và thiết bị.
 */
class AuditLogger
{
    /**
     * Ghi một bản ghi nhật ký kiểm toán
     *
     * @param string      $action      Mã hành động (LOGIN_SUCCESS, ATTENDANCE_UPDATE,...)
     * @param string      $module      Phân hệ (Auth, User, Course, Class, Attendance, Quiz, Grade,...)
     * @param string      $description Mô tả dễ hiểu về hành động
     * @param string|null $targetType  Loại đối tượng tác động (User, Class, Lesson, Grade,...)
     * @param string|null $targetId    ID đối tượng tác động
     * @param array|null  $oldData     Dữ liệu trước thay đổi
     * @param array|null  $newData     Dữ liệu sau thay đổi
     * @param int|null    $userId      ID người thực hiện (nếu null, lấy từ Session)
     * @param string|null $userName    Tên người thực hiện (nếu null, lấy từ Session)
     * @param string|null $userRole    Vai trò (nếu null, lấy từ Session)
     * @return int|bool ID bản ghi log được tạo hoặc false nếu lỗi
     */
    public static function log(
        string $action,
        string $module,
        string $description,
        ?string $targetType = null,
        ?string $targetId = null,
        ?array $oldData = null,
        ?array $newData = null,
        ?int $userId = null,
        ?string $userName = null,
        ?string $userRole = null
    ): int|bool {
        try {
            // Lấy thông tin user từ session nếu chưa có
            if ($userId === null && class_exists('Session')) {
                $sessionUser = Session::currentUser();
                if ($sessionUser) {
                    $userId   = (int) ($sessionUser['id'] ?? 0) ?: null;
                    $userName = $userName ?? ($sessionUser['full_name'] ?? null);
                    $userRole = $userRole ?? ($sessionUser['role'] ?? 'guest');
                } else {
                    $userRole = $userRole ?? 'guest';
                }
            }

            // Loại bỏ các trường nhạy cảm khỏi dữ liệu log (mật khẩu, token, ...)
            $sanitizedOld = $oldData ? self::sanitizeData($oldData) : null;
            $sanitizedNew = $newData ? self::sanitizeData($newData) : null;

            $ipAddress = self::getClientIp();
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $device    = self::detectDevice($userAgent);

            // Chuẩn hóa userId: nếu <= 0 thì gán null để tránh lỗi khóa ngoại/dữ liệu mồ côi
            $userId = ($userId !== null && (int)$userId > 0) ? (int)$userId : null;

            $data = [
                'user_id'     => $userId,
                'user_name'   => $userName,
                'user_role'   => $userRole,
                'action'      => $action,
                'module'      => $module,
                'description' => $description,
                'target_type' => $targetType,
                'target_id'   => $targetId !== null ? (string) $targetId : null,
                'old_data'    => $sanitizedOld ? json_encode($sanitizedOld, JSON_UNESCAPED_UNICODE) : null,
                'new_data'    => $sanitizedNew ? json_encode($sanitizedNew, JSON_UNESCAPED_UNICODE) : null,
                'ip_address'  => $ipAddress,
                'user_agent'  => mb_substr($userAgent, 0, 500),
                'device'      => $device,
                'created_at'  => date('Y-m-d H:i:s'),
            ];

            $db = Database::getInstance();
            $columns = implode('`, `', array_keys($data));
            $placeholders = implode(', ', array_fill(0, count($data), '?'));
            
            $db->execute(
                "INSERT INTO `audit_logs` (`{$columns}`) VALUES ({$placeholders})",
                array_values($data)
            );

            return (int) $db->lastInsertId();
        } catch (\Throwable $e) {
            // Không để lỗi ghi log làm chết ứng dụng
            if (function_exists('logError')) {
                logError("AuditLogger Error: " . $e->getMessage(), 'ERROR');
            }
            return false;
        }
    }

    /**
     * So sánh dữ liệu cũ và mới để trích xuất chỉ những trường có sự thay đổi
     */
    public static function diff(array $before, array $after, array $ignored = ['password', 'created_at', 'updated_at']): array
    {
        $oldChanges = [];
        $newChanges = [];

        foreach ($after as $key => $newVal) {
            if (in_array($key, $ignored, true)) continue;

            $oldVal = $before[$key] ?? null;
            // So sánh lỏng nhưng an toàn kiểu dữ liệu string/int
            if ((string)$oldVal !== (string)$newVal) {
                $oldChanges[$key] = $oldVal;
                $newChanges[$key] = $newVal;
            }
        }

        return [
            'old' => $oldChanges,
            'new' => $newChanges
        ];
    }

    /**
     * Ẩn các thông tin bảo mật nhạy cảm
     */
    private static function sanitizeData(array $data): array
    {
        $sensitiveKeys = ['password', 'current_password', 'new_password', 'confirm_password', 'password_hash', '_csrf_token'];
        foreach ($data as $key => $value) {
            if (in_array(strtolower($key), $sensitiveKeys, true)) {
                $data[$key] = '********';
            } elseif (is_array($value)) {
                $data[$key] = self::sanitizeData($value);
            }
        }
        return $data;
    }

    /**
     * Lấy địa chỉ IP chính xác của client
     */
    public static function getClientIp(): string
    {
        $ipKeys = [
            'HTTP_CF_CONNECTING_IP', // Cloudflare
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        ];

        foreach ($ipKeys as $key) {
            if (!empty($_SERVER[$key])) {
                $ips = explode(',', $_SERVER[$key]);
                $ip  = trim($ips[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    /**
     * Phân tích thông tin thiết bị và trình duyệt từ User Agent
     */
    public static function detectDevice(?string $ua): string
    {
        if (empty($ua)) return 'Không xác định';

        $deviceType = 'Desktop';
        if (preg_match('/(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i', $ua)) {
            $deviceType = 'Tablet';
        } elseif (preg_match('/(iphone|ipod|mobile|android|blackberry|iemobile|opera mini)/i', $ua)) {
            $deviceType = 'Mobile';
        }

        $browser = 'Browser';
        if (preg_match('/edg/i', $ua)) {
            $browser = 'Edge';
        } elseif (preg_match('/chrome|crios/i', $ua) && !preg_match('/opr|edg/i', $ua)) {
            $browser = 'Chrome';
        } elseif (preg_match('/firefox|fxios/i', $ua)) {
            $browser = 'Firefox';
        } elseif (preg_match('/safari/i', $ua) && !preg_match('/chrome|crios|opr|edg/i', $ua)) {
            $browser = 'Safari';
        } elseif (preg_match('/opr\//i', $ua)) {
            $browser = 'Opera';
        }

        $os = '';
        if (preg_match('/windows nt 10/i', $ua)) {
            $os = 'Windows 10/11';
        } elseif (preg_match('/windows/i', $ua)) {
            $os = 'Windows';
        } elseif (preg_match('/macintosh|mac os x/i', $ua)) {
            $os = 'macOS';
        } elseif (preg_match('/android/i', $ua)) {
            $os = 'Android';
        } elseif (preg_match('/iphone|ipad|ipod/i', $ua)) {
            $os = 'iOS';
        } elseif (preg_match('/linux/i', $ua)) {
            $os = 'Linux';
        }

        $parts = array_filter([$deviceType, $browser, $os]);
        return implode(' - ', $parts) ?: 'Desktop';
    }
}
