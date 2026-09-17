<?php
/**
 * views/admin/users/edit.php
 * Form chỉnh sửa tài khoản người dùng
 */
$old    = $old    ?? ($user ?? []);
$errors = $errors ?? [];
$user   = $user   ?? [];
$isViewMode = $isViewMode ?? false;
$requiresAdminConfirmation = ($user['role'] ?? '') === 'admin' || ($old['role'] ?? '') === 'admin';
?>

<div class="mb-4">
    <p class="text-on-surface-variant fw-medium mb-0" style="font-size:0.95rem;">
        <?= $isViewMode ? 'Thông tin của' : 'Cập nhật thông tin cho' ?> <strong><?= e($user['full_name'] ?? '') ?></strong>
    </p>
</div>

<form action="<?= url('admin/users/edit/' . ($user['id'] ?? '')) ?>" method="POST" id="userForm" enctype="multipart/form-data" novalidate>
<?= csrfField() ?>

<fieldset class="border-0 p-0 m-0" <?= $isViewMode ? 'disabled' : '' ?>>

<div class="row g-4">

    <div class="col-12 col-lg-8">
        <div class="card-custom p-4 mb-4">
            <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom">person</span>
                Thông tin cơ bản
            </h5>

            <!-- Họ tên -->
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">
                    Họ và tên <span class="text-danger">*</span>
                </label>
                <input type="text" name="full_name"
                       class="form-control form-control-custom shadow-sm <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                       value="<?= e($old['full_name'] ?? '') ?>" required autofocus>
                <?php if (isset($errors['full_name'])): ?>
                    <div class="invalid-feedback"><?= e($errors['full_name']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">
                    Email <span class="text-danger">*</span>
                </label>
                <input type="email" name="email"
                       class="form-control form-control-custom shadow-sm <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                       value="<?= e($old['email'] ?? '') ?>" required>
                <?php if (isset($errors['email'])): ?>
                    <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <!-- SĐT -->
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">
                    Số điện thoại <span class="text-secondary fw-normal">(tùy chọn)</span>
                </label>
                <input type="tel" name="phone"
                       class="form-control form-control-custom shadow-sm <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                       placeholder="0912345678"
                       value="<?= e($old['phone'] ?? '') ?>">
                <?php if (isset($errors['phone'])): ?>
                    <div class="invalid-feedback"><?= e($errors['phone']) ?></div>
                <?php endif; ?>
                <div class="form-text">Nhập đủ 10 chữ số, bắt đầu bằng 0.</div>
            </div>

            <!-- Ảnh đại diện -->
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Ảnh đại diện</label>
                <?php
                $curAvatar = avatar($user['avatar'] ?? null, $user['role'] ?? null);
                ?>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <img id="editUserAvatarPreview" src="<?= $curAvatar ?>" alt="Avatar" class="rounded-circle shadow-sm flex-shrink-0" style="width: 70px; height: 70px; object-fit: cover; border: 2px solid var(--outline-variant);">
                    <div class="flex-grow-1">
                        <input type="hidden" name="avatar_preset" id="editUserAvatarPreset" value="<?= e($user['avatar'] ?? '') ?>">
                        <input type="file" name="avatar" id="editUserAvatarFile" class="d-none" accept="image/*">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold"
                                    onclick="ImagePicker.open({
                                        category: 'profile_pic',
                                        lockCategory: true,
                                        targetPresetInput: '#editUserAvatarPreset',
                                        targetFileInput: '#editUserAvatarFile',
                                        targetPreview: '#editUserAvatarPreview',
                                        onSelect: function(item) {
                                            document.getElementById('editUserAvatarPreview').src = item.url;
                                        }
                                    })">
                                <span class="material-symbols-outlined fs-6 align-middle me-1">photo_library</span>
                                Chọn avatar mẫu / Tải lên
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold"
                                    onclick="ImagePicker.clear('#editUserAvatarPreview', '#editUserAvatarPreset', '#editUserAvatarFile', '<?= default_avatar($user['role'] ?? null) ?>')">
                                Đặt lại mặc định
                            </button>
                        </div>
                    </div>
                </div>
                <?php if (isset($errors['avatar'])): ?>
                    <div class="text-danger mt-1" style="font-size: 0.8rem;"><?= e($errors['avatar']) ?></div>
                <?php else: ?>
                    <div class="form-text">Chọn từ 20 avatar mẫu có sẵn hoặc tải ảnh mới từ máy tính.</div>
                <?php endif; ?>
            </div>

            <!-- Giới tính -->
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Giới tính</label>
                <select name="gender" class="form-select form-control-custom shadow-sm <?= isset($errors['gender']) ? 'is-invalid' : '' ?>">
                    <option value="">-- Trống --</option>
                    <option value="male" <?= ($old['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Nam</option>
                    <option value="female" <?= ($old['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Nữ</option>
                    <option value="other" <?= ($old['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Khác</option>
                </select>
                <?php if (isset($errors['gender'])): ?>
                    <div class="invalid-feedback"><?= e($errors['gender']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Ngày sinh -->
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Ngày sinh</label>
                <input type="date" name="birth_date"
                       class="form-control form-control-custom shadow-sm <?= isset($errors['birth_date']) ? 'is-invalid' : '' ?>"
                       value="<?= e($old['birth_date'] ?? '') ?>">
                <?php if (isset($errors['birth_date'])): ?>
                    <div class="invalid-feedback"><?= e($errors['birth_date']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Địa chỉ -->
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Địa chỉ</label>
                <input type="text" name="address"
                       class="form-control form-control-custom shadow-sm <?= isset($errors['address']) ? 'is-invalid' : '' ?>"
                       placeholder="VD: Hà Nội"
                       value="<?= e($old['address'] ?? '') ?>">
                <?php if (isset($errors['address'])): ?>
                    <div class="invalid-feedback"><?= e($errors['address']) ?></div>
                <?php endif; ?>
            </div>

            <!-- CCCD -->
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Số CCCD/CMND</label>
                <input type="text" name="identity_card"
                       class="form-control form-control-custom shadow-sm <?= isset($errors['identity_card']) ? 'is-invalid' : '' ?>"
                       placeholder="VD: 00120..."
                       value="<?= e($old['identity_card'] ?? '') ?>">
            </div>

            <!-- Fields for Student -->
            <div id="student_fields" class="role-fields mb-4 p-3 rounded bg-light border">
                <h6 class="fw-bold mb-3 text-primary-custom"><span class="material-symbols-outlined fs-6 align-middle me-1">school</span>Thông tin Học viên</h6>
                <div class="mb-3">
                    <label class="form-label fw-bold mb-2" style="font-size:0.85rem;">SĐT Phụ huynh</label>
                    <input type="tel" name="parent_phone" class="form-control form-control-custom shadow-sm" value="<?= e($old['parent_phone'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold mb-2" style="font-size:0.85rem;">Điểm đầu vào</label>
                    <input type="number" step="0.5" min="0" max="1000" name="entry_score" class="form-control form-control-custom shadow-sm" value="<?= e($old['entry_score'] ?? '') ?>" placeholder="Ví dụ: 5.5">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold mb-2" style="font-size:0.85rem;">Điểm hiện tại</label>
                    <input type="number" step="0.5" min="0" max="1000" name="current_score" class="form-control form-control-custom shadow-sm" value="<?= e($old['current_score'] ?? '') ?>" placeholder="Ví dụ: 6.0">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold mb-2" style="font-size:0.85rem;">Trường học/Lớp</label>
                    <input type="text" name="school_name" class="form-control form-control-custom shadow-sm" value="<?= e($old['school_name'] ?? '') ?>">
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold mb-2" style="font-size:0.85rem;">Mục tiêu học tập</label>
                    <textarea name="study_goal" class="form-control form-control-custom shadow-sm" rows="2"><?= e($old['study_goal'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Fields for Teacher -->
            <div id="teacher_fields" class="role-fields mb-4 p-3 rounded bg-light border" style="display: none;">
                <h6 class="fw-bold mb-3 text-secondary"><span class="material-symbols-outlined fs-6 align-middle me-1">menu_book</span>Thông tin Giáo viên</h6>
                <div class="mb-3">
                    <label class="form-label fw-bold mb-2" style="font-size:0.85rem;">Kinh nghiệm (năm)</label>
                    <input type="number" name="experience_years" class="form-control form-control-custom shadow-sm" min="0" value="<?= e($old['experience_years'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold mb-2" style="font-size:0.85rem;">Chứng chỉ</label>
                    <input type="text" name="certificates" class="form-control form-control-custom shadow-sm" placeholder="VD: IELTS 8.0, TESOL" value="<?= e($old['certificates'] ?? '') ?>">
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold mb-2" style="font-size:0.85rem;">Chuyên môn</label>
                    <input type="text" name="specialization" class="form-control form-control-custom shadow-sm" placeholder="VD: Reading 9.0" value="<?= e($old['specialization'] ?? '') ?>">
                </div>
            </div>

            <!-- Mật khẩu mới (tùy chọn) -->
            <div class="p-3 rounded-3 mb-1" style="background:var(--surface-container-high);border:1px dashed var(--outline-variant);">
                <p class="fw-bold mb-3" style="font-size:0.85rem;">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">lock</span>
                    Đổi mật khẩu <span class="text-secondary fw-normal">(để trống nếu không đổi)</span>
                </p>

                <div class="mb-3">
                    <label class="form-label fw-bold mb-2" style="font-size:0.85rem;">Mật khẩu mới</label>
                    <div class="position-relative">
                        <input type="password" name="password" id="password"
                               class="form-control form-control-custom pe-5 <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                               placeholder="Để trống nếu không đổi"
                               autocomplete="new-password">
                        <button type="button" class="btn btn-link position-absolute top-50 end-0 translate-middle-y me-1 p-2 border-0 text-muted"
                                onclick="togglePw('password','eye1')">
                            <span class="material-symbols-outlined" id="eye1" style="font-size:1.1rem;">visibility</span>
                        </button>
                    </div>
                    <?php if (isset($errors['password'])): ?>
                        <div class="text-danger mt-1" style="font-size:0.82rem;"><?= e($errors['password']) ?></div>
                    <?php endif; ?>
                </div>

                <div>
                    <label class="form-label fw-bold mb-2" style="font-size:0.85rem;">Xác nhận mật khẩu mới</label>
                    <div class="position-relative">
                        <input type="password" name="password_confirm" id="password_confirm"
                               class="form-control form-control-custom pe-5 <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>"
                               placeholder="Nhập lại mật khẩu mới"
                               autocomplete="new-password">
                        <button type="button" class="btn btn-link position-absolute top-50 end-0 translate-middle-y me-1 p-2 border-0 text-muted"
                                onclick="togglePw('password_confirm','eye2')">
                            <span class="material-symbols-outlined" id="eye2" style="font-size:1.1rem;">visibility</span>
                        </button>
                    </div>
                    <?php if (isset($errors['password_confirm'])): ?>
                        <div class="text-danger mt-1" style="font-size:0.82rem;"><?= e($errors['password_confirm']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Xác nhận mật khẩu Admin (nếu sửa tài khoản admin) -->
        <?php if ($requiresAdminConfirmation): ?>
        <div class="card-custom p-4" style="border-color:#dc3545;background:#fff5f5;">
            <h5 class="fw-bolder mb-3 d-flex align-items-center gap-2" style="color:#dc3545;">
                <span class="material-symbols-outlined">security</span>
                Xác nhận danh tính
            </h5>
            <p class="text-muted mb-3" style="font-size:0.85rem;">
                Đây là tài khoản Admin. Nhập mật khẩu của <strong>bạn</strong> để xác nhận thay đổi.
            </p>
            <input type="password" name="admin_password"
                   class="form-control form-control-custom <?= isset($errors['admin_password']) ? 'is-invalid' : '' ?>"
                   placeholder="Mật khẩu của bạn để xác nhận">
            <?php if (isset($errors['admin_password'])): ?>
                <div class="invalid-feedback"><?= e($errors['admin_password']) ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- CỘT PHẢI -->
    <div class="col-12 col-lg-4">

        <!-- Vai trò -->
        <div class="card-custom p-4 mb-4">
            <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom">shield_person</span>
                Phân quyền
            </h5>
            <?php
            $roles = [
                'student' => ['Học viên',    'school',                'var(--on-primary-container)', 'var(--primary-container)'],
                'teacher' => ['Giáo viên',   'menu_book',             'var(--on-secondary-container)', 'var(--secondary-container)'],
                'manager' => ['Quản lý',     'manage_accounts',       'var(--on-secondary-container)', 'var(--secondary-container)'],
                'admin'   => ['Quản trị viên','admin_panel_settings', 'var(--on-tertiary-container)', 'var(--tertiary-container)'],
            ];
            $curRole = $old['role'] ?? 'student';
            ?>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($roles as $val => [$lbl, $icon, $color, $bg]): ?>
                <label class="d-flex align-items-center gap-3 p-3 rounded-3"
                       style="border:1.5px solid <?= $curRole === $val ? $color : 'var(--outline-variant)' ?>;background:<?= $curRole === $val ? $bg : 'transparent' ?>;cursor:pointer;transition:all .15s;">
                    <input type="radio" name="role" value="<?= $val ?>"
                           <?= $curRole === $val ? 'checked' : '' ?>
                           class="form-check-input mt-0" style="accent-color:<?= $color ?>;">
                    <span class="material-symbols-outlined" style="color:<?= $color ?>;font-size:1.2rem;"><?= $icon ?></span>
                    <span class="fw-bold" style="color:<?= $color ?>;font-size:0.9rem;"><?= $lbl ?></span>
                </label>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Trạng thái -->
        <div class="card-custom p-4">
            <h5 class="fw-bolder text-on-surface mb-3 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom">toggle_on</span>
                Trạng thái
            </h5>
            <?php $curStatus = $old['status'] ?? 'active'; ?>
            <div class="d-flex flex-column gap-2">
                <label class="d-flex align-items-center gap-3 p-3 rounded-3"
                       style="border:1.5px solid <?= $curStatus==='active'?'var(--secondary)':'var(--outline-variant)' ?>;background:<?= $curStatus==='active'?'var(--secondary-container)':'transparent' ?>;cursor:pointer;">
                    <input type="radio" name="status" value="active"
                           <?= $curStatus === 'active' ? 'checked' : '' ?>
                           class="form-check-input mt-0" style="accent-color:var(--secondary);">
                    <div class="rounded-circle" style="width:8px;height:8px;background:var(--secondary);"></div>
                    <span class="fw-bold" style="color:var(--on-secondary-container);font-size:0.9rem;">Hoạt động</span>
                </label>
                <label class="d-flex align-items-center gap-3 p-3 rounded-3"
                       style="border:1.5px solid <?= $curStatus==='inactive'?'var(--error)':'var(--outline-variant)' ?>;background:<?= $curStatus==='inactive'?'rgba(186,26,26,0.1)':'transparent' ?>;cursor:pointer;">
                    <input type="radio" name="status" value="inactive"
                           <?= $curStatus === 'inactive' ? 'checked' : '' ?>
                           class="form-check-input mt-0" style="accent-color:var(--error);">
                    <div class="rounded-circle" style="width:8px;height:8px;background:var(--error);"></div>
                    <span class="fw-bold" style="color:var(--error);font-size:0.9rem;">Vô hiệu hóa</span>
                </label>
            </div>
        </div>

        <!-- Thông tin tài khoản -->
        <div class="card-custom p-4 mt-4" style="background:var(--surface-container-high);">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">Thông tin tài khoản</h6>
            <div class="d-flex flex-column gap-2" style="font-size:0.82rem;">
                <div class="d-flex justify-content-between">
                    <span class="text-outline">Ngày tạo</span>
                    <span class="fw-medium"><?= !empty($user['created_at']) ? date('d/m/Y', strtotime($user['created_at'])) : '—' ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-outline">Đăng nhập cuối</span>
                    <span class="fw-medium"><?= !empty($user['last_login_at']) ? date('d/m/Y H:i', strtotime($user['last_login_at'])) : 'Chưa đăng nhập' ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

</fieldset>

<!-- Buttons -->
<div class="position-sticky bottom-0 p-3 d-flex gap-3 justify-content-end mt-4" style="border-top:1px solid var(--outline-variant); z-index: 1000; background: var(--surface, #ffffff); box-shadow: 0 -4px 15px rgba(0,0,0,0.05); margin-left: -1rem; margin-right: -1rem; border-radius: 8px;">
    <a href="<?= url('admin/users') ?>"
       class="btn px-4 py-2 fw-bold rounded-pill"
       style="background:var(--surface-container-high);color:var(--on-surface-variant);border:none;">
        Hủy bỏ
    </a>
    <?php if (!$isViewMode): ?>
    <button type="submit" id="submitBtn"
            class="btn px-5 py-2 fw-bold rounded-pill text-white"
            style="background-color:var(--primary);border:none;box-shadow:0 4px 15px rgba(26,52,100,0.2);">
        <span id="submitText">
            <span class="material-symbols-outlined fs-6 align-middle me-1">save</span>
            Lưu thay đổi
        </span>
        <span id="submitSpinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
    </button>
    <?php endif; ?>
</div>

</form>

<style>
.form-control-custom {
    border-radius: 6px !important;
    border: 1px solid var(--outline-variant) !important;
    padding: 10px 14px !important;
    transition: border-color .2s, box-shadow .2s !important;
    font-size: 0.93rem !important;
}
.form-control-custom:focus {
    border-color: var(--primary) !important;
    box-shadow: 0 0 0 3px rgba(26,52,100,0.1) !important;
}
</style>

<script>
function togglePw(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    const show  = input.type === 'password';
    input.type = show ? 'text' : 'password';
    icon.textContent = show ? 'visibility_off' : 'visibility';
}

function toggleRoleFields() {
    const role = document.querySelector('input[name="role"]:checked').value;
    document.querySelectorAll('.role-fields').forEach(el => el.style.display = 'none');
    if (role === 'student') {
        document.getElementById('student_fields').style.display = 'block';
    } else if (role === 'teacher') {
        document.getElementById('teacher_fields').style.display = 'block';
    }
}

// Attach event to role radio buttons
document.querySelectorAll('input[name="role"]').forEach(el => {
    el.addEventListener('change', toggleRoleFields);
});
// Initialize on load
document.addEventListener('DOMContentLoaded', toggleRoleFields);

document.getElementById('userForm').addEventListener('submit', function(event) {
    const pw  = document.getElementById('password').value;
    const cfm = document.getElementById('password_confirm').value;
    if (pw && cfm && pw !== cfm) {
        event.preventDefault();
        document.getElementById('password_confirm').style.borderColor = '#dc3545';
        return;
    }
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    document.getElementById('submitText').style.opacity = '0.7';
    document.getElementById('submitSpinner').classList.remove('d-none');
});
</script>
<!--
