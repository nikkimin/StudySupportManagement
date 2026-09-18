<div class="d-flex justify-content-end mb-5">
    <div class="d-flex gap-2">
        <a href="<?= url('tai-lieu') ?>" class="btn px-4 py-3 fw-bold rounded-pill text-on-surface-variant d-inline-flex align-items-center gap-2" style="background-color: var(--surface-container-high); border: 1px solid var(--outline-variant);">
            <span class="material-symbols-outlined fs-5">visibility</span> Xem trang Tài liệu
        </a>
        <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
        <a href="<?= url('admin/documents/create') ?>" class="btn px-4 py-3 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2" style="background-color: var(--primary); box-shadow: 0 4px 15px rgba(26,52,100,0.2);">
            <span class="material-symbols-outlined fs-5">upload_file</span> Thêm Tài liệu
        </a>
        <?php endif; ?>
    </div>
</div>

<?php if (Session::hasFlash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo Session::getFlash('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card-custom p-0 overflow-hidden border-0">
    <!-- Quick Filter Pills -->
    <div class="px-4 pt-3 pb-2 border-bottom d-flex flex-wrap gap-2 align-items-center" style="background:white;">
        <span class="text-outline small fw-bold me-1"><i class="fas fa-bolt text-warning me-1"></i>Lọc nhanh:</span>
        <?php
        $curCatArr = (array)($category ?? []);
        $quickOpts = [
            'all'      => 'Tất cả tài liệu',
            'bo-de-r'  => 'Reading',
            'bo-de-l'  => 'Listening',
            'bo-de-w'  => 'Writing',
            'bo-de-s'  => 'Speaking',
            'tai-lieu' => 'Tài liệu lý thuyết',
            'bieu-mau' => 'Biểu mẫu',
        ];
        foreach ($quickOpts as $optKey => $optLbl):
            $isActive = ($optKey === 'all' && empty($curCatArr)) || (count($curCatArr) === 1 && in_array($optKey, $curCatArr));
            $targetUrl = ($optKey === 'all')
                ? url('admin/documents?' . http_build_query(array_diff_key($_GET, ['category' => ''])))
                : url('admin/documents?' . http_build_query(array_merge($_GET, ['category' => [$optKey], 'page' => 1])));
        ?>
            <a href="<?= $targetUrl ?>" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>" style="font-size:0.8rem;">
                <?= $optLbl ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Filter -->
    <form method="GET" action="<?= url('admin/documents') ?>" class="px-4 py-3 border-bottom m-0" style="background-color: var(--surface-container-low);">
        <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-md-center">
            <div class="d-flex flex-column flex-md-row gap-2 flex-grow-1" style="max-width: 600px;">
                <!-- Search -->
                <div class="position-relative flex-grow-1">
                    <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3"
                          style="color:var(--outline);font-size:1.1rem;pointer-events:none;">search</span>
                    <input type="text" name="keyword" class="form-control rounded-pill border-0 fw-medium w-100"
                           placeholder="Nhập từ khóa..." value="<?= e($keyword ?? '') ?>" 
                           style="background:white;padding:10px 16px 10px 44px;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                </div>

                <!-- Filter Toggle Button -->
                <?php 
                    $hasFilters = (!empty($category) || !empty($status) || !empty($date) || !empty($creatorIds) || !empty($creatorRoles) || !empty($updatedTime));
                ?>
                <button class="btn rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 flex-shrink-0"
                        type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?= $hasFilters ? 'true' : 'false' ?>"
                        style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                    <span class="material-symbols-outlined" style="font-size:1rem;">filter_list</span>
                    Lọc
                    <?php 
                        $filterCount = count((array)($category ?? [])) + count((array)($status ?? [])) + count((array)($creatorIds ?? [])) + count((array)($creatorRoles ?? [])) + (!empty($date) ? 1 : 0) + (!empty($updatedTime) ? 1 : 0);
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
            <!-- Sort would go here if they had one, but they don't seem to have one in documents yet, leave empty -->
        </div>

        <!-- Filter Collapse Panel -->
        <div class="collapse <?= $hasFilters ? 'show' : '' ?> mt-3" id="filterCollapse">
            <div class="card card-body border-0 shadow-sm rounded-4" style="background:var(--surface-container-lowest);">
                <div class="row g-4">
                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Danh mục</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả danh mục">
                                    <?php 
                                    $labels = [
                                        'tai-lieu' => 'Tài Liệu',
                                        'bieu-mau' => 'Biểu Mẫu',
                                        'bo-de-r'  => 'Reading (R)',
                                        'bo-de-l'  => 'Listening (L)',
                                        'bo-de-w'  => 'Writing (W)',
                                        'bo-de-s'  => 'Speaking (S)',
                                        'video'    => 'Video',
                                        'game'     => 'Game',
                                        'empty'    => 'Trống (Không có)'
                                    ];
                                    $selected = (array)($category ?? []);
                                    $selectedNames = [];
                                    foreach ($selected as $s) {
                                        if (isset($labels[$s])) $selectedNames[] = $labels[$s];
                                    }
                                    if (empty($selectedNames)) {
                                        echo '<span class="text-muted">Tất cả danh mục</span>';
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
                                    <?php foreach ($labels as $val => $lbl):
                                        $isChecked = in_array($val, (array)($category ?? [])); ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="category[]" value="<?= $val ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= $lbl ?></span>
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
                                    $labels = ['published' => 'Chính thức', 'draft' => 'Nháp'];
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
                                    <?php foreach ($labels as $val => $lbl):
                                        $isChecked = in_array($val, (array)($status ?? [])); ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="status[]" value="<?= $val ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= $lbl ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Ngày tạo</h6>
                        <div class="input-group">
                            <div class="input-group-text bg-white border-end-0">
                                <input class="form-check-input mt-0" type="checkbox" name="date_enabled" <?= isset($_GET['date_enabled']) || !empty($date) ? 'checked' : '' ?> onchange="document.getElementById('date_input').disabled = !this.checked; if(!this.checked) document.getElementById('date_input').value = '';">
                            </div>
                            <input type="date" id="date_input" name="date" class="form-control px-3 border-start-0" value="<?= $date === 'empty' ? '' : e($date ?? '') ?>" style="font-size:0.85rem;" <?= !(isset($_GET['date_enabled']) || !empty($date)) ? 'disabled' : '' ?>>
                        </div>
                    </div>
                    
                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Người tạo</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả người tạo">
                                    <?php 
                                    $selectedCreators = (array)($creatorIds ?? []);
                                    $selectedCreatorNames = [];
                                    $creatorMap = [];
                                    foreach ($creators as $c) {
                                        $creatorMap[$c['id']] = $c['full_name'];
                                    }
                                    
                                    foreach ($selectedCreators as $sc) {
                                        if (isset($creatorMap[$sc])) $selectedCreatorNames[] = $creatorMap[$sc];
                                    }
                                    if (empty($selectedCreatorNames)) {
                                        echo '<span class="text-muted">Tất cả người tạo</span>';
                                    } elseif (count($selectedCreatorNames) === 1) {
                                        echo e($selectedCreatorNames[0]);
                                    } else {
                                        echo 'Đã chọn (' . count($selectedCreatorNames) . ')';
                                    }
                                    ?>
                                </span>
                                <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                            </button>
                            <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                                <div class="d-flex flex-column gap-2">
                                    <?php foreach ($creatorMap as $val => $lbl):
                                        $isChecked = in_array((string)$val, (array)($creatorIds ?? [])); ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="creator_ids[]" value="<?= e($val) ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= e($lbl) ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Phân quyền người tạo</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả quyền">
                                    <?php 
                                    $selectedRoles = (array)($creatorRoles ?? []);
                                    $roleLabels = ['admin' => 'Admin', 'teacher' => 'Giáo viên', 'manager' => 'Quản lý'];
                                    $selectedRoleNames = [];
                                    foreach ($selectedRoles as $r) {
                                        if (isset($roleLabels[$r])) $selectedRoleNames[] = $roleLabels[$r];
                                    }
                                    if (empty($selectedRoleNames)) {
                                        echo '<span class="text-muted">Tất cả quyền</span>';
                                    } elseif (count($selectedRoleNames) === 1) {
                                        echo e($selectedRoleNames[0]);
                                    } else {
                                        echo 'Đã chọn (' . count($selectedRoleNames) . ')';
                                    }
                                    ?>
                                </span>
                                <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                            </button>
                            <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                                <div class="d-flex flex-column gap-2">
                                    <?php foreach ($roleLabels as $val => $lbl):
                                        $isChecked = in_array($val, (array)($creatorRoles ?? [])); ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="creator_roles[]" value="<?= $val ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= $lbl ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Cập nhật gần đây (trong vòng)</h6>
                        <div class="d-flex gap-2">
                            <input type="number" name="updated_time" class="form-control rounded-3 px-3" min="1" step="1" value="<?= $updatedTime > 0 ? e($updatedTime) : '' ?>" placeholder="VD: 5" style="font-size:0.85rem; max-width: 100px;">
                            <select name="updated_unit" class="form-select rounded-3" style="font-size:0.85rem;">
                                <option value="DAY" <?= ($updatedUnit ?? '') === 'DAY' ? 'selected' : '' ?>>Ngày</option>
                                <option value="MONTH" <?= ($updatedUnit ?? '') === 'MONTH' ? 'selected' : '' ?>>Tháng</option>
                                <option value="YEAR" <?= ($updatedUnit ?? '') === 'YEAR' ? 'selected' : '' ?>>Năm</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Loại tài liệu</h6>
                        <select name="access_type" class="form-select rounded-3 shadow-sm" style="font-size:0.85rem; min-height:38px;">
                            <?php $currAcc = $_GET['access_type'] ?? (!empty($_GET['is_internal']) ? 'internal' : 'all'); ?>
                            <option value="all" <?= $currAcc === 'all' ? 'selected' : '' ?>>Tất cả loại tài liệu</option>
                            <option value="public" <?= $currAcc === 'public' ? 'selected' : '' ?>>Công khai</option>
                            <option value="student" <?= $currAcc === 'student' ? 'selected' : '' ?>>Học viên</option>
                            <option value="internal" <?= $currAcc === 'internal' ? 'selected' : '' ?>>Nội bộ</option>
                        </select>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <?php if ($keyword || $hasFilters): ?>
                        <a href="<?= url('admin/documents') ?>" class="btn btn-outline-danger rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Xóa lọc</a>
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
                    <th class="column-extra px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">ID</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Tiêu Đề</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Loại</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Danh Mục</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Người Tạo</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Trạng Thái</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder column-extra" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Ngày Tạo</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder column-extra" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Cập nhật</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder text-end" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php $stt = isset($page, $limit) ? ($page - 1) * $limit + 1 : (isset($stt) ? $stt : 1); ?>
                <?php if (!empty($documents)): ?>
                    <?php 
                    $catLabels = [
                        'tai-lieu' => 'Tài Liệu',
                        'bieu-mau' => 'Biểu Mẫu',
                        'bo-de-r'  => 'Reading (R)',
                        'bo-de-l'  => 'Listening (L)',
                        'bo-de-w'  => 'Writing (W)',
                        'bo-de-s'  => 'Speaking (S)',
                        'video'    => 'Video',
                        'game'     => 'Game'
                    ];
                    foreach ($documents as $doc): 
                    ?>
                    <tr style="border-color:var(--outline-variant);" class="hover-bg-surface-low">
                        <td class="px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            <span class="fw-bold text-outline"><?= $stt++ ?></span>
                        </td>
                        <td class="column-extra px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            #D-<?= str_pad($doc['id'], 4, '0', STR_PAD_LEFT) ?>
                        </td>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= document_image($doc['thumbnail'] ?? null) ?>" alt="Thumbnail"
                                     class="rounded-3 border object-fit-cover flex-shrink-0"
                                     style="width: 52px; height: 38px; background: var(--surface-container-high);"
                                     loading="lazy">
                                <div>
                                    <div class="fw-bolder text-on-surface"><?= e($doc['title']) ?></div>
                                    <?php if (!empty($doc['slug'])): ?>
                                    <small class="text-muted" style="font-size: 0.75rem;">/<?= e($doc['slug']) ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 fw-medium" style="font-size:0.9rem;">
                            <?php 
                            $acc = $doc['access_type'] ?? (!empty($doc['is_internal']) ? 'internal' : 'public');
                            if ($acc === 'internal'): ?>
                                <span class="badge bg-secondary">Nội bộ</span>
                            <?php elseif ($acc === 'student'): ?>
                                <span class="badge bg-info text-dark">Học viên</span>
                            <?php else: ?>
                                <span class="badge bg-success">Công khai</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 fw-medium text-outline" style="font-size:0.9rem;">
                            <?= e($catLabels[$doc['category']] ?? $doc['category'] ?? 'Không xác định') ?>
                        </td>
                        <td class="px-4 py-3 fw-medium text-outline" style="font-size:0.9rem;">
                            <?= e($doc['created_by_name'] ?? 'Hệ thống') ?>
                        </td>
                        <td class="px-4 py-3">
                            <?php if ($doc['status'] === 'published'): ?>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle" style="width:8px;height:8px;background-color:var(--primary);"></div>
                                <span class="fw-bold text-on-surface" style="font-size:0.85rem;">Chính thức</span>
                            </div>

                            <?php else: ?>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle" style="width:8px;height:8px;background-color:var(--outline);"></div>
                                <span class="fw-bold text-outline" style="font-size:0.85rem;">Nháp</span>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 column-extra text-outline" style="font-size:0.85rem;">
                            <?= !empty($doc['created_at']) ? date('d/m/Y H:i', strtotime($doc['created_at'])) : '<span class="text-outline fst-italic">Chưa cập nhật</span>' ?>
                        </td>
                        <td class="px-4 py-3 column-extra text-outline" style="font-size:0.85rem;">
                            <?= !empty($doc['updated_at']) ? date('d/m/Y H:i', strtotime($doc['updated_at'])) : '<span class="text-outline fst-italic">Chưa cập nhật</span>' ?>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <div class="dropdown">
                                <button class="btn btn-link text-outline p-2 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Cài đặt">
                                    <span class="material-symbols-outlined fs-5">settings</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2" style="min-width: 170px;">
                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="<?= url('tai-lieu') ?>" target="_blank"><span class="material-symbols-outlined" style="font-size: 1.1rem;">visibility</span> Xem</a></li>
                                    <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                                    <?php if (!empty($doc['quiz_id'])): ?>
                                    <li><a class="dropdown-item d-flex align-items-center gap-2 text-warning" href="<?= url('admin/quizzes/edit/' . $doc['quiz_id']) ?>"><span class="material-symbols-outlined" style="font-size: 1.1rem;">edit_note</span> Sửa đề thi</a></li>
                                    <li>
                                        <form method="POST" action="<?= url('admin/quizzes/return-from-document/' . $doc['quiz_id']) ?>" class="m-0">
                                            <?= csrfField() ?>
                                            <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-primary border-0 bg-transparent w-100 text-start" onclick="return confirm('Bạn có chắc muốn chuyển bài thi này trở lại menu Đề thi không? Bài sẽ không còn hiển thị ở menu Tài liệu.');">
                                                <span class="material-symbols-outlined" style="font-size: 1.1rem;">keyboard_return</span> Chuyển về Đề thi
                                            </button>
                                        </form>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <?php else: ?>
                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="<?= url('admin/documents/edit/' . $doc['id']) ?>"><span class="material-symbols-outlined" style="font-size: 1.1rem;">edit</span> Sửa</a></li>
                                    <?php endif; ?>
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center gap-2 text-danger border-0 bg-transparent w-100 text-start" onclick="deleteDocument(<?= $doc['id'] ?>)">
                                            <span class="material-symbols-outlined" style="font-size: 1.1rem;">delete</span> Xóa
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
                            <p class="mb-0 fw-medium text-outline">Không có tài liệu nào.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer: tổng số + phân trang -->
    <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
            Hiển thị <span class="fw-bold"><?= count($documents ?? []) ?></span>
            / <span class="fw-bold"><?= $total ?? 0 ?></span> tài liệu
        </p>

        <?php if (($totalPages ?? 1) > 1): ?>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1">
                <!-- Prev -->
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/documents?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_left</span>
                    </a>
                </li>

                <!-- Pages -->
                <?php
                $totalP = $totalPages ?? 1;
                $curP   = $page ?? 1;
                $start  = max(1, $curP - 2);
                $end    = min($totalP, $curP + 2);
                if ($start > 1): ?>
                <li class="page-item">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-transparent text-outline" style="width:32px;height:32px;"
                       href="<?= url('admin/documents?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a>
                </li>
                <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <?php endif; ?>

                <?php for ($p = $start; $p <= $end; $p++): ?>
                <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === $curP ? 'bg-primary-custom text-white shadow-sm' : 'bg-transparent text-outline' ?>"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/documents?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>

                <?php if ($end < $totalP): ?>
                <?php if ($end < $totalP - 1): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <li class="page-item">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-transparent text-outline" style="width:32px;height:32px;"
                       href="<?= url('admin/documents?' . http_build_query(array_merge($_GET, ['page' => $totalP]))) ?>"><?= $totalP ?></a>
                </li>
                <?php endif; ?>

                <!-- Next -->
                <li class="page-item <?= ($page ?? 1) >= ($totalPages ?? 1) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/documents?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_right</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>

</div>

<style>
.hover-bg-surface-low { transition: background-color 0.2s; }
.hover-bg-surface-low:hover { background-color: var(--surface-container) !important; }
.hover-bg-surface:hover { background-color: var(--surface-container-high); }
</style>

<script>
function deleteDocument(id) {
    if (confirm('Bạn chắc chắn muốn xóa tài liệu này?')) {
        const params = new URLSearchParams();
        params.append('<?= CSRF_TOKEN_NAME ?>', '<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>');

        fetch('<?= url("admin/documents/delete") ?>/' + id, {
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
</script>