<?php
$user   = $user   ?? [];
$errors = $errors ?? [];
$old    = $old    ?? $user;

$name   = $user['full_name'] ?? 'Người dùng';
$words  = explode(' ', trim($name));
$initials = count($words) >= 2
    ? mb_strtoupper(mb_substr($words[0],0,1) . mb_substr(end($words),0,1))
    : mb_strtoupper(mb_substr($name,0,2));
$avatarColors = ['#16538E','#1698DC','#F49819','#20A4F3','#0d1c38'];
$avatarBg     = $avatarColors[crc32($name) % count($avatarColors)];

$roleLabel = ['admin'=>'Quản trị viên','teacher'=>'Giáo viên','student'=>'Học viên'];
$joinDate  = !empty($user['created_at']) ? date('d/m/Y', strtotime($user['created_at'])) : '—';
$lastLogin = !empty($user['last_login_at']) ? date('d/m/Y H:i', strtotime($user['last_login_at'])) : 'Chưa ghi nhận';
?>

<!-- Header -->
<div class="mb-4">
    <h2 class="fw-black mb-1" style="font-size:2rem;letter-spacing:-0.03em;color:var(--primary);">Hồ sơ cá nhân</h2>
    <p class="mb-0 fw-medium" style="color:var(--on-surface-variant);">Xem và cập nhật thông tin tài khoản của bạn.</p>
</div>

<!-- ===== Card profile ngang (full width) ===== -->
<div class="card-custom border-0 mb-4">
    <div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-start gap-4">

        <!-- Cột trái: Avatar + tên + role -->
        <div class="text-center flex-shrink-0">
            <div class="position-relative d-inline-block mb-3">
                <?php
                    $role = $user['role'] ?? null;
                    $defaultAvatar = 'default_images/default.jpg';
                    if ($role === 'student') $defaultAvatar = 'default_images/student_default.jpg';
                    if ($role === 'teacher') $defaultAvatar = 'default_images/teacher_default.png';
                    if ($role === 'admin') $defaultAvatar = 'default_images/admin_default.png';
                ?>
                <img src="<?= get_image($user['avatar'] ?? '', $defaultAvatar) ?>" alt="Avatar"
                     class="rounded-circle border border-3"
                     style="width:110px;height:110px;object-fit:cover;border-color:var(--primary-container)!important;"
                     id="avatarPreview">
                <!-- Upload trigger -->
                <label for="avatarInput"
                       class="position-absolute bottom-0 end-0 rounded-circle d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;background:var(--primary);color:white;cursor:pointer;border:2px solid white;box-shadow:0 2px 8px rgba(26,52,100,0.3);"
                       title="Đổi ảnh đại diện">
                    <span class="material-symbols-outlined" style="font-size:0.9rem;">photo_camera</span>
                </label>
            </div>
            <h4 class="fw-black mb-1" style="font-size:1.15rem;white-space:nowrap;"><?= e($name) ?></h4>
            <span class="badge rounded-pill fw-bold"
                  style="background:var(--primary-container);color:var(--on-primary-container);font-size:0.75rem;padding:5px 14px;">
                <?= $roleLabel[$user['role'] ?? 'student'] ?? 'Người dùng' ?>
            </span>
        </div>

        <!-- Divider dọc (chỉ hiện trên sm+) -->
        <div class="d-none d-sm-block flex-shrink-0"
             style="width:1px;background:var(--outline-variant);align-self:stretch;margin:0 4px;"></div>

        <!-- Cột phải: thông tin nhanh dạng lưới -->
        <div class="flex-grow-1 w-100">
            <div class="row g-3">
                <?php
                $genderMap = ['nam' => 'Nam', 'nu' => 'Nữ', 'khac' => 'Khác', 'male' => 'Nam', 'female' => 'Nữ', 'other' => 'Khác'];
                $genderVal = $genderMap[strtolower(trim($user['gender'] ?? ''))] ?? ($user['gender'] ?? '');
                $dobVal    = !empty($user['birth_date']) && $user['birth_date'] !== '0000-00-00'
                    ? date('d/m/Y', strtotime($user['birth_date'])) : '';

                $infos = [
                    ['alternate_email', 'Email',         e($user['email'] ?? '—')],
                    ['call',            'Điện thoại',    e($user['phone'] ?? 'Chưa cập nhật')],
                    ['person',          'Giới tính',     e($genderVal !== '' ? $genderVal : 'Chưa cập nhật')],
                    ['cake',            'Ngày sinh',     e($dobVal !== '' ? $dobVal : 'Chưa cập nhật')],
                    ['location_on',     'Địa chỉ',       e($user['address'] ?? 'Chưa cập nhật')],
                    ['share',           'Mạng xã hội',   e($user['social_link'] ?? 'Chưa cập nhật')],
                    ['calendar_today',  'Ngày tham gia', $joinDate],
                    ['schedule',        'Đăng nhập cuối',$lastLogin],
                ];
                foreach ($infos as [$icon, $label, $val]):
                ?>
                <div class="col-12 col-md-6">
                    <div class="d-flex align-items-start gap-3 p-3 rounded-3"
                         style="background:var(--surface-container-low);">
                        <span class="material-symbols-outlined flex-shrink-0"
                              style="font-size:1.1rem;color:var(--primary);margin-top:2px;"><?= $icon ?></span>
                        <div>
                            <div class="fw-bold text-uppercase"
                                 style="font-size:0.63rem;letter-spacing:0.09em;color:var(--outline);margin-bottom:2px;"><?= $label ?></div>
                            <div class="fw-semibold" style="font-size:0.875rem;word-break:break-all;"><?= $val ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- ===== Accordion: Thông tin cơ bản ===== -->
<div class="card-custom border-0 mb-4 profile-accordion" id="accInfo">
    <!-- Header (nút toggle) -->
    <button type="button" class="acc-toggle w-100 d-flex align-items-center gap-3"
            onclick="toggleAccordion('accInfo')"
            style="background:none;border:none;padding:0;cursor:pointer;text-align:left;">
        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
             style="width:40px;height:40px;background:var(--primary-container);color:var(--on-primary-container);">
            <span class="material-symbols-outlined" style="font-size:1.1rem;">manage_accounts</span>
        </div>
        <div class="flex-grow-1">
            <h5 class="fw-black mb-0" style="font-size:1rem;">Thông tin cơ bản</h5>
            <p class="mb-0 fw-medium" style="font-size:0.78rem;color:var(--outline);">Cập nhật họ tên, số điện thoại, địa chỉ, ngày sinh, mạng xã hội và ảnh đại diện.</p>
        </div>
        <span class="material-symbols-outlined acc-chevron ms-auto flex-shrink-0"
              style="font-size:1.3rem;color:var(--outline);transition:transform 0.3s ease;">expand_more</span>
    </button>

    <!-- Body (ẩn/hiện) -->
    <div class="acc-body" style="overflow:hidden;max-height:0;transition:max-height 0.4s ease,opacity 0.3s ease;opacity:0;">
        <div style="border-top:1px solid var(--surface-container-high);margin-top:1rem;padding-top:1.25rem;">
            <form action="<?= url('profile/update') ?>" method="POST"
                  enctype="multipart/form-data" id="profileForm" novalidate>
                <!-- File input ẩn -->
                <input type="file" id="avatarInput" name="avatar" accept="image/*" class="d-none"
                       onchange="previewAvatar(this)">

                <div class="row g-3">
                    <!-- Họ tên -->
                    <div class="col-12 col-sm-6">
                        <label class="fw-bold mb-2 d-block" style="font-size:0.82rem;">
                            Họ và tên <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="full_name"
                               value="<?= e($old['full_name'] ?? '') ?>"
                               class="form-control rounded-3 <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                               style="border:1.5px solid var(--outline-variant);padding:10px 14px;font-size:0.875rem;"
                               placeholder="Nguyễn Văn A" required>
                        <?php if (isset($errors['full_name'])): ?>
                        <div class="invalid-feedback fw-bold"><?= e($errors['full_name']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Email (chỉ đọc) -->
                    <div class="col-12 col-sm-6">
                        <label class="fw-bold mb-2 d-block" style="font-size:0.82rem;">Email</label>
                        <input type="email" value="<?= e($user['email'] ?? '') ?>"
                               class="form-control rounded-3"
                               style="border:1.5px solid var(--outline-variant);padding:10px 14px;font-size:0.875rem;background:var(--surface-container-low);"
                               readonly disabled>
                        <div class="fw-medium mt-1" style="font-size:0.72rem;color:var(--outline);">
                            Email không thể thay đổi.
                        </div>
                    </div>

                    <!-- SĐT -->
                    <div class="col-12 col-sm-6">
                        <label class="fw-bold mb-2 d-block" style="font-size:0.82rem;">Số điện thoại</label>
                        <input type="tel" name="phone"
                               value="<?= e($old['phone'] ?? '') ?>"
                               class="form-control rounded-3 <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                               style="border:1.5px solid var(--outline-variant);padding:10px 14px;font-size:0.875rem;"
                               placeholder="0912345678">
                        <?php if (isset($errors['phone'])): ?>
                        <div class="invalid-feedback fw-bold"><?= e($errors['phone']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Vai trò (chỉ đọc) -->
                    <div class="col-12 col-sm-6">
                        <label class="fw-bold mb-2 d-block" style="font-size:0.82rem;">Vai trò</label>
                        <input type="text"
                               value="<?= $roleLabel[$user['role'] ?? 'student'] ?? '' ?>"
                               class="form-control rounded-3"
                               style="border:1.5px solid var(--outline-variant);padding:10px 14px;font-size:0.875rem;background:var(--surface-container-low);"
                               readonly disabled>
                    </div>

                    <!-- Giới tính -->
                    <div class="col-12 col-sm-6">
                        <label class="fw-bold mb-2 d-block" style="font-size:0.82rem;">Giới tính</label>
                        <?php $selectedGender = strtolower(trim($old['gender'] ?? '')); ?>
                        <select name="gender" class="form-select rounded-3 <?= isset($errors['gender']) ? 'is-invalid' : '' ?>"
                                style="border:1.5px solid var(--outline-variant);padding:10px 14px;font-size:0.875rem;">
                            <option value="">-- Chọn giới tính --</option>
                            <option value="nam"  <?= ($selectedGender === 'nam' || $selectedGender === 'male' || $selectedGender === 'nam') ? 'selected' : '' ?>>Nam</option>
                            <option value="nu"   <?= ($selectedGender === 'nu' || $selectedGender === 'female' || $selectedGender === 'nữ') ? 'selected' : '' ?>>Nữ</option>
                            <option value="khac" <?= ($selectedGender === 'khac' || $selectedGender === 'other' || $selectedGender === 'khác') ? 'selected' : '' ?>>Khác</option>
                        </select>
                        <?php if (isset($errors['gender'])): ?>
                        <div class="invalid-feedback fw-bold"><?= e($errors['gender']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Ngày sinh -->
                    <div class="col-12 col-sm-6">
                        <label class="fw-bold mb-2 d-block" style="font-size:0.82rem;">Ngày sinh</label>
                        <?php
                            $oldBirthDate = $old['birth_date'] ?? '';
                            if ($oldBirthDate === '0000-00-00') $oldBirthDate = '';
                        ?>
                        <input type="date" name="birth_date"
                               value="<?= e($oldBirthDate) ?>"
                               class="form-control rounded-3 <?= isset($errors['birth_date']) ? 'is-invalid' : '' ?>"
                               style="border:1.5px solid var(--outline-variant);padding:10px 14px;font-size:0.875rem;">
                        <?php if (isset($errors['birth_date'])): ?>
                        <div class="invalid-feedback fw-bold"><?= e($errors['birth_date']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Địa chỉ -->
                    <div class="col-12 col-sm-6">
                        <label class="fw-bold mb-2 d-block" style="font-size:0.82rem;">Địa chỉ</label>
                        <input type="text" name="address"
                               value="<?= e($old['address'] ?? '') ?>"
                               class="form-control rounded-3 <?= isset($errors['address']) ? 'is-invalid' : '' ?>"
                               style="border:1.5px solid var(--outline-variant);padding:10px 14px;font-size:0.875rem;"
                               placeholder="Số nhà, đường, quận/huyện, tỉnh/thành">
                        <?php if (isset($errors['address'])): ?>
                        <div class="invalid-feedback fw-bold"><?= e($errors['address']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Link mạng xã hội Facebook/Zalo/Discord -->
                    <div class="col-12 col-sm-6">
                        <label class="fw-bold mb-2 d-block" style="font-size:0.82rem;">Link mạng xã hội Facebook/Zalo/Discord</label>
                        <input type="text" name="social_link"
                               value="<?= e($old['social_link'] ?? '') ?>"
                               class="form-control rounded-3 <?= isset($errors['social_link']) ? 'is-invalid' : '' ?>"
                               style="border:1.5px solid var(--outline-variant);padding:10px 14px;font-size:0.875rem;"
                               placeholder="Link Facebook, Zalo hoặc ID Discord">
                        <?php if (isset($errors['social_link'])): ?>
                        <div class="invalid-feedback fw-bold"><?= e($errors['social_link']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Avatar preview name -->
                    <div class="col-12" id="avatarFileName" style="display:none;">
                        <div class="d-flex align-items-center gap-2 p-3 rounded-3"
                             style="background:var(--secondary-container);color:var(--on-secondary-container);">
                            <span class="material-symbols-outlined" style="font-size:1rem;">image</span>
                            <span class="fw-bold" style="font-size:0.82rem;" id="avatarFileNameText"></span>
                            <button type="button" onclick="clearAvatar()"
                                    class="btn btn-sm ms-auto rounded-pill"
                                    style="background:transparent;border:none;color:var(--on-secondary-container);">
                                <span class="material-symbols-outlined" style="font-size:0.9rem;">close</span>
                            </button>
                        </div>
                    </div>
                    <?php if (isset($errors['avatar'])): ?>
                    <div class="col-12">
                        <div class="fw-bold" style="color:var(--error);font-size:0.82rem;">
                            <span class="material-symbols-outlined align-middle" style="font-size:0.9rem;">error</span>
                            <?= e($errors['avatar']) ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex gap-2 justify-content-end mt-4 pt-3"
                     style="border-top:1px solid var(--surface-container-high);">
                    <a href="<?= url('profile') ?>"
                       class="btn rounded-pill fw-bold px-4"
                       style="background:var(--surface-container-high);color:var(--on-surface);border:none;">
                        Hủy
                    </a>
                    <button type="submit" id="saveBtn"
                            class="btn rounded-pill fw-bold px-5 text-white"
                            style="background:var(--primary);border:none;box-shadow:0 4px 12px rgba(26,52,100,0.2);">
                        <span id="saveTxt">
                            <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">save</span>
                            Lưu thay đổi
                        </span>
                        <span id="saveSpinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== Accordion: Đổi mật khẩu ===== -->
<div class="card-custom border-0 profile-accordion" id="accPassword">
    <!-- Header (nút toggle) -->
    <button type="button" class="acc-toggle w-100 d-flex align-items-center gap-3"
            onclick="toggleAccordion('accPassword')"
            style="background:none;border:none;padding:0;cursor:pointer;text-align:left;">
        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
             style="width:40px;height:40px;background:var(--secondary-container);color:var(--on-secondary-container);">
            <span class="material-symbols-outlined" style="font-size:1.1rem;">lock</span>
        </div>
        <div class="flex-grow-1">
            <h5 class="fw-black mb-0" style="font-size:1rem;">Đổi mật khẩu</h5>
            <p class="mb-0 fw-medium" style="font-size:0.78rem;color:var(--outline);">Mật khẩu phải có ít nhất 6 ký tự.</p>
        </div>
        <span class="material-symbols-outlined acc-chevron ms-auto flex-shrink-0"
              style="font-size:1.3rem;color:var(--outline);transition:transform 0.3s ease;">expand_more</span>
    </button>

    <!-- Body (ẩn/hiện) -->
    <div class="acc-body" style="overflow:hidden;max-height:0;transition:max-height 0.4s ease,opacity 0.3s ease;opacity:0;">
        <div style="border-top:1px solid var(--surface-container-high);margin-top:1rem;padding-top:1.25rem;">
            <form action="<?= url('profile/password') ?>" method="POST" id="pwForm" novalidate>
                <div class="row g-3">
                    <div class="col-12 col-md-6 offset-md-3">
                        <label class="fw-bold mb-2 d-block" style="font-size:0.82rem;">
                            Mật khẩu hiện tại <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative">
                            <input type="password" name="current_password" id="curPw"
                                   class="form-control rounded-3 pe-5 <?= isset($errors['current_password']) ? 'is-invalid' : '' ?>"
                                   style="border:1.5px solid var(--outline-variant);padding:10px 14px;font-size:0.875rem;"
                                   placeholder="Nhập mật khẩu hiện tại">
                            <button type="button" class="position-absolute top-50 end-0 translate-middle-y me-2 btn btn-sm p-1 border-0 bg-transparent"
                                    onclick="togglePw('curPw','eyeCur')">
                                <span class="material-symbols-outlined" id="eyeCur" style="font-size:1rem;color:var(--outline);">visibility</span>
                            </button>
                        </div>
                        <?php if (isset($errors['current_password'])): ?>
                        <div class="fw-bold mt-1" style="font-size:0.78rem;color:var(--error);"><?= e($errors['current_password']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label class="fw-bold mb-2 d-block" style="font-size:0.82rem;">
                            Mật khẩu mới <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative">
                            <input type="password" name="new_password" id="newPw"
                                   class="form-control rounded-3 pe-5 <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>"
                                   style="border:1.5px solid var(--outline-variant);padding:10px 14px;font-size:0.875rem;"
                                   placeholder="Tối thiểu 6 ký tự">
                            <button type="button" class="position-absolute top-50 end-0 translate-middle-y me-2 btn btn-sm p-1 border-0 bg-transparent"
                                    onclick="togglePw('newPw','eyeNew')">
                                <span class="material-symbols-outlined" id="eyeNew" style="font-size:1rem;color:var(--outline);">visibility</span>
                            </button>
                        </div>
                        <?php if (isset($errors['new_password'])): ?>
                        <div class="fw-bold mt-1" style="font-size:0.78rem;color:var(--error);"><?= e($errors['new_password']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label class="fw-bold mb-2 d-block" style="font-size:0.82rem;">
                            Xác nhận mật khẩu <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative">
                            <input type="password" name="confirm_password" id="cfmPw"
                                   class="form-control rounded-3 pe-5 <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                                   style="border:1.5px solid var(--outline-variant);padding:10px 14px;font-size:0.875rem;"
                                   placeholder="Nhập lại mật khẩu mới">
                            <button type="button" class="position-absolute top-50 end-0 translate-middle-y me-2 btn btn-sm p-1 border-0 bg-transparent"
                                    onclick="togglePw('cfmPw','eyeCfm')">
                                <span class="material-symbols-outlined" id="eyeCfm" style="font-size:1rem;color:var(--outline);">visibility</span>
                            </button>
                        </div>
                        <?php if (isset($errors['confirm_password'])): ?>
                        <div class="fw-bold mt-1" style="font-size:0.78rem;color:var(--error);"><?= e($errors['confirm_password']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4 pt-3"
                     style="border-top:1px solid var(--surface-container-high);">
                    <button type="submit"
                            class="btn rounded-pill fw-bold px-5 text-white"
                            style="background:var(--primary);border:none;box-shadow:0 4px 12px rgba(26,52,100,0.2);">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">lock_reset</span>
                        Đổi mật khẩu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// ===== Accordion toggle =====
function toggleAccordion(id) {
    const card    = document.getElementById(id);
    const body    = card.querySelector('.acc-body');
    const chevron = card.querySelector('.acc-chevron');
    const isOpen  = card.classList.contains('acc-open');

    if (isOpen) {
        // Đóng
        body.style.maxHeight = '0';
        body.style.opacity   = '0';
        body.style.paddingTop = '0';
        chevron.style.transform = 'rotate(0deg)';
        card.classList.remove('acc-open');
    } else {
        // Mở
        body.style.maxHeight  = body.scrollHeight + 200 + 'px';
        body.style.opacity    = '1';
        body.style.paddingTop = '0';
        chevron.style.transform = 'rotate(180deg)';
        card.classList.add('acc-open');
    }
}

// Auto-expand nếu có lỗi validation
document.addEventListener('DOMContentLoaded', function () {
    const hasInfoError = <?= (isset($errors['full_name']) || isset($errors['phone']) || isset($errors['address']) || isset($errors['gender']) || isset($errors['birth_date']) || isset($errors['social_link']) || isset($errors['avatar'])) ? 'true' : 'false' ?>;
    const hasPwError   = <?= (isset($errors['current_password']) || isset($errors['new_password']) || isset($errors['confirm_password'])) ? 'true' : 'false' ?>;

    if (hasInfoError) toggleAccordion('accInfo');
    if (hasPwError)   toggleAccordion('accPassword');

    // Hover effect cho nút toggle
    document.querySelectorAll('.acc-toggle').forEach(function(btn) {
        btn.addEventListener('mouseenter', function() {
            this.style.opacity = '0.8';
        });
        btn.addEventListener('mouseleave', function() {
            this.style.opacity = '1';
        });
    });
});

// Toggle hiện/ẩn mật khẩu
function togglePw(inputId, iconId) {
    const inp  = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    const show = inp.type === 'password';
    inp.type   = show ? 'text' : 'password';
    icon.textContent = show ? 'visibility_off' : 'visibility';
    inp.focus();
}

// Preview avatar trước khi upload
function previewAvatar(input) {
    if (!input.files || !input.files[0]) return;
    const file   = input.files[0];
    const reader = new FileReader();
    reader.onload = function(e) {
        const preview  = document.getElementById('avatarPreview');
        if (preview) {
            preview.src = e.target.result;
        }
        // Hiện tên file
        const fn = document.getElementById('avatarFileName');
        const ft = document.getElementById('avatarFileNameText');
        if (fn) fn.style.display = 'block';
        if (ft) ft.textContent = file.name + ' (' + (file.size/1024).toFixed(0) + ' KB)';
    };
    reader.readAsDataURL(file);
}

function clearAvatar() {
    document.getElementById('avatarInput').value = '';
    const fn = document.getElementById('avatarFileName');
    if (fn) fn.style.display = 'none';
    const preview  = document.getElementById('avatarPreview');
    if (preview)  preview.src = '<?= get_image($user['avatar'] ?? '', $defaultAvatar) ?>';
}

// Spinner khi submit
document.getElementById('profileForm')?.addEventListener('submit', function() {
    const btn = document.getElementById('saveBtn');
    if (btn) btn.disabled = true;
    const txt = document.getElementById('saveTxt');
    if (txt) txt.style.opacity = '0.7';
    const sp = document.getElementById('saveSpinner');
    if (sp) sp.classList.remove('d-none');
});

// Validate mật khẩu match
const newPw = document.getElementById('newPw');
const cfmPw = document.getElementById('cfmPw');
cfmPw?.addEventListener('input', function() {
    if (newPw.value && this.value !== newPw.value) {
        this.style.borderColor = 'var(--error)';
    } else {
        this.style.borderColor = 'var(--outline-variant)';
    }
});

document.getElementById('pwForm')?.addEventListener('submit', function(e) {
    if (cfmPw.value !== newPw.value) {
        e.preventDefault();
        cfmPw.style.borderColor = 'var(--error)';
        cfmPw.focus();
    }
});
</script>