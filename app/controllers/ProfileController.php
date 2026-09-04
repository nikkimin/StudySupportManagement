<?php
/**
 * ProfileController — Trang cá nhân (dùng chung cho admin/teacher/student)
 *
 * GET  profile           → index()   : Hiển thị + form chỉnh sửa
 * POST profile/update    → update()  : Cập nhật thông tin cơ bản + avatar
 * POST profile/password  → changePassword() : Đổi mật khẩu
 */
class ProfileController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
        $this->userModel = new UserModel();
    }

    // ── Hiển thị profile ─────────────────────────────────────────

    public function index(): void
    {
        $userId = (int) $this->session->get('user_id');
        $user   = $this->userModel->find($userId);

        if (!$user) {
            $this->redirect('auth/logout');
            return;
        }

        // Xác định layout theo role
        $layout = match($user['role']) {
            'teacher' => 'teacher',
            'student' => 'student',
            default   => 'admin',
        };

        $this->view('profile/index', [
            'title'       => 'Hồ sơ cá nhân',
            'currentUser' => $user,
            'user'        => $user,
            'errors'      => $_SESSION['_errors']    ?? [],
            'old'         => $_SESSION['_old_input'] ?? $user,
        ], $layout);
        unset($_SESSION['_errors'], $_SESSION['_old_input']);

        audit_log(
            'VIEW_PROFILE',
            'Profile',
            "Xem trang thông tin cá nhân: {$user['full_name']}",
            'User',
            (string)$userId,
            null,
            null,
            $userId,
            $user['full_name'],
            $user['role']
        );
    }

    // ── Cập nhật thông tin ────────────────────────────────────────

    public function update(): void
    {
        $userId = (int) $this->session->get('user_id');
        $user   = $this->userModel->find($userId);

        $fullName   = trim($this->input('full_name', ''));
        $phone      = trim($this->input('phone', ''));
        $address    = trim($this->input('address', ''));
        $gender     = trim($this->input('gender', ''));
        $birthDate  = trim($this->input('birth_date', ''));
        $errors     = [];

        if (mb_strlen($fullName) < 2) {
            $errors['full_name'] = 'Họ tên phải có ít nhất 2 ký tự.';
        }

        if ($phone !== '') {
            $phoneClean = preg_replace('/\D/', '', $phone);
            if (strlen($phoneClean) !== 10 || $phoneClean[0] !== '0') {
                $errors['phone'] = 'Số điện thoại phải đủ 10 chữ số, bắt đầu bằng 0.';
            }
        }

        if ($birthDate !== '') {
            $d = DateTime::createFromFormat('Y-m-d', $birthDate);
            if (!$d || $d->format('Y-m-d') !== $birthDate) {
                $errors['birth_date'] = 'Ngày sinh không hợp lệ.';
            }
        }

        // Xử lý upload avatar
        $avatarPath = $user['avatar'] ?? null;
        if (!empty($_FILES['avatar']['tmp_name'])) {
            $result = $this->uploadAvatar($_FILES['avatar'], $userId);
            if ($result['error']) {
                $errors['avatar'] = $result['error'];
            } else {
                // Xóa avatar cũ nếu có
                if ($avatarPath) {
                    $oldFile = BASE_PATH . '/public/' . $avatarPath;
                    if (file_exists($oldFile)) @unlink($oldFile);
                }
                $avatarPath = $result['path'];
            }
        }

        if (!empty($errors)) {
            $_SESSION['_errors']    = $errors;
            $_SESSION['_old_input'] = [
                'full_name'   => $fullName,
                'phone'       => $phone,
                'address'     => $address,
                'gender'      => $gender,
                'birth_date'  => $birthDate,
            ];
            $this->session->flash('error', 'Vui lòng kiểm tra lại thông tin.');
            $this->redirect('profile');
            return;
        }

        $newData = [
            'full_name'   => $fullName,
            'phone'       => $phone ?: null,
            'address'     => $address ?: null,
            'gender'      => $gender ?: null,
            'birth_date'  => $birthDate ?: null,
            'avatar'      => $avatarPath,
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        $diff = AuditLogger::diff($user, $newData);

        $this->userModel->update($userId, $newData);

        // Cập nhật session
        $this->session->set('user_name', $fullName);

        audit_log(
            'UPDATE_PROFILE',
            'Profile',
            "Cập nhật thông tin cá nhân: {$fullName}",
            'User',
            (string)$userId,
            $diff['old'],
            $diff['new'],
            $userId,
            $fullName,
            $user['role']
        );

        $this->session->flash('success', 'Đã cập nhật hồ sơ thành công!');
        $this->redirect('profile');
    }

    // ── Cập nhật riêng ảnh đại diện ──────────────────────────────

    public function updateAvatar(): void
    {
        $userId = (int) $this->session->get('user_id');
        $user   = $this->userModel->find($userId);

        if (!$user) {
            $this->redirect('auth/logout');
            return;
        }

        if (empty($_FILES['avatar']['tmp_name'])) {
            $this->session->flash('error', 'Vui lòng chọn ảnh đại diện mới.');
            $this->redirect('profile');
            return;
        }

        $result = $this->uploadAvatar($_FILES['avatar'], $userId);
        if ($result['error']) {
            $_SESSION['_errors'] = ['avatar' => $result['error']];
            $this->session->flash('error', $result['error']);
            $this->redirect('profile');
            return;
        }

        // Xóa avatar cũ nếu có
        if (!empty($user['avatar'])) {
            $oldFile = BASE_PATH . '/public/' . $user['avatar'];
            if (file_exists($oldFile)) @unlink($oldFile);
        }

        $this->userModel->updateAvatar($userId, $result['path']);

        audit_log(
            'UPDATE_AVATAR',
            'Profile',
            "Thay đổi ảnh đại diện tài khoản: {$user['full_name']}",
            'User',
            (string)$userId,
            ['avatar' => $user['avatar'] ?? null],
            ['avatar' => $result['path']],
            $userId,
            $user['full_name'],
            $user['role']
        );

        $this->session->flash('success', 'Đã cập nhật ảnh đại diện thành công!');
        $this->redirect('profile');
    }

    // ── Đổi mật khẩu ─────────────────────────────────────────────

    public function changePassword(): void
    {
        $userId = (int) $this->session->get('user_id');
        $user   = $this->userModel->find($userId);

        $current = isset($_POST['current_password']) ? trim($_POST['current_password']) : '';
        $new     = isset($_POST['new_password'])     ? trim($_POST['new_password'])     : '';
        $confirm = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';
        $errors  = [];

        if (!$current) {
            $errors['current_password'] = 'Vui lòng nhập mật khẩu hiện tại.';
        } elseif (!password_verify($current, $user['password'])) {
            $errors['current_password'] = 'Mật khẩu hiện tại không đúng.';
        }

        if (strlen($new) < 6) {
            $errors['new_password'] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
        } elseif ($new !== $confirm) {
            $errors['confirm_password'] = 'Mật khẩu xác nhận không khớp.';
        }

        if (!empty($errors)) {
            $_SESSION['_errors'] = $errors;
            $this->session->flash('error', 'Không thể đổi mật khẩu. Vui lòng kiểm tra lại.');
            $this->redirect('profile');
            return;
        }

        $this->userModel->updatePassword($userId, password_hash($new, PASSWORD_BCRYPT));

        audit_log(
            'CHANGE_PASSWORD',
            'Profile',
            "Người dùng tự đổi mật khẩu: {$user['full_name']}",
            'User',
            (string)$userId,
            null,
            null,
            $userId,
            $user['full_name'],
            $user['role']
        );

        $this->session->flash('success', 'Đã đổi mật khẩu thành công!');
        $this->redirect('profile');
    }

    // ── Helper: Upload avatar ─────────────────────────────────────

    private function uploadAvatar(array $file, int $userId): array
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
        $filename = 'avatar_' . $userId . '_' . time() . '.' . $ext;
        $destPath = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return ['error' => 'Không thể lưu file. Vui lòng thử lại.', 'path' => null];
        }

        return ['error' => null, 'path' => 'uploads/avatars/' . $filename];
    }
}