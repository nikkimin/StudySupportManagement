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
            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error', 'Tài khoản đã bị vô hiệu hóa. Liên hệ quản trị viên.');
            $this->redirect('auth/login');
        }

        // 7. Đăng nhập thành công ✅
        $this->clearAttempts($email);
        $this->session->login($user);
        $this->userModel->touchLastLogin((int) $user['id']);

        // Dọn rác token hết hạn >30 ngày, chống phình dữ liệu (Data Bloating)
        $this->userModel->deleteExpiredRememberTokens();

        // Ghi nhớ đăng nhập (remember me)
        if (!empty($_POST['remember'])) {
            $this->setRememberCookie((int) $user['id']);
        }

        $this->session->flash('success', 'Chào mừng, ' . e($user['full_name']) . '!');
        $this->redirectByRole($user['role']);
    }

    // ── POST /auth/logout ───────────────────────────────────────────
    public function logout(): void
    {
        $userId = $this->session->get('user_id');
        if ($userId) {
            $this->clearRememberCookie((int) $userId);
        }

        // Dọn rác token hết hạn khi đăng xuất
        $this->userModel->deleteExpiredRememberTokens();

        $this->session->logout();
        $this->redirect('auth/login');
    }

    // ── GET /auth/password-reset ───────────────────────────────────
    public function emailVerificationForm(): void
    {
        if ($this->session->isLoggedIn()) {
            $this->redirectByRole($this->session->get('user_role'));
        }

        $this->view('auth/email-verification', [
            'title'       => 'Quên mật khẩu',
            'csrf_token'  => $this->session->generateCsrf(),
            'isAuthPage'  => true,
        ], 'auth');
    }

    // ── POST /auth/password-reset ──────────────────────────────────
    public function verifyEmail(): void
    {
        // 1. Kiểm tra CSRF
        if (!$this->session->verifyCsrf($this->rawPost(CSRF_TOKEN_NAME))) {
            $this->session->flash('error', 'Phiên làm việc hết hạn. Vui lòng thử lại.');
            $this->redirect('auth/password-reset');
        }

        $email = strtolower(trim($this->rawPost('email')));

        // 2. Validate input
        if (!$email) {
            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error', 'Vui lòng nhập email.');
            $this->redirect('auth/password-reset');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error', 'Địa chỉ email không đúng định dạng.');
            $this->redirect('auth/password-reset');
        }

        // 3. Kiểm tra rate-limit (tối đa 5 lần xác minh trong 15 phút)
        if ($this->isEmailResetLockedOut($email)) {
            $mins = $this->emailResetLockoutMinutesLeft($email);
            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error', "Quá nhiều yêu cầu reset. Thử lại sau {$mins} phút.");
            $this->redirect('auth/password-reset');
        }

        // 4. Tìm user trong DB
        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            $this->recordEmailResetAttempt($email);
            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error', 'Email không tồn tại trong hệ thống.');
            $this->redirect('auth/password-reset');
        }

        // 5. Kiểm tra trạng thái tài khoản
        if ($user['status'] !== 'active') {
            $this->recordEmailResetAttempt($email);
            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error', 'Tài khoản đã bị vô hiệu hóa. Liên hệ quản trị viên.');
            $this->redirect('auth/password-reset');
        }

        // 6. Tạo token reset (32 byte = 64 ký tự hex)
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expiryTs = time() + 30 * 60; // 30 phút

        // 7. Lưu token vào DB
        $this->userModel->saveResetToken((int) $user['id'], $tokenHash, $expiryTs);

        // 8. Clear rate-limit khi thành công
        $this->clearEmailResetAttempts($email);

        // 9. Ghi nhật ký và redirect sang trang reset password
        logError("Reset password được yêu cầu cho email={$email} ip=" . $this->clientIp(), 'INFO');
        
        // Lưu token vào session tạm (chỉ cho lần này)
        $_SESSION['_password_reset_token'] = $token;
        $_SESSION['_password_reset_user_id'] = $user['id'];

        $this->session->flash('success', 'Email đã được xác minh. Vui lòng nhập mật khẩu mới.');
        $this->redirect("auth/reset-password/{$token}");
    }

    // ── GET /auth/reset-password/{token} ───────────────────────────
    public function resetPasswordForm(string $token = ''): void
    {
        if ($this->session->isLoggedIn()) {
            $this->redirectByRole($this->session->get('user_role'));
        }

        $token = strtolower(trim($token));

        if (!$token) {
            $this->session->flash('error', 'Token reset không hợp lệ.');
            $this->redirect('auth/password-reset');
        }

        $tokenHash = hash('sha256', $token);
        $user = $this->userModel->findByResetToken($tokenHash);

        if (!$user) {
            $this->session->flash('error', 'Liên kết đặt lại mật khẩu đã hết hạn hoặc không hợp lệ.');
            $this->redirect('auth/password-reset');
        }

        $this->view('auth/reset-password', [
            'title'       => 'Đặt lại mật khẩu',
            'csrf_token'  => $this->session->generateCsrf(),
            'token'       => $token,
            'isAuthPage'  => true,
        ], 'auth');
    }

    // ── POST /auth/reset-password ──────────────────────────────────
    public function resetPassword(): void
    {
        // 1. Kiểm tra CSRF
        if (!$this->session->verifyCsrf($this->rawPost(CSRF_TOKEN_NAME))) {
            $this->session->flash('error', 'Phiên làm việc hết hạn. Vui lòng thử lại.');
            $this->redirect('auth/password-reset');
        }

        $token = strtolower(trim($this->rawPost('token')));
        $password = $this->rawPost('password');
        $passwordConfirm = $this->rawPost('password_confirmation');

        // 2. Validate token
        if (!$token) {
            $this->session->flash('error', 'Token reset không hợp lệ.');
            $this->redirect('auth/password-reset');
        }

        $tokenHash = hash('sha256', $token);
        $user = $this->userModel->findByResetToken($tokenHash);

        if (!$user) {
            $this->session->flash('error', 'Liên kết đặt lại mật khẩu đã hết hạn hoặc không hợp lệ.');
            $this->redirect('auth/password-reset');
        }

        // 3. Validate mật khẩu
        $errors = $this->validateNewPassword($password, $passwordConfirm);
        if (!empty($errors)) {
            $this->session->flash('error', implode(' ', $errors));
            $this->redirect("auth/reset-password/{$token}");
        }

        // 4. Cập nhật mật khẩu
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $this->userModel->updatePassword((int) $user['id'], $hashedPassword);

        // 5. Xóa token reset
        $this->userModel->clearResetToken((int) $user['id']);

        // 6. Clear session data
        unset($_SESSION['_password_reset_token']);
        unset($_SESSION['_password_reset_user_id']);

        // 7. Thành công
        logError("Reset password thành công cho user_id=" . $user['id'] . " ip=" . $this->clientIp(), 'INFO');
        $this->session->flash('success', 'Mật khẩu đã được cập nhật thành công. Vui lòng đăng nhập.');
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
                $this->json(['success' => false, 'message' => 'Email không tồn tại trong hệ thống. Vui lòng liên hệ Quản trị viên.']);
                return;
            }

            // 4. Tạo yêu cầu hỗ trợ
            $this->supportRequestModel->createRequest(
                (int) $user['id'],
                'Yêu cầu quên mật khẩu',
                "Người dùng {$user['full_name']} ({$email}) đã gửi yêu cầu khôi phục mật khẩu."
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
            ROLE_TEACHER => 'teacher/dashboard',
            ROLE_STUDENT => 'student/dashboard',
        ];
        $this->redirect($map[$role] ?? 'auth/login');
    }

    // ── Rate limiting (lưu trong session theo email hash) ─────────

    private function attemptKey(string $email): string
    {
        return '_login_' . md5($email);
    }

    private function attemptCount(string $email): int
    {
        $data = $_SESSION[$this->attemptKey($email)] ?? null;
        if (!$data || time() > $data['until']) {
            unset($_SESSION[$this->attemptKey($email)]);
            return 0;
        }
        return (int) $data['count'];
    }

    private function isLockedOut(string $email): bool
    {
        return $this->attemptCount($email) >= self::MAX_ATTEMPTS;
    }

    private function lockoutMinutesLeft(string $email): int
    {
        $data = $_SESSION[$this->attemptKey($email)] ?? null;
        if (!$data) return 0;
        return (int) ceil(($data['until'] - time()) / 60);
    }

    private function recordAttempt(string $email): void
    {
        $key  = $this->attemptKey($email);
        $data = $_SESSION[$key] ?? ['count' => 0, 'until' => 0];
        $data['count']++;
        $data['until'] = time() + self::LOCKOUT_SECONDS;
        $_SESSION[$key] = $data;
    }

    private function clearAttempts(string $email): void
    {
        unset($_SESSION[$this->attemptKey($email)]);
    }

    // ── Remember me cookie ────────────────────────────────────────

    private function setRememberCookie(int $userId): void
    {
        $token = bin2hex(random_bytes(32)); // 64 ký tự ngẫu nhiên
        $expiry = time() + 30 * 24 * 3600; // 30 ngày

        // Lưu hash vào DB (không lưu token thật)
        $this->userModel->saveRememberToken($userId, hash('sha256', $token), $expiry);

        // Tự động phát hiện HTTPS, không hardcode giá trị 'secure'
        $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                 || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

        setcookie('_rm', $token, [
            'expires'  => $expiry,
            'path'     => '/',
            'secure'   => $isSecure, // Tự động bật khi HTTPS
            'httponly' => true,
            'samesite' => 'Strict', // Nâng từ Lax lên Strict, tối đa chống CSRF
        ]);
    }

    private function clearRememberCookie(int $userId): void
    {
        $this->userModel->clearRememberToken($userId);
        setcookie('_rm', '', time() - 3600, '/');
    }

    // ── Rate limiting cho email reset (lưu trong session theo email hash) ─

    private function emailResetAttemptKey(string $email): string
    {
        return '_email_reset_' . md5($email);
    }

    private function emailResetAttemptCount(string $email): int
    {
        $data = $_SESSION[$this->emailResetAttemptKey($email)] ?? null;
        if (!$data || time() > $data['until']) {
            unset($_SESSION[$this->emailResetAttemptKey($email)]);
            return 0;
        }
        return (int) $data['count'];
    }

    private function isEmailResetLockedOut(string $email): bool
    {
        return $this->emailResetAttemptCount($email) >= self::MAX_ATTEMPTS;
    }

    private function emailResetLockoutMinutesLeft(string $email): int
    {
        $data = $_SESSION[$this->emailResetAttemptKey($email)] ?? null;
        if (!$data) return 0;
        return (int) ceil(($data['until'] - time()) / 60);
    }

    private function recordEmailResetAttempt(string $email): void
    {
        $key  = $this->emailResetAttemptKey($email);
        $data = $_SESSION[$key] ?? ['count' => 0, 'until' => 0];
        $data['count']++;
        $data['until'] = time() + self::LOCKOUT_SECONDS;
        $_SESSION[$key] = $data;
    }

    private function clearEmailResetAttempts(string $email): void
    {
        unset($_SESSION[$this->emailResetAttemptKey($email)]);
    }

    // ── Validate mật khẩu mới ─────────────────────────────────────────

    private function validateNewPassword(string $password, string $passwordConfirm): array
    {
        $errors = [];

        if (empty($password) || empty($passwordConfirm)) {
            $errors[] = 'Vui lòng nhập mật khẩu và xác nhận mật khẩu.';
            return $errors;
        }

        if (strlen($password) < 8) {
            $errors[] = 'Mật khẩu phải có ít nhất 8 ký tự.';
        }

        if ($password !== $passwordConfirm) {
            $errors[] = 'Mật khẩu và xác nhận mật khẩu không khớp.';
        }

        return $errors;
    }

    /** Lấy IP client — chỉ dùng REMOTE_ADDR, không đọc header giả mạo được (chống IP Spoofing) */
    private function clientIp(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }
}