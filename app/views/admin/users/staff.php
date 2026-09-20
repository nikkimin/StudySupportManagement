<?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
<div class="d-flex justify-content-end align-items-center mb-4">
    <div class="dropdown">
        <button class="btn px-4 py-2 fw-bold rounded-pill text-white dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" style="background-color: var(--primary); box-shadow: 0 4px 15px rgba(26,52,100,0.2);">
            <span class="material-symbols-outlined fs-5">person_add</span> Thêm Mới
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
            <li><a class="dropdown-item py-2" href="<?= url('admin/users/create') ?>"><span class="material-symbols-outlined align-middle me-2 fs-6">person</span> Thêm bình thường</a></li>
            <li><a class="dropdown-item py-2" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quickAddStaffModal"><span class="material-symbols-outlined align-middle me-2 fs-6">bolt</span> Thêm nhanh</a></li>
        </ul>
    </div>
</div>
<?php endif; ?>

<div class="card-custom p-0 overflow-hidden border-0 mb-4">
    <!-- Quick Filter Pills -->
    <div class="px-4 pt-3 pb-2 border-bottom d-flex flex-wrap gap-2 align-items-center" style="background:white;">
        <?php
        $curRoleArr = (array)($role ?? []);
        $quickOpts = [
            'all'     => 'Tất cả nhân sự',
            'teacher' => 'Giáo viên',
            'manager' => 'Quản lý',
            'admin'   => 'Quản trị viên',
        ];
        foreach ($quickOpts as $optKey => $optLbl):
            $isActive = ($optKey === 'all' && (empty($curRoleArr) || count($curRoleArr) >= 3)) || (count($curRoleArr) === 1 && in_array($optKey, $curRoleArr));
            $targetUrl = ($optKey === 'all')
                ? url('admin/users/staff?' . http_build_query(array_diff_key($_GET, ['role' => ''])))
                : url('admin/users/staff?' . http_build_query(array_merge($_GET, ['role' => [$optKey], 'page' => 1])));
        ?>
            <a href="<?= e($targetUrl) ?>" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>" style="font-size:0.8rem;">
                <?= e($optLbl) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Filter -->
    <form method="GET" action="<?= url('admin/users/staff') ?>" class="px-4 py-3 border-bottom m-0 bg-surface-container-low" id="filterForm">
        <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-md-center">
            <div class="d-flex flex-column flex-md-row gap-2 flex-grow-1" style="max-width: 600px;">
                <!-- Search -->
                <div class="position-relative flex-grow-1">
                    <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3"
                          style="color:var(--outline);font-size:1.1rem;pointer-events:none;">search</span>
                    <input type="text" name="search" class="form-control rounded-pill border-0 fw-medium w-100"
                           placeholder="Tìm kiếm tên, email..." value="<?= e($search ?? '') ?>" 
                           style="background:white;padding:10px 16px 10px 44px;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                </div>

                <!-- Filter Toggle Button -->
                <?php 
                    $isRoleFiltered = isset($_GET['role']) && (!is_array($_GET['role']) || count($_GET['role']) < 2);
                    $hasFilters = ($isRoleFiltered || !empty($_GET['status']) || !empty($_GET['gender']) || !empty($_GET['address']) || !empty($_GET['login_time']));
                ?>
                <button class="btn rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 flex-shrink-0"
                        type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?= $hasFilters ? 'true' : 'false' ?>"
                        style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                    <span class="material-symbols-outlined" style="font-size:1rem;">filter_list</span>
                    Lọc
                    <?php 
                        $filterCount = ($isRoleFiltered ? count((array)($_GET['role'] ?? [])) : 0) + count((array)($status ?? [])) + count((array)($gender ?? [])) + (!empty($address) ? 1 : 0) + (!empty($loginTime) ? 1 : 0);
                        if ($filterCount > 0) echo "<span class='badge bg-primary rounded-circle ms-1'>{$filterCount}</span>";
                    ?>
                </button>

                <button class="btn btn-toggle-columns rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 flex-shrink-0"
                        type="button" id="toggleAllColumnsBtn"
                        style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                    <span class="material-symbols-outlined" style="font-size:1rem;">view_column</span>
                    Hiển thị tất cả cột
                </button>
            </div>

            <!-- Sort -->
            <div class="d-flex align-items-center flex-shrink-0">
                <input type="hidden" name="sort" id="sortHidden" value="<?= e($sort ?? 'id_desc') ?>">
                <div class="dropdown">
                    <button class="btn dropdown-toggle rounded-pill fw-bold d-flex align-items-center gap-2" type="button"
                            data-bs-toggle="dropdown"
                            style="background-color: var(--surface-container); color: var(--primary); border: 1px solid var(--outline-variant); padding: 8px 20px;">
                        <span class="material-symbols-outlined fs-6">sort</span>
                        <?php
                        $sortMap = ['id_desc' => 'Mới nhất', 'id_asc' => 'Cũ nhất', 'name_asc' => 'Tên A–Z', 'name_desc' => 'Tên Z–A'];
                        echo $sortMap[$sort ?? 'id_desc'] ?? 'Mới nhất';
                        ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 mt-2 p-2" style="min-width:180px;">
                        <?php foreach($sortMap as $k => $v): ?>
                            <li><a class="dropdown-item rounded-3 mb-1 <?= ($sort ?? 'id_desc')===$k?'active-dropdown':'' ?>" href="javascript:void(0)" onclick="document.getElementById('sortHidden').value='<?= e($k) ?>'; document.getElementById('filterForm').submit();"><?= e($v) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Filter Collapse Panel -->
        <div class="collapse <?= $hasFilters ? 'show' : '' ?> mt-3" id="filterCollapse">
            <div class="card card-body border-0 shadow-sm rounded-4" style="background:var(--surface-container-lowest);">
                <div class="row g-4">
                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Vai trò</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả vai trò">
                                    <?php 
                                    $selected = (array)($role ?? []);
                                    $labels = ['admin' => 'Admin', 'teacher' => 'Giáo viên', 'manager' => 'Quản lý'];
                                    $selectedNames = [];
                                    foreach ($selected as $s) {
                                        if (isset($labels[$s])) $selectedNames[] = $labels[$s];
                                    }
                                    if (empty($selectedNames) || count($selectedNames) == 3) {
                                        echo '<span class="text-muted">Tất cả vai trò</span>';
                                    } elseif (count($selectedNames) === 1) {
                                        echo e($selectedNames[0]);
                                    } else {
                                        echo 'Đã chọn (' . count($selectedNames) . ')';
                                    }
                                    ?>
                                </span>
                                <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                            </button>
                            <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                                <div class="d-flex flex-column gap-2">
                                    <?php
                                    $roleFilters = ['admin' => 'Admin', 'teacher' => 'Giáo viên', 'manager' => 'Quản lý'];
                                    foreach ($roleFilters as $val => $label):
                                        $isChecked = in_array($val, (array)($role ?? []));
                                    ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="role[]" value="<?= e($val) ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= e($label) ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Trạng thái</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả trạng thái">
                                    <?php 
                                    $selected = (array)($status ?? []);
                                    $labels = ['active' => 'Đang hoạt động', 'inactive' => 'Ngừng hoạt động'];
                                    $selectedNames = [];
                                    foreach ($selected as $s) {
                                        if (isset($labels[$s])) $selectedNames[] = $labels[$s];
                                    }
                                    if (empty($selectedNames)) {
                                        echo '<span class="text-muted">Tất cả trạng thái</span>';
                                    } elseif (count($selectedNames) === 1) {
                                        echo e($selectedNames[0]);
                                    } else {
                                        echo 'Đã chọn (' . count($selectedNames) . ')';
                                    }
                                    ?>
                                </span>
                                <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                            </button>
                            <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                                <div class="d-flex flex-column gap-2">
                                    <?php
                                    $statusFilters = ['active' => 'Đang hoạt động', 'inactive' => 'Ngừng hoạt động'];
                                    foreach ($statusFilters as $val => $label):
                                        $isChecked = in_array($val, (array)($status ?? []));
                                    ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="status[]" value="<?= e($val) ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= e($label) ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Giới tính</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả giới tính">
                                    <?php 
                                    $selectedGender = (array)($gender ?? []);
                                    $genderLabels = ['male' => 'Nam', 'female' => 'Nữ', 'other' => 'Khác', 'empty' => 'Trống (Không có)'];
                                    $selectedGenderNames = [];
                                    foreach ($selectedGender as $g) {
                                        if (isset($genderLabels[$g])) $selectedGenderNames[] = $genderLabels[$g];
                                    }
                                    if (empty($selectedGenderNames)) {
                                        echo '<span class="text-muted">Tất cả giới tính</span>';
                                    } elseif (count($selectedGenderNames) === 1) {
                                        echo e($selectedGenderNames[0]);
                                    } else {
                                        echo 'Đã chọn (' . count($selectedGenderNames) . ')';
                                    }
                                    ?>
                                </span>
                                <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                            </button>
                            <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                                <div class="d-flex flex-column gap-2">
                                    <?php
                                    foreach ($genderLabels as $val => $label):
                                        $isChecked = in_array($val, (array)($gender ?? []));
                                    ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="gender[]" value="<?= e($val) ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= e($label) ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Địa chỉ</h6>
                        <div class="input-group">
                            <div class="input-group-text bg-white border-end-0">
                                <input class="form-check-input mt-0" type="checkbox" name="address_enabled" <?= isset($_GET['address_enabled']) || !empty($address) ? 'checked' : '' ?> onchange="document.getElementById('address_input').disabled = !this.checked; if(!this.checked) document.getElementById('address_input').value = '';">
                            </div>
                            <input type="text" id="address_input" name="address" class="form-control px-3 border-start-0" value="<?= $address === 'empty' ? '' : e($address ?? '') ?>" placeholder="Tìm địa chỉ (hoặc để trống)" style="font-size:0.85rem;" <?= !(isset($_GET['address_enabled']) || !empty($address)) ? 'disabled' : '' ?>>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Đăng nhập lần cuối (trong vòng)</h6>
                        <div class="d-flex gap-2">
                            <input type="number" name="login_time" class="form-control rounded-3 px-3" min="1" step="1" value="<?= $loginTime > 0 ? e($loginTime) : '' ?>" placeholder="VD: 5" style="font-size:0.85rem; max-width: 120px;">
                            <select name="login_unit" class="form-select rounded-3 px-3" style="font-size:0.85rem;">
                                <option value="DAY" <?= ($loginUnit ?? 'DAY') === 'DAY' ? 'selected' : '' ?>>Ngày</option>
                                <option value="HOUR" <?= ($loginUnit ?? 'DAY') === 'HOUR' ? 'selected' : '' ?>>Giờ</option>
                                <option value="MINUTE" <?= ($loginUnit ?? 'DAY') === 'MINUTE' ? 'selected' : '' ?>>Phút</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <?php if ($search || $hasFilters): ?>
                        <a href="<?= url('admin/users/staff') ?>" class="btn btn-outline-danger rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Xóa lọc</a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Áp dụng</button>
                </div>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="bg-surface-container">
                <tr>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">STT</th>
                    <th class="column-extra px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">ID</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">Họ tên & Email</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">Vai trò</th>
                    <th class="column-extra px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">Địa chỉ</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">Giới tính</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">Số CCCD</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">Số điện thoại</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">Trạng thái</th>
                    <th class="column-extra px-4 py-4 text-outline text-uppercase fw-bolder border-bottom column-extra" style="font-size:0.75rem; letter-spacing:1px;">Ngày tạo</th>
                    <th class="column-extra px-4 py-4 text-outline text-uppercase fw-bolder border-bottom column-extra" style="font-size:0.75rem; letter-spacing:1px;">Cập nhật</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom text-end" style="font-size:0.75rem; letter-spacing:1px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $stt = isset($page, $limit) ? ($page - 1) * $limit + 1 : (isset($stt) ? $stt : 1); ?>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $u): ?>
                    <tr class="hover-bg-surface-low border-bottom">

                        <!-- ID -->
                        <td class="px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            <span class="fw-bold text-outline"><?= $stt++ ?></span>
                        </td>
                        <td class="column-extra px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            #LS-<?= str_pad($u['id'], 4, '0', STR_PAD_LEFT) ?>
                        </td>

                        <!-- Họ tên & Email -->
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <?= renderAvatar($u['avatar'] ?? null, $u['full_name'], 44, '0.85rem', '', $u['role'] ?? 'teacher') ?>
                                <div>
                                    <p class="mb-0 fw-bolder text-on-surface" style="font-size:0.95rem;"><?= e($u['full_name']) ?></p>
                                    <p class="mb-0 text-outline fw-medium" style="font-size:0.8rem;"><?= e($u['email']) ?></p>
                                </div>
                            </div>
                        </td>

                        <!-- Vai trò -->
                        <td class="px-4 py-3">
                            <?php
                            $roleStyle = match($u['role']) {
                                'admin'   => 'background:var(--secondary-container); color:var(--on-secondary-container); border-color:var(--outline-variant)',
                                'teacher' => 'background:var(--primary-container); color:var(--on-primary-container); border-color:var(--outline-variant)',
                                'manager' => 'background:var(--tertiary-container); color:var(--on-tertiary-container); border-color:var(--outline-variant)',
                                default   => 'background:var(--surface-container-high); color:var(--on-surface-variant); border-color:var(--outline-variant)',
                            };
                            $roleLabel = match($u['role']) {
                                'admin'   => 'Admin',
                                'teacher' => 'Teacher',
                                'manager' => 'Manager',
                                default   => 'Student',
                            };
                            ?>
                            <span class="badge rounded-pill fw-bolder text-uppercase border"
                                  style="<?= $roleStyle ?>; font-size:0.65rem; padding:5px 12px; letter-spacing:0.5px;">
                                <?= e($roleLabel) ?>
                            </span>
                        </td>

                        <!-- Địa chỉ -->
                        <td class="column-extra px-4 py-3 text-on-surface" style="font-size:0.85rem;">
                            <?= !empty($u['address']) ? e($u['address']) : '<span class="text-outline fst-italic">—</span>' ?>
                        </td>

                        <!-- Giới tính -->
                        <td class="px-4 py-3">
                            <?php if ($u['gender'] === 'male'): ?>
                                <span class="badge bg-primary-custom rounded-pill">Nam</span>
                            <?php elseif ($u['gender'] === 'female'): ?>
                                <span class="badge bg-danger rounded-pill">Nữ</span>
                            <?php elseif ($u['gender'] === 'other'): ?>
                                <span class="badge bg-secondary rounded-pill">Khác</span>
                            <?php else: ?>
                                <span class="text-outline fst-italic" style="font-size:0.85rem;">Trống</span>
                            <?php endif; ?>
                        </td>

                        <!-- Số CCCD -->
                        <td class="px-4 py-3 text-on-surface" style="font-size:0.85rem;">
                            <?= !empty($u['identity_card']) ? e($u['identity_card']) : '<span class="text-outline fst-italic">—</span>' ?>
                        </td>

                        <!-- Số điện thoại -->
                        <td class="px-4 py-3 text-on-surface" style="font-size:0.85rem;">
                            <?= !empty($u['phone']) ? e($u['phone']) : '<span class="text-outline fst-italic">—</span>' ?>
                        </td>

                        <!-- Trạng thái -->
                        <td class="px-4 py-3">
                            <?php if (($u['status'] ?? 'active') === 'active'): ?>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle" style="width:8px;height:8px;background-color:var(--primary);"></div>
                                <span class="fw-bold text-on-surface" style="font-size:0.85rem;">Hoạt động</span>
                            </div>
                            <?php else: ?>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle" style="width:8px;height:8px;background-color:var(--outline);"></div>
                                <span class="fw-bold text-outline" style="font-size:0.85rem;">Vô hiệu</span>
                            </div>
                            <?php endif; ?>
                        </td>

                        <!-- Ngày tạo & Cập nhật -->
                        <td class="px-4 py-3 column-extra text-on-surface" style="font-size:0.85rem;">
                            <?= !empty($u['created_at']) ? date('d/m/Y H:i', strtotime($u['created_at'])) : '<span class="text-outline fst-italic">Chưa cập nhật</span>' ?>
                        </td>
                        <td class="px-4 py-3 column-extra text-on-surface" style="font-size:0.85rem;">
                            <?= !empty($u['updated_at']) ? date('d/m/Y H:i', strtotime($u['updated_at'])) : '<span class="text-outline fst-italic">Chưa cập nhật</span>' ?>
                        </td>


                        <td class="px-4 py-3 text-end">
                            <div class="dropdown">
                                <button class="btn btn-link text-outline p-2 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Cài đặt">
                                    <span class="material-symbols-outlined fs-5">settings</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2">
                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="<?= url('admin/users/edit/' . (int)$u['id'] . '?view=1') ?>"><span class="material-symbols-outlined" style="font-size: 1.1rem;">visibility</span> Xem</a></li>
                                    <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="<?= url('admin/users/edit/' . (int)$u['id']) ?>"><span class="material-symbols-outlined" style="font-size: 1.1rem;">edit</span> Sửa</a></li>
                                    <?php if ((int)$u['id'] !== (int)($currentUser['id'] ?? 0)): ?>
                                    <li>
                                        <form action="<?= url('admin/users/toggle-status/' . (int)$u['id']) ?>" method="POST" class="d-inline w-100">
                                            <?= csrfField() ?>
                                            <button type="submit" class="dropdown-item d-flex align-items-center gap-2 w-100 text-start border-0 bg-transparent">
                                                <span class="material-symbols-outlined" style="font-size:1.1rem;"><?= ($u['status'] ?? 'active') === 'active' ? 'block' : 'check_circle' ?></span>
                                                <?= ($u['status'] ?? 'active') === 'active' ? 'Vô hiệu hóa' : 'Kích hoạt' ?>
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <form action="<?= url('admin/users/delete/' . (int)$u['id']) ?>" method="POST" class="d-inline form-delete-user w-100" data-role="<?= e($u['role']) ?>" data-name="<?= e($u['full_name']) ?>">
                                            <?= csrfField() ?>
                                            <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger w-100 text-start border-0 bg-transparent"><span class="material-symbols-outlined" style="font-size: 1.1rem;">delete</span> Xóa</button>
                                        </form>
                                    </li>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </td>

                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="100" class=" text-center py-5">
                            <span class="material-symbols-outlined fs-1 text-outline-variant mb-3">sentiment_dissatisfied</span>
                            <p class="mb-0 fw-medium text-outline">Không tìm thấy nhân viên nào.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer: tổng số + phân trang thật -->
    <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
            Hiển thị <span class="fw-bold"><?= count($users ?? []) ?></span>
            / <span class="fw-bold"><?= $total ?? 0 ?></span> nhân viên
        </p>

        <?php if (($totalPages ?? 1) > 1): ?>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1">
                <!-- Prev -->
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/users/staff?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_left</span>
                    </a>
                </li>

                <!-- Pages -->
                <?php for ($p = 1; $p <= ($totalPages ?? 1); $p++): ?>
                <li class="page-item <?= $p === ($page ?? 1) ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === ($page ?? 1) ? 'bg-primary-custom text-white shadow-sm' : 'bg-transparent text-outline' ?>"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/users/staff?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>">
                        <?= $p ?>
                    </a>
                </li>
                <?php endfor; ?>

                <!-- Next -->
                <li class="page-item <?= ($page ?? 1) >= ($totalPages ?? 1) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/users/staff?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_right</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>

</div>

<!-- Quick Add Modal -->
<div class="modal fade" id="quickAddStaffModal" tabindex="-1" aria-labelledby="quickAddStaffModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom">
        <h5 class="modal-title fw-bold" id="quickAddStaffModalLabel">Thêm nhanh Nhân viên</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?= url('admin/users/staff/quick-add') ?>" method="POST" id="quickAddStaffForm">
          <?= csrfField() ?>
          <div class="modal-body p-4">
              <div id="quickAddStaffRows">
                  <div class="row g-2 mb-3 align-items-end quick-add-row">
                      <div class="col-md-3">
                          <label class="form-label fw-bold">Họ tên <span class="text-danger">*</span></label>
                          <input type="text" name="users[0][name]" class="form-control rounded-3" required placeholder="Tên nhân viên">
                      </div>
                      <div class="col-md-3">
                          <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                          <input type="email" name="users[0][email]" class="form-control rounded-3" required placeholder="Nhập email">
                      </div>
                      <div class="col-md-3">
                          <label class="form-label fw-bold">Phân quyền</label>
                          <select name="users[0][role]" class="form-select rounded-3">
                              <option value="teacher">Giảng viên</option>
                              <option value="manager">Quản lý</option>
                              <option value="admin">Quản trị viên</option>
                          </select>
                      </div>
                      <div class="col-md-2">
                          <label class="form-label fw-bold">Mật khẩu</label>
                          <input type="text" name="users[0][password]" class="form-control rounded-3" placeholder="123456">
                      </div>
                      <div class="col-md-1 text-end">
                          <button type="button" class="btn btn-outline-danger border-0 remove-row-btn" disabled style="padding:0.375rem 0.5rem;"><span class="material-symbols-outlined fs-5 align-middle">delete</span></button>
                      </div>
                  </div>
              </div>
              <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold" id="addMoreStaffRowBtn">
                  <span class="material-symbols-outlined align-middle fs-6">add</span> Thêm nhân viên khác
              </button>
          </div>
          <div class="modal-footer border-top gap-2 px-4 py-3">
            <button type="button" class="btn btn-outline-secondary rounded-pill fw-bold px-4" data-bs-dismiss="modal">Hủy</button>
            <button type="submit" class="btn btn-primary rounded-pill fw-bold px-4">Thêm ngay</button>
          </div>
      </form>
    </div>
  </div>
</div>

<style>
.hover-bg-surface-low { transition: background-color 0.2s; }
.hover-bg-surface-low:hover { background-color: var(--surface-container) !important; }
.hover-bg-surface:hover { background-color: var(--surface-container-high); }
.dropdown-item.active-dropdown {
    background-color: var(--primary-container);
    color: var(--on-primary-container) !important;
    font-weight: 700 !important;
}
.dropdown-item:hover:not(.active-dropdown) {
    background-color: var(--surface-container-high);
    color: var(--primary);
}
</style>

<script>
document.querySelectorAll('.form-delete-user').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const role = this.dataset.role;
        const name = this.dataset.name;

        if (role === '<?= ROLE_ADMIN ?>') {
            const pwd = prompt(`Tài khoản "${name}" có quyền Quản trị viên.\nNhập mật khẩu CỦA BẠN để xác nhận xóa:`);
            if (!pwd) return;
            if (!pwd.trim()) { alert('Vui lòng nhập mật khẩu.'); return; }
            const inp = document.createElement('input');
            inp.type = 'hidden'; inp.name = 'admin_password'; inp.value = pwd;
            this.appendChild(inp);
        } else {
            if (!confirm(`Xóa tài khoản "${name}"?\nHành động này không thể hoàn tác.`)) return;
        }
        this.submit();
    });
});

let staffRowIdx = 1;
document.getElementById('addMoreStaffRowBtn')?.addEventListener('click', function() {
    const container = document.getElementById('quickAddStaffRows');
    const newRow = document.createElement('div');
    newRow.className = 'row g-2 mb-3 align-items-end quick-add-row';

    // Col 1: Name
    const colName = document.createElement('div');
    colName.className = 'col-md-3';
    const lblName = document.createElement('label');
    lblName.className = 'form-label fw-bold';
    lblName.textContent = 'Họ tên ';
    const reqStar1 = document.createElement('span');
    reqStar1.className = 'text-danger';
    reqStar1.textContent = '*';
    lblName.appendChild(reqStar1);
    const inpName = document.createElement('input');
    inpName.type = 'text';
    inpName.name = `users[${staffRowIdx}][name]`;
    inpName.className = 'form-control rounded-3';
    inpName.required = true;
    inpName.placeholder = 'Tên nhân viên';
    colName.appendChild(lblName);
    colName.appendChild(inpName);

    // Col 2: Email
    const colEmail = document.createElement('div');
    colEmail.className = 'col-md-3';
    const lblEmail = document.createElement('label');
    lblEmail.className = 'form-label fw-bold';
    lblEmail.textContent = 'Email ';
    const reqStar2 = document.createElement('span');
    reqStar2.className = 'text-danger';
    reqStar2.textContent = '*';
    lblEmail.appendChild(reqStar2);
    const inpEmail = document.createElement('input');
    inpEmail.type = 'email';
    inpEmail.name = `users[${staffRowIdx}][email]`;
    inpEmail.className = 'form-control rounded-3';
    inpEmail.required = true;
    inpEmail.placeholder = 'Nhập email';
    colEmail.appendChild(lblEmail);
    colEmail.appendChild(inpEmail);

    // Col 3: Role
    const colRole = document.createElement('div');
    colRole.className = 'col-md-3';
    const lblRole = document.createElement('label');
    lblRole.className = 'form-label fw-bold';
    lblRole.textContent = 'Phân quyền';
    const selRole = document.createElement('select');
    selRole.name = `users[${staffRowIdx}][role]`;
    selRole.className = 'form-select rounded-3';
    selRole.add(new Option('Giảng viên', 'teacher'));
    selRole.add(new Option('Quản lý', 'manager'));
    selRole.add(new Option('Quản trị viên', 'admin'));
    colRole.appendChild(lblRole);
    colRole.appendChild(selRole);

    // Col 4: Password
    const colPass = document.createElement('div');
    colPass.className = 'col-md-2';
    const lblPass = document.createElement('label');
    lblPass.className = 'form-label fw-bold';
    lblPass.textContent = 'Mật khẩu';
    const inpPass = document.createElement('input');
    inpPass.type = 'text';
    inpPass.name = `users[${staffRowIdx}][password]`;
    inpPass.className = 'form-control rounded-3';
    inpPass.placeholder = '123456';
    colPass.appendChild(lblPass);
    colPass.appendChild(inpPass);

    // Col 5: Remove
    const colBtn = document.createElement('div');
    colBtn.className = 'col-md-1 text-end';
    const btnDel = document.createElement('button');
    btnDel.type = 'button';
    btnDel.className = 'btn btn-outline-danger border-0 remove-row-btn';
    btnDel.style.cssText = 'padding:0.375rem 0.5rem;';
    const delIcon = document.createElement('span');
    delIcon.className = 'material-symbols-outlined fs-5 align-middle';
    delIcon.textContent = 'delete';
    btnDel.appendChild(delIcon);
    colBtn.appendChild(btnDel);

    newRow.appendChild(colName);
    newRow.appendChild(colEmail);
    newRow.appendChild(colRole);
    newRow.appendChild(colPass);
    newRow.appendChild(colBtn);

    container.appendChild(newRow);
    staffRowIdx++;
    updateRemoveStaffButtons(container);
});

document.getElementById('quickAddStaffRows')?.addEventListener('click', function(e) {
    if(e.target.closest('.remove-row-btn')) {
        e.target.closest('.quick-add-row').remove();
        updateRemoveStaffButtons(this);
    }
});

function updateRemoveStaffButtons(container) {
    const rows = container.querySelectorAll('.quick-add-row');
    const btns = container.querySelectorAll('.remove-row-btn');
    if(rows.length > 1) {
        btns.forEach(btn => btn.disabled = false);
    } else {
        btns.forEach(btn => btn.disabled = true);
    }
}
</script>
