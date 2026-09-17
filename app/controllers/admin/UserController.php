<?php
class UserController extends Controller
{
    private const PER_PAGE    = 15;
    private const VALID_ROLES = ['admin', 'teacher', 'student', 'manager'];

    private UserModel $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->userModel = new UserModel();
    }

    // ── Danh sách ────────────────────────────────────────────────

    public function index(): void
    {
        $this->redirect('admin/users/students');
    }

    public function students(): void
    {
        $keyword    = trim($_GET['search'] ?? '');
        $status     = $_GET['status'] ?? [];
        $gender     = $_GET['gender'] ?? [];
        $address    = trim($_GET['address'] ?? '');
        if (isset($_GET['address_enabled']) && $address === '') $address = 'empty';
        
        $birthDate  = trim($_GET['birth_date'] ?? '');
        if (isset($_GET['birth_date_enabled']) && $birthDate === '') $birthDate = 'empty';
        $loginTime  = (int)($_GET['login_time'] ?? 0);
        $loginUnit  = trim($_GET['login_unit'] ?? 'DAY');
        $sort       = $_GET['sort'] ?? 'id_desc';
        $page       = max(1, (int) ($_GET['page'] ?? 1));
        
        $role       = 'student';
        
        $users      = $this->userModel->getFilteredUsers($keyword, $role, $status, $loginTime, $loginUnit, $sort, $page, self::PER_PAGE, $gender, $address, $birthDate);
        $total      = $this->userModel->countFiltered($keyword, $role, $status, $loginTime, $loginUnit, $gender, $address, $birthDate);

        $this->view('admin/users/students', [
            'title'       => 'Danh sách học viên',
            'currentUser' => $this->session->currentUser(),
            'users'       => $users,
            'search'      => $keyword,
            'status'      => $status,
            'gender'      => $gender,
            'address'     => $address,
            'birthDate'   => $birthDate,
            'loginTime'   => $loginTime,
            'loginUnit'   => $loginUnit,
            'sort'        => $sort,
            'page'        => $page,
            'perPage'     => self::PER_PAGE,
            'total'       => $total,
            'totalPages'  => (int) ceil($total / self::PER_PAGE),
        ], 'admin');
    }


    public function staff(): void
    {
        $keyword    = trim($_GET['search'] ?? '');
        $role       = $_GET['role'] ?? ['admin', 'teacher', 'manager'];
        $status     = $_GET['status'] ?? [];
        $gender     = $_GET['gender'] ?? [];
        $address    = trim($_GET['address'] ?? '');
        if (isset($_GET['address_enabled']) && $address === '') $address = 'empty';
        $loginTime  = (int)($_GET['login_time'] ?? 0);
        $loginUnit  = trim($_GET['login_unit'] ?? 'DAY');
        $sort       = $_GET['sort'] ?? 'id_desc';
        $page       = max(1, (int) ($_GET['page'] ?? 1));
        
        // Ensure role is only admin, teacher, or manager
        if (is_array($role)) {
            $role = array_intersect($role, ['admin', 'teacher', 'manager']);
            if (empty($role)) $role = ['admin', 'teacher', 'manager'];
        } elseif (!in_array($role, ['admin', 'teacher', 'manager'])) {
            $role = ['admin', 'teacher', 'manager'];
        }

        $users      = $this->userModel->getFilteredUsers($keyword, $role, $status, $loginTime, $loginUnit, $sort, $page, self::PER_PAGE, $gender, $address);
        $total      = $this->userModel->countFiltered($keyword, $role, $status, $loginTime, $loginUnit, $gender, $address);

        $this->view('admin/users/staff', [
            'title'       => 'Danh sách nhân viên',
            'currentUser' => $this->session->currentUser(),
            'users'       => $users,
            'search'      => $keyword,
            'role'        => $role,
            'status'      => $status,
            'gender'      => $gender,
            'address'     => $address,
            'loginTime'   => $loginTime,
            'loginUnit'   => $loginUnit,
            'sort'        => $sort,
            'page'        => $page,
            'perPage'     => self::PER_PAGE,
            'total'       => $total,
            'totalPages'  => (int) ceil($total / self::PER_PAGE),
        ], 'admin');
    }

    public function quickAddStudent(): void
    {
        $this->requireRole(ROLE_ADMIN);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/users/students');
            return;
        }
        $users = $this->rawPost('users');
        if (!is_array($users) || empty($users)) {
            $this->session->flash('error', 'Dữ liệu không hợp lệ.');
            $this->redirect('admin/users/students');
            return;
        }

        $successCount = 0;
        $errorCount = 0;

        foreach ($users as $u) {
            $name = trim($u['name'] ?? '');
            $email = trim($u['email'] ?? '');
            $password = trim($u['password'] ?? '') ?: '123456';

            if (!$name || !$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errorCount++;
                continue;
            }

            if ($this->userModel->findByEmail($email)) {
                $errorCount++;
                continue;
            }

            $newId = $this->userModel->create([
                'full_name'  => $name,
                'email'      => strtolower($email),
                'role'       => 'student',
                'status'     => 'active',
                'password'   => password_hash($password, PASSWORD_BCRYPT),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $successCount++;

            audit_log(
                'USER_CREATE',
                'User',
                "Thêm nhanh học viên: {$name} ({$email})",
                'User',
                (string)$newId,
                null,
                ['full_name' => $name, 'email' => $email, 'role' => 'student']
            );
        }

        if ($successCount > 0) {
            $msg = "Đã thêm thành công $successCount học viên.";
            if ($errorCount > 0) $msg .= " (Bỏ qua $errorCount dòng lỗi/trùng email).";
            $this->session->flash('success', $msg);
        } else {
            $this->session->flash('error', 'Không thể thêm học viên nào (lỗi dữ liệu hoặc trùng email).');
        }

        $this->redirect('admin/users/students');
    }

    public function quickAddStaff(): void
    {
        $this->requireRole(ROLE_ADMIN);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/users/staff');
            return;
        }
        $users = $this->rawPost('users');
        if (!is_array($users) || empty($users)) {
            $this->session->flash('error', 'Dữ liệu không hợp lệ.');
            $this->redirect('admin/users/staff');
            return;
        }

        $successCount = 0;
        $errorCount = 0;

        foreach ($users as $u) {
            $name = trim($u['name'] ?? '');
            $email = trim($u['email'] ?? '');
            $role = trim($u['role'] ?? 'teacher');
            $password = trim($u['password'] ?? '') ?: '123456';

            if (!$name || !$email || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($role, ['admin', 'teacher', 'manager'])) {
                $errorCount++;
                continue;
            }

            if ($this->userModel->findByEmail($email)) {
                $errorCount++;
                continue;
            }

            $newId = $this->userModel->create([
                'full_name'  => $name,
                'email'      => strtolower($email),
                'role'       => $role,
                'status'     => 'active',
                'password'   => password_hash($password, PASSWORD_BCRYPT),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $successCount++;

            audit_log(
                'USER_CREATE',
                'User',
                "Thêm nhanh nhân viên: {$name} ({$email}) - Vai trò: {$role}",
                'User',
                (string)$newId,
                null,
                ['full_name' => $name, 'email' => $email, 'role' => $role]
            );
        }

        if ($successCount > 0) {
            $msg = "Đã thêm thành công $successCount nhân viên.";
            if ($errorCount > 0) $msg .= " (Bỏ qua $errorCount dòng lỗi/trùng email).";
            $this->session->flash('success', $msg);
        } else {
            $this->session->flash('error', 'Không thể thêm nhân viên nào (lỗi dữ liệu hoặc trùng email).');
        }

        $this->redirect('admin/users/staff');
    }

    // ── Tạo mới ──────────────────────────────────────────────────

    public function create(): void
    {
        $this->requireRole(ROLE_ADMIN);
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
        $this->requireRole(ROLE_ADMIN);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/users/create');
            return;
        }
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

        $avatarPath = null;
        if (!empty($_FILES['avatar']['tmp_name'])) {
            $result = $this->uploadAvatar($_FILES['avatar']);
            if ($result['error']) {
                $errors['avatar'] = $result['error'];
                $_SESSION['_errors']    = $errors;
                $_SESSION['_old_input'] = $data;
                $this->redirect('admin/users/create');
                return;
            }
            $avatarPath = $result['path'];
        } elseif (!empty($_POST['avatar_preset'])) {
            $preset = trim($_POST['avatar_preset']);
            $cleanPreset = ltrim(urldecode($preset), '/');
            if (str_starts_with($cleanPreset, 'library_images/profile_pic/') && file_exists(BASE_PATH . '/public/' . $cleanPreset)) {
                $avatarPath = $cleanPreset;
            }
        }

        $newUserId = $this->userModel->create([
            'full_name'   => $data['full_name'],
            'email'       => strtolower($data['email']),
            'phone'       => $data['phone'] ?: null,
            'gender'      => $data['gender'] ?: null,
            'birth_date'  => $data['birth_date'] ?: null,
            'address'     => $data['address'] ?: null,
            'role'           => $data['role'],
            'status'         => $data['status'],
            'identity_card'  => $data['identity_card'] ?: null,
            'parent_phone'   => $data['parent_phone'] ?: null,
            'entry_score'    => $data['entry_score'] ?: null,
            'current_score'  => $data['current_score'] ?: null,
            'school_name'    => $data['school_name'] ?: null,
            'study_goal'     => $data['study_goal'] ?: null,
            'experience_years'=> $data['experience_years'] !== '' ? (int)$data['experience_years'] : null,
            'certificates'   => $data['certificates'] ?: null,
            'specialization' => $data['specialization'] ?: null,
            'password'       => password_hash($password, PASSWORD_BCRYPT),
            'avatar'         => $avatarPath,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        audit_log(
            'USER_CREATE',
            'User',
            "Tạo mới người dùng: {$data['full_name']} ({$data['email']}) - Vai trò: {$data['role']}",
            'User',
            (string)$newUserId,
            null,
            $data
        );

        $this->session->flash('success', 'Đã tạo tài khoản "' . e($data['full_name']) . '" thành công!');

        if (in_array($data['role'], ['admin', 'teacher', 'manager'])) {
            $this->redirect('admin/users/staff');
        } else {
            $this->redirect('admin/users/students');
        }
    }

    // ── Chỉnh sửa ────────────────────────────────────────────────

    public function edit(string $id): void
    {
        $currentRole = $this->session->get('user_role');
        $isViewMode  = ($_GET['view'] ?? '') === '1' || $currentRole === ROLE_MANAGER;
        $this->requireRole(...($isViewMode ? [ROLE_ADMIN, ROLE_MANAGER] : [ROLE_ADMIN]));
        $user = $this->findUserOr404((int) $id);

        $this->view('admin/users/edit', [
            'title'       => $isViewMode ? 'Xem người dùng' : 'Sửa người dùng',
            'currentUser' => $this->session->currentUser(),
            'user'        => $user,
            'old'         => $_SESSION['_old_input'] ?? $user,
            'errors'      => $_SESSION['_errors']    ?? [],
            'isViewMode'  => $isViewMode,
        ], 'admin');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function update(string $id): void
    {
        $this->requireRole(ROLE_ADMIN);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/users/edit/' . $id);
            return;
        }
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

        $user = $this->userModel->find((int)$id);
        $avatarPath = $user['avatar'] ?? null;
        if (!empty($_FILES['avatar']['tmp_name'])) {
            $result = $this->uploadAvatar($_FILES['avatar']);
            if ($result['error']) {
                $errors['avatar'] = $result['error'];
                $_SESSION['_errors']    = $errors;
                $_SESSION['_old_input'] = $data;
                $this->redirect('admin/users/edit/' . $id);
                return;
            }
            // Xóa avatar cũ nếu là file uploaded
            if ($avatarPath && str_starts_with($avatarPath, 'uploads/')) {
                $oldFile = BASE_PATH . '/public/' . $avatarPath;
                if (file_exists($oldFile)) @unlink($oldFile);
            }
            $avatarPath = $result['path'];
        } elseif (!empty($_POST['avatar_preset'])) {
            $preset = trim($_POST['avatar_preset']);
            $cleanPreset = ltrim(urldecode($preset), '/');
            if (str_starts_with($cleanPreset, 'library_images/profile_pic/') && file_exists(BASE_PATH . '/public/' . $cleanPreset)) {
                if ($avatarPath && str_starts_with($avatarPath, 'uploads/')) {
                    $oldFile = BASE_PATH . '/public/' . $avatarPath;
                    if (file_exists($oldFile)) @unlink($oldFile);
                }
                $avatarPath = $cleanPreset;
            }
        }

        $updateData = [
            'full_name'   => $data['full_name'],
            'email'       => strtolower($data['email']),
            'phone'       => $data['phone'] ?: null,
            'gender'      => $data['gender'] ?: null,
            'birth_date'  => $data['birth_date'] ?: null,
            'address'     => $data['address'] ?: null,
            'role'           => $data['role'],
            'status'         => $data['status'],
            'identity_card'  => $data['identity_card'] ?: null,
            'parent_phone'   => $data['parent_phone'] ?: null,
            'school_name'    => $data['school_name'] ?: null,
            'study_goal'     => $data['study_goal'] ?: null,
            'experience_years'=> $data['experience_years'] !== '' ? (int)$data['experience_years'] : null,
            'certificates'   => $data['certificates'] ?: null,
            'specialization' => $data['specialization'] ?: null,
            'avatar'         => $avatarPath,
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        if ($newPassword !== '') {
            $updateData['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $diff = AuditLogger::diff($user, $updateData);

        $this->userModel->update((int) $id, $updateData);

        // Nếu admin sửa chính tài khoản của mình, đồng bộ session ngay lập tức
        if ((int)$id === (int)$this->session->get('user_id')) {
            Session::refreshUser([
                'full_name' => $data['full_name'],
                'email'     => strtolower($data['email']),
                'role'      => $data['role'],
                'avatar'    => $avatarPath,
            ]);
        }

        if (($data['role'] ?? '') === ROLE_STUDENT || ($data['role'] ?? '') === 'student') {
            require_once __DIR__ . '/../../models/EnrollmentModel.php';
            (new EnrollmentModel())->ensureDefaultEnrollment((int)$id);
        }

        audit_log(
            'USER_UPDATE',
            'User',
            "Cập nhật thông tin người dùng: {$data['full_name']} (ID: {$id})",
            'User',
            (string)$id,
            $diff['old'],
            $diff['new']
        );

        $this->session->flash('success', 'Đã cập nhật tài khoản "' . e($data['full_name']) . '".');
        $this->redirect(in_array($user['role'], ['admin', 'teacher', 'manager'], true)
            ? 'admin/users/staff'
            : 'admin/users/students');
    }

    // ── Bật/tắt trạng thái ───────────────────────────────────────

    public function toggleStatus(string $id): void
    {
        $this->requireRole(ROLE_ADMIN);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/users');
            return;
        }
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

        $label = $newStatus === 'active' ? 'kích hoạt (Mở khóa)' : 'vô hiệu hóa (Khóa)';

        audit_log(
            'USER_TOGGLE_STATUS',
            'User',
            "Thay đổi trạng thái tài khoản {$user['full_name']} thành {$label}",
            'User',
            (string)$id,
            ['status' => $user['status']],
            ['status' => $newStatus]
        );

        $this->session->flash('success', 'Đã ' . $label . ' tài khoản "' . e($user['full_name']) . '".');
        $this->redirect(in_array($user['role'], ['admin', 'teacher', 'manager'], true)
            ? 'admin/users/staff'
            : 'admin/users/students');
    }

    // ── Xóa ──────────────────────────────────────────────────────

    public function destroy(string $id): void
    {
        $this->requireRole(ROLE_ADMIN);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/users');
            return;
        }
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

        audit_log(
            'USER_DELETE',
            'User',
            "Xóa tài khoản người dùng: {$user['full_name']} ({$user['email']}) - Vai trò: {$user['role']}",
            'User',
            (string)$id,
            ['full_name' => $user['full_name'], 'email' => $user['email'], 'role' => $user['role']],
            null
        );

        $this->userModel->delete((int) $id);
        $this->session->flash('success', 'Đã xóa tài khoản "' . e($user['full_name']) . '".');
        $this->redirect($user['role'] === ROLE_STUDENT ? 'admin/users/students' : 'admin/users/staff');
    }

    // ── Helpers ──────────────────────────────────────────────────

    private function collectFormData(): array
    {
        return [
            'full_name'   => trim($this->input('full_name', '')),
            'email'       => trim($this->input('email', '')),
            'phone'       => trim($this->input('phone', '')),
            'gender'      => trim($this->input('gender', '')),
            'birth_date'  => trim($this->input('birth_date', '')),
            'address'     => trim($this->input('address', '')),
            'role'           => $this->input('role', ROLE_STUDENT),
            'status'         => $this->input('status', 'active'),
            'identity_card'  => trim($this->input('identity_card', '')),
            'parent_phone'   => trim($this->input('parent_phone', '')),
            'entry_score'    => trim($this->input('entry_score', '')),
            'current_score'  => trim($this->input('current_score', '')),
            'school_name'    => trim($this->input('school_name', '')),
            'study_goal'     => trim($this->input('study_goal', '')),
            'experience_years'=> trim($this->input('experience_years', '')),
            'certificates'   => trim($this->input('certificates', '')),
            'specialization' => trim($this->input('specialization', '')),
        ];
    }

    private function rawPost(string $key, mixed $default = ''): mixed
    {
        $value = $_POST[$key] ?? $default;
        return is_string($value) ? trim($value) : $value;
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
            $this->redirect('admin/users/students');
            return [];
        }
        return $user;
    }

    private function uploadAvatar(array $file): array
    {
        $allowed   = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize   = 3 * 1024 * 1024; // 3MB
        $uploadDir = BASE_PATH . '/public/uploads/avatars/';

        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'Lỗi khi tải file lên.', 'path' => null];
        }
        if ($file['size'] > $maxSize) {
            return ['error' => 'Ảnh không được vượt quá 3MB.', 'path' => null];
        }

        $mime = mime_content_type($file['tmp_name']);
        if (!in_array($mime, $allowed)) {
            return ['error' => 'Chỉ chấp nhận ảnh JPG, PNG, GIF, WEBP.', 'path' => null];
        }

        $extMap = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
        ];
        $ext = $extMap[$mime] ?? 'jpg';
        $filename = 'avatar_' . uniqid() . '_' . time() . '.' . $ext;
        $destPath = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return ['error' => 'Không thể lưu file. Vui lòng thử lại.', 'path' => null];
        }

        return ['error' => null, 'path' => 'uploads/avatars/' . $filename];
    }
}
