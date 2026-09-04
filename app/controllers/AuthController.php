<?php
/**
 * AuthController — Đăng nhập / Đăng xuất
 *
 * Hệ thống NỘI BỘ: tài khoản do Admin/Giáo vụ tạo sẵn.
 * Không có đăng ký tự do, không có quên mật khẩu qua email.
 * Đổi mật khẩu → ProfileController::changePassword()
 */
class AuthController extends Controller
{
    private const MAX_ATTEMPTS    = 5;
    private const LOCKOUT_SECONDS = 15 * 60; // 15 phút

    private UserModel $userModel;
    private SupportRequestModel $supportRequestModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
        $this->supportRequestModel = new SupportRequestModel();
    }

    // ── GET /auth/login ────────────────────────────────────────────
    public function loginForm(): void
    {
        if ($this->session->isLoggedIn()) {
            $this->redirectByRole($this->session->get('user_role'));
        }

        $this->view('auth/login', [
            'title'           => 'Đăng nhập',
            'csrf_token'      => $this->session->generateCsrf(),
            'isLoginPage'     => true,
        ], 'auth');
    }

    // ── POST /auth/login ───────────────────────────────────────────
    public function login(): void
    {
        // 1. Kiểm tra CSRF
        if (!$this->session->verifyCsrf($this->rawPost(CSRF_TOKEN_NAME))) {
            $this->session->flash('error', 'Phiên làm việc hết hạn. Vui lòng thử lại.');
            $this->redirect('auth/login');
        }

        $email    = strtolower(trim($this->rawPost('email')));
        $password = $this->rawPost('password'); // KHÔNG htmlspecialchars — dùng rawPost

        // 2. Validate input
        if (!$email || !$password) {
            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error', 'Vui lòng nhập đầy đủ email và mật khẩu.');
            $this->redirect('auth/login');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error', 'Địa chỉ email không đúng định dạng.');
            $this->redirect('auth/login');
        }

        // 3. Kiểm tra rate-limit
        if ($this->isLockedOut($email)) {
            $mins = $this->lockoutMinutesLeft($email);
            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error', "Tài khoản bị tạm khóa do nhập sai quá nhiều lần. Thử lại sau {$mins} phút.");
            $this->redirect('auth/login');
        }

        // 4. Tìm user trong DB
        $user = $this->userModel->findByEmail($email);

        // 5. Xác thực mật khẩu bcrypt ✅
        if (!$user || !password_verify($password, $user['password'])) {
            $this->recordAttempt($email);
            $left = self::MAX_ATTEMPTS - $this->attemptCount($email);

            audit_log(
                'LOGIN_FAILED',
                'Auth',
                "Đăng nhập thất bại: Email {$email} (Mật khẩu không chính xác)",
                'User',
                $user ? (string)$user['id'] : null,
                null,
                ['email' => $email, 'attempts_left' => $left],
                $user ? (int)$user['id'] : null,
                $user ? $user['full_name'] : $email,
                $user ? $user['role'] : 'guest'
            );

            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error',
                $left > 0
                    ? "Email hoặc mật khẩu không đúng. Còn {$left} lần thử."
                    : 'Tài khoản bị tạm khóa 15 phút do nhập sai quá nhiều lần.'
            );

            logError("Đăng nhập thất bại: email={$email} ip=" . $this->clientIp(), 'WARN');
            $this->redirect('auth/login');
        }

        // 6. Kiểm tra trạng thái tài khoản
        if ($user['status'] !== 'active') {
            audit_log(
                'LOGIN_BLOCKED',
                'Auth',
                "Đăng nhập bị từ chối: Tài khoản {$user['full_name']} ({$email}) đang bị khóa",
                'User',
                (string)$user['id'],
                null,
                ['status' => $user['status']],
                (int)$user['id'],
                $user['full_name'],
                $user['role']
            );

            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error', 'Tài khoản đã bị vô hiệu hóa. Liên hệ quản trị viên.');
            $this->redirect('auth/login');
        }

        // 7. Đăng nhập thành công ✅
        $this->clearAttempts($email);
        $this->session->login($user);
        $this->userModel->touchLastLogin((int) $user['id']);

        audit_log(
            'LOGIN_SUCCESS',
            'Auth',
            "Đăng nhập thành công: {$user['full_name']} ({$email})",
            'User',
            (string)$user['id'],
            null,
            ['role' => $user['role'], 'email' => $email],
            (int)$user['id'],
            $user['full_name'],
            $user['role']
        );

        $this->session->flash('success', 'Chào mừng, ' . e($user['full_name']) . '!');
        $this->redirectByRole($user['role']);
    }

    // ── POST /auth/logout ───────────────────────────────────────────
    public function logout(): void
    {
        $currentUser = $this->session->currentUser();
        if ($currentUser) {
            audit_log(
                'LOGOUT',
                'Auth',
                "Đăng xuất khỏi hệ thống: {$currentUser['full_name']} ({$currentUser['email']})",
                'User',
                (string)$currentUser['id'],
                null,
                null,
                (int)$currentUser['id'],
                $currentUser['full_name'],
                $currentUser['role']
            );
        }
        $this->session->logout();
        $this->redirect('auth/login');
    }



    // ── POST /auth/forgot-password-request ────────────────────────
    public function forgotPasswordRequest(): void
    {
        try {
            // Chỉ chấp nhận AJAX / POST
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $this->json(['success' => false, 'message' => 'Phương thức không hợp lệ.'], 405);
                return;
            }

            // 1. Kiểm tra CSRF
            $token = $this->rawPost(CSRF_TOKEN_NAME) ?: $this->rawPost('csrf_token');
            if (!$this->session->verifyCsrf($token)) {
                $this->json(['success' => false, 'message' => 'Phiên làm việc hết hạn. Vui lòng tải lại trang.']);
                return;
            }

            $email = strtolower(trim($this->rawPost('email')));

            // 2. Validate email
            if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->json(['success' => false, 'message' => 'Địa chỉ email không đúng định dạng.']);
                return;
            }

            // 3. Kiểm tra email có tồn tại trong hệ thống không
            $user = $this->userModel->findByEmail($email);
            if (!$user) {
                audit_log(
                    'FORGOT_PASSWORD_FAIL',
                    'Auth',
                    "Yêu cầu quên mật khẩu không thành công: Email {$email} không tồn tại",
                    'User',
                    null,
                    null,
                    ['email' => $email]
                );
                $this->json(['success' => false, 'message' => 'Email không tồn tại trong hệ thống. Vui lòng liên hệ Quản trị viên.']);
                return;
            }

            // 4. Tạo yêu cầu hỗ trợ
            $this->supportRequestModel->createRequest(
                (int) $user['id'],
                'Yêu cầu quên mật khẩu',
                "Người dùng {$user['full_name']} ({$email}) đã gửi yêu cầu khôi phục mật khẩu."
            );

            audit_log(
                'FORGOT_PASSWORD_REQUEST',
                'Auth',
                "Người dùng gửi yêu cầu cấp lại mật khẩu: {$user['full_name']} ({$email})",
                'User',
                (string)$user['id'],
                null,
                ['email' => $email],
                (int)$user['id'],
                $user['full_name'],
                $user['role']
            );

            logError("Yêu cầu quên mật khẩu đã gửi: email={$email} ip=" . $this->clientIp(), 'INFO');

            $this->json(['success' => true, 'message' => 'Yêu cầu của bạn đã được gửi đến Quản trị viên. Vui lòng chờ phản hồi.']);
        } catch (\Throwable $e) {
            logError("Lỗi trong forgotPasswordRequest: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Có lỗi xảy ra trên máy chủ. Vui lòng thử lại sau.'], 500);
        }
    }

    // ══════════════════════════════════════════════════════════════
    // PRIVATE HELPERS
    // ══════════════════════════════════════════════════════════════

    /** Đọc POST thô, không escape HTML */
    private function rawPost(string $key, string $default = ''): string
    {
        return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
    }

    /** Redirect về dashboard đúng vai trò */
    private function redirectByRole(string $role): void
    {
        $map = [
            ROLE_ADMIN   => 'admin/dashboard',
            ROLE_MANAGER => 'manager/dashboard',
            ROLE_TEACHER => 'teacher/dashboard',
            ROLE_STUDENT => 'student/dashboard',
        ];
        $this->redirect($map[$role] ?? 'auth/login');
    }

    // ── Rate limiting (lưu trong file cache theo IP + email hash) ─────────

    private function getRateLimitFile(string $email): string
    {
        $dir = STORAGE_PATH . '/cache/rate_limit';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $ip = $this->clientIp();
        $hash = md5(strtolower(trim($email)) . '_' . $ip);
        return $dir . '/limit_' . $hash . '.json';
    }

    private function getAttemptData(string $email): array
    {
        $file = $this->getRateLimitFile($email);
        if (!file_exists($file)) {
            return ['count' => 0, 'until' => 0];
        }
        $content = @file_get_contents($file);
        $data = json_decode((string)$content, true);
        if (!is_array($data) || time() > ($data['until'] ?? 0)) {
            @unlink($file);
            return ['count' => 0, 'until' => 0];
        }
        return $data;
    }

    private function attemptCount(string $email): int
    {
        $data = $this->getAttemptData($email);
        return (int) ($data['count'] ?? 0);
    }

    private function isLockedOut(string $email): bool
    {
        return $this->attemptCount($email) >= self::MAX_ATTEMPTS;
    }

    private function lockoutMinutesLeft(string $email): int
    {
        $data = $this->getAttemptData($email);
        if (empty($data['until'])) return 0;
        return (int) ceil(($data['until'] - time()) / 60);
    }

    private function recordAttempt(string $email): void
    {
        $data = $this->getAttemptData($email);
        $data['count'] = ($data['count'] ?? 0) + 1;
        $data['until'] = time() + self::LOCKOUT_SECONDS;
        $file = $this->getRateLimitFile($email);
        @file_put_contents($file, json_encode($data), LOCK_EX);
    }

    private function clearAttempts(string $email): void
    {
        $file = $this->getRateLimitFile($email);
        if (file_exists($file)) {
            @unlink($file);
        }
    }




    /** Lấy IP client — chỉ dùng REMOTE_ADDR, không đọc header giả mạo được (chống IP Spoofing) */
    private function clientIp(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }
}