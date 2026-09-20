<?php
$requests     = $requests ?? [];
$currentUser = $currentUser ?? [];
$activeClasses = $activeClasses ?? [];
$role = $currentUser['role'] ?? '';
$isManager = ($role === ROLE_MANAGER);
$isAdmin = ($role === ROLE_ADMIN);

$activeTab = $_GET['tab'] ?? 'all';
$filteredReqs = $requests;
if ($activeTab === 'pending') {
    $filteredReqs = array_filter($requests, fn($r) => $r['status'] !== 'completed' && $r['status'] !== 'rejected');
} elseif ($activeTab === 'completed') {
    $filteredReqs = array_filter($requests, fn($r) => $r['status'] === 'completed');
}

$statusColor = [
    'sent'             => ['bg' => '#f3f4f6', 'dot' => '#4b5563', 'txt' => '#1f2937'], // Đã gửi
    'pending_approval' => ['bg' => '#fef3c7', 'dot' => '#d97706', 'txt' => '#92400e'], // Chờ duyệt
    'processing'       => ['bg' => '#dbeafe', 'dot' => '#2563eb', 'txt' => '#1e40af'], // Đang xử lý
    'sent'             => ['bg' => '#f3f4f6', 'dot' => '#4b5563', 'txt' => '#1f2937'],
    'pending_approval' => ['bg' => '#fef3c7', 'dot' => '#d97706', 'txt' => '#92400e'],
    'processing'       => ['bg' => '#dbeafe', 'dot' => '#2563eb', 'txt' => '#1e40af'],
    'rejected'         => ['bg' => '#fee2e2', 'dot' => '#dc2626', 'txt' => '#991b1b'],
    'completed'        => ['bg' => '#dcfce7', 'dot' => '#16a34a', 'txt' => '#166534'],
];

$statusFilter = trim($_GET['status'] ?? '');
$typeFilter = trim($_GET['request_type'] ?? '');
$roleFilter = trim($_GET['role'] ?? '');
$qFilter = trim($_GET['q'] ?? '');
$sort = strtolower(trim($_GET['sort'] ?? 'desc'));
?>

<style>
    .filter-card {
        background: var(--surface-container-lowest, #ffffff);
        border-radius: 16px;
        border: 1px solid rgba(195,201,176,.15);
        box-shadow: 0 4px 30px rgba(25,29,18,.03);
    }
    .search-input-group {
        border: 1px solid var(--outline-variant, #C3C9B0);
        border-radius: 50px;
        background-color: var(--surface-container-lowest, #ffffff);
        transition: border-color 0.2s, box-shadow 0.2s;
        padding: 4px 16px;
    }
    .search-input-group:focus-within {
        border-color: var(--primary, #16538E);
        box-shadow: 0 0 0 3px rgba(22, 83, 142, 0.15);
    }
    .search-input-group input {
        border: none;
        outline: none;
        background: transparent;
        padding: 6px 8px;
        font-size: 0.9rem;
        width: 100%;
        color: var(--on-surface, #0d1c38);
    }
    .filter-select {
        border-radius: 50px !important;
        border: 1px solid var(--outline-variant, #C3C9B0) !important;
        padding: 8px 16px !important;
        font-size: 0.88rem !important;
        background-color: var(--surface-container-lowest, #ffffff) !important;
    }
    .filter-select:focus {
        border-color: var(--primary, #16538E) !important;
        box-shadow: 0 0 0 3px rgba(22, 83, 142, 0.15) !important;
    }
    .btn-quick-action {
        width: 32px;
        height: 32px;
        padding: 0;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid transparent;
        transition: all 0.15s ease;
    }
    .btn-quick-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    }
    .bulk-action-bar {
        position: fixed;
        bottom: 24px;
        left: 50%;
        transform: translateX(-50%) translateY(100px);
        background: #0d1c38;
        color: white;
        border-radius: 50px;
        padding: 12px 28px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
        z-index: 1040;
        display: flex;
        align-items: center;
        gap: 20px;
        opacity: 0;
        visibility: hidden;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s, visibility 0.3s;
    }
    .bulk-action-bar.show {
        transform: translateX(-50%) translateY(0);
        opacity: 1;
        visibility: visible;
    }
</style>

<div class="card-custom p-0 overflow-hidden border-0 shadow-sm filter-card mb-4">
    <!-- Quick Filter Pills -->
    <div class="px-4 pt-3 pb-2 border-bottom d-flex flex-wrap gap-2 align-items-center" style="background:white;">
        <?php
        $curStatus = $statusFilter ?? '';
        $quickOpts = [
            ''                 => 'Tất cả yêu cầu',
            'pending_approval' => 'Chờ duyệt',
            'processing'       => 'Đang xử lý',
            'completed'        => 'Đã hoàn thành',
            'rejected'         => 'Bị từ chối',
        ];
        foreach ($quickOpts as $optKey => $optLbl):
            $isActive = ($optKey === '' && empty($curStatus)) || ($curStatus === $optKey);
            $targetUrl = ($optKey === '')
                ? url('admin/support?' . http_build_query(array_diff_key($_GET, ['status' => ''])))
                : url('admin/support?' . http_build_query(array_merge($_GET, ['status' => $optKey, 'page' => 1])));
        ?>
            <a href="<?= e($targetUrl) ?>" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>" style="font-size:0.8rem;">
                <?= e($optLbl) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="px-4 py-3 border-bottom m-0 bg-light-subtle">
        <form class="row g-3 align-items-center" method="get" id="filterForm">
            <input type="hidden" name="tab" value="<?= e($activeTab) ?>">
            <input type="hidden" name="sort" value="<?= e($sort) ?>">
            
            <div class="col-12 col-md-4">
                <div class="search-input-group d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-muted fs-5">search</span>
                    <input type="text" name="q" placeholder="Tìm theo tên, email, SĐT, tiêu đề đơn..." value="<?= e($qFilter) ?>">
                </div>
            </div>
            
            <div class="col-6 col-md-2">
                <select name="role" class="form-select filter-select" onchange="this.form.submit()">
                    <option value="">Tất cả người gửi</option>
                    <option value="student" <?= $roleFilter === 'student' ? 'selected' : '' ?>>Học viên</option>
                    <option value="teacher" <?= $roleFilter === 'teacher' ? 'selected' : '' ?>>Giảng viên</option>
                    <option value="guest" <?= $roleFilter === 'guest' ? 'selected' : '' ?>>Khách</option>
                    <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="manager" <?= $roleFilter === 'manager' ? 'selected' : '' ?>>Manager</option>
                </select>
            </div>
            
            <div class="col-6 col-md-2">
                <select name="request_type" class="form-select filter-select" onchange="this.form.submit()">
                    <option value="">Tất cả loại yêu cầu</option>
                    <?php foreach ([
                        'class_transfer' => 'Chuyển lớp', 
                        'course_registration' => 'Đăng ký học', 
                        'account_support' => 'Hỗ trợ tài khoản', 
                        'error_report' => 'Báo lỗi', 
                        'contract_support' => 'Hỗ trợ hợp đồng', 
                        'class_opening' => 'Khai giảng khóa/lớp học', 
                        'feedback' => 'Góp ý', 
                        'leave_request' => 'Xin nghỉ học',
                        'other' => 'Khác'
                    ] as $val => $lbl): ?>
                        <option value="<?= e($val) ?>" <?= $typeFilter === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-6 col-md-2">
                <select name="status" class="form-select filter-select" onchange="this.form.submit()">
                    <option value="">Tất cả trạng thái</option>
                    <?php foreach (['sent' => 'Đã gửi', 'pending_approval' => 'Chờ duyệt', 'processing' => 'Đang xử lý', 'rejected' => 'Bị từ chối', 'completed' => 'Đã hoàn thành'] as $val => $lbl): ?>
                        <option value="<?= e($val) ?>" <?= $statusFilter === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-6 col-md-2 text-end">
                <button type="submit" class="btn btn-primary rounded-pill px-3 py-2 fw-semibold w-100" style="font-size: 0.85rem;">Tìm kiếm</button>
            </div>
        </form>
    </div>

    <div class="px-4 py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3" style="background-color: var(--surface-container-low, #fcfcfc);">
        <div class="d-flex gap-2">
            <a href="?tab=all&q=<?= urlencode($qFilter) ?>&role=<?= urlencode($roleFilter) ?>&request_type=<?= urlencode($typeFilter) ?>&status=<?= urlencode($statusFilter) ?>&sort=<?= e($sort) ?>" class="btn rounded-pill fw-medium px-3 <?= $activeTab === 'all' ? 'btn-primary' : 'btn-light border' ?>" style="font-size:0.85rem;">
                Tất cả (<?= count($requests) ?>)
            </a>
            <a href="?tab=pending&q=<?= urlencode($qFilter) ?>&role=<?= urlencode($roleFilter) ?>&request_type=<?= urlencode($typeFilter) ?>&status=<?= urlencode($statusFilter) ?>&sort=<?= e($sort) ?>" class="btn rounded-pill fw-medium px-3 <?= $activeTab === 'pending' ? 'btn-primary' : 'btn-light border' ?>" style="font-size:0.85rem;">
                Cần xử lý (<?= count(array_filter($requests, fn($r) => $r['status'] !== 'completed' && $r['status'] !== 'rejected')) ?>)
            </a>
            <a href="?tab=completed&q=<?= urlencode($qFilter) ?>&role=<?= urlencode($roleFilter) ?>&request_type=<?= urlencode($typeFilter) ?>&status=<?= urlencode($statusFilter) ?>&sort=<?= e($sort) ?>" class="btn rounded-pill fw-medium px-3 <?= $activeTab === 'completed' ? 'btn-primary' : 'btn-light border' ?>" style="font-size:0.85rem;">
                Đã hoàn thành (<?= count(array_filter($requests, fn($r) => $r['status'] === 'completed')) ?>)
            </a>
        </div>
        
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-toggle-columns rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1"
                    type="button" id="toggleAllColumnsBtn"
                    style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                <span class="material-symbols-outlined" style="font-size:1rem;">view_column</span>
                Hiển thị tất cả cột
            </button>
            
            <select class="form-select rounded-pill fw-medium" style="background:white;border:1.5px solid var(--outline-variant);font-size:0.85rem;width: auto;" 
                    onchange="window.location.href='?sort='+this.value+'&tab=<?= urlencode($activeTab) ?>&status=<?= urlencode($statusFilter) ?>&request_type=<?= urlencode($typeFilter) ?>&role=<?= urlencode($roleFilter) ?>&q=<?= urlencode($qFilter) ?>'">
                <option value="desc" <?= $sort === 'desc' ? 'selected' : '' ?>>Mới nhất</option>
                <option value="asc"  <?= $sort === 'asc'  ? 'selected' : '' ?>>Cũ nhất</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 align-middle" id="adminRequestsTable">
            <thead class="bg-surface-container">
                <tr>
                    <th class="px-4 py-3" style="width: 40px; border-color:var(--outline-variant);">
                        <input type="checkbox" class="form-check-input" id="selectAllReqs">
                    </th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">STT</th>
                    <th class="column-extra px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">ID</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Người gửi</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Loại yêu cầu & Tiêu đề</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Trạng thái</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Ngày gửi</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder text-end" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant); width: 200px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $stt = 1; ?>
                <?php if (empty($filteredReqs)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <span class="material-symbols-outlined mb-3" style="font-size:3rem;color:var(--outline-variant);">inbox</span>
                                <span class="text-muted fw-medium">Không tìm thấy yêu cầu hỗ trợ nào</span>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($filteredReqs as $req):
                        $sc = $statusColor[$req['status']] ?? $statusColor['sent'];
                        $statusLabels = ['sent' => 'Đã gửi', 'pending_approval' => 'Chờ duyệt', 'processing' => 'Đang xử lý', 'rejected' => 'Bị từ chối', 'completed' => 'Đã hoàn thành'];
                        $lbl = $statusLabels[$req['status']] ?? $req['status'];
                        $typeLabels = ['class_transfer' => 'Chuyển lớp', 'course_registration' => 'Đăng ký học', 'account_support' => 'Hỗ trợ tài khoản', 'error_report' => 'Báo lỗi', 'contract_support' => 'Hỗ trợ hợp đồng', 'class_opening' => 'Khai giảng khóa/lớp học', 'feedback' => 'Góp ý', 'leave_request' => 'Xin nghỉ học', 'other' => 'Khác'];
                        $typeLabel = $typeLabels[$req['request_type']] ?? 'Khác';
                        $roleLabels = ['student' => 'Học viên', 'teacher' => 'Giảng viên', 'admin' => 'Admin', 'manager' => 'Manager', 'guest' => 'Khách'];
                        $accType = $req['account_type'] ?? $req['role'] ?? 'guest';
                        $accTypeLabel = $roleLabels[$accType] ?? 'Khách';
                    ?>
                    <tr style="border-color:var(--outline-variant);" class="hover-bg-surface-low" id="ticket-<?= (int)$req['id'] ?>" data-highlight-id="<?= (int)$req['id'] ?>" data-req-id="<?= (int)$req['id'] ?>">
                        <td class="px-4 py-3">
                            <input type="checkbox" class="form-check-input select-req-checkbox" value="<?= (int)$req['id'] ?>" 
                                   data-status="<?= e($req['status']) ?>" data-type="<?= e($req['request_type']) ?>">
                        </td>
                        <td class="px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            <?= $stt++ ?>
                        </td>
                        <td class="column-extra px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            #YC-<?= str_pad($req['id'], 4, '0', STR_PAD_LEFT) ?>
                        </td>
                        <td class="px-4 py-3">
                            <?php if ($req['user_id']): ?>
                                <div class="fw-bold" style="font-size:0.9rem;color:var(--on-surface);"><?= e($req['full_name']) ?></div>
                                <div class="text-muted small text-capitalize">
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-0 fw-semibold" style="font-size: 0.72rem;"><?= e($accTypeLabel) ?></span>
                                    &bull; <?= e($req['email']) ?>
                                </div>
                            <?php else: ?>
                                <div class="fw-bold" style="font-size:0.9rem;color:var(--on-surface);"><?= e($req['guest_name']) ?> <span class="badge bg-light text-dark border ms-1" style="font-size:0.65rem;">Khách</span></div>
                                <div class="text-muted small"><?= e($req['guest_email'] ?: $req['guest_phone'] ?: 'Không có thông tin') ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3">
                            <span class="badge bg-primary-subtle text-primary border border-primary px-2 py-1 mb-1 fw-bold" style="font-size:0.75rem;">
                                <?= e($typeLabel) ?>
                            </span>
                            <div class="fw-bold text-dark" style="font-size:0.9rem;max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                <?= e($req['title']) ?>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="d-inline-flex align-items-center px-2 py-1 rounded-pill fw-bold"
                                 style="background-color:<?= $sc['bg'] ?>;color:<?= $sc['txt'] ?>;font-size:0.75rem;">
                                <span style="width:6px;height:6px;border-radius:50%;background-color:<?= $sc['dot'] ?>;margin-right:6px;"></span>
                                <?= e($lbl) ?>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-muted" style="font-size:0.85rem;">
                            <?= !empty($req['created_at']) ? date('H:i d/m/Y', strtotime($req['created_at'])) : '—' ?>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                <div class="d-flex align-items-center gap-1 border-end pe-2 me-1">
                                    <?php if ($isManager && $req['status'] === 'pending_approval'): ?>
                                        <button type="button" class="btn btn-quick-action text-success bg-success-subtle border-success" 
                                                title="Duyệt nhanh đơn này" onclick="approveRequest(<?= (int)$req['id'] ?>)">
                                            <span class="material-symbols-outlined fs-5">done</span>
                                        </button>
                                        <button type="button" class="btn btn-quick-action text-danger bg-danger-subtle border-danger" 
                                                title="Từ chối đơn này" onclick="quickRejectWithPrompt(<?= (int)$req['id'] ?>)">
                                            <span class="material-symbols-outlined fs-5">close</span>
                                        </button>
                                    <?php elseif ($isAdmin && $req['status'] === 'sent'): ?>
                                        <button type="button" class="btn btn-quick-action text-primary bg-primary-subtle border-primary" 
                                                title="Tiếp nhận xử lý" onclick="startRequest(<?= (int)$req['id'] ?>)">
                                            <span class="material-symbols-outlined fs-5">play_arrow</span>
                                        </button>
                                    <?php elseif ($isAdmin && $req['status'] === 'processing'): 
                                        $needsClass = in_array($req['request_type'], ['course_registration', 'class_transfer'], true);
                                        if (!$needsClass):
                                    ?>
                                        <button type="button" class="btn btn-quick-action text-success bg-success-subtle border-success" 
                                                title="Hoàn tất xử lý nhanh" onclick="quickCompleteWithPrompt(<?= htmlspecialchars(json_encode($req)) ?>)">
                                            <span class="material-symbols-outlined fs-5">check_circle</span>
                                        </button>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            
                                <div class="dropdown">
                                    <button class="btn btn-link text-outline p-2 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác">
                                        <span class="material-symbols-outlined fs-5">settings</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="min-width: 170px;">
                                        <li>
                                            <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="viewDetails(<?= htmlspecialchars(json_encode($req)) ?>)">
                                                <span class="material-symbols-outlined fs-6 text-info">visibility</span>
                                                <span style="font-size: 0.85rem;">Xem chi tiết</span>
                                            </button>
                                        </li>
                                        <?php if ($isAdmin): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger" onclick="deleteRequest(<?= (int)$req['id'] ?>)">
                                                    <span class="material-symbols-outlined fs-6">delete</span>
                                                    <span style="font-size: 0.85rem;">Xóa đơn</span>
                                                </button>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer: tổng số + phân trang -->
    <div class="px-4 py-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" style="border-color:var(--outline-variant)!important;background:white;">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
            Hiển thị <span class="fw-bold"><?= count($requests ?? []) ?></span>
            / <span class="fw-bold"><?= $total ?? count($requests ?? []) ?></span> yêu cầu
        </p>

        <?php if (($totalPages ?? 1) > 1): ?>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1 align-items-center">
                <!-- Prev -->
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/support?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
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
                       href="<?= url('admin/support?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a>
                </li>
                <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <?php endif; ?>

                <?php for ($p = $start; $p <= $end; $p++): ?>
                <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === $curP ? 'text-white' : 'bg-transparent text-outline' ?>"
                       style="width:32px;height:32px;<?= $p === $curP ? 'background-color:var(--primary);' : '' ?>"
                       href="<?= url('admin/support?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>">
                        <?= $p ?>
                    </a>
                </li>
                <?php endfor; ?>

                <?php if ($end < $totalP): ?>
                <?php if ($end < $totalP - 1): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <li class="page-item">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-transparent text-outline" style="width:32px;height:32px;"
                       href="<?= url('admin/support?' . http_build_query(array_merge($_GET, ['page' => $totalP]))) ?>"><?= $totalP ?></a>
                </li>
                <?php endif; ?>

                <!-- Next -->
                <li class="page-item <?= ($page ?? 1) >= $totalP ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/support?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_right</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<div class="bulk-action-bar" id="bulkActionBar">
    <div class="d-flex align-items-center gap-2">
        <span class="material-symbols-outlined text-warning fs-4">checklist</span>
        <span>Đã chọn <span id="selectedCount" class="fw-bold text-warning" style="font-size: 1.1rem;">0</span> yêu cầu</span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php if ($isAdmin): ?>
            <button type="button" id="bulkStartBtn" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-bold" onclick="executeBulkAction('start')">Tiếp nhận</button>
        <?php endif; ?>
        <?php if ($isManager): ?>
            <button type="button" id="bulkApproveBtn" class="btn btn-success btn-sm rounded-pill px-3 fw-bold" onclick="executeBulkAction('approve')">Duyệt</button>
            <button type="button" id="bulkRejectBtn" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold" onclick="executeBulkAction('reject')">Từ chối</button>
        <?php endif; ?>
        <?php if ($isAdmin): ?>
            <button type="button" id="bulkCompleteBtn" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" onclick="executeBulkAction('complete')">Hoàn tất</button>
        <?php endif; ?>
        <button type="button" class="btn btn-link text-white-50 btn-sm text-decoration-none border-start ps-3 ms-2" onclick="deselectAllReqs()">Hủy chọn</button>
    </div>
</div>

<div class="modal fade" id="detailModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg" style="border-radius:18px;overflow:hidden;">
      <div class="modal-header border-0 pb-0" style="background:var(--surface-container-low);padding:24px 28px 16px;">
        <div class="d-flex align-items-center gap-3">
          <div style="width:42px;height:42px;border-radius:12px;background:var(--primary-container);display:flex;align-items:center;justify-content:center;">
            <span class="material-symbols-outlined text-primary">forum</span>
          </div>
          <div>
            <h5 class="modal-title fw-bold mb-0" id="detailTitle">Chi tiết yêu cầu</h5>
            <div id="detailStatus" class="mt-1"></div>
          </div>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" style="padding:20px 28px;">
        <div class="row g-4">
            <div class="col-12 col-md-5">
                <div class="mb-3 p-3 rounded-3 border bg-light-subtle">
                  <div class="text-muted small fw-bold text-uppercase mb-2" style="letter-spacing:.05em;">Người gửi</div>
                  <div class="d-flex align-items-center gap-3 mb-2">
                    <div style="width:38px;height:38px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;">
                      <span class="material-symbols-outlined text-white" style="font-size:1.1rem;">person</span>
                    </div>
                    <div>
                      <div class="fw-bold" id="detailSenderName" style="color:var(--on-surface);"></div>
                      <span id="detailSenderRoleBadge" class="badge bg-secondary-subtle text-secondary px-2 py-0"></span>
                    </div>
                  </div>
                  <div class="small text-muted border-top pt-2 mt-2">
                      <div class="d-flex align-items-center gap-1 mb-1">
                          <span class="material-symbols-outlined text-muted fs-6">mail</span><span id="detailSenderEmail"></span>
                      </div>
                      <div class="d-flex align-items-center gap-1">
                          <span class="material-symbols-outlined text-muted fs-6">call</span><span id="detailSenderPhone"></span>
                      </div>
                  </div>
                </div>
                <div class="p-3 rounded-3 border bg-light-subtle" id="detailMetadataContainer" hidden>
                    <div class="text-muted small fw-bold text-uppercase mb-2" style="letter-spacing:.05em;">Chi tiết bổ sung</div>
                    <div class="d-flex flex-column gap-2 small">
                        <div id="detailMetaCourseField" hidden>
                            <span class="text-muted">Khóa học đăng ký:</span>
                            <div class="fw-semibold text-dark" id="detailMetaCourseValue"></div>
                        </div>
                        <div id="detailMetaClassField" hidden>
                            <span class="text-muted" id="detailMetaClassLabel">Lớp:</span>
                            <div class="fw-semibold text-dark" id="detailMetaClassValue"></div>
                        </div>
                        <div id="detailMetaScheduleField" hidden>
                            <span class="text-muted">Ca học mong muốn:</span>
                            <div class="fw-semibold text-dark" id="detailMetaScheduleValue"></div>
                        </div>
                        <div id="detailMetaContractField" hidden>
                            <span class="text-muted">Mã hợp đồng:</span>
                            <div class="fw-semibold text-dark" id="detailMetaContractValue"></div>
                        </div>
                        <div id="detailMetaBugField" hidden>
                            <div>
                                <span class="text-muted">Trang gặp lỗi:</span>
                                <div id="detailMetaPageUrlValue" class="text-break"></div>
                            </div>
                            <div class="mt-1">
                                <span class="text-muted">Thiết bị:</span>
                                <div id="detailMetaDeviceValue" class="text-dark"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-7">
                <div class="mb-3">
                  <div class="text-muted small fw-bold text-uppercase mb-2" style="letter-spacing:.05em;">Nội dung chi tiết</div>
                  <div class="p-3 rounded-3 bg-light" id="detailContent" style="white-space:pre-wrap;font-size:0.92rem;line-height:1.6;color:var(--on-surface);min-height:90px;border:1px solid #e5e7eb;"></div>
                </div>
                <div class="d-flex align-items-center gap-1 text-muted small mb-3">
                  <span class="material-symbols-outlined" style="font-size:1rem;">schedule</span>
                  Gửi lúc: <span id="detailCreatedAt" class="fw-bold text-dark ms-1"></span>
                </div>
                <div class="mb-3 p-3 rounded-3 border-0 d-none" id="detailResponseCard" style="background-color:#f0fdf4; border-left: 4px solid #16a34a !important;">
                    <div class="fw-bold text-success d-flex align-items-center gap-1 mb-1" id="detailResponseCardTitle">
                        <span class="material-symbols-outlined fs-5">comment</span>
                        Kết quả phản hồi của Trung tâm:
                    </div>
                    <div id="detailResponseText" class="text-dark small" style="white-space:pre-wrap;"></div>
                </div>
                <div class="mb-3 p-3 rounded-3 border-0 d-none" id="detailRejectionCard" style="background-color:#fef2f2; border-left: 4px solid #dc2626 !important;">
                    <div class="fw-bold text-danger d-flex align-items-center gap-1 mb-1" id="detailRejectionCardTitle">
                        <span class="material-symbols-outlined fs-5">error</span>
                        Yêu cầu bị từ chối:
                    </div>
                    <div id="detailRejectionText" class="text-dark small" style="white-space:pre-wrap;"></div>
                </div>
                <div class="mt-3 border-top pt-3" id="completionFormArea">
                    <div class="p-3 rounded-3 border" style="background-color: #f8fafc; border-color: var(--primary-container) !important;">
                        <h6 class="fw-bold text-primary mb-2 d-flex align-items-center gap-1" style="font-size: 0.9rem;">
                            <span class="material-symbols-outlined fs-5">rate_review</span>
                            Phản hồi & Xử lý đơn từ
                        </h6>
                        <div class="mb-2 d-none" id="adminClassSelectionArea">
                            <label class="form-label small fw-semibold text-muted mb-1">Chọn lớp phân bổ/chuyển đến <span class="text-danger">*</span></label>
                            <select id="processClassId" class="form-select" style="font-size:0.85rem;">
                                <option value="">Chọn lớp học...</option>
                            </select>
                        </div>
                        <div class="mb-2 d-none" id="adminGradeAppealArea">
                            <label class="form-label small fw-semibold text-muted mb-1">Điểm mới đề xuất <span class="text-danger">*</span> (Thang 0.0 - 9.0)</label>
                            <input type="number" step="0.1" min="0" max="9" id="adminProposedScore" class="form-control" placeholder="VD: 7.5" style="font-size:0.85rem;">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold text-muted mb-1" id="responseLabel">Nội dung phản hồi / Lý do từ chối <span class="text-danger">*</span></label>
                            <textarea id="processAdminNote" class="form-control" rows="3" placeholder="Nhập phản hồi gửi đến người dùng..." style="font-size:0.85rem;"></textarea>
                        </div>
                        <div class="mt-3 d-flex gap-2 justify-content-end" id="responseActionButtons">
                             <button type="button" id="modalApproveBtn" class="btn btn-success btn-sm rounded-pill px-3 fw-bold d-none" onclick="approveCurrentRequest()">Duyệt yêu cầu</button>
                             <button type="button" id="modalRejectBtn" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold d-none" onclick="rejectCurrentRequest()">Từ chối đơn</button>
                             <button type="button" id="modalCompleteBtn" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold d-none" onclick="completeCurrentRequest()">Hoàn tất đơn</button>
                             <button type="button" id="modalProposeGradeBtn" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold d-none text-dark" onclick="proposeGradeChangeCurrentRequest()">Đề xuất sửa điểm lên Manager</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
      <div class="modal-footer border-0" style="padding:16px 28px 24px;background:var(--surface-container-low);">
        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Đóng</button>
      </div>
    </div>
  </div>
</div>

<script>
const activeClasses = <?= json_encode($activeClasses, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const csrfToken = <?= json_encode($_SESSION[CSRF_TOKEN_NAME] ?? '') ?>;
const userRole = <?= json_encode($role) ?>;
const isManager = <?= $isManager ? 'true' : 'false' ?>;
const isAdmin = <?= $isAdmin ? 'true' : 'false' ?>;
let currentRequest = null;

const selectAllCheck = document.getElementById('selectAllReqs');
const reqCheckboxes = document.querySelectorAll('.select-req-checkbox');
const bulkBar = document.getElementById('bulkActionBar');
const selectedCountText = document.getElementById('selectedCount');

if (selectAllCheck) {
    selectAllCheck.addEventListener('change', function() {
        reqCheckboxes.forEach(cb => cb.checked = this.checked);
        toggleBulkActionBar();
    });
}

reqCheckboxes.forEach(cb => {
    cb.addEventListener('change', function() {
        if (!this.checked && selectAllCheck) {
            selectAllCheck.checked = false;
        }
        toggleBulkActionBar();
    });
});

function toggleBulkActionBar() {
    const selectedIds = getSelectedIds();
    const count = selectedIds.length;
    if (count > 0) {
        selectedCountText.textContent = count;
        bulkBar.classList.add('show');
        const bulkStartBtn = document.getElementById('bulkStartBtn');
        const bulkApproveBtn = document.getElementById('bulkApproveBtn');
        const bulkRejectBtn = document.getElementById('bulkRejectBtn');
        const bulkCompleteBtn = document.getElementById('bulkCompleteBtn');
        const checkedBoxes = Array.from(reqCheckboxes).filter(cb => cb.checked);
        const hasPendingApproval = checkedBoxes.some(cb => cb.getAttribute('data-status') === 'pending_approval');
        const hasSent = checkedBoxes.some(cb => cb.getAttribute('data-status') === 'sent');
        const hasProcessing = checkedBoxes.some(cb => cb.getAttribute('data-status') === 'processing');
        if (bulkApproveBtn && bulkRejectBtn) {
            if (isManager && hasPendingApproval) {
                bulkApproveBtn.classList.remove('d-none');
                bulkRejectBtn.classList.remove('d-none');
            } else {
                bulkApproveBtn.classList.add('d-none');
                bulkRejectBtn.classList.add('d-none');
            }
        }
        if (bulkStartBtn) {
            if (hasSent && isAdmin) {
                bulkStartBtn.classList.remove('d-none');
            } else {
                bulkStartBtn.classList.add('d-none');
            }
        }
        if (bulkCompleteBtn) {
            const hasClassRelated = checkedBoxes.some(cb => ['course_registration', 'class_transfer'].includes(cb.getAttribute('data-type')));
            if ((hasProcessing || hasSent) && isAdmin && !hasClassRelated) {
                bulkCompleteBtn.classList.remove('d-none');
            } else {
                bulkCompleteBtn.classList.add('d-none');
            }
        }
    } else {
        bulkBar.classList.remove('show');
    }
}

function getSelectedIds() {
    return Array.from(reqCheckboxes).filter(cb => cb.checked).map(cb => parseInt(cb.value));
}

function deselectAllReqs() {
    reqCheckboxes.forEach(cb => cb.checked = false);
    if (selectAllCheck) selectAllCheck.checked = false;
    toggleBulkActionBar();
}

function executeBulkAction(action) {
    const ids = getSelectedIds();
    if (ids.length === 0) return;
    let url = '';
    let body = new URLSearchParams();
    ids.forEach(id => body.append('ids[]', id));
    body.append('_csrf_token', csrfToken);
    if (action === 'start') {
        if (!confirm(`Tiếp nhận xử lý hàng loạt ${ids.length} yêu cầu hỗ trợ?`)) return;
        url = '<?= url('admin/support/bulk-start') ?>';
    } else if (action === 'approve') {
        if (!confirm(`Phê duyệt nhanh hàng loạt ${ids.length} yêu cầu hỗ trợ?`)) return;
        url = '<?= url('admin/support/bulk-approve') ?>';
    } else if (action === 'reject') {
        const reason = prompt(`Nhập lý do từ chối cho ${ids.length} yêu cầu hỗ trợ (bắt buộc):`);
        if (reason === null) return;
        if (reason.trim() === '') { alert('Vui lòng nhập lý do từ chối.'); return; }
        url = '<?= url('admin/support/bulk-reject') ?>';
        body.append('reason', reason);
    } else if (action === 'complete') {
        const adminNote = prompt(`Nhập phản hồi kết quả xử lý hàng loạt cho ${ids.length} yêu cầu (bắt buộc):`);
        if (adminNote === null) return;
        if (adminNote.trim() === '') { alert('Vui lòng nhập phản hồi kết quả xử lý.'); return; }
        url = '<?= url('admin/support/bulk-complete') ?>';
        body.append('admin_note', adminNote);
    }
    if (!url) return;
    fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: body })
    .then(r => r.json()).then(d => {
        if (d.success) { alert(d.message); window.location.reload(); }
        else { alert((d.message || 'Lỗi hệ thống') + (d.errors ? '\n' + d.errors.join('\n') : '')); }
    });
}

function quickRejectWithPrompt(id) {
    const reason = prompt('Nhập lý do từ chối yêu cầu hỗ trợ này (bắt buộc):');
    if (reason === null || reason.trim() === '') { alert('Vui lòng nhập lý do từ chối.'); return; }
    fetch('<?= url('admin/support/reject') ?>', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'id=' + id + '&reason=' + encodeURIComponent(reason) + '&_csrf_token=' + encodeURIComponent(csrfToken) })
    .then(r => r.json()).then(d => { if (d.success) window.location.reload(); else alert(d.message || 'Lỗi'); });
}

function quickCompleteWithPrompt(req) {
    const adminNote = prompt('Nhập nội dung phản hồi kết quả xử lý (bắt buộc):');
    if (adminNote === null || adminNote.trim() === '') { alert('Vui lòng nhập phản hồi.'); return; }
    fetch('<?= url('admin/support/complete') ?>', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'id=' + req.id + '&admin_note=' + encodeURIComponent(adminNote) + '&_csrf_token=' + encodeURIComponent(csrfToken) })
    .then(r => r.json()).then(d => { if (d.success) window.location.reload(); else alert(d.message || 'Lỗi'); });
}

function viewDetails(req) {
    currentRequest = req;
    
    // Reset view
    document.getElementById('detailTitle').textContent = req.title;
    document.getElementById('detailSenderName').textContent = req.full_name || req.guest_name || 'Khách vãng lai';
    
    const roleLabels = {admin: 'Admin', manager: 'Manager', teacher: 'Giảng viên', student: 'Học viên', guest: 'Khách'};
    const accType = req.account_type || req.role || 'guest';
    const displayAccType = roleLabels[accType] || accType;
    
    document.getElementById('detailSenderRoleBadge').textContent = displayAccType;
    document.getElementById('detailSenderEmail').textContent = req.email || req.guest_email || '—';
    document.getElementById('detailSenderPhone').textContent = req.phone || req.guest_phone || '—';
    
    document.getElementById('detailContent').textContent = req.content;
    document.getElementById('detailCreatedAt').textContent = req.created_at || '—';
    
    const labels = {
        sent: 'Đã gửi',
        pending_approval: 'Chờ duyệt',
        processing: 'Đang xử lý',
        rejected: 'Bị từ chối',
        completed: 'Hoàn thành'
    };
    const detailStatus = document.getElementById('detailStatus');
    detailStatus.replaceChildren();
    const stBadge = document.createElement('span');
    stBadge.className = 'badge bg-secondary rounded-pill fw-bold';
    stBadge.textContent = labels[req.status] || req.status;
    detailStatus.appendChild(stBadge);

    // Hiển thị metadata bổ sung
    let hasMeta = false;
    
    const metaCourse = document.getElementById('detailMetaCourseField');
    const metaClass = document.getElementById('detailMetaClassField');
    const metaSchedule = document.getElementById('detailMetaScheduleField');
    const metaContract = document.getElementById('detailMetaContractField');
    const metaBug = document.getElementById('detailMetaBugField');
    
    metaCourse.hidden = true;
    metaClass.hidden = true;
    metaSchedule.hidden = true;
    metaContract.hidden = true;
    metaBug.hidden = true;

    if (req.course_name) {
        document.getElementById('detailMetaCourseValue').textContent = req.course_name;
        metaCourse.hidden = false;
        hasMeta = true;
    }
    if (req.current_class_name) {
        document.getElementById('detailMetaClassValue').textContent = req.current_class_name;
        document.getElementById('detailMetaClassLabel').textContent = req.request_type === 'leave_request' ? 'Lớp xin nghỉ' : 'Lớp hiện tại';
        metaClass.hidden = false;
        hasMeta = true;
    }
    if (req.requested_schedule) {
        document.getElementById('detailMetaScheduleValue').textContent = req.requested_schedule;
        metaSchedule.hidden = false;
        hasMeta = true;
    }
    if (req.contract_reference) {
        document.getElementById('detailMetaContractValue').textContent = req.contract_reference;
        metaContract.hidden = false;
        hasMeta = true;
    }
    if (req.page_url || req.device_info) {
        const pageUrlContainer = document.getElementById('detailMetaPageUrlValue');
        pageUrlContainer.replaceChildren();
        if (req.page_url) {
            const a = document.createElement('a');
            a.href = req.page_url;
            a.target = '_blank';
            a.rel = 'noopener noreferrer';
            a.textContent = req.page_url;
            pageUrlContainer.appendChild(a);
        } else {
            pageUrlContainer.textContent = '—';
        }
        document.getElementById('detailMetaDeviceValue').textContent = req.device_info || '—';
        metaBug.hidden = false;
        hasMeta = true;
    }
    
    document.getElementById('detailMetadataContainer').hidden = !hasMeta;

    // Hiển thị phản hồi cũ
    const responseCard = document.getElementById('detailResponseCard');
    if (req.admin_note) {
        let responderInfo = "";
        if (req.completer_name) {
            const displayRole = roleLabels[req.completer_role] || req.completer_role || '';
            responderInfo = ` (Phản hồi bởi ${displayRole}: ${req.completer_name})`;
        }
        const respTitle = document.getElementById('detailResponseCardTitle');
        respTitle.replaceChildren();
        const cIcon = document.createElement('span');
        cIcon.className = 'material-symbols-outlined fs-5 align-middle me-1';
        cIcon.textContent = 'comment';
        respTitle.appendChild(cIcon);
        respTitle.appendChild(document.createTextNode(`Kết quả phản hồi của Trung tâm${responderInfo}:`));
        document.getElementById('detailResponseText').textContent = req.admin_note;
        responseCard.classList.remove('d-none');
    } else {
        responseCard.classList.add('d-none');
    }

    // Hiển thị lý do từ chối cũ
    const rejectionCard = document.getElementById('detailRejectionCard');
    if (req.rejection_reason) {
        let reviewerInfo = "";
        if (req.reviewer_name) {
            const displayRole = roleLabels[req.reviewer_role] || req.reviewer_role || '';
            reviewerInfo = ` (Từ chối bởi ${displayRole}: ${req.reviewer_name})`;
        }
        const rejTitle = document.getElementById('detailRejectionCardTitle');
        rejTitle.replaceChildren();
        const errIcon = document.createElement('span');
        errIcon.className = 'material-symbols-outlined fs-5 align-middle me-1';
        errIcon.textContent = 'error';
        rejTitle.appendChild(errIcon);
        rejTitle.appendChild(document.createTextNode(`Yêu cầu bị từ chối${reviewerInfo}:`));
        document.getElementById('detailRejectionText').textContent = req.rejection_reason;
        rejectionCard.classList.remove('d-none');
    } else {
        rejectionCard.classList.add('d-none');
    }

    // Thiết lập vùng xử lý/duyệt
    const completionFormArea = document.getElementById('completionFormArea');
    const processAdminNote = document.getElementById('processAdminNote');
    const adminClassSelectionArea = document.getElementById('adminClassSelectionArea');
    
    const modalApproveBtn = document.getElementById('modalApproveBtn');
    const modalRejectBtn = document.getElementById('modalRejectBtn');
    const modalCompleteBtn = document.getElementById('modalCompleteBtn');
    
    completionFormArea.classList.remove('d-none');
    processAdminNote.value = '';
    processAdminNote.readOnly = false;
    processAdminNote.placeholder = "Nhập phản hồi chi tiết hoặc lý do từ chối...";
    
    modalApproveBtn.classList.add('d-none');
    modalRejectBtn.classList.add('d-none');
    modalCompleteBtn.classList.add('d-none');
    adminClassSelectionArea.classList.add('d-none');

    if (req.status === 'completed') {
        processAdminNote.value = req.admin_note || '';
        processAdminNote.readOnly = true;
        processAdminNote.placeholder = "Yêu cầu đã hoàn thành. Nội dung phản hồi hiển thị ở trên.";
    } else if (req.status === 'rejected') {
        processAdminNote.value = req.rejection_reason || '';
        processAdminNote.readOnly = true;
        processAdminNote.placeholder = "Yêu cầu đã bị từ chối. Lý do từ chối hiển thị ở trên.";
    } else {
        // 1. Phân quyền duyệt của Manager (Khi đơn ở trạng thái pending_approval)
        if (isManager) {
            if (req.status === 'pending_approval') {
                modalApproveBtn.classList.remove('d-none');
                modalRejectBtn.classList.remove('d-none');
                processAdminNote.placeholder = "Vui lòng nhập lý do từ chối vào đây trước khi bấm Từ chối đơn, hoặc duyệt trực tiếp...";
            } else {
                processAdminNote.readOnly = true;
                processAdminNote.placeholder = "Chỉ xem thông tin yêu cầu.";
            }
        }
        
        // 2. Phân quyền hoàn tất xử lý (Complete - Chỉ Admin)
        const managerTypes = ['class_transfer', 'course_registration', 'contract_support', 'class_opening', 'leave_request'];
        
        let canComplete = false;
        if (isAdmin) {
            if (managerTypes.includes(req.request_type)) {
                canComplete = (req.status === 'processing');
            } else {
                canComplete = ['sent', 'processing'].includes(req.status);
            }
        }
        
        if (canComplete) {
            // Đơn phúc khảo không hoàn tất trực tiếp mà gửi đề xuất lên Manager
            if (req.request_type === 'grade_appeal') {
                modalCompleteBtn.classList.add('d-none');
                if (isAdmin && ['sent', 'processing'].includes(req.status)) {
                    document.getElementById('adminGradeAppealArea').classList.remove('d-none');
                    document.getElementById('modalProposeGradeBtn').classList.remove('d-none');
                    document.getElementById('adminProposedScore').value = '';
                    processAdminNote.placeholder = "Nhập nhận xét chuyên môn hoặc lý do đề xuất sửa điểm...";
                }
            } else {
                modalCompleteBtn.classList.remove('d-none');
                
                // Hiển thị chọn lớp nếu là xếp lớp / chuyển lớp
                const needsClass = ['course_registration', 'class_transfer'].includes(req.request_type);
                if (needsClass && isAdmin) {
                    adminClassSelectionArea.classList.remove('d-none');
                    const classSelect = document.getElementById('processClassId');
                    classSelect.replaceChildren();
                    classSelect.add(new Option('Chọn lớp học...', ''));
                    classSelect.required = true;
                    
                    activeClasses
                        .filter(item => !req.course_id || Number(item.course_id) === Number(req.course_id))
                        .forEach(item => {
                            const option = new Option(item.name + (item.schedule ? ' - ' + item.schedule : ''), item.id);
                            classSelect.add(option);
                        });
                }
            }
        }
    }

    new bootstrap.Modal(document.getElementById('detailModal')).show();
}

function proposeGradeChangeCurrentRequest() {
    if (!currentRequest) return;
    const scoreInput = document.getElementById('adminProposedScore');
    const newScore = parseFloat(scoreInput.value);
    const note = document.getElementById('processAdminNote').value.trim();

    if (isNaN(newScore) || newScore < 0 || newScore > 9) {
        alert('Vui lòng nhập điểm số đề xuất hợp lệ (từ 0.0 đến 9.0).');
        scoreInput.focus();
        return;
    }

    if (!note) {
        alert('Vui lòng nhập nhận xét chuyên môn hoặc lý do đề xuất sửa điểm.');
        document.getElementById('processAdminNote').focus();
        return;
    }

    if (!confirm(`Xác nhận gửi đề xuất sửa điểm (${newScore}/9.0) lên Quản lý (Manager) xét duyệt?`)) return;

    fetch('<?= url('admin/support/propose-grade-change') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + currentRequest.id + '&new_score=' + encodeURIComponent(newScore) + '&admin_note=' + encodeURIComponent(note) + '&_csrf_token=' + encodeURIComponent(csrfToken)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            alert(d.message);
            window.location.reload();
        } else {
            alert(d.message || 'Lỗi khi gửi đề xuất.');
        }
    });
}

function completeCurrentRequest() {
    if (!currentRequest) return;
    const needsClass = ['course_registration', 'class_transfer'].includes(currentRequest.request_type);
    const classId = document.getElementById('processClassId').value;
    if (needsClass && isAdmin && !classId) {
        alert('Vui lòng chọn lớp học để phân bổ.');
        return;
    }
    
    const adminNote = document.getElementById('processAdminNote').value;
    if (adminNote.trim() === '') {
        alert('Vui lòng nhập phản hồi kết quả xử lý trước khi hoàn tất.');
        return;
    }
    
    if (!confirm('Bạn có chắc chắn muốn hoàn tất yêu cầu này?')) return;
    
    const body = new URLSearchParams({
        id: currentRequest.id,
        class_id: classId,
        admin_note: adminNote,
        _csrf_token: csrfToken
    });
    
    fetch('<?= url('admin/support/complete') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            window.location.reload();
        } else {
            alert(d.message || 'Lỗi hệ thống khi hoàn tất đơn.');
        }
    });
}

function approveCurrentRequest() {
    if (!currentRequest) return;
    if (!confirm('Duyệt yêu cầu hỗ trợ này? Trạng thái sẽ chuyển sang Đang xử lý.')) return;
    
    fetch('<?= url('admin/support/approve') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + currentRequest.id + '&_csrf_token=' + encodeURIComponent(csrfToken)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            window.location.reload();
        } else {
            alert(d.message || 'Duyệt thất bại.');
        }
    });
}

function rejectCurrentRequest() {
    if (!currentRequest) return;
    const reason = document.getElementById('processAdminNote').value.trim();
    if (reason === '') {
        alert('Vui lòng điền lý do từ chối vào khung phản hồi trước khi bấm Từ chối đơn.');
        return;
    }
    
    if (!confirm('Xác nhận từ chối yêu cầu hỗ trợ này?')) return;
    
    fetch('<?= url('admin/support/reject') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + currentRequest.id + '&reason=' + encodeURIComponent(reason) + '&_csrf_token=' + encodeURIComponent(csrfToken)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            window.location.reload();
        } else {
            alert(d.message || 'Từ chối thất bại.');
        }
    });
}

function approveRequest(id) { currentRequest = {id}; approveCurrentRequest(); }
function rejectRequest(id) { currentRequest = {id}; rejectCurrentRequest(); }
function startRequest(id) {
    if (!confirm('Tiếp nhận yêu cầu?')) return;
    fetch('<?= url('admin/support/start') ?>', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'id=' + id + '&_csrf_token=' + encodeURIComponent(csrfToken) })
    .then(r => r.json()).then(d => { if (d.success) window.location.reload(); else alert(d.message); });
}
function deleteRequest(id) {
    if (!confirm('Xóa yêu cầu?')) return;
    fetch('<?= url('admin/support/delete') ?>', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'id=' + id + '&_csrf_token=' + encodeURIComponent(csrfToken) })
    .then(r => r.json()).then(d => { if (d.success) window.location.reload(); else alert(d.message); });
}
</script>