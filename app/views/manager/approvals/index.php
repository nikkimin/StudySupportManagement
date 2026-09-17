<?php
// Layout: admin
// View: manager/approvals/index.php
$currentUser = $currentUser ?? [];
$filters     = $filters ?? [];
$requests    = $requests ?? [];
$stats       = $stats ?? ['total' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];
$page        = $page ?? 1;
$totalPages  = $totalPages ?? 1;
$total       = $total ?? 0;

$currentStatus = $filters['status'] ?? '';
$currentEntity = $filters['entity_type'] ?? '';
$currentAction = $filters['action_type'] ?? '';
$currentKeyword = $filters['keyword'] ?? '';
?>

<div class="container-fluid px-4 py-4">
    <!-- Page Header & Action bar -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-extrabold text-on-surface mb-1 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-3">fact_check</span>
                <span>Trung Tâm Phê Duyệt Đề Xuất Thay Đổi</span>
            </h4>
            <div class="text-outline small">Xem xét và phê duyệt hoặc từ chối các đề xuất thay đổi dữ liệu từ Ban Quản trị</div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= url('manager/change-requests') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1 shadow-xs" title="Tải lại danh sách">
                <span class="material-symbols-outlined fs-6">refresh</span>
                <span>Làm mới</span>
            </a>
            <a href="<?= url('manager/dashboard') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1 shadow-xs">
                <span class="material-symbols-outlined fs-6">arrow_back</span>
                <span>Về Dashboard</span>
            </a>
        </div>
    </div>

    <!-- ═══ 2. 4 INTERACTIVE BENTO KPI STATUS CARDS ═══ -->
    <div class="row g-3 mb-4">
        <!-- 1. Tất cả yêu cầu -->
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('manager/change-requests?' . http_build_query(array_merge($filters, ['status' => '', 'page' => 1]))) ?>" class="text-decoration-none text-body">
                <div class="card-custom h-100 p-3.5 p-md-4 border-0 shadow-sm rounded-4 position-relative overflow-hidden hover-elevate transition-all <?= empty($currentStatus) ? 'border border-primary border-2 shadow-md' : '' ?>" 
                     style="background: var(--surface-container-lowest);">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-outline text-uppercase fw-bold small" style="letter-spacing: .05em; font-size: .72rem;">Tổng Số Đề Xuất</span>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(22, 83, 142, 0.12); color: var(--primary);">
                            <span class="material-symbols-outlined fs-5">fact_check</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mt-1">
                        <h3 class="fw-extrabold mb-0 text-on-surface"><?= number_format($stats['total'] ?? 0) ?></h3>
                        <span class="text-outline small">yêu cầu</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2 text-outline small" style="border-color: var(--outline-variant) !important; font-size: .75rem;">
                        <span>Toàn bộ đề xuất gửi lên</span>
                        <span class="fw-bold <?= empty($currentStatus) ? 'text-primary' : '' ?>"><?= empty($currentStatus) ? 'Đang chọn' : 'Xem tất cả →' ?></span>
                    </div>
                </div>
            </a>
        </div>

        <!-- 2. Chờ phê duyệt -->
        <?php $mgrPendingCount = (int)($stats['pending'] ?? 0); ?>
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('manager/change-requests?' . http_build_query(array_merge($filters, ['status' => 'pending', 'page' => 1]))) ?>" class="text-decoration-none text-body">
                <div class="card-custom h-100 p-3.5 p-md-4 border-0 shadow-sm rounded-4 position-relative overflow-hidden hover-elevate transition-all <?= $currentStatus === 'pending' ? 'border border-warning border-2 shadow-md' : ($mgrPendingCount > 0 ? 'border border-warning-subtle' : '') ?>" 
                     style="background: var(--surface-container-lowest);">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-outline text-uppercase fw-bold small" style="letter-spacing: .05em; font-size: .72rem;">Cần Duyệt Khẩn</span>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(217, 119, 6, 0.12); color: #d97706;">
                            <span class="material-symbols-outlined fs-5">pending_actions</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mt-1">
                        <h3 class="fw-extrabold mb-0 <?= $mgrPendingCount > 0 ? 'text-warning-emphasis' : 'text-success' ?>"><?= number_format($mgrPendingCount) ?></h3>
                        <span class="badge <?= $mgrPendingCount > 0 ? 'bg-warning-subtle text-warning-emphasis pulse-badge' : 'bg-success-subtle text-success' ?> rounded-pill fw-bold" style="font-size: .72rem;">
                            <?= $mgrPendingCount > 0 ? 'Cần xử lý' : 'Đã sạch tồn' ?>
                        </span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2 text-outline small" style="border-color: var(--outline-variant) !important; font-size: .75rem;">
                        <span>Đang đợi Manager xét duyệt</span>
                        <span class="fw-bold <?= $currentStatus === 'pending' ? 'text-warning-emphasis' : '' ?>"><?= $currentStatus === 'pending' ? 'Đang chọn' : 'Duyệt ngay →' ?></span>
                    </div>
                </div>
            </a>
        </div>

        <!-- 3. Đã phê duyệt -->
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('manager/change-requests?' . http_build_query(array_merge($filters, ['status' => 'approved', 'page' => 1]))) ?>" class="text-decoration-none text-body">
                <div class="card-custom h-100 p-3.5 p-md-4 border-0 shadow-sm rounded-4 position-relative overflow-hidden hover-elevate transition-all <?= $currentStatus === 'approved' ? 'border border-success border-2 shadow-md' : '' ?>" 
                     style="background: var(--surface-container-lowest);">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-outline text-uppercase fw-bold small" style="letter-spacing: .05em; font-size: .72rem;">Đã Phê Duyệt</span>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(5, 150, 105, 0.12); color: #059669;">
                            <span class="material-symbols-outlined fs-5">check_circle</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mt-1">
                        <h3 class="fw-extrabold mb-0 text-success"><?= number_format($stats['approved'] ?? 0) ?></h3>
                        <span class="badge bg-success-subtle text-success rounded-pill fw-bold" style="font-size: .72rem;">Đã thực thi</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2 text-outline small" style="border-color: var(--outline-variant) !important; font-size: .75rem;">
                        <span>Đã xác nhận &amp; lưu CSDL</span>
                        <span class="fw-bold <?= $currentStatus === 'approved' ? 'text-success' : '' ?>"><?= $currentStatus === 'approved' ? 'Đang chọn' : 'Lọc đã duyệt →' ?></span>
                    </div>
                </div>
            </a>
        </div>

        <!-- 4. Đã từ chối -->
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('manager/change-requests?' . http_build_query(array_merge($filters, ['status' => 'rejected', 'page' => 1]))) ?>" class="text-decoration-none text-body">
                <div class="card-custom h-100 p-3.5 p-md-4 border-0 shadow-sm rounded-4 position-relative overflow-hidden hover-elevate transition-all <?= $currentStatus === 'rejected' ? 'border border-danger border-2 shadow-md' : '' ?>" 
                     style="background: var(--surface-container-lowest);">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-outline text-uppercase fw-bold small" style="letter-spacing: .05em; font-size: .72rem;">Đã Từ Chối</span>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(220, 38, 38, 0.12); color: #dc2626;">
                            <span class="material-symbols-outlined fs-5">cancel</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mt-1">
                        <h3 class="fw-extrabold mb-0 text-danger"><?= number_format($stats['rejected'] ?? 0) ?></h3>
                        <span class="badge bg-danger-subtle text-danger rounded-pill fw-bold" style="font-size: .72rem;">Không chấp thuận</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2 text-outline small" style="border-color: var(--outline-variant) !important; font-size: .75rem;">
                        <span>Đã gửi phản hồi lý do</span>
                        <span class="fw-bold <?= $currentStatus === 'rejected' ? 'text-danger' : '' ?>"><?= $currentStatus === 'rejected' ? 'Đang chọn' : 'Lọc từ chối →' ?></span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- ═══ 3. SMART FILTER TOOLBAR ═══ -->
    <div class="card-custom border-0 shadow-sm rounded-4 mb-4" style="background: var(--surface-container-lowest);">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="<?= url('manager/change-requests') ?>" id="managerApprovalFilterForm">
                <?php if (!empty($currentStatus)): ?>
                    <input type="hidden" name="status" value="<?= htmlspecialchars($currentStatus) ?>">
                <?php endif; ?>

                <!-- Row 1: Quick Entity Chips -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom" style="border-color: var(--outline-variant) !important;">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="text-outline small fw-bold text-uppercase me-1" style="font-size: .72rem; letter-spacing: .05em;">Phân hệ:</span>
                        <a href="<?= url('manager/change-requests?' . http_build_query(array_merge($filters, ['entity_type' => '', 'page' => 1]))) ?>" 
                           class="btn btn-sm rounded-pill px-3 fw-semibold <?= empty($currentEntity) ? 'btn-primary' : 'btn-outline-secondary' ?>">
                            Tất cả
                        </a>
                        <a href="<?= url('manager/change-requests?' . http_build_query(array_merge($filters, ['entity_type' => 'course', 'page' => 1]))) ?>" 
                           class="btn btn-sm rounded-pill px-3 fw-semibold <?= $currentEntity === 'course' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                            <span class="material-symbols-outlined fs-6 align-middle me-1">auto_stories</span>Khóa học
                        </a>
                        <a href="<?= url('manager/change-requests?' . http_build_query(array_merge($filters, ['entity_type' => 'class', 'page' => 1]))) ?>" 
                           class="btn btn-sm rounded-pill px-3 fw-semibold <?= $currentEntity === 'class' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                            <span class="material-symbols-outlined fs-6 align-middle me-1">meeting_room</span>Lớp học
                        </a>
                        <a href="<?= url('manager/change-requests?' . http_build_query(array_merge($filters, ['entity_type' => 'contract', 'page' => 1]))) ?>" 
                           class="btn btn-sm rounded-pill px-3 fw-semibold <?= $currentEntity === 'contract' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                            <span class="material-symbols-outlined fs-6 align-middle me-1">description</span>Hợp đồng
                        </a>
                        <a href="<?= url('manager/change-requests?' . http_build_query(array_merge($filters, ['entity_type' => 'enrollment', 'page' => 1]))) ?>" 
                           class="btn btn-sm rounded-pill px-3 fw-semibold <?= $currentEntity === 'enrollment' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                            <span class="material-symbols-outlined fs-6 align-middle me-1">how_to_reg</span>Ghi danh
                        </a>
                        <a href="<?= url('manager/change-requests?' . http_build_query(array_merge($filters, ['entity_type' => 'assessment', 'page' => 1]))) ?>" 
                           class="btn btn-sm rounded-pill px-3 fw-semibold <?= $currentEntity === 'assessment' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                            <span class="material-symbols-outlined fs-6 align-middle me-1">fact_check</span>Đánh giá
                        </a>
                        <a href="<?= url('manager/change-requests?' . http_build_query(array_merge($filters, ['entity_type' => 'grade_appeal', 'page' => 1]))) ?>" 
                           class="btn btn-sm rounded-pill px-3 fw-semibold <?= $currentEntity === 'grade_appeal' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                            <span class="material-symbols-outlined fs-6 align-middle me-1">military_tech</span>Phúc khảo điểm
                        </a>
                    </div>
                    <?php if (!empty($currentStatus) || !empty($currentEntity) || !empty($currentAction) || !empty($currentKeyword)): ?>
                        <a href="<?= url('manager/change-requests') ?>" class="text-danger text-decoration-none small fw-semibold d-inline-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-6">restart_alt</span>
                            <span>Xóa bộ lọc</span>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Row 2: Action Type & Search Input -->
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div style="min-width: 180px;">
                        <select name="action_type" class="form-select rounded-pill border py-2" onchange="this.form.submit()">
                            <option value="">-- Tất cả thao tác --</option>
                            <option value="create" <?= $currentAction === 'create' ? 'selected' : '' ?>>Thêm mới</option>
                            <option value="update" <?= $currentAction === 'update' ? 'selected' : '' ?>>Cập nhật</option>
                            <option value="delete" <?= $currentAction === 'delete' ? 'selected' : '' ?>>Xóa bỏ</option>
                            <option value="add_student" <?= $currentAction === 'add_student' ? 'selected' : '' ?>>Thêm học viên</option>
                            <option value="remove_student" <?= $currentAction === 'remove_student' ? 'selected' : '' ?>>Xóa học viên</option>
                        </select>
                    </div>
                    <div class="position-relative flex-grow-1" style="min-width: 240px;">
                        <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3 text-outline fs-5" style="pointer-events: none;">search</span>
                        <input type="text" name="search" class="form-control rounded-pill border py-2 ps-5 pe-3" 
                               placeholder="Tìm theo tiêu đề, người đề xuất, mã #ID..." 
                               value="<?= htmlspecialchars($currentKeyword) ?>">
                    </div>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center justify-content-center gap-1 shadow-xs flex-shrink-0">
                        <span class="material-symbols-outlined fs-5">filter_alt</span>
                        <span>Lọc kết quả</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ═══ 4. MODERN INTERACTIVE TABLE ═══ -->
    <div class="card-custom border-0 shadow-sm rounded-4 overflow-hidden" style="background: var(--surface-container-lowest);">
        <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-color: var(--outline-variant) !important;">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-5">table_rows</span>
                <h6 class="fw-bold mb-0 text-on-surface">Danh Sách Yêu Cầu Chờ Manager Xử Lý</h6>
                <span class="badge bg-secondary-subtle text-secondary rounded-pill ms-1 fw-bold"><?= number_format($total) ?> đề xuất</span>
            </div>
            <div class="text-outline small">
                Hiển thị <?= count($requests) ?> bản ghi trên trang này
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 900px;">
                <thead>
                    <tr class="text-outline small text-uppercase" style="background: var(--surface-container-low); border-bottom: 1px solid var(--outline-variant);">
                        <th class="ps-4 py-3" style="width: 80px;">Mã YC</th>
                        <th class="py-3" style="width: 100px;">Phân Hệ</th>
                        <th class="py-3" style="width: 95px;">Thao Tác</th>
                        <th class="py-3" style="min-width: 220px;">Tiêu Đề &amp; Chi Tiết</th>
                        <th class="py-3" style="width: 140px;">Người Đề Xuất</th>
                        <th class="py-3" style="width: 140px;">Thời Gian</th>
                        <th class="py-3" style="width: 120px;">Trạng Thái</th>
                        <th class="pe-4 py-3 text-end" style="width: 140px;">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($requests)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="p-4 d-flex flex-column align-items-center justify-content-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background: rgba(5, 150, 105, 0.1); color: #059669;">
                                        <span class="material-symbols-outlined" style="font-size: 36px;">task_alt</span>
                                    </div>
                                    <h6 class="fw-bold text-on-surface mb-1">Không có yêu cầu nào cần duyệt!</h6>
                                    <p class="text-outline small mb-3">Tất cả các đề xuất đã được giải quyết xong hoặc không có bản ghi phù hợp với bộ lọc.</p>
                                    <?php if (!empty($currentStatus) || !empty($currentEntity) || !empty($currentAction) || !empty($currentKeyword)): ?>
                                        <a href="<?= url('manager/change-requests') ?>" class="btn btn-outline-primary rounded-pill btn-sm px-4 fw-bold">
                                            Xem tất cả yêu cầu
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($requests as $r): ?>
                            <?php
                            $entityLabels = [
                                'course'       => ['label' => 'Khóa học', 'badge' => 'bg-info-subtle text-info-emphasis border-info-subtle', 'icon' => 'auto_stories'],
                                'class'        => ['label' => 'Lớp học', 'badge' => 'bg-primary-subtle text-primary border-primary-subtle', 'icon' => 'meeting_room'],
                                'contract'     => ['label' => 'Hợp đồng', 'badge' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle', 'icon' => 'description'],
                                'enrollment'   => ['label' => 'Ghi danh', 'badge' => 'bg-purple-subtle text-purple border-purple-subtle', 'icon' => 'how_to_reg'],
                                'assessment'   => ['label' => 'Đánh giá', 'badge' => 'bg-success-subtle text-success border-success-subtle', 'icon' => 'fact_check'],
                                'grade_appeal' => ['label' => 'Phúc khảo điểm', 'badge' => 'bg-danger-subtle text-danger border-danger-subtle', 'icon' => 'military_tech'],
                            ];
                            $eInfo = $entityLabels[$r['entity_type']] ?? ['label' => $r['entity_type'], 'badge' => 'bg-light text-dark', 'icon' => 'folder'];

                            $actionBadges = [
                                'create'         => ['label' => 'Thêm mới', 'class' => 'bg-success-subtle text-success border-success-subtle', 'icon' => 'add_circle'],
                                'update'         => ['label' => 'Cập nhật', 'class' => 'bg-primary-subtle text-primary border-primary-subtle', 'icon' => 'edit'],
                                'delete'         => ['label' => 'Xóa bỏ', 'class' => 'bg-danger-subtle text-danger border-danger-subtle', 'icon' => 'delete'],
                                'add_student'    => ['label' => 'Thêm HV', 'class' => 'bg-info-subtle text-info-emphasis border-info-subtle', 'icon' => 'person_add'],
                                'remove_student' => ['label' => 'Xóa HV', 'class' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle', 'icon' => 'person_remove'],
                                'appeal'         => ['label' => 'Phúc khảo', 'class' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle', 'icon' => 'rate_review'],
                            ];
                            $aInfo = $actionBadges[$r['action_type']] ?? ['label' => $r['action_type'], 'class' => 'bg-light text-dark', 'icon' => 'build'];
                            ?>
                            <tr id="change-request-<?= $r['id'] ?>" data-highlight-id="<?= $r['id'] ?>" class="hover-row transition-all">
                                <!-- Mã đề xuất -->
                                <td class="ps-4">
                                    <span class="badge bg-light text-body border font-monospace fw-bold px-2 py-1 rounded-2">
                                        #CR-<?= $r['id'] ?>
                                    </span>
                                </td>

                                <!-- Phân hệ -->
                                <td>
                                    <span class="badge <?= $eInfo['badge'] ?> border px-2.5 py-1.5 rounded-pill d-inline-flex align-items-center gap-1 small fw-semibold">
                                        <span class="material-symbols-outlined" style="font-size: 15px;"><?= $eInfo['icon'] ?></span>
                                        <span><?= $eInfo['label'] ?></span>
                                    </span>
                                </td>

                                <!-- Thao tác -->
                                <td>
                                    <span class="badge <?= $aInfo['class'] ?> border px-2 py-1 rounded-2 d-inline-flex align-items-center gap-1 extra-small fw-semibold" style="font-size: .75rem;">
                                        <span class="material-symbols-outlined" style="font-size: 14px;"><?= $aInfo['icon'] ?></span>
                                        <span><?= $aInfo['label'] ?></span>
                                    </span>
                                </td>

                                <!-- Tiêu đề & Đối tượng -->
                                <td>
                                    <a href="<?= url('manager/change-requests/show/' . $r['id']) ?>" class="fw-bold text-decoration-none text-on-surface d-block hover-primary">
                                        <?= htmlspecialchars($r['title']) ?>
                                    </a>
                                    <?php if (!empty($r['target_id'])): ?>
                                        <span class="text-outline extra-small" style="font-size: .75rem;">
                                            <span class="material-symbols-outlined fs-6 align-middle me-0.5">tag</span>ID đối tượng: #<?= $r['target_id'] ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php if (!empty($r['review_note']) && $r['status'] === 'rejected'): ?>
                                        <div class="text-danger small mt-1 d-flex align-items-center gap-1">
                                            <span class="material-symbols-outlined fs-6">error</span>
                                            <span>Lý do từ chối: <?= htmlspecialchars($r['review_note']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Người đề xuất -->
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?= renderAvatar(null, $r['requested_by_name'] ?? 'Admin', 32, '.75rem', '', 'admin') ?>
                                        <div class="overflow-hidden">
                                            <div class="small fw-semibold text-on-surface text-truncate" style="max-width: 110px;" title="<?= e($r['requested_by_name'] ?? 'Admin') ?>">
                                                <?= e($r['requested_by_name'] ?? 'Admin') ?>
                                            </div>
                                            <div class="text-outline extra-small" style="font-size: .7rem;">Maker #<?= $r['requested_by'] ?></div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Thời gian gửi -->
                                <td>
                                    <div class="small fw-semibold text-on-surface"><?= date('H:i d/m/Y', strtotime($r['created_at'])) ?></div>
                                    <div class="text-outline extra-small" style="font-size: .75rem;"><?= timeAgo($r['created_at']) ?></div>
                                </td>

                                <!-- Trạng thái -->
                                <td>
                                    <?php if ($r['status'] === 'pending'): ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1.5 rounded-pill d-inline-flex align-items-center gap-1 fw-bold">
                                            <span class="spinner-grow spinner-grow-sm" style="width: 0.45rem; height: 0.45rem;"></span>
                                            <span>Chờ bạn duyệt</span>
                                        </span>
                                    <?php elseif ($r['status'] === 'approved'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill d-inline-flex align-items-center gap-1 fw-bold">
                                            <span class="material-symbols-outlined" style="font-size: 15px;">check_circle</span>
                                            <span>Đã duyệt</span>
                                        </span>
                                    <?php elseif ($r['status'] === 'rejected'): ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1.5 rounded-pill d-inline-flex align-items-center gap-1 fw-bold">
                                            <span class="material-symbols-outlined" style="font-size: 15px;">cancel</span>
                                            <span>Từ chối</span>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Hành động -->
                                <td class="pe-4 text-end" style="width: 140px;">
                                    <a href="<?= url('manager/change-requests/show/' . $r['id']) ?>" 
                                       class="btn btn-sm <?= $r['status'] === 'pending' ? 'btn-primary shadow-xs' : 'btn-outline-primary' ?> rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1">
                                        <span><?= $r['status'] === 'pending' ? 'Xem &amp; Duyệt' : 'Chi tiết' ?></span>
                                        <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="p-3 p-md-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-2" style="border-color: var(--outline-variant) !important;">
                <span class="text-outline small">Trang <?= $page ?> / <?= $totalPages ?> (Tổng <?= $total ?> yêu cầu)</span>
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link rounded-pill px-2.5 me-1" href="<?= url('manager/change-requests') . '?' . http_build_query(array_merge($filters, ['page' => $page - 1])) ?>">
                                    <span class="material-symbols-outlined fs-6 align-middle">chevron_left</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                <a class="page-link rounded-pill mx-0.5 px-3" href="<?= url('manager/change-requests') . '?' . http_build_query(array_merge($filters, ['page' => $i])) ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link rounded-pill px-2.5 ms-1" href="<?= url('manager/change-requests') . '?' . http_build_query(array_merge($filters, ['page' => $page + 1])) ?>">
                                    <span class="material-symbols-outlined fs-6 align-middle">chevron_right</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

