<?php if ($role === 'admin' || $role === 'teacher'): ?>
<div class="d-flex justify-content-end align-items-center mb-4">
    <a href="<?= url('assessments/create') ?>"
       class="btn rounded-pill px-4 py-2 text-white fw-bold d-inline-flex align-items-center gap-2 shadow-sm"
       style="background:var(--primary);box-shadow:0 4px 12px rgba(26,52,100,0.25);">
        <span class="material-symbols-outlined fs-6">add</span> Tạo đánh giá mới
    </a>
</div>
<?php endif; ?>

<?php
$pendingCount = count($pendingMap ?? []);
?>
<?php if ($pendingCount > 0 && ($role === 'admin' || $role === 'manager')): ?>
<div class="alert alert-warning border-0 shadow-sm rounded-4 d-flex align-items-center justify-content-between p-3 mb-4">
    <div class="d-flex align-items-center gap-2">
        <span class="material-symbols-outlined fs-4 text-warning">pending_actions</span>
        <span>Có <strong><?= $pendingCount ?></strong> yêu cầu thay đổi Phiếu đánh giá đang chờ Manager phê duyệt.</span>
    </div>
    <a href="<?= url(($role === 'manager') ? 'manager/change-requests?entity_type=assessment&status=pending' : 'admin/change-requests?entity_type=assessment&status=pending') ?>" class="btn btn-sm btn-warning fw-semibold rounded-pill px-3">
        Xem yêu cầu
    </a>
</div>
<?php endif; ?>

<?php
$curResult    = $result ?? 'all';
$curClassId   = (int)($classId ?? 0);
$curBandRange = $bandRange ?? '';
$curFromDate  = $fromDate ?? '';
$curToDate    = $toDate ?? '';
$curKeyword   = $keyword ?? '';
$hasAdvAssess = (!empty($curKeyword) || $curClassId > 0 || !empty($curBandRange) || !empty($curFromDate) || !empty($curToDate));
?>

<!-- Bộ lọc 2 tầng: Lọc nhanh & Lọc nâng cao -->
<div class="mb-4">
    <!-- 1. Lọc nhanh (Quick Filter Pills) -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <?php
            $resultOptions = [
                'all'  => 'Tất cả kết quả',
                'pass' => 'Đạt chuẩn (Pass)',
                'fail' => 'Chưa đạt (Fail)',
            ];
            foreach ($resultOptions as $rKey => $rLabel):
                $isActive = ($curResult === $rKey);
            ?>
                <a href="<?= url('assessments?' . http_build_query(array_merge($_GET, ['result' => $rKey, 'page' => 1]))) ?>"
                   class="btn btn-sm rounded-pill px-3 py-1.5 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'border bg-white text-secondary' ?>"
                   style="font-size: 0.82rem;">
                    <?= $rLabel ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Nút toggle Lọc nâng cao -->
        <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 ms-auto"
                type="button" data-bs-toggle="collapse" data-bs-target="#advancedAssessFilter" aria-expanded="<?= $hasAdvAssess ? 'true' : 'false' ?>">
            <span class="material-symbols-outlined fs-6">tune</span>
            <span>Lọc nâng cao</span>
            <?php if ($hasAdvAssess): ?>
                <span class="badge bg-danger rounded-pill ms-1">!</span>
            <?php endif; ?>
        </button>
    </div>

    <!-- 2. Lọc nâng cao xổ xuống (Advanced Filter Panel) -->
    <div class="collapse <?= $hasAdvAssess ? 'show' : '' ?>" id="advancedAssessFilter">
        <div class="card card-body border-0 shadow-sm rounded-4 p-4 mb-4" style="background: var(--surface-container-low, #f8fafc); border: 1px solid var(--outline-variant) !important;">
            <form action="<?= url('assessments') ?>" method="GET" class="row g-3 align-items-end">
                <input type="hidden" name="result" value="<?= htmlspecialchars($curResult) ?>">

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-outline mb-1">Học viên hoặc Email</label>
                    <input type="text" name="keyword" class="form-control rounded-pill px-3 py-2" style="font-size: 0.88rem;"
                           placeholder="Nhập tên học viên hoặc email..." value="<?= htmlspecialchars($curKeyword) ?>">
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-outline mb-1">Lớp học</label>
                    <select name="class_id" class="form-select rounded-pill px-3 py-2" style="font-size: 0.88rem;">
                        <option value="0">Tất cả lớp học</option>
                        <?php foreach ($classes ?? [] as $cls): ?>
                            <option value="<?= $cls['id'] ?>" <?= $curClassId === (int)$cls['id'] ? 'selected' : '' ?>>
                                <?= e($cls['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-outline mb-1">Overall Band</label>
                    <select name="band_range" class="form-select rounded-pill px-3 py-2" style="font-size: 0.88rem;">
                        <option value="">Tất cả thang điểm</option>
                        <option value="under_5" <?= $curBandRange === 'under_5' ? 'selected' : '' ?>>Dưới 5.0 Band</option>
                        <option value="5_65" <?= $curBandRange === '5_65' ? 'selected' : '' ?>>5.0 - 6.5 Band</option>
                        <option value="7_plus" <?= $curBandRange === '7_plus' ? 'selected' : '' ?>>Từ 7.0 Band trở lên</option>
                    </select>
                </div>

                <div class="col-6 col-md-4">
                    <label class="form-label small fw-bold text-outline mb-1">Từ ngày</label>
                    <input type="date" name="from_date" class="form-control rounded-pill px-3 py-2" style="font-size: 0.88rem;"
                           value="<?= htmlspecialchars($curFromDate) ?>">
                </div>

                <div class="col-6 col-md-4">
                    <label class="form-label small fw-bold text-outline mb-1">Đến ngày</label>
                    <input type="date" name="to_date" class="form-control rounded-pill px-3 py-2" style="font-size: 0.88rem;"
                           value="<?= htmlspecialchars($curToDate) ?>">
                </div>

                <div class="col-12 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-bold w-100 shadow-sm" style="font-size: 0.88rem;">
                        <span class="material-symbols-outlined fs-6 align-middle me-1">filter_alt</span>Áp dụng
                    </button>
                    <?php if ($hasAdvAssess || $curResult !== 'all'): ?>
                        <a href="<?= url('assessments') ?>" class="btn rounded-pill border fw-bold px-3 py-2 text-nowrap" style="background:var(--surface-container-high);font-size:0.88rem;">
                            Đặt lại
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bảng hiển thị danh sách -->
<div class="card-custom p-0 overflow-hidden border-0 shadow-sm">
    <?php if (!empty($reports)): ?>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="bg-surface-container" style="background: var(--surface-container);">
                <tr>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Học viên</th>
                    <th class="px-3 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Lớp học</th>
                    <th class="px-3 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Overall Band</th>
                    <th class="px-3 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Xếp loại</th>
                    <th class="px-3 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Ngày đánh giá</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder text-end" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);width:80px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $r): 
                    $isPass = ($r['rating_result'] ?? 'Pass') === 'Pass';
                    $pending = $pendingMap[$r['id']] ?? null;
                ?>
                <tr id="assessment-row-<?= $r['id'] ?>" class="clickable-row" style="border-bottom:1px solid var(--outline-variant); cursor: pointer;" onclick="window.location.href='<?= url('assessments/show/' . $r['id']) ?>'">
                    <td class="px-4 py-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="fw-bold" style="font-size:0.875rem;"><?= e($r['student_name']) ?></div>
                            <?php if ($pending): ?>
                            <span class="badge rounded-pill <?= $pending['action_type'] === 'delete' ? 'bg-danger' : 'bg-warning text-dark' ?> fw-semibold" style="font-size:0.65rem;" title="Đang chờ Manager phê duyệt: <?= e($pending['action_type'] === 'delete' ? 'Xóa bỏ' : 'Cập nhật') ?>">
                                <?= $pending['action_type'] === 'delete' ? 'Chờ duyệt xóa' : 'Chờ duyệt sửa' ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <div class="text-outline" style="font-size:0.75rem;"><?= e($r['student_email']) ?></div>
                    </td>
                    <td class="px-3 py-3 fw-medium" style="font-size:0.85rem;color:var(--on-surface);">
                        <?= e($r['class_name']) ?>
                    </td>
                    <td class="px-3 py-3 text-center fw-bold" style="font-size:0.9rem;color:var(--primary);">
                        <?= e($r['overall_band'] ?? '—') ?>
                    </td>
                    <td class="px-3 py-3 text-center">
                        <span class="badge rounded-pill fw-bold" 
                              style="background:<?= $isPass ? '#E8F5E9' : '#FFEBEE' ?>;color:<?= $isPass ? '#2E7D32' : '#C62828' ?>;font-size:0.7rem;padding:4px 12px;">
                            <?= $isPass ? 'ĐẠT' : 'CHƯA ĐẠT' ?>
                        </span>
                    </td>
                    <td class="px-3 py-3 text-center text-outline fw-medium" style="font-size:0.82rem;">
                        <?= !empty($r['report_date']) ? date('d/m/Y', strtotime($r['report_date'])) : '—' ?>
                    </td>
                    <td class="px-4 py-3 text-end" onclick="event.stopPropagation();">
                        <div class="dropdown">
                            <button class="btn btn-link text-outline p-1 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác">
                                <span class="material-symbols-outlined fs-5">settings</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 small fw-semibold py-2" href="<?= url('assessments/show/' . $r['id']) ?>">
                                        <span class="material-symbols-outlined fs-6 text-primary">visibility</span>
                                        <span>Xem đánh giá</span>
                                    </a>
                                </li>
                                <?php if ($role === 'admin' || $role === 'teacher' || $role === 'manager'): ?>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 small fw-semibold py-2" href="<?= url('assessments/edit/' . $r['id']) ?>">
                                        <span class="material-symbols-outlined fs-6 text-secondary">edit</span>
                                        <span>Chỉnh sửa</span>
                                    </a>
                                </li>
                                <?php endif; ?>
                                <?php if ($role === 'admin' || $role === 'manager'): ?>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center gap-2 small fw-semibold py-2 text-danger" onclick="confirmDelete(<?= $r['id'] ?>)">
                                        <span class="material-symbols-outlined fs-6 text-danger">delete</span>
                                        <span>Xóa phiếu</span>
                                    </button>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Phân trang tối đa 20 phiếu đánh giá / trang -->
    <?php 
        $totP = $totalPages ?? 1;
        $curP = $page ?? 1;
        $totItems = $total ?? count($reports);
    ?>
    <div class="px-4 py-3 border-top d-flex flex-column flex-md-row justify-content-between align-items-center gap-3" style="border-color:var(--outline-variant)!important;">
        <p class="mb-0 text-outline small fw-medium">
            Hiển thị <strong><?= min($totItems, ($curP - 1) * ($perPage ?? 20) + 1) ?> - <?= min($totItems, $curP * ($perPage ?? 20)) ?></strong> trong tổng số <strong><?= $totItems ?></strong> phiếu đánh giá
        </p>

        <?php if ($totP > 1): ?>
            <nav aria-label="Assessments pagination">
                <ul class="pagination pagination-sm mb-0 gap-1">
                    <li class="page-item <?= $curP <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link rounded-pill px-3 py-1.5 <?= $curP <= 1 ? 'text-muted' : '' ?>"
                           href="<?= url('assessments?' . http_build_query(array_merge($_GET, ['page' => $curP - 1]))) ?>">
                            <i class="fas fa-chevron-left me-1"></i>Trước
                        </a>
                    </li>
                    <?php 
                        $startP = max(1, $curP - 2);
                        $endP   = min($totP, $curP + 2);
                        if ($startP > 1):
                    ?>
                        <li class="page-item"><a class="page-link rounded-circle text-center" style="width:32px;height:32px;line-height:18px;" href="<?= url('assessments?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a></li>
                        <?php if ($startP > 2): ?><li class="page-item disabled"><span class="page-link border-0">…</span></li><?php endif; ?>
                    <?php endif; ?>

                    <?php for ($p = $startP; $p <= $endP; $p++): ?>
                        <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                            <a class="page-link rounded-circle text-center fw-bold <?= $p === $curP ? 'bg-primary text-white border-primary shadow-sm' : '' ?>"
                               style="width:32px;height:32px;line-height:18px;"
                               href="<?= url('assessments?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>">
                                <?= $p ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($endP < $totP): ?>
                        <?php if ($endP < $totP - 1): ?><li class="page-item disabled"><span class="page-link border-0">…</span></li><?php endif; ?>
                        <li class="page-item"><a class="page-link rounded-circle text-center" style="width:32px;height:32px;line-height:18px;" href="<?= url('assessments?' . http_build_query(array_merge($_GET, ['page' => $totP]))) ?>"><?= $totP ?></a></li>
                    <?php endif; ?>

                    <li class="page-item <?= $curP >= $totP ? 'disabled' : '' ?>">
                        <a class="page-link rounded-pill px-3 py-1.5 <?= $curP >= $totP ? 'text-muted' : '' ?>"
                           href="<?= url('assessments?' . http_build_query(array_merge($_GET, ['page' => $curP + 1]))) ?>">
                            Sau<i class="fas fa-chevron-right ms-1"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <span class="material-symbols-outlined fs-1 d-block mb-3" style="color:var(--outline);">assignment_late</span>
        <p class="fw-bolder mb-1" style="font-size:1rem;">Không tìm thấy phiếu đánh giá nào</p>
        <p class="text-outline mb-0" style="font-size:0.85rem;">Hệ thống chưa ghi nhận phiếu đánh giá kết quả nào phù hợp.</p>
    </div>
    <?php endif; ?>
</div>

<script>
function confirmDelete(id) {
    const isManager = <?= json_encode($role === 'manager') ?>;
    const msg = isManager 
        ? 'Bạn có chắc chắn muốn xóa phiếu đánh giá này không? Thao tác này sẽ xóa trực tiếp khỏi hệ thống.' 
        : 'Bạn có chắc chắn muốn yêu cầu xóa phiếu đánh giá này không? Yêu cầu sẽ được gửi tới Manager phê duyệt trước khi thực thi.';
        
    if (confirm(msg)) {
        const formData = new FormData();
        formData.append('<?= CSRF_TOKEN_NAME ?>', '<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>');
        
        fetch('<?= url("assessments/delete/") ?>' + id, {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                window.location.reload();
            } else {
                alert('Lỗi: ' + data.message);
            }
        })
        .catch(err => {
            alert('Có lỗi hệ thống xảy ra.');
            console.error(err);
        });
    }
}
</script>
