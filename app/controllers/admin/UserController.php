<?php
class UserController extends Controller
{
    private const PER_PAGE    = 15;
    private const VALID_ROLES = ['admin', 'teacher', 'student'];

    private UserModel $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN);
        $this->userModel = new UserModel();
    }

    // ── Danh sách ────────────────────────────────────────────────

    public function index(): void
    {
        $keyword    = trim($_GET['search'] ?? '');
        $role       = $_GET['role'] ?? [];
        $status     = $_GET['status'] ?? [];
        $loginTime  = (int)($_GET['login_time'] ?? 0);
        $loginUnit  = trim($_GET['login_unit'] ?? 'DAY');
        $sort       = $_GET['sort'] ?? 'id_desc';
        $page       = max(1, (int) ($_GET['page'] ?? 1));
        
        $users      = $this->userModel->getFilteredUsers($keyword, $role, $status, $loginTime, $loginUnit, $sort, $page, self::PER_PAGE);
        $total      = $this->userModel->countFiltered($keyword, $role, $status, $loginTime, $loginUnit);

        $stats      = $this->userModel->getStats();

        $this->view('admin/users/index', [
            'title'       => 'Quản lý người dùng',
            'currentUser' => $this->session->currentUser(),
            'users'       => $users,
            'stats'       => $stats,
            'search'      => $keyword,
            'role'        => $role,
            'status'      => $status,
            'loginTime'   => $loginTime,
            'loginUnit'   => $loginUnit,
            'sort'        => $sort,
            'page'        => $page,
            'perPage'     => self::PER_PAGE,
            'total'       => $total,
            'totalPages'  => (int) ceil($total / self::PER_PAGE),
        ], 'admin');
    }

    // ── Tạo mới ──────────────────────────────────────────────────

    public function create(): void
    {
        $this->view('admin/users/create', [
            'title'       => 'Thêm người dùng',
            'currentUser' => $this->session->currentUser(),
            'old'         => $_SESSION['_old_input'] ?? [],
            'errors'      => $_SESSION['_errors']    ?? [],
        ], 'admin');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function store(): void
    {
        ini_set('display_errors', 1);
        error_reporting(E_ALL);
        set_exception_handler(fn($e) => die('<pre style="color:red">'.$e->getMessage().'<br>'.$e->getFile().':'.$e->getLine().'</pre>'));
        $data     = $this->collectFormData();
        $password = $this->rawPost('password');
        $confirm  = $this->rawPost('password_confirm');
        $errors   = $this->validateUser($data, $password, $confirm);

        if (!empty($errors)) {
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('admin/users/create');
            return;
        }

        $this->userModel->create([
            'full_name'  => $data['full_name'],
            'email'      => strtolower($data['email']),
            'phone'      => $data['phone'] ?: null,
            'role'       => $data['role'],
            'status'     => $data['status'],
            'password'   => password_hash($password, PASSWORD_BCRYPT),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->session->flash('success', 'Đã tạo tài khoản "' . e($data['full_name']) . '" thành công!');
        $this->redirect('admin/users');
    }

    // ── Chỉnh sửa ────────────────────────────────────────────────

    public function edit(string $id): void
    {
        $user = $this->findUserOr404((int) $id);

        $this->view('admin/users/edit', [
            'title'       => 'Sửa người dùng',
            'currentUser' => $this->session->currentUser(),
            'user'        => $user,
            'old'         => $_SESSION['_old_input'] ?? $user,
            'errors'      => $_SESSION['_errors']    ?? [],
        ], 'admin');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function update(string $id): void
    {
        $user        = $this->findUserOr404((int) $id);
        $data        = $this->collectFormData();
        $newPassword = $this->rawPost('password');
        $confirm     = $this->rawPost('password_confirm');
        $errors      = $this->validateUser($data, $newPassword, $confirm, (int) $id);

        if ($this->requiresAdminAuth($user['role'], $data['role'])) {
            $adminPw = $this->rawPost('admin_password');
            $me      = $this->userModel->find((int) $this->session->currentUser()['id']);
            if (!$adminPw || !$me || !password_verify($adminPw, $me['password'])) {
                $errors['admin_password'] = 'Mật khẩu xác nhận không đúng.';
            }
        }

        if (!empty($errors)) {
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('admin/users/edit/' . $id);
            return;
        }

        $updateData = [
            'full_name'  => $data['full_name'],
            'email'      => strtolower($data['email']),
            'phone'      => $data['phone'] ?: null,
            'role'       => $data['role'],
            'status'     => $data['status'],
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($newPassword !== '') {
            $updateData['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $this->userModel->update((int) $id, $updateData);
        $this->session->flash('success', 'Đã cập nhật tài khoản "' . e($data['full_name']) . '".');
        $this->redirect('admin/users');
    }

    // ── Bật/tắt trạng thái ───────────────────────────────────────

    public function toggleStatus(string $id): void
    {
        $user = $this->findUserOr404((int) $id);

        if ((int) $id === (int) $this->session->currentUser()['id']) {
            $this->session->flash('error', 'Không thể thay đổi trạng thái tài khoản của chính mình.');
            $this->redirect('admin/users');
            return;
        }

        $newStatus = $user['status'] === 'active' ? 'inactive' : 'active';
        $this->userModel->update((int) $id, [
            'status'     => $newStatus,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $label = $newStatus === 'active' ? 'kích hoạt' : 'vô hiệu hóa';
        $this->session->flash('success', 'Đã ' . $label . ' tài khoản "' . e($user['full_name']) . '".');
        $this->redirect('admin/users');
    }

    // ── Xóa ──────────────────────────────────────────────────────

    public function destroy(string $id): void
    {
        $user    = $this->findUserOr404((int) $id);
        $current = $this->session->currentUser();

        if ((int) $current['id'] === (int) $id) {
            $this->session->flash('error', 'Không thể xóa tài khoản đang đăng nhập.');
            $this->redirect('admin/users');
            return;
        }

        if ($user['role'] === ROLE_ADMIN) {
            $adminPw = $this->rawPost('admin_password');
            $me      = $this->userModel->find((int) $current['id']);
            if (!$adminPw || !$me || !password_verify($adminPw, $me['password'])) {
                $this->session->flash('error', 'Mật khẩu xác nhận không đúng. Không thể xóa.');
                $this->redirect('admin/users');
                return;
            }
        }

        $this->userModel->delete((int) $id);
        $this->session->flash('success', 'Đã xóa tài khoản "' . e($user['full_name']) . '".');
        $this->redirect('admin/users');
    }

    // ── Helpers ──────────────────────────────────────────────────

    private function collectFormData(): array
    {
        return [
            'full_name' => trim($this->input('full_name', '')),
            'email'     => trim($this->input('email', '')),
            'phone'     => trim($this->input('phone', '')),
            'role'      => $this->input('role', ROLE_STUDENT),
            'status'    => $this->input('status', 'active'),
        ];
    }

    private function rawPost(string $key, string $default = ''): string
    {
        return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
    }

    private function validateUser(
        array  $data,
        string $password,
        string $confirm,
        int    $excludeId = 0
    ): array {
        $errors = [];

        if (mb_strlen($data['full_name']) < 2) {
            $errors['full_name'] = 'Họ tên phải có ít nhất 2 ký tự.';
        }

        if (!$data['email']) {
            $errors['email'] = 'Email không được để trống.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không đúng định dạng.';
        } else {
            $existing = $this->userModel->findByEmail($data['email']);
            if ($existing && (int) $existing['id'] !== $excludeId) {
                $errors['email'] = 'Email này đã được sử dụng.';
            }
        }

        if ($data['phone'] !== '' && !preg_match('/^0\d{9}$/', preg_replace('/\D/', '', $data['phone']))) {
            $errors['phone'] = 'Số điện thoại không hợp lệ (VD: 0912345678).';
        }

        if (!in_array($data['role'], self::VALID_ROLES, true)) {
            $errors['role'] = 'Vai trò không hợp lệ.';
        }

        if (!in_array($data['status'], ['active', 'inactive'], true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }

        if ($excludeId === 0 || $password !== '') {
            if (strlen($password) < 6) {
                $errors['password'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
            } elseif ($password !== $confirm) {
                $errors['password_confirm'] = 'Mật khẩu xác nhận không khớp.';
            }
        }

        return $errors;
    }

    private function requiresAdminAuth(string $currentRole, string $newRole): bool
    {
        return $currentRole === ROLE_ADMIN || $newRole === ROLE_ADMIN;
    }

    private function findUserOr404(int $id): array
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            $this->session->flash('error', 'Người dùng không tồn tại.');
            $this->redirect('admin/users');
            exit;
        }
        return $user;
    }
}
