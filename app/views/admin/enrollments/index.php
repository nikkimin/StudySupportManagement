

<?php if (Session::hasFlash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo Session::getFlash('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php $pendingEnrollmentCount = (int)($pendingEnrollmentCount ?? 0); ?>
<?php if ($pendingEnrollmentCount > 0): ?>
<div class="alert alert-warning border-0 shadow-sm rounded-4 d-flex align-items-center justify-content-between p-3 mb-4">
    <div class="d-flex align-items-center gap-2">
        <span class="material-symbols-outlined fs-4 text-warning">pending_actions</span>
        <span>Có <strong><?= $pendingEnrollmentCount ?></strong> yêu cầu thay đổi Đăng ký ghi danh đang chờ Manager phê duyệt.</span>
    </div>
    <a href="<?= url((($currentUser['role'] ?? '') === ROLE_MANAGER) ? 'manager/change-requests?entity_type=enrollment&status=pending' : 'admin/change-requests?entity_type=enrollment&status=pending') ?>" class="btn btn-sm btn-warning fw-semibold rounded-pill px-3">
        Xem yêu cầu
    </a>
</div>
<?php endif; ?>

<div class="card-custom p-0 overflow-hidden border-0">
    <!-- Quick Filter Pills -->
    <div class="px-4 pt-3 pb-2 border-bottom d-flex flex-wrap gap-2 align-items-center" style="background:white;">
        <?php
        $curStatusArr = (array)($status ?? []);
        $quickOpts = [
            'all'       => 'Tất cả ghi danh',
            'active'    => 'Đang theo học',
            'pending'   => 'Chờ duyệt',
            'completed' => 'Đã hoàn thành',
            'dropped'   => 'Đã hủy',
        ];
        foreach ($quickOpts as $optKey => $optLbl):
            $isActive = ($optKey === 'all' && empty($curStatusArr)) || (count($curStatusArr) === 1 && in_array($optKey, $curStatusArr));
            $targetUrl = ($optKey === 'all')
                ? url('admin/enrollments?' . http_build_query(array_diff_key($_GET, ['status' => ''])))
                : url('admin/enrollments?' . http_build_query(array_merge($_GET, ['status' => [$optKey], 'page' => 1])));
        ?>
            <a href="<?= e($targetUrl) ?>" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>" style="font-size:0.8rem;">
                <?= e($optLbl) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Filter -->
    <form method="GET" action="<?= url('admin/enrollments') ?>" class="px-4 py-3 border-bottom m-0" style="background-color: var(--surface-container-low);">
        <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-md-center">
            <div class="d-flex flex-column flex-md-row gap-2 flex-grow-1" style="max-width: 600px;">
                <!-- Search -->
                <div class="position-relative flex-grow-1">
                    <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3"
                          style="color:var(--outline);font-size:1.1rem;pointer-events:none;">search</span>
                    <input type="text" name="keyword" class="form-control rounded-pill border-0 fw-medium w-100"
                           placeholder="Tên, Email hoặc Khóa học..." value="<?= e($keyword ?? '') ?>" 
                           style="background:white;padding:10px 16px 10px 44px;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                </div>
                
                <!-- Filter Toggle Button -->
                <?php 
                    $hasFilters = (!empty($status) || !empty($course_ids) || !empty($class_ids) || !empty($recentTime));
                ?>
                <button class="btn rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 flex-shrink-0"
                        type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?= $hasFilters ? 'true' : 'false' ?>"
                        style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                    <span class="material-symbols-outlined" style="font-size:1rem;">filter_list</span>
                    Lọc
                    <?php 
                        $filterCount = count((array)($status ?? [])) + count((array)($course_ids ?? [])) + count((array)($class_ids ?? [])) + (!empty($recentTime) ? 1 : 0);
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
            <!-- Sort would go here if there was one -->
        </div>

        <!-- Filter Collapse Panel -->
        <div class="collapse <?= $hasFilters ? 'show' : '' ?> mt-3" id="filterCollapse">
            <div class="card card-body border-0 shadow-sm rounded-4" style="background:var(--surface-container-lowest);">
                <div class="row g-4">
                    <!-- Dropdown Tickbox: Khóa học -->
                    <div class="col-12 col-md-4">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Khóa học</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả khóa học">
                                    <?php 
                                    $selectedCourses = (array)($course_ids ?? []);
                                    $selectedCourseNames = [];
                                    if (in_array('empty', $selectedCourses)) {
                                        $selectedCourseNames[] = 'Chưa xếp khóa học';
                                    }
                                    foreach (($courses ?? []) as $c) {
                                        if (in_array((string)$c['id'], $selectedCourses)) {
                                            $selectedCourseNames[] = $c['name'];
                                        }
                                    }
                                    if (empty($selectedCourseNames)) {
                                        echo '<span class="text-muted">Tất cả khóa học</span>';
                                    } elseif (count($selectedCourseNames) === 1) {
                                        echo e($selectedCourseNames[0]);
                                    } else {
                                        echo 'Đã chọn (' . count($selectedCourseNames) . ')';
                                    }
                                    ?>
                                </span>
                                <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                            </button>
                            <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                                <div class="d-flex flex-column gap-2">
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="course_ids[]" value="empty" <?= in_array('empty', (array)($course_ids ?? [])) ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span class="fw-bold text-warning">Chưa xếp khóa học</span>
                                    </label>
                                    <hr class="my-1">
                                    <?php foreach (($courses ?? []) as $c):
                                        $isChecked = in_array((string)$c['id'], (array)($course_ids ?? [])); ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="course_ids[]" value="<?= (int)$c['id'] ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= e($c['name']) ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Tickbox: Lớp học -->
                    <div class="col-12 col-md-4">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Lớp học</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả lớp học">
                                    <?php 
                                    $selectedClasses = (array)($class_ids ?? []);
                                    $selectedClassNames = [];
                                    if (in_array('empty', $selectedClasses)) {
                                        $selectedClassNames[] = 'Chưa xếp lớp';
                                    }
                                    foreach (($classes ?? []) as $cl) {
                                        if (in_array((string)$cl['id'], $selectedClasses)) {
                                            $selectedClassNames[] = $cl['name'];
                                        }
                                    }
                                    if (empty($selectedClassNames)) {
                                        echo '<span class="text-muted">Tất cả lớp học</span>';
                                    } elseif (count($selectedClassNames) === 1) {
                                        echo e($selectedClassNames[0]);
                                    } else {
                                        echo 'Đã chọn (' . count($selectedClassNames) . ')';
                                    }
                                    ?>
                                </span>
                                <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                            </button>
                            <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                                <div class="d-flex flex-column gap-2">
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="class_ids[]" value="empty" <?= in_array('empty', (array)($class_ids ?? [])) ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span class="fw-bold text-warning">Chưa xếp lớp</span>
                                    </label>
                                    <hr class="my-1">
                                    <?php foreach (($classes ?? []) as $cl):
                                        $isChecked = in_array((string)$cl['id'], (array)($class_ids ?? [])); ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="class_ids[]" value="<?= (int)$cl['id'] ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= e($cl['name']) ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Tickbox: Trạng thái -->
                    <div class="col-12 col-md-4">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Trạng thái</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả trạng thái">
                                    <?php 
                                    $labels = [
                                        'active'    => 'Đang học',
                                        'completed' => 'Hoàn thành',
                                        'dropped'   => 'Đã hủy'
                                    ];
                                    $selectedSt = (array)($status ?? []);
                                    $stNames = [];
                                    foreach ($selectedSt as $stVal) {
                                        if (isset($labels[$stVal])) $stNames[] = $labels[$stVal];
                                    }
                                    if (empty($stNames)) echo '<span class="text-muted">Tất cả trạng thái</span>';
                                    elseif (count($stNames) === 1) echo e($stNames[0]);
                                    else echo 'Đã chọn (' . count($stNames) . ')';
                                    ?>
                                </span>
                                <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                            </button>
                            <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                                <div class="d-flex flex-column gap-2">
                                    <?php 
                                    foreach ($labels as $val => $lbl):
                                        $isChecked = in_array($val, (array)($status ?? [])); ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="status[]" value="<?= e($val) ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= e($lbl) ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Thời gian đăng ký (Ngày - Tháng - Năm) -->
                    <div class="col-12 col-md-12">
                        <div class="p-3 rounded-3" style="background:var(--surface-container-low); border:1px dashed var(--outline-variant);">
                            <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">
                                <span class="material-symbols-outlined align-middle me-1" style="font-size:1.1rem;">calendar_month</span>
                                Thời gian đăng ký
                            </h6>
                            <div class="row g-3 align-items-center">
                                <div class="col-12 col-md-3">
                                    <select name="date_preset" id="enrollmentDatePreset" class="form-select rounded-3" style="font-size:0.85rem;" onchange="onEnrollmentDatePresetChange(this.value)">
                                        <option value="" <?= empty($date_preset) && empty($from_date) && empty($to_date) ? 'selected' : '' ?>>Tất cả thời gian</option>
                                        <option value="today" <?= ($date_preset ?? '') === 'today' ? 'selected' : '' ?>>Hôm nay</option>
                                        <option value="7days" <?= ($date_preset ?? '') === '7days' ? 'selected' : '' ?>>7 ngày qua</option>
                                        <option value="30days" <?= ($date_preset ?? '') === '30days' ? 'selected' : '' ?>>30 ngày qua</option>
                                        <option value="this_month" <?= ($date_preset ?? '') === 'this_month' ? 'selected' : '' ?>>Tháng này</option>
                                        <option value="this_year" <?= ($date_preset ?? '') === 'this_year' ? 'selected' : '' ?>>Năm nay</option>
                                        <option value="custom" <?= ($date_preset ?? '') === 'custom' || (!empty($from_date) || !empty($to_date)) ? 'selected' : '' ?>>Tự chọn khoảng ngày</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-9" id="enrollmentCustomDateWrap">
                                    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-2">
                                        <div class="d-flex align-items-center gap-1 flex-grow-1">
                                            <span class="text-outline small fw-semibold text-nowrap">Từ ngày:</span>
                                            <input type="date" id="enrollment_from_date" name="from_date" class="form-control rounded-3" 
                                                   min="2020-01-01" max="<?= date('Y-m-d') ?>" 
                                                   value="<?= e($from_date ?? '') ?>" style="font-size:0.85rem;" onchange="validateEnrollmentDates()">
                                        </div>
                                        <div class="d-flex align-items-center gap-1 flex-grow-1">
                                            <span class="text-outline small fw-semibold text-nowrap">Đến ngày:</span>
                                            <input type="date" id="enrollment_to_date" name="to_date" class="form-control rounded-3" 
                                                   min="2020-01-01" max="<?= date('Y-m-d') ?>" 
                                                   value="<?= e($to_date ?? '') ?>" style="font-size:0.85rem;" onchange="validateEnrollmentDates()">
                                        </div>
                                    </div>
                                    <small class="text-outline d-block mt-1" style="font-size:0.75rem;">
                                        * Năm tối thiểu: 2020. Tự động kiểm tra số ngày hợp lệ theo tháng (28/29/30/31 ngày) và năm nhuận.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <?php if ($hasFilters || $keyword || !empty($from_date) || !empty($to_date) || !empty($date_preset)): ?>
                        <a href="<?= url('admin/enrollments') ?>" class="btn btn-outline-danger rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Xóa lọc</a>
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
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">STT</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder column-extra" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">ID</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Học viên</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Khóa học</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Lớp học</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Trạng Thái</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder column-extra" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Ngày Đăng Ký</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder column-extra" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Ngày cập nhật</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder text-end" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $stt = isset($page, $limit) ? ($page - 1) * $limit + 1 : (isset($stt) ? $stt : 1); ?>
                <?php if (!empty($enrollments)): ?>
                    <?php foreach ($enrollments as $en): ?>
                    <tr style="border-color:var(--outline-variant);" class="hover-bg-surface-low" id="enrollment-<?= (int)$en['id'] ?>" data-highlight-id="<?= (int)$en['id'] ?>">
                        <td class="px-4 py-3 text-on-surface">
                            <span class="fw-bold text-outline"><?= $stt++ ?></span>
                        </td>
                        <td class="column-extra px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            #DK-<?= str_pad($en['id'], 4, '0', STR_PAD_LEFT) ?>
                        </td>
                        <td class="px-4 py-3 text-on-surface">
                            <div class="fw-bolder"><?= e($en['student_name'] ?? 'N/A') ?></div>
                            <div class="text-outline" style="font-size:0.8rem;"><?= e($en['student_email'] ?? '') ?></div>
                        </td>
                        <td class="px-4 py-3 fw-medium text-primary-custom" style="font-size:0.9rem;">
                            <?= !empty($en['course_id']) ? e($en['course_name'] ?? 'N/A') : '<span class="text-warning">Chưa xếp khóa học</span>' ?>
                        </td>
                        <td class="px-4 py-3 text-outline" style="font-size:0.9rem;">
                            <?= !empty($en['class_id']) ? e($en['class_name'] ?? 'N/A') : '<span class="text-warning">Chưa xếp lớp</span>' ?>
                        </td>
                        <td class="px-4 py-3">
                            <?php if ($en['status'] === 'active'): ?>
                                <span class="badge bg-success px-2 py-1 rounded-pill">Active</span>
                            <?php elseif ($en['status'] === 'completed'): ?>
                                <span class="badge bg-primary px-2 py-1 rounded-pill">Completed</span>
                            <?php elseif ($en['status'] === 'pending'): ?>
                                <span class="badge bg-warning text-dark px-2 py-1 rounded-pill">Pending</span>
                            <?php else: ?>
                                <span class="badge bg-secondary px-2 py-1 rounded-pill">Đã hủy</span>
                            <?php endif; ?>
                        </td>
                        <td class="column-extra px-4 py-3 text-outline" style="font-size:0.85rem;">
                            <?= !empty($en['enrolled_at']) ? date('d/m/Y', strtotime($en['enrolled_at'])) : '<span class="fst-italic text-muted">Chưa có</span>' ?>
                        </td>
                        <td class="column-extra px-4 py-3 text-outline" style="font-size:0.85rem;">
                            <?= !empty($en['updated_at']) ? date('d/m/Y H:i', strtotime($en['updated_at'])) : '<span class="text-muted fst-italic">Chưa cập nhật</span>' ?>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <div class="dropdown">
                                <button class="btn btn-link text-outline p-2 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Cài đặt">
                                    <span class="material-symbols-outlined fs-5">settings</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2" style="min-width: 150px;">
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="openEditEnrollmentModal(<?= (int)$en['id'] ?>, <?= (int)$en['student_id'] ?>, <?= htmlspecialchars(json_encode($en['student_name'] ?? '')) ?>, <?= htmlspecialchars(json_encode($en['student_email'] ?? '')) ?>, <?= (int)($en['course_id'] ?? 0) ?>, <?= (int)($en['class_id'] ?? 0) ?>, <?= htmlspecialchars(json_encode($en['status'] ?? 'active')) ?>, true)">
                                            <span class="material-symbols-outlined fs-6 text-info">visibility</span>
                                            <span style="font-size: 0.85rem;">Xem</span>
                                        </button>
                                    </li>
                                    <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="openEditEnrollmentModal(<?= (int)$en['id'] ?>, <?= (int)$en['student_id'] ?>, <?= htmlspecialchars(json_encode($en['student_name'] ?? '')) ?>, <?= htmlspecialchars(json_encode($en['student_email'] ?? '')) ?>, <?= (int)($en['course_id'] ?? 0) ?>, <?= (int)($en['class_id'] ?? 0) ?>, <?= htmlspecialchars(json_encode($en['status'] ?? 'active')) ?>, false)">
                                            <span class="material-symbols-outlined fs-6 text-warning">edit</span>
                                            <span style="font-size: 0.85rem;">Sửa</span>
                                        </button>
                                    </li>
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger" onclick="deleteEnrollment(<?= (int)$en['id'] ?>)">
                                            <span class="material-symbols-outlined fs-6">delete</span>
                                            <span style="font-size: 0.85rem;">Xóa</span>
                                        </button>
                                    </li>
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
                            <p class="mb-0 fw-medium text-outline">Không có dữ liệu đăng ký nào.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Phân trang -->
    <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
            Hiển thị <span class="fw-bold"><?= count($enrollments ?? []) ?></span>
            / <span class="fw-bold"><?= $total ?? 0 ?></span> bản ghi
        </p>

        <?php if (($totalPages ?? 1) > 1): ?>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1">
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/enrollments?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_left</span>
                    </a>
                </li>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <li class="page-item <?= $p === ($page ?? 1) ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === ($page ?? 1) ? 'bg-primary-custom text-white shadow-sm' : 'bg-transparent text-outline' ?>"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/enrollments?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?= ($page ?? 1) >= ($totalPages ?? 1) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/enrollments?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_right</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>

<style>
.hover-bg-surface-low { transition: background-color 0.2s; }
.hover-bg-surface-low:hover { background-color: var(--surface-container) !important; }
.hover-bg-surface:hover { background-color: var(--surface-container-high); }
</style>

<script>
function deleteEnrollment(id) {
    if (confirm('Bạn chắc chắn muốn xóa đăng ký này?')) {
        const params = new URLSearchParams();
        params.append('<?= CSRF_TOKEN_NAME ?>', '<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>');

        fetch('<?= url("admin/enrollments/delete") ?>/' + id, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': '<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>'
            },
            body: params.toString()
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Lỗi: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra!');
        });
    }
}

const allCoursesData = <?= json_encode($courses ?? [], JSON_UNESCAPED_UNICODE) ?>;
const allClassesData = <?= json_encode($classes ?? [], JSON_UNESCAPED_UNICODE) ?>;

let editModalInstance = null;
let currentSelectedClassId = 0;

function openEditEnrollmentModal(id, studentId, studentName, studentEmail, courseId, classId, currentStatus = 'active', isReadonly = false) {
    document.getElementById('edit_enrollment_id').value = id;
    document.getElementById('edit_student_name_display').textContent = studentName;
    document.getElementById('edit_student_email_display').textContent = studentEmail;
    document.getElementById('edit_course_id').value = courseId || 0;
    currentSelectedClassId = classId || 0;

    const statusSelect = document.getElementById('edit_status');
    if (statusSelect) {
        statusSelect.value = (currentStatus === 'dropped' ? 'cancelled' : (currentStatus || 'active'));
        statusSelect.disabled = isReadonly;
    }

    const alertEl = document.getElementById('editEnrollmentAlert');
    alertEl.classList.add('d-none');
    alertEl.textContent = '';

    onEditCourseChange();
    
    document.getElementById('edit_course_id').disabled = isReadonly;
    document.getElementById('edit_class_id').disabled = isReadonly || (!courseId || courseId == 0);
    document.getElementById('btnSaveEnrollment').style.display = isReadonly ? 'none' : 'block';
    
    const modalLabel = document.getElementById('editEnrollmentModalLabel');
    modalLabel.replaceChildren();
    const lblIcon = document.createElement('span');
    lblIcon.className = 'material-symbols-outlined align-middle me-2';
    lblIcon.textContent = isReadonly ? 'visibility' : 'edit_document';
    modalLabel.appendChild(lblIcon);
    modalLabel.appendChild(document.createTextNode(isReadonly ? 'Xem thông tin đăng ký' : 'Sửa thông tin đăng ký'));

    if (!editModalInstance) {
        editModalInstance = new bootstrap.Modal(document.getElementById('editEnrollmentModal'));
    }
    editModalInstance.show();
}

function onEditCourseChange() {
    const courseSelect = document.getElementById('edit_course_id');
    const classSelect = document.getElementById('edit_class_id');
    const selectedCourseId = parseInt(courseSelect.value || 0, 10);

    classSelect.replaceChildren();
    const defaultOption = document.createElement('option');
    defaultOption.value = '0';
    defaultOption.textContent = '-- Chưa xếp lớp --';
    classSelect.appendChild(defaultOption);

    if (selectedCourseId > 0) {
        if (!courseSelect.disabled) {
            classSelect.disabled = false;
        }
        const filteredClasses = allClassesData.filter(cls => parseInt(cls.course_id, 10) === selectedCourseId);
        filteredClasses.forEach(cls => {
            const opt = document.createElement('option');
            opt.value = cls.id;
            const count = cls.student_count || 0;
            const max = cls.max_students || 30;
            opt.textContent = `${cls.name} (${count}/${max} học viên)`;
            if (parseInt(cls.id, 10) === parseInt(currentSelectedClassId, 10)) {
                opt.selected = true;
            }
            classSelect.appendChild(opt);
        });
    } else {
        classSelect.disabled = true;
        currentSelectedClassId = 0;
    }
}

function submitEditEnrollment(e) {
    e.preventDefault();
    const alertEl = document.getElementById('editEnrollmentAlert');
    alertEl.classList.add('d-none');
    alertEl.textContent = '';

    const id = document.getElementById('edit_enrollment_id').value;
    const courseId = document.getElementById('edit_course_id').value;
    const classId = document.getElementById('edit_class_id').value;
    const statusSelect = document.getElementById('edit_status');
    const status = statusSelect ? statusSelect.value : 'active';

    const btn = document.getElementById('btnSaveEnrollment');
    const origNodes = Array.from(btn.childNodes);
    btn.disabled = true;
    btn.replaceChildren();
    const sp = document.createElement('span');
    sp.className = 'spinner-border spinner-border-sm me-2';
    sp.setAttribute('role', 'status');
    sp.setAttribute('aria-hidden', 'true');
    btn.appendChild(sp);
    btn.appendChild(document.createTextNode('Đang lưu...'));

    const params = new URLSearchParams();
    params.append('course_id', courseId);
    params.append('class_id', classId);
    params.append('status', status);
    params.append('<?= CSRF_TOKEN_NAME ?>', '<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>');

    fetch('<?= url("admin/enrollments/update") ?>/' + encodeURIComponent(id), {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': '<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>'
        },
        body: params.toString()
    })
    .then(response => response.json())
    .then(data => {
        btn.disabled = false;
        btn.replaceChildren(...origNodes);
        if (data.success) {
            location.reload();
        } else {
            alertEl.textContent = data.message || 'Có lỗi xảy ra!';
            alertEl.classList.remove('d-none');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        btn.disabled = false;
        btn.replaceChildren(...origNodes);
        alertEl.textContent = 'Có lỗi kết nối đến máy chủ!';
        alertEl.classList.remove('d-none');
    });
}
</script>

<!-- Modal Sửa Đăng Ký Học -->
<div class="modal fade" id="editEnrollmentModal" tabindex="-1" aria-labelledby="editEnrollmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-surface-container px-4 py-3 border-bottom">
                <h5 class="modal-title fw-bold text-primary-custom" id="editEnrollmentModalLabel">
                    <span class="material-symbols-outlined align-middle me-2">edit_document</span>
                    Sửa thông tin đăng ký
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editEnrollmentForm" onsubmit="submitEditEnrollment(event)">
                <?= csrfField() ?>
                <div class="modal-body p-4">
                    <div id="editEnrollmentAlert" class="alert alert-danger d-none mb-3" role="alert"></div>

                    <input type="hidden" id="edit_enrollment_id" name="enrollment_id">

                    <!-- Học viên -->
                    <div class="mb-3">
                        <label class="form-label text-outline fw-bold" style="font-size:0.85rem;">HỌC VIÊN</label>
                        <div class="p-3 bg-surface-container rounded-3 border">
                            <div class="fw-bolder text-on-surface" id="edit_student_name_display"></div>
                            <div class="text-outline small" id="edit_student_email_display"></div>
                        </div>
                    </div>

                    <!-- Chọn Khóa học -->
                    <div class="mb-3">
                        <label for="edit_course_id" class="form-label fw-bold text-on-surface" style="font-size:0.9rem;">
                            Khóa học
                        </label>
                        <select class="form-select rounded-3 border-outline-variant" id="edit_course_id" name="course_id" onchange="onEditCourseChange()">
                            <option value="0">-- Chưa xếp khóa học --</option>
                            <?php foreach (($courses ?? []) as $c): ?>
                                <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Chọn Lớp học -->
                    <div class="mb-3">
                        <label for="edit_class_id" class="form-label fw-bold text-on-surface" style="font-size:0.9rem;">
                            Lớp học
                        </label>
                        <select class="form-select rounded-3 border-outline-variant" id="edit_class_id" name="class_id">
                            <option value="0">-- Chưa xếp lớp --</option>
                        </select>
                        <div class="form-text text-outline small mt-1">
                            Danh sách lớp học được tự động tải theo Khóa học đã chọn.
                        </div>
                    </div>

                    <!-- Trạng thái -->
                    <div class="mb-3">
                        <label for="edit_status" class="form-label fw-bold text-on-surface" style="font-size:0.9rem;">
                            Trạng thái đăng ký
                        </label>
                        <select class="form-select rounded-3 border-outline-variant" id="edit_status" name="status">
                            <option value="active">Đang theo học</option>
                            <option value="pending">Chờ duyệt</option>
                            <option value="cancelled">Đã hủy</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-surface-container-low px-4 py-3 border-top">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold" id="btnSaveEnrollment">
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const items = document.querySelectorAll('.filter-checkbox-item');
    items.forEach(item => {
        item.addEventListener('change', function() {
            const textSpan = this.closest('.dropdown').querySelector('.filter-dropdown-text');
            const checked = this.closest('.dropdown-menu').querySelectorAll('input:checked');
            
            if (checked.length === 0) {
                const mutedSpan = document.createElement('span');
                mutedSpan.className = 'text-muted';
                mutedSpan.textContent = textSpan.dataset.default || '';
                textSpan.replaceChildren(mutedSpan);
            } else if (checked.length === 1) {
                let lbl = checked[0].nextElementSibling.textContent.trim();
                textSpan.textContent = lbl;
            } else {
                textSpan.textContent = 'Đã chọn (' + checked.length + ')';
            }
        });
    });
});

function formatDateISO(d) {
    const yyyy = d.getFullYear();
    const mm = String(d.getMonth() + 1).padStart(2, '0');
    const dd = String(d.getDate()).padStart(2, '0');
    return `${yyyy}-${mm}-${dd}`;
}

function onEnrollmentDatePresetChange(val) {
    const fromInput = document.getElementById('enrollment_from_date');
    const toInput = document.getElementById('enrollment_to_date');
    if (!fromInput || !toInput) return;

    const today = new Date();
    if (val === 'today') {
        fromInput.value = formatDateISO(today);
        toInput.value = formatDateISO(today);
    } else if (val === '7days') {
        const d = new Date();
        d.setDate(today.getDate() - 7);
        fromInput.value = formatDateISO(d);
        toInput.value = formatDateISO(today);
    } else if (val === '30days') {
        const d = new Date();
        d.setDate(today.getDate() - 30);
        fromInput.value = formatDateISO(d);
        toInput.value = formatDateISO(today);
    } else if (val === 'this_month') {
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
        fromInput.value = formatDateISO(firstDay);
        toInput.value = formatDateISO(lastDay);
    } else if (val === 'this_year') {
        fromInput.value = `${today.getFullYear()}-01-01`;
        toInput.value = `${today.getFullYear()}-12-31`;
    } else if (val === '') {
        fromInput.value = '';
        toInput.value = '';
    }
}

function validateEnrollmentDates() {
    const fromInput = document.getElementById('enrollment_from_date');
    const toInput = document.getElementById('enrollment_to_date');
    const presetSelect = document.getElementById('enrollmentDatePreset');

    if (presetSelect && (fromInput.value || toInput.value)) {
        presetSelect.value = 'custom';
    }

    if (fromInput.value && fromInput.value < '2020-01-01') {
        alert('Năm bắt đầu tối thiểu là 2020.');
        fromInput.value = '2020-01-01';
    }

    if (fromInput.value && toInput.value && fromInput.value > toInput.value) {
        toInput.value = fromInput.value;
    }
}
</script>
