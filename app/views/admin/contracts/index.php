<?php
$contracts    = $contracts ?? [];
$typeNames    = ['service'=>'Hợp đồng dịch vụ','labor'=>'Hợp đồng lao động'];
$typeIcons    = ['service'=>'handshake','labor'=>'badge'];
$typeColors   = ['service'=>'#DCEEFE,#16538E','labor'=>'#EDE7FF,#7B1FA2'];

$statusColor = [
    'draft'      => ['bg' => 'var(--surface-container-high)', 'dot' => 'var(--outline)', 'txt' => 'var(--on-surface-variant)'],
    'signed'     => ['bg' => 'var(--secondary-container)',    'dot' => 'var(--secondary)', 'txt' => 'var(--on-secondary-container)'],
    'terminated' => ['bg' => 'rgba(186,26,26,0.1)',           'dot' => 'var(--error)', 'txt' => 'var(--error)'],
];
$statusLabel  = ['draft'=>'Bản nháp','signed'=>'Đã ký','terminated'=>'Đã chấm dứt'];

$total    = count($contracts);
$signed   = count(array_filter($contracts, fn($c) => $c['status'] === 'signed'));
$draft    = count(array_filter($contracts, fn($c) => $c['status'] === 'draft'));
$terminated = $total - $signed - $draft;
?>

<!-- Header -->
<div class="d-flex justify-content-end mb-4">
    <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
    <a href="<?= url('admin/contracts/create') ?>"
       class="btn px-4 py-2.5 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2"
       style="background-color:var(--primary);box-shadow:0 4px 15px rgba(26,52,100,0.2);">
        <span class="material-symbols-outlined fs-5">add_circle</span> Tạo mới
    </a>
    <?php endif; ?>
</div>

<?php
$pendingContractCount = 0;
if (class_exists('ChangeRequestModel')) {
    try {
        $pendingContractCount = (new ChangeRequestModel())->countPending('contract');
    } catch (\Throwable $e) {}
}
?>
<?php if ($pendingContractCount > 0): ?>
<div class="alert alert-warning border-0 shadow-sm rounded-4 d-flex align-items-center justify-content-between p-3 mb-4">
    <div class="d-flex align-items-center gap-2">
        <span class="material-symbols-outlined fs-4 text-warning">pending_actions</span>
        <span>Có <strong><?= $pendingContractCount ?></strong> yêu cầu thay đổi Hợp đồng đang chờ Manager phê duyệt.</span>
    </div>
    <a href="<?= url((($currentUser['role'] ?? '') === ROLE_MANAGER) ? 'manager/change-requests?entity_type=contract&status=pending' : 'admin/change-requests?entity_type=contract&status=pending') ?>" class="btn btn-sm btn-warning fw-semibold rounded-pill px-3">
        Xem yêu cầu
    </a>
</div>
<?php endif; ?>

<div class="card-custom p-0 overflow-hidden border-0">
    <!-- Quick Filter Pills -->
    <div class="px-4 pt-3 pb-2 border-bottom d-flex flex-wrap gap-2 align-items-center" style="background:white;">
        <span class="text-outline small fw-bold me-1"><i class="fas fa-bolt text-warning me-1"></i>Lọc nhanh:</span>
        <?php
        $curStatus = $status ?? '';
        $quickOpts = [
            ''           => 'Tất cả hợp đồng',
            'draft'      => 'Bản nháp',
            'signed'     => 'Đã ký',
            'terminated' => 'Đã chấm dứt',
        ];
        foreach ($quickOpts as $optKey => $optLbl):
            $isActive = ($optKey === '' && empty($curStatus)) || ($curStatus === $optKey);
            $targetUrl = ($optKey === '')
                ? url('admin/contracts?' . http_build_query(array_diff_key($_GET, ['status' => ''])))
                : url('admin/contracts?' . http_build_query(array_merge($_GET, ['status' => $optKey, 'page' => 1])));
        ?>
            <a href="<?= $targetUrl ?>" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>" style="font-size:0.8rem;">
                <?= $optLbl ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Filter -->
    <form method="GET" action="<?= url('admin/contracts') ?>" class="px-4 py-3 border-bottom m-0" style="background-color:var(--surface-container-low);" id="filterForm">
        <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-md-center">
            <div class="d-flex flex-column flex-md-row gap-2 flex-grow-1" style="max-width: 600px;">
                <!-- Search -->
                <div class="position-relative flex-grow-1">
                    <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3"
                          style="color:var(--outline);font-size:1.1rem;pointer-events:none;">search</span>
                    <input type="text" name="search" class="form-control rounded-pill border-0 fw-medium w-100"
                           placeholder="Tên người dùng, tiêu đề..." value="<?= e($search ?? '') ?>" 
                           style="background:white;padding:10px 16px 10px 44px;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                </div>

                <!-- Type Filter -->
                <div class="flex-shrink-0">
                    <select name="type" class="form-select rounded-pill fw-medium" style="background:white;border:1.5px solid var(--outline-variant);font-size:0.85rem;" onchange="document.getElementById('filterForm').submit();">
                        <option value="">Tất cả loại</option>
                        <option value="service" <?= ($type ?? '') === 'service' ? 'selected' : '' ?>>Hợp đồng dịch vụ</option>
                        <option value="labor"   <?= ($type ?? '') === 'labor'   ? 'selected' : '' ?>>Hợp đồng lao động</option>
                    </select>
                </div>
            </div>
            
            <div class="d-flex align-items-center flex-shrink-0 gap-2">
                <button class="btn btn-toggle-columns rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1"
                        type="button" id="toggleAllColumnsBtn"
                        style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                    <span class="material-symbols-outlined" style="font-size:1rem;">view_column</span>
                    Hiển thị tất cả cột
                </button>
                <?php if (!empty($search) || !empty($type)): ?>
                    <a href="<?= url('admin/contracts') ?>" class="btn btn-outline-danger rounded-pill fw-bold px-3 py-2" style="font-size:0.85rem;">Xóa lọc</a>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Áp dụng</button>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="bg-surface-container">
                <tr>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">STT</th>
                    <th class="column-extra px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">ID</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Học viên / Giáo viên</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Loại hợp đồng</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Trạng thái</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Ngày tạo</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Ghi chú</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder text-end" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php $stt = isset($page,$limit) ? ($page-1)*$limit+1 : 1; ?>
                <?php if (empty($contracts)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <span class="material-symbols-outlined mb-3" style="font-size:3rem;color:var(--outline-variant);">description</span>
                                <span class="text-muted fw-medium">Không có hợp đồng nào</span>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($contracts as $c): ?>
                    <tr style="border-color:var(--outline-variant);" class="hover-bg-surface-low" id="contract-<?= (int)$c['id'] ?>" data-highlight-id="<?= (int)$c['id'] ?>">
                        <td class="px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            <?= $stt++ ?>
                        </td>
                        <td class="column-extra px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            #HD-<?= str_pad($c['id'], 4, '0', STR_PAD_LEFT) ?>
                        </td>
                        <td class="px-4 py-3">
                            <div class="fw-bold" style="font-size:0.9rem;color:var(--on-surface);"><?= e($c['user_name']) ?></div>
                            <div class="text-muted small text-capitalize"><?= e($c['user_role']) ?></div>
                        </td>
                        <td class="px-4 py-3">
                            <?php
                                $tp = $c['type'] ?? '';
                                $tname = $typeNames[$tp] ?? 'Khác';
                                $ticon = $typeIcons[$tp] ?? 'description';
                                [$tbg,$tcol] = isset($typeColors[$tp]) ? explode(',',$typeColors[$tp]) : ['#EEF1FA','#2A4070'];
                            ?>
                            <div class="d-inline-flex align-items-center px-2 py-1 rounded-pill" style="background:<?= $tbg ?>;color:<?= $tcol ?>;font-size:0.75rem;font-weight:600;">
                                <span class="material-symbols-outlined me-1" style="font-size:1rem;"><?= $ticon ?></span>
                                <?= $tname ?>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <?php
                                $st = $c['status'] ?? 'draft';
                                $sc = $statusColor[$st] ?? $statusColor['draft'];
                                $sl = $statusLabel[$st] ?? ucfirst($st);
                            ?>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle" style="width:8px;height:8px;background-color:<?= $sc['dot'] ?>;flex-shrink:0;"></div>
                                <span class="fw-bold" style="font-size:0.85rem;color:<?= $sc['txt'] ?>;">
                                    <?= $sl ?>
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-muted" style="font-size:0.85rem;">
                            <?= date('d/m/Y', strtotime($c['created_at'])) ?>
                        </td>
                        <td class="px-4 py-3 text-muted" style="font-size:0.85rem;">
                            <?php if (!empty($c['note'])): ?>
                                <span class="d-inline-block text-truncate" style="max-width:140px;" title="<?= e($c['note']) ?>"><?= e($c['note']) ?></span>
                            <?php else: ?>
                                <span class="fst-italic">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <div class="dropdown">
                                <button class="btn btn-link text-outline p-2 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Cài đặt">
                                    <span class="material-symbols-outlined fs-5">settings</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2" style="min-width: 150px;">
                                    <li>
                                        <a href="<?= url('admin/contracts/show/'.$c['id']) ?>" class="dropdown-item d-flex align-items-center gap-2 py-2" target="_blank">
                                            <span class="material-symbols-outlined fs-6 text-info">visibility</span>
                                            <span style="font-size: 0.85rem;">Xem</span>
                                        </a>
                                    </li>
                                    <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                                    <li>
                                        <a href="<?= url('admin/contracts/edit/'.$c['id']) ?>" class="dropdown-item d-flex align-items-center gap-2 py-2">
                                            <span class="material-symbols-outlined fs-6 text-warning">edit</span>
                                            <span style="font-size: 0.85rem;">Sửa</span>
                                        </a>
                                    </li>
                                    <li>
                                        <form action="<?= url('admin/contracts/delete/'.$c['id']) ?>" method="POST" class="d-inline w-100" onsubmit="return confirm('Bạn có chắc muốn xóa hợp đồng này?')">
                                            <?= csrfField() ?>
                                            <button type="submit" class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger border-0 bg-transparent w-100 text-start">
                                                <span class="material-symbols-outlined fs-6">delete</span>
                                                <span style="font-size: 0.85rem;">Xóa</span>
                                            </button>
                                        </form>
                                    </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer: tổng số + phân trang -->
    <div class="px-4 py-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" style="border-color:var(--outline-variant)!important;">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
            Hiển thị <span class="fw-bold"><?= count($contracts ?? []) ?></span>
            / <span class="fw-bold"><?= $total ?? 0 ?></span> hợp đồng
        </p>

        <?php if (($totalPages ?? 1) > 1): ?>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1 align-items-center">
                <!-- Prev -->
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/contracts?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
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
                       href="<?= url('admin/contracts?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a>
                </li>
                <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <?php endif; ?>

                <?php for ($p = $start; $p <= $end; $p++): ?>
                <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === $curP ? 'text-white' : 'bg-transparent text-outline' ?>"
                       style="width:32px;height:32px;<?= $p === $curP ? 'background-color:var(--primary);' : '' ?>"
                       href="<?= url('admin/contracts?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>">
                        <?= $p ?>
                    </a>
                </li>
                <?php endfor; ?>

                <?php if ($end < $totalP): ?>
                <?php if ($end < $totalP - 1): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <li class="page-item">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-transparent text-outline" style="width:32px;height:32px;"
                       href="<?= url('admin/contracts?' . http_build_query(array_merge($_GET, ['page' => $totalP]))) ?>"><?= $totalP ?></a>
                </li>
                <?php endif; ?>

                <!-- Next -->
                <li class="page-item <?= ($page ?? 1) >= $totalP ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/contracts?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_right</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>