<div class="d-flex justify-content-end mb-5">
    <div class="d-flex gap-2">
        <a href="<?= url('tin-tuc') ?>" class="btn px-4 py-3 fw-bold rounded-pill text-on-surface-variant d-inline-flex align-items-center gap-2" style="background-color: var(--surface-container-high); border: 1px solid var(--outline-variant);">
            <span class="material-symbols-outlined fs-5">visibility</span> Xem trang Tin tức
        </a>
        
        <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
        <button type="button" class="btn px-4 py-3 fw-bold rounded-pill text-on-surface-variant d-inline-flex align-items-center gap-2" style="background-color: var(--surface-container-high); border: 1px solid var(--outline-variant);" onclick="document.getElementById('bannerUploadInput').click();">
            <span class="material-symbols-outlined fs-5">image</span> Đổi banner
        </button>

        <a href="<?= url('admin/news/create') ?>" class="btn px-4 py-3 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2" style="background-color: var(--primary); box-shadow: 0 4px 15px rgba(26,52,100,0.2);">
            <span class="material-symbols-outlined fs-5">post_add</span> Thêm Tin Tức
        </a>
        <?php endif; ?>
    </div>
</div>

<form id="bannerUploadForm" action="<?= url('admin/news/update-banner') ?>" method="POST" enctype="multipart/form-data" class="d-none">
    <?= csrfField() ?>
    <input type="file" name="banner_file" id="bannerUploadInput" accept="image/*" onchange="document.getElementById('bannerUploadForm').submit();">
</form>

<div class="card-custom p-0 overflow-hidden border-0">
    <!-- Quick Filter Pills -->
    <div class="px-4 pt-3 pb-2 border-bottom d-flex flex-wrap gap-2 align-items-center" style="background:white;">
        <span class="text-outline small fw-bold me-1"><i class="fas fa-bolt text-warning me-1"></i>Lọc nhanh:</span>
        <?php
        $curCatArr = (array)($_GET['category'] ?? []);
        $quickOpts = [
            'all'     => 'Tất cả tin tức',
            'Tin tức' => 'Tin tức chung',
            'IELTS'   => 'IELTS',
            'Sự kiện' => 'Sự kiện',
            'Khác'    => 'Khác',
        ];
        foreach ($quickOpts as $optKey => $optLbl):
            $isActive = ($optKey === 'all' && empty($curCatArr)) || (count($curCatArr) === 1 && in_array($optKey, $curCatArr));
            $targetUrl = ($optKey === 'all')
                ? url('admin/news?' . http_build_query(array_diff_key($_GET, ['category' => ''])))
                : url('admin/news?' . http_build_query(array_merge($_GET, ['category' => [$optKey], 'page' => 1])));
        ?>
            <a href="<?= $targetUrl ?>" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>" style="font-size:0.8rem;">
                <?= $optLbl ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Filter -->
    <form method="GET" action="<?= url('admin/news') ?>" class="px-4 py-3 border-bottom m-0" style="background-color: var(--surface-container-low);">
        <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-md-center">
            <div class="d-flex flex-column flex-md-row gap-2 flex-grow-1" style="max-width: 600px;">
                <!-- Search -->
                <div class="position-relative flex-grow-1">
                    <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3"
                          style="color:var(--outline);font-size:1.1rem;pointer-events:none;">search</span>
                    <input type="text" name="keyword" class="form-control rounded-pill border-0 fw-medium w-100"
                           placeholder="Nhập từ khóa..." value="<?= e($_GET['keyword'] ?? '') ?>" 
                           style="background:white;padding:10px 16px 10px 44px;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                </div>

                <!-- Filter Toggle Button -->
                <?php 
                    $hasFilters = (!empty($_GET['category']) || !empty($_GET['status']) || !empty($_GET['date']) || !empty($_GET['updated_time']));
                ?>
                <button class="btn rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 flex-shrink-0"
                        type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?= $hasFilters ? 'true' : 'false' ?>"
                        style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                    <span class="material-symbols-outlined" style="font-size:1rem;">filter_list</span>
                    Lọc
                    <?php 
                        $filterCount = count((array)($_GET['category'] ?? [])) + count((array)($_GET['status'] ?? [])) + (!empty($_GET['date']) ? 1 : 0) + (!empty($_GET['updated_time']) ? 1 : 0);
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
                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Danh mục</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả danh mục">
                                    <?php 
                                    $selected = (array)($_GET['category'] ?? []);
                                    $categoryLabels = ['Tin tức' => 'Tin tức', 'IELTS' => 'IELTS', 'Sự kiện' => 'Sự kiện', 'Khác' => 'Khác', 'empty' => 'Trống (Không có)'];
                                    $selectedNames = [];
                                    foreach ($selected as $s) {
                                        if (isset($categoryLabels[$s])) $selectedNames[] = $categoryLabels[$s];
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
                                    <?php foreach ($categoryLabels as $val => $lbl):
                                        $isChecked = in_array($val, (array)($_GET['category'] ?? [])); ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="category[]" value="<?= e($val) ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= e($lbl) ?></span>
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
                                    $selected = (array)($_GET['status'] ?? []);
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
                                        $isChecked = in_array($val, (array)($_GET['status'] ?? [])); ?>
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
                                <input class="form-check-input mt-0" type="checkbox" name="date_enabled" <?= isset($_GET['date_enabled']) || !empty($_GET['date']) ? 'checked' : '' ?> onchange="document.getElementById('date_input').disabled = !this.checked; if(!this.checked) document.getElementById('date_input').value = '';">
                            </div>
                            <input type="date" id="date_input" name="date" class="form-control px-3 border-start-0" value="<?= ($_GET['date'] ?? '') === 'empty' ? '' : e($_GET['date'] ?? '') ?>" style="font-size:0.85rem;" <?= !(isset($_GET['date_enabled']) || !empty($_GET['date'])) ? 'disabled' : '' ?>>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Cập nhật gần đây (trong vòng)</h6>
                        <div class="d-flex gap-2">
                            <input type="number" name="updated_time" class="form-control rounded-3 px-3" min="1" step="1" value="<?= (isset($updatedTime) && $updatedTime > 0) ? e($updatedTime) : '' ?>" placeholder="VD: 5" style="font-size:0.85rem; max-width: 100px;">
                            <select name="updated_unit" class="form-select rounded-3" style="font-size:0.85rem;">
                                <option value="DAY" <?= ($updatedUnit ?? '') === 'DAY' ? 'selected' : '' ?>>Ngày</option>
                                <option value="MONTH" <?= ($updatedUnit ?? '') === 'MONTH' ? 'selected' : '' ?>>Tháng</option>
                                <option value="YEAR" <?= ($updatedUnit ?? '') === 'YEAR' ? 'selected' : '' ?>>Năm</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Cập nhật gần đây (trong vòng)</h6>
                        <div class="d-flex gap-2">
                            <input type="number" name="updated_time" class="form-control rounded-3 px-3" min="1" step="1" value="<?= (isset($updatedTime) && $updatedTime > 0) ? e($updatedTime) : '' ?>" placeholder="VD: 5" style="font-size:0.85rem; max-width: 100px;">
                            <select name="updated_unit" class="form-select rounded-3" style="font-size:0.85rem;">
                                <option value="DAY" <?= ($updatedUnit ?? '') === 'DAY' ? 'selected' : '' ?>>Ngày</option>
                                <option value="MONTH" <?= ($updatedUnit ?? '') === 'MONTH' ? 'selected' : '' ?>>Tháng</option>
                                <option value="YEAR" <?= ($updatedUnit ?? '') === 'YEAR' ? 'selected' : '' ?>>Năm</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Loại tin tức</h6>
                        <select name="access_type" class="form-select rounded-3 shadow-sm" style="font-size:0.85rem; min-height:38px;">
                            <?php $currAcc = $_GET['access_type'] ?? (!empty($_GET['is_internal']) ? 'internal' : 'all'); ?>
                            <option value="all" <?= $currAcc === 'all' ? 'selected' : '' ?>>Tất cả loại tin</option>
                            <option value="public" <?= $currAcc === 'public' ? 'selected' : '' ?>>Công khai</option>
                            <option value="student" <?= $currAcc === 'student' ? 'selected' : '' ?>>Học viên</option>
                            <option value="internal" <?= $currAcc === 'internal' ? 'selected' : '' ?>>Nội bộ</option>
                        </select>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <?php if (isset($_GET['keyword']) || $hasFilters): ?>
                        <a href="<?= url('admin/news') ?>" class="btn btn-outline-danger rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Xóa lọc</a>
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
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Trạng Thái</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Người Tạo</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder column-extra" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Ngày Tạo</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder column-extra" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Cập nhật</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder text-end" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php $stt = isset($page, $limit) ? ($page - 1) * $limit + 1 : (isset($stt) ? $stt : 1); ?>
                <?php if (!empty($news)): ?>
                    <?php foreach ($news as $article): ?>
                    <tr style="border-color:var(--outline-variant);" class="hover-bg-surface-low">
                        <td class="px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            <span class="fw-bold text-outline"><?= $stt++ ?></span>
                        </td>
                        <td class="column-extra px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            #N-<?= str_pad($article['id'], 4, '0', STR_PAD_LEFT) ?>
                        </td>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= news_image($article['thumbnail'] ?? null) ?>" alt="Thumbnail"
                                     class="rounded-3 border object-fit-cover flex-shrink-0"
                                     style="width: 52px; height: 38px; background: var(--surface-container-high);"
                                     loading="lazy">
                                <div>
                                    <div class="fw-bolder text-on-surface"><?= e($article['title']) ?></div>
                                    <?php if (!empty($article['slug'])): ?>
                                    <small class="text-muted" style="font-size: 0.75rem;">/<?= e($article['slug']) ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 fw-medium" style="font-size:0.9rem;">
                            <?php 
                            $acc = $article['access_type'] ?? (!empty($article['is_internal']) ? 'internal' : 'public');
                            if ($acc === 'internal'): ?>
                                <span class="badge bg-secondary">Nội bộ</span>
                            <?php elseif ($acc === 'student'): ?>
                                <span class="badge bg-info text-dark">Học viên</span>
                            <?php else: ?>
                                <span class="badge bg-success">Công khai</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 fw-medium text-outline" style="font-size:0.9rem;">
                            <?= e($article['category'] ?? 'Không xác định') ?>
                        </td>
                        <td class="px-4 py-3">
                            <?php if ($article['status'] === 'published'): ?>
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
                        <td class="px-4 py-3 fw-medium text-outline" style="font-size:0.9rem;">
                            <?= e($article['creator_name'] ?? $article['author'] ?? 'Không xác định') ?>
                        </td>
                        <td class="px-4 py-3 column-extra text-outline" style="font-size:0.85rem;">
                            <?= !empty($article['created_at']) ? date('d/m/Y H:i', strtotime($article['created_at'])) : '<span class="text-outline fst-italic">Chưa cập nhật</span>' ?>
                        </td>
                        <td class="px-4 py-3 column-extra text-outline" style="font-size:0.85rem;">
                            <?= !empty($article['updated_at']) ? date('d/m/Y H:i', strtotime($article['updated_at'])) : '<span class="text-outline fst-italic">Chưa cập nhật</span>' ?>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <div class="dropdown">
                                <button class="btn btn-link text-outline p-2 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Cài đặt">
                                    <span class="material-symbols-outlined fs-5">settings</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2" style="min-width: 150px;">
                                    <li>
                                        <a href="<?= url('admin/news/edit/' . $article['id'] . '?view=1') ?>" class="dropdown-item d-flex align-items-center gap-2 py-2">
                                            <span class="material-symbols-outlined fs-6 text-info">visibility</span>
                                            <span style="font-size: 0.85rem;">Xem</span>
                                        </a>
                                    </li>
                                    <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                                    <li>
                                        <a href="<?= url('admin/news/edit/' . $article['id']) ?>" class="dropdown-item d-flex align-items-center gap-2 py-2">
                                            <span class="material-symbols-outlined fs-6 text-warning">edit</span>
                                            <span style="font-size: 0.85rem;">Sửa</span>
                                        </a>
                                    </li>
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger w-100 text-start border-0 bg-transparent" onclick="deleteNews(<?= $article['id'] ?>)">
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
                            <p class="mb-0 fw-medium text-outline">Chưa có tin tức nào.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer: tổng số + phân trang -->
    <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
            Hiển thị <span class="fw-bold"><?= count($news ?? []) ?></span>
            / <span class="fw-bold"><?= $total ?? 0 ?></span> tin tức
        </p>

        <?php if (($totalPages ?? 1) > 1): ?>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1">
                <!-- Prev -->
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/news?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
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
                       href="<?= url('admin/news?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a>
                </li>
                <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <?php endif; ?>

                <?php for ($p = $start; $p <= $end; $p++): ?>
                <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === $curP ? 'bg-primary-custom text-white shadow-sm' : 'bg-transparent text-outline' ?>"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/news?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>

                <?php if ($end < $totalP): ?>
                <?php if ($end < $totalP - 1): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <li class="page-item">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-transparent text-outline" style="width:32px;height:32px;"
                       href="<?= url('admin/news?' . http_build_query(array_merge($_GET, ['page' => $totalP]))) ?>"><?= $totalP ?></a>
                </li>
                <?php endif; ?>

                <!-- Next -->
                <li class="page-item <?= ($page ?? 1) >= ($totalPages ?? 1) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/news?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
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
function deleteNews(id) {
    if (confirm('Bạn chắc chắn muốn xóa tin tức này?')) {
        const params = new URLSearchParams();
        params.append('<?= CSRF_TOKEN_NAME ?>', '<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>');

        fetch('<?= url("admin/news/delete") ?>/' + id, {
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
