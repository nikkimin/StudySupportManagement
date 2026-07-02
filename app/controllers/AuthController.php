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

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
    }

    // ── GET /auth/login ────────────────────────────────────────────
    public function loginForm(): void
    {
        if ($this->session->isLoggedIn()) {//nếu đã đăng nhập thì chuyển hướng về dashboard đúng vai trò
            $this->redirectByRole($this->session->get('user_role'));
        }

        // Gọi BillboardModel để lấy danh sách ảnh slider chạy nền/bên cạnh trang login
        $billboardModel = new BillboardModel();
        $billboards = $billboardModel->getAllSorted();

        $this->view('auth/login', [//hiển thị form đăng nhập
            'title'      => 'Đăng nhập',
            'csrf_token' => $this->session->generateCsrf(),//tạo token CSRF mới cho form
            'billboards' => $billboards, // Truyền biến này sang giao diện view login
        ], 'auth');
    }

    // ── POST /auth/login ───────────────────────────────────────────
    public function login(): void
    {
        // 1. Kiểm tra CSRF
        if (!$this->session->verifyCsrf($this->rawPost(CSRF_TOKEN_NAME))) {//nếu token CSRF không hợp lệ, coi như phiên làm việc đã bị tấn công hoặc hết hạn
            $this->session->flash('error', 'Phiên làm việc hết hạn. Vui lòng thử lại.');
            $this->redirect('auth/login');
        }

        $email    = strtolower(trim($this->rawPost('email')));//lấy email và chuẩn hóa (thường dùng rawPost để tránh escape HTML, sẽ xử lý sau)
        $password = $this->rawPost('password'); // KHÔNG htmlspecialchars — dùng rawPost

        // 2. Validate input
        if (!$email || !$password) {//nếu thiếu email hoặc mật khẩu, trả về lỗi
            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error', 'Vui lòng nhập đầy đủ email và mật khẩu.');
            $this->redirect('auth/login');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {//nếu email không đúng định dạng, trả về lỗi
            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error', 'Địa chỉ email không đúng định dạng.');
            $this->redirect('auth/login');
        }

        // 3. Kiểm tra rate-limit
        if ($this->isLockedOut($email)) {//nếu tài khoản đang bị tạm khóa do nhập sai quá nhiều lần, trả về lỗi và thông báo thời gian còn lại
            $mins = $this->lockoutMinutesLeft($email);
            $this->session->flashOld(['email' => $email]);
            $this->session->flash('error', "Tài khoản bị tạm khóa do nhập sai quá nhiều lần. Thử lại sau {$mins} phút.");
            $this->redirect('auth/login');
        }

        // 4. Tìm user trong DB
        $user = $this->userModel->findByEmail($email);

        // 5. Xác thực mật khẩu bcrypt ✅
        if (!$user || !password_verify($password, $user['password'])) {//nếu không tìm thấy user hoặc mật khẩu không khớp, ghi nhận lần thử và trả về lỗi
            $this->recordAttempt($email);
            $left = self::MAX_ATTEMPTS - $this->attemptCount($email);//tính số lần thử còn lại trước khi bị khóa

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
        if ($user['status'] !== 'active') {//nếu tài khoản không ở trạng thái active, trả về lỗi
            $this->session->flashOld(['email' => $email]);//giữ lại email đã nhập để người dùng không phải gõ lại
            $this->session->flash('error', 'Tài khoản đã bị vô hiệu hóa. Liên hệ quản trị viên.');
            $this->redirect('auth/login');
        }

        // 7. Đăng nhập thành công ✅
        $this->clearAttempts($email);//xóa dữ liệu lần thử khỏi session khi đăng nhập thành công
        $this->session->login($user);
        $this->userModel->touchLastLogin((int) $user['id']);//cập nhật thời gian đăng nhập cuối vào DB

        // Ghi nhớ đăng nhập (remember me)
        if (!empty($_POST['remember'])) {
            $this->setRememberCookie((int) $user['id']);
        }

        $this->session->flash('success', 'Chào mừng, ' . e($user['full_name']) . '!');
        $this->redirectByRole($user['role']);
    }

    // ── GET /auth/logout ───────────────────────────────────────────
    public function logout(): void
    {
        $userId = $this->session->get('user_id');
        if ($userId) {
            $this->clearRememberCookie((int) $userId);//xóa token nhớ đăng nhập khi đăng xuất
        }
        $this->session->logout();
        $this->redirect('auth/login');
    }

    // ══════════════════════════════════════════════════════════════
    // PRIVATE HELPERS
    // ══════════════════════════════════════════════════════════════

    /**
     * Đọc POST thô — KHÔNG escape HTML.
     * Dùng cho password và dữ liệu cần hash/verify.
     */
    private function rawPost(string $key, string $default = ''): string
    {
        return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;//lấy giá trị POST thô, nếu không tồn tại thì trả về giá trị mặc định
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
        return '_login_' . md5($email);//tạo khóa session để lưu dữ liệu lần thử dựa trên hash của email, tránh lưu email thô trong session
    }

    private function attemptCount(string $email): int//lấy số lần thử hiện tại từ session, nếu không tồn tại hoặc đã hết thời gian khóa thì trả về 0
    {
        $data = $_SESSION[$this->attemptKey($email)] ?? null;//lấy dữ liệu lần thử từ session, nếu không tồn tại thì trả về null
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
        return (int) ceil(($data['until'] - time()) / 60);//tính số phút còn lại trước khi hết thời gian khóa, làm tròn lên
    }

    private function recordAttempt(string $email): void//ghi nhận một lần thử đăng nhập sai vào session, tăng số lần thử và cập nhật thời gian hết hạn khóa
    {
        $key  = $this->attemptKey($email);
        $data = $_SESSION[$key] ?? ['count' => 0, 'until' => 0];
        $data['count']++;
        $data['until'] = time() + self::LOCKOUT_SECONDS;
        $_SESSION[$key] = $data;
    }

    private function clearAttempts(string $email): void
    {
        unset($_SESSION[$this->attemptKey($email)]);//xóa dữ liệu lần thử khỏi session khi đăng nhập thành công hoặc khi hết thời gian khóa
    }

    // ── Remember me cookie ────────────────────────────────────────

    private function setRememberCookie(int $userId): void//tạo token nhớ đăng nhập và lưu hash vào DB, sau đó đặt cookie cho client
    {
        $token = bin2hex(random_bytes(32)); // 64 ký tự ngẫu nhiên
        $expiry = time() + 30 * 24 * 3600; // 30 ngày

        // Lưu hash vào DB (không lưu token thật)
        $this->userModel->saveRememberToken($userId, hash('sha256', $token), $expiry);

        setcookie('_rm', $token, [
            'expires'  => $expiry,
            'path'     => '/',
            'secure'   => false,   // đổi true khi deploy HTTPS
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    private function clearRememberCookie(int $userId): void//xóa token nhớ đăng nhập khỏi DB và cookie
    {
        $this->userModel->clearRememberToken($userId);
        setcookie('_rm', '', time() - 3600, '/');
    }

    /** Lấy IP client (xử lý proxy) */
    private function clientIp(): string
    {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR']
            ?? $_SERVER['HTTP_CLIENT_IP']
            ?? $_SERVER['REMOTE_ADDR']
            ?? 'unknown';
        return trim(explode(',', $ip)[0]);
    }
}