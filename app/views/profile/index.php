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

$roleLabel = ['admin'=>'Quản trị viên','teacher'=>'Giáo viên','student'=>'Học viên','manager'=>'Quản lý'];
$joinDate  = !empty($user['created_at']) ? date('d/m/Y', strtotime($user['created_at'])) : '—';
$lastLogin = !empty($user['last_login_at']) ? date('d/m/Y H:i', strtotime($user['last_login_at'])) : 'Chưa ghi nhận';
?>


<!-- ===== Card profile ngang (full width) ===== -->
<div class="card-custom border-0 mb-4">
    <div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-start gap-4">

        <!-- Cột trái: Avatar + tên + role + tiện ích -->
        <div class="text-center flex-shrink-0 d-flex flex-column align-items-center" style="min-width: 190px; max-width: 230px;">
            <form action="<?= url('profile/avatar') ?>" method="POST" enctype="multipart/form-data" id="quickAvatarForm" class="w-100">
                <?= csrfField() ?>
                <!-- File input ẩn cho đổi avatar nhanh ở phần ảnh đại diện -->
                <input type="file" id="quickAvatarInput" name="avatar" accept="image/*" class="d-none"
                       onchange="previewQuickAvatar(this)">
                <input type="hidden" name="avatar_preset" id="avatarPresetInput" value="">
                <div class="position-relative d-inline-block mb-3">
                    <?php
                        $role = $user['role'] ?? null;
                        $defaultAvatar = default_avatar($role);
                    ?>
                    <img src="<?= get_image($user['avatar'] ?? '', $defaultAvatar) ?>" alt="Avatar"
                         class="rounded-circle border border-3"
                         style="width:110px;height:110px;object-fit:cover;border-color:var(--primary-container)!important;"
                         id="avatarPreview">
                    <!-- Single Avatar Change Trigger: Thư viện ảnh mẫu & Tải lên -->
                    <button type="button"
                           class="position-absolute bottom-0 end-0 rounded-circle d-flex align-items-center justify-content-center border-0"
                           style="width:34px;height:34px;background:var(--primary);color:white;cursor:pointer;border:2.5px solid white!important;box-shadow:0 3px 10px rgba(26,52,100,0.35);transition:transform 0.15s ease;"
                           onmouseover="this.style.transform='scale(1.1)'"
                           onmouseout="this.style.transform='scale(1)'"
                           title="Thay đổi ảnh đại diện"
                           onclick="ImagePicker.open({
                               category: 'profile_pic',
                               lockCategory: true,
                               targetPresetInput: '#avatarPresetInput',
                               targetFileInput: '#quickAvatarInput',
                               targetPreview: '#avatarPreview',
                               onSelect: function(item) {
                                   document.getElementById('avatarPreview').src = item.url;
                                   document.getElementById('quickAvatarActions').style.display = 'flex';
                                   document.getElementById('quickAvatarActions').style.cssText = 'display:flex!important';
                               }
                           })">
                        <span class="material-symbols-outlined" style="font-size:1rem;">photo_camera</span>
                    </button>
                </div>
                <h4 class="fw-black mb-1 text-truncate w-100" style="font-size:1.15rem;" title="<?= e($name) ?>"><?= e(clean_user_name($name)) ?></h4>
                <?php $roleBadge = role_badge_info($user['role'] ?? 'student'); ?>
                <span class="<?= $roleBadge['class'] ?>"
                      style="<?= $roleBadge['style'] ?> font-size:0.75rem; padding:4px 14px;">
                    <?= $roleLabel[$user['role'] ?? 'student'] ?? 'Người dùng' ?>
                </span>

                <!-- 2 nút Lưu ảnh và Hủy khi chọn ảnh mới ở phần ảnh đại diện -->
                <div id="quickAvatarActions" class="d-flex justify-content-center gap-2 mt-3" style="display:none!important;">
                    <button type="button" onclick="cancelQuickAvatar()"
                            class="btn btn-sm rounded-pill fw-bold px-3"
                            style="background:var(--surface-container-high);color:var(--on-surface);border:none;">
                        Hủy
                    </button>
                    <button type="submit" id="saveAvatarBtn"
                            class="btn btn-sm rounded-pill fw-bold px-3 text-white"
                            style="background:var(--primary);border:none;box-shadow:0 2px 8px rgba(26,52,100,0.2);">
                        <span id="saveAvatarTxt">
                            <span class="material-symbols-outlined align-middle me-1" style="font-size:0.85rem;">save</span>
                            Lưu ảnh
                        </span>
                        <span id="saveAvatarSpinner" class="spinner-border spinner-border-sm ms-1 d-none"></span>
                    </button>
                </div>
            </form>

            <!-- Divider ngang mờ -->
            <hr class="w-100 my-3" style="border-color: var(--outline-variant); opacity: 0.4;">

            <!-- Quick Profile Controls: Đổi chế độ Sáng / Tối & Đăng xuất -->
            <div class="w-100 d-flex flex-column gap-2">
                <!-- Nút đổi chế độ Sáng / Tối -->
                <button type="button" 
                        id="profileThemeToggleBtn" 
                        class="btn btn-sm w-100 rounded-pill d-flex align-items-center justify-content-between px-3 py-2 border shadow-none" 
                        style="background:var(--surface-container-low); color:var(--on-surface); border-color:var(--outline-variant) !important; transition:all 0.2s ease;"
                        title="Chuyển chế độ sáng / tối">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined fs-5" id="profileThemeIcon">dark_mode</span>
                        <span class="fw-semibold" style="font-size:0.82rem;" id="profileThemeText">Chế độ tối</span>
                    </div>
                    <div class="form-check form-switch m-0 p-0 d-flex align-items-center">
                        <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" id="profileThemeSwitch" style="cursor:pointer;">
                    </div>
                </button>

                <!-- Nút Đăng xuất -->
                <a href="<?= url('auth/logout') ?>" 
                   class="btn btn-sm w-100 rounded-pill d-flex align-items-center justify-content-center gap-2 px-3 py-2 fw-semibold text-danger border" 
                   style="background: rgba(239, 68, 68, 0.08); border-color: rgba(239, 68, 68, 0.2) !important; font-size:0.82rem; transition:all 0.2s ease;"
                   onmouseover="this.style.background='rgba(239,68,68,0.18)'" 
                   onmouseout="this.style.background='rgba(239,68,68,0.08)'"
                   title="Đăng xuất khỏi hệ thống">
                    <span class="material-symbols-outlined fs-5 text-danger">logout</span>
                    <span>Đăng xuất</span>
                </a>
            </div>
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

                    ['calendar_today',  'Ngày tham gia', $joinDate],
                    ['schedule',        'Đăng nhập cuối',$lastLogin],
                ];

                $role = strtolower(trim($user['role'] ?? ''));
                if ($role === 'teacher') {
                    $infos[] = ['work', 'Kinh nghiệm', !empty($user['experience_years']) ? e($user['experience_years']) . ' năm' : 'Chưa cập nhật'];
                    $infos[] = ['workspace_premium', 'Chứng chỉ', e($user['certificates'] ?? 'Chưa cập nhật')];
                    $infos[] = ['school', 'Chuyên môn', e($user['specialization'] ?? 'Chưa cập nhật')];
                } elseif ($role === 'student') {
                    $infos[] = ['badge', 'Số CCCD', e($user['identity_card'] ?? 'Chưa cập nhật')];
                    $infos[] = ['school', 'Trường/Lớp', e($user['school_name'] ?? 'Chưa cập nhật')];
                    $infos[] = ['family_restroom', 'SĐT Phụ huynh', e($user['parent_phone'] ?? 'Chưa cập nhật')];
                    $infos[] = ['track_changes', 'Mục tiêu học tập', e($user['study_goal'] ?? 'Chưa cập nhật')];
                    $infos[] = ['login', 'Điểm đầu vào', e($user['entry_score'] ?? 'Chưa cập nhật')];
                    $infos[] = ['trending_up', 'Điểm hiện tại', e($user['current_score'] ?? 'Chưa cập nhật')];
                }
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
            <p class="mb-0 fw-medium" style="font-size:0.78rem;color:var(--outline);">Cập nhật họ tên, số điện thoại, địa chỉ, ngày sinh và ảnh đại diện.</p>
        </div>
        <span class="material-symbols-outlined acc-chevron ms-auto flex-shrink-0"
              style="font-size:1.3rem;color:var(--outline);transition:transform 0.3s ease;">expand_more</span>
    </button>

    <!-- Body (ẩn/hiện) -->
    <div class="acc-body" style="overflow:hidden;max-height:0;transition:max-height 0.4s ease,opacity 0.3s ease;opacity:0;">
        <div style="border-top:1px solid var(--surface-container-high);margin-top:1rem;padding-top:1.25rem;">
            <form action="<?= url('profile/update') ?>" method="POST"
                  enctype="multipart/form-data" id="profileForm" novalidate>
                <?= csrfField() ?>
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



                    <!-- Ô mở file ảnh để lưu ảnh (phần cập nhật thông tin cơ bản) -->
                    <div class="col-12">
                        <label class="fw-bold mb-2 d-block" style="font-size:0.82rem;">
                            Ảnh đại diện (Chọn file ảnh mới)
                        </label>
                        <input type="file" id="formAvatarInput" name="avatar" accept="image/*"
                               class="form-control rounded-3 <?= isset($errors['avatar']) ? 'is-invalid' : '' ?>"
                               style="border:1.5px solid var(--outline-variant);padding:10px 14px;font-size:0.875rem;"
                               onchange="previewFormAvatar(this)">
                        <div class="fw-medium mt-1" style="font-size:0.75rem;color:var(--outline);">
                            Chấp nhận ảnh JPG, PNG, GIF, WEBP. Tối đa 3MB.
                        </div>
                        <?php if (isset($errors['avatar'])): ?>
                        <div class="invalid-feedback fw-bold d-block"><?= e($errors['avatar']) ?></div>
                        <?php endif; ?>

                        <!-- Card preview nhỏ khi chọn ảnh ở form cơ bản -->
                        <div id="formAvatarPreviewContainer" class="mt-2 align-items-center gap-3 p-3 rounded-3"
                             style="display:none;background:var(--surface-container-low);border:1px dashed var(--outline-variant);">
                            <img id="formAvatarThumb" src="" alt="Avatar Thumb"
                                 class="rounded-circle border border-2 flex-shrink-0"
                                 style="width:52px;height:52px;object-fit:cover;border-color:var(--primary)!important;">
                            <div class="flex-grow-1">
                                <div class="fw-bold" style="font-size:0.85rem;" id="formAvatarName"></div>
                                <div class="fw-medium" style="font-size:0.75rem;color:var(--outline);" id="formAvatarSize"></div>
                            </div>
                            <button type="button" onclick="clearFormAvatar()"
                                    class="btn btn-sm rounded-pill d-flex align-items-center justify-content-center"
                                    style="width:32px;height:32px;background:transparent;border:none;color:var(--error);"
                                    title="Xóa ảnh đã chọn">
                                <span class="material-symbols-outlined" style="font-size:1.2rem;">delete</span>
                            </button>
                        </div>
                    </div>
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
                <?= csrfField() ?>
                <div class="mx-auto" style="max-width:650px;">
                    <div class="d-flex flex-column gap-4">
                        <!-- Mật khẩu hiện tại -->
                        <div>
                            <label class="fw-bold mb-2 d-block" style="font-size:0.9rem;color:var(--on-surface);">
                                Mật khẩu hiện tại <span class="text-danger">*</span>
                            </label>
                            <div class="position-relative">
                                <input type="password" name="current_password" id="curPw"
                                       class="form-control rounded-4 pe-5 <?= isset($errors['current_password']) ? 'is-invalid' : '' ?>"
                                       style="border:1.5px solid var(--outline-variant);padding:12px 16px;font-size:0.95rem;border-radius:12px;"
                                       placeholder="Nhập mật khẩu" required>
                                <button type="button" class="position-absolute top-50 end-0 translate-middle-y me-3 btn p-0 border-0 bg-transparent d-flex align-items-center justify-content-center"
                                        style="cursor:pointer;" onclick="togglePw('curPw','eyeCur')">
                                    <span class="material-symbols-outlined" id="eyeCur" style="font-size:1.3rem;color:#94a3b8;">visibility_off</span>
                                </button>
                            </div>
                            <?php if (isset($errors['current_password'])): ?>
                            <div class="fw-bold mt-1" style="font-size:0.78rem;color:var(--error);"><?= e($errors['current_password']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Mật khẩu mới -->
                        <div>
                            <label class="fw-bold mb-2 d-block" style="font-size:0.9rem;color:var(--on-surface);">
                                Mật khẩu mới <span class="text-danger">*</span>
                            </label>
                            <div class="position-relative">
                                <input type="password" name="new_password" id="newPw"
                                       class="form-control rounded-4 pe-5 <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>"
                                       style="border:1.5px solid var(--outline-variant);padding:12px 16px;font-size:0.95rem;border-radius:12px;"
                                       placeholder="Nhập mật khẩu" required>
                                <button type="button" class="position-absolute top-50 end-0 translate-middle-y me-3 btn p-0 border-0 bg-transparent d-flex align-items-center justify-content-center"
                                        style="cursor:pointer;" onclick="togglePw('newPw','eyeNew')">
                                    <span class="material-symbols-outlined" id="eyeNew" style="font-size:1.3rem;color:#94a3b8;">visibility_off</span>
                                </button>
                            </div>
                            <?php if (isset($errors['new_password'])): ?>
                            <div class="fw-bold mt-1" style="font-size:0.78rem;color:var(--error);"><?= e($errors['new_password']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Nhập lại mật khẩu mới -->
                        <div>
                            <label class="fw-bold mb-2 d-block" style="font-size:0.9rem;color:var(--on-surface);">
                                Nhập lại mật khẩu mới <span class="text-danger">*</span>
                            </label>
                            <div class="position-relative">
                                <input type="password" name="confirm_password" id="cfmPw"
                                       class="form-control rounded-4 pe-5 <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                                       style="border:1.5px solid var(--outline-variant);padding:12px 16px;font-size:0.95rem;border-radius:12px;"
                                       placeholder="Nhập mật khẩu" required>
                                <button type="button" class="position-absolute top-50 end-0 translate-middle-y me-3 btn p-0 border-0 bg-transparent d-flex align-items-center justify-content-center"
                                        style="cursor:pointer;" onclick="togglePw('cfmPw','eyeCfm')">
                                    <span class="material-symbols-outlined" id="eyeCfm" style="font-size:1.3rem;color:#94a3b8;">visibility_off</span>
                                </button>
                            </div>
                            <?php if (isset($errors['confirm_password'])): ?>
                            <div class="fw-bold mt-1" style="font-size:0.78rem;color:var(--error);"><?= e($errors['confirm_password']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Nút Lưu mật khẩu theo theme hiện tại -->
                    <div class="d-flex justify-content-center mt-4 pt-3">
                        <button type="submit" id="pwBtn"
                                class="btn rounded-pill fw-bold text-white d-inline-flex align-items-center justify-content-center gap-2"
                                style="background:var(--primary);border:none;padding:12px 42px;font-size:0.95rem;box-shadow:0 4px 14px rgba(26,52,100,0.25);transition:all 0.25s ease;"
                                onmouseover="this.style.opacity='0.9';this.style.transform='translateY(-1px)'"
                                onmouseout="this.style.opacity='1';this.style.transform='translateY(0)'">
                            <span class="material-symbols-outlined" style="font-size:1.15rem;">lock</span>
                            <span id="pwTxt">Lưu mật khẩu</span>
                            <span id="pwSpinner" class="spinner-border spinner-border-sm d-none"></span>
                        </button>
                    </div>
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
    const hasInfoError = <?= (isset($errors['full_name']) || isset($errors['phone']) || isset($errors['address']) || isset($errors['gender']) || isset($errors['birth_date']) || isset($errors['avatar'])) ? 'true' : 'false' ?>;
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
    icon.textContent = show ? 'visibility' : 'visibility_off';
    inp.focus();
}

// Lưu sẵn source avatar ban đầu
const originalAvatarSrc = '<?= get_image($user['avatar'] ?? '', $defaultAvatar) ?>';

// 1. Xử lý cho chọn ảnh nhanh ở phần Ảnh đại diện
function previewQuickAvatar(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    const reader = new FileReader();
    reader.onload = function(e) {
        const preview = document.getElementById('avatarPreview');
        if (preview) preview.src = e.target.result;
        const actions = document.getElementById('quickAvatarActions');
        if (actions) actions.style.setProperty('display', 'flex', 'important');
    };
    reader.readAsDataURL(file);
}

function cancelQuickAvatar() {
    const input = document.getElementById('quickAvatarInput');
    if (input) input.value = '';
    const preview = document.getElementById('avatarPreview');
    if (preview) preview.src = originalAvatarSrc;
    const actions = document.getElementById('quickAvatarActions');
    if (actions) actions.style.setProperty('display', 'none', 'important');
}

// 2. Xử lý cho ô chọn ảnh trong phần Thông tin cơ bản
function previewFormAvatar(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    const reader = new FileReader();
    reader.onload = function(e) {
        const preview = document.getElementById('avatarPreview');
        if (preview) preview.src = e.target.result;
        const thumb = document.getElementById('formAvatarThumb');
        if (thumb) thumb.src = e.target.result;
        const container = document.getElementById('formAvatarPreviewContainer');
        if (container) container.style.display = 'flex';
        const name = document.getElementById('formAvatarName');
        if (name) name.textContent = file.name;
        const size = document.getElementById('formAvatarSize');
        if (size) size.textContent = (file.size / 1024).toFixed(0) + ' KB';
    };
    reader.readAsDataURL(file);
}

function clearFormAvatar() {
    const input = document.getElementById('formAvatarInput');
    if (input) input.value = '';
    const container = document.getElementById('formAvatarPreviewContainer');
    if (container) container.style.display = 'none';
    const preview = document.getElementById('avatarPreview');
    if (preview) preview.src = originalAvatarSrc;
}

// Spinner khi submit form avatar nhanh
document.getElementById('quickAvatarForm')?.addEventListener('submit', function() {
    const btn = document.getElementById('saveAvatarBtn');
    if (btn) btn.disabled = true;
    const txt = document.getElementById('saveAvatarTxt');
    if (txt) txt.style.opacity = '0.7';
    const sp = document.getElementById('saveAvatarSpinner');
    if (sp) sp.classList.remove('d-none');
});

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
    } else {
        const btn = document.getElementById('pwBtn');
        if (btn) btn.disabled = true;
        const txt = document.getElementById('pwTxt');
        if (txt) txt.style.opacity = '0.7';
        const sp = document.getElementById('pwSpinner');
        if (sp) sp.classList.remove('d-none');
    }
});

// ═══ Profile Theme Toggle & Switch Sync ═══
(function () {
    const toggleBtn = document.getElementById('profileThemeToggleBtn');
    const themeSwitch = document.getElementById('profileThemeSwitch');
    const icon = document.getElementById('profileThemeIcon');
    const text = document.getElementById('profileThemeText');
    const html = document.documentElement;

    function syncProfileTheme(theme) {
        const isDark = theme === 'dark';
        if (themeSwitch) themeSwitch.checked = isDark;
        if (icon) {
            icon.textContent = isDark ? 'light_mode' : 'dark_mode';
            icon.className = isDark ? 'material-symbols-outlined fs-5 text-warning' : 'material-symbols-outlined fs-5 text-secondary';
        }
        if (text) {
            text.textContent = isDark ? 'Giao diện tối' : 'Chế độ tối';
        }
    }

    const currentTheme = localStorage.getItem('site-theme') || html.getAttribute('data-theme') || 'light';
    syncProfileTheme(currentTheme);

    if (toggleBtn) {
        toggleBtn.addEventListener('click', (e) => {
            const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('site-theme', next);
            syncProfileTheme(next);
            window.dispatchEvent(new CustomEvent('siteThemeChanged', { detail: { theme: next } }));
        });
    }

    if (themeSwitch) {
        themeSwitch.addEventListener('click', (e) => {
            e.stopPropagation();
        });
        themeSwitch.addEventListener('change', (e) => {
            e.stopPropagation();
            const next = themeSwitch.checked ? 'dark' : 'light';
            html.setAttribute('data-theme', next);
            localStorage.setItem('site-theme', next);
            syncProfileTheme(next);
            window.dispatchEvent(new CustomEvent('siteThemeChanged', { detail: { theme: next } }));
        });
    }

    window.addEventListener('siteThemeChanged', (e) => {
        if (e.detail && e.detail.theme) {
            syncProfileTheme(e.detail.theme);
        }
    });
})();
</script>
