<?php
// Layout: admin
// View: manager/approvals/show.php

$before = $request['before_data_array'] ?? [];
$after  = $request['after_data_array'] ?? [];
$extra  = $request['extra_data_array'] ?? [];
$action = $request['action_type'];
$entity = $request['entity_type'];

// Tập hợp tất cả các trường dữ liệu cần hiển thị
$allKeys = array_unique(array_merge(
    array_keys($fieldLabels),
    array_keys($before ?: []),
    array_keys($after ?: [])
));

// Loại bỏ các trường kỹ thuật không cần hiển thị nổi bật
$ignoredKeys = ['password', 'created_at', 'updated_at', 'enrolled_month'];
$allKeys = array_diff($allKeys, $ignoredKeys);

$entityLabels = [
    'course'     => ['label' => 'Khóa học', 'badge' => 'bg-info-subtle text-info-emphasis border border-info-subtle', 'icon' => 'auto_stories'],
    'class'      => ['label' => 'Lớp học', 'badge' => 'bg-primary-subtle text-primary border border-primary-subtle', 'icon' => 'local_library'],
    'contract'   => ['label' => 'Hợp đồng', 'badge' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle', 'icon' => 'description'],
    'enrollment' => ['label' => 'Ghi danh', 'badge' => 'bg-purple-subtle text-purple border border-purple-subtle', 'icon' => 'how_to_reg'],
    'assessment' => ['label' => 'Phiếu đánh giá', 'badge' => 'bg-info-subtle text-primary border border-info-subtle', 'icon' => 'assignment_turned_in'],
];
$eInfo = $entityLabels[$entity] ?? ['label' => $entity, 'badge' => 'bg-light text-dark', 'icon' => 'folder'];

$actionBadges = [
    'create'         => ['label' => 'Thêm mới', 'class' => 'bg-success text-white'],
    'update'         => ['label' => 'Cập nhật', 'class' => 'bg-primary text-white'],
    'delete'         => ['label' => 'Xóa bỏ', 'class' => 'bg-danger text-white'],
    'add_student'    => ['label' => 'Thêm học viên', 'class' => 'bg-info text-dark'],
    'remove_student' => ['label' => 'Xóa học viên', 'class' => 'bg-warning text-dark'],
];
$aInfo = $actionBadges[$action] ?? ['label' => $action, 'class' => 'bg-secondary text-white'];
?>

<div class="container-fluid px-4 py-4">
    <!-- Breadcrumb & Nav -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= url('manager/dashboard') ?>" class="text-decoration-none">Quản lý</a></li>
                <li class="breadcrumb-item"><a href="<?= url('manager/change-requests') ?>" class="text-decoration-none">Phê duyệt thay đổi</a></li>
                <li class="breadcrumb-item active" aria-current="page">Yêu cầu #CR-<?= $request['id'] ?></li>
            </ol>
        </nav>
        <a href="<?= url('manager/change-requests') ?>" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
            <span class="material-symbols-outlined fs-6">arrow_back</span>
            <span>Quay lại danh sách</span>
        </a>
    </div>

    <!-- Alert Status Notice -->
    <?php if ($request['status'] === 'approved'): ?>
        <div class="alert alert-success d-flex align-items-center gap-3 shadow-sm border-0 rounded-3 mb-4">
            <span class="material-symbols-outlined fs-2 text-success">check_circle</span>
            <div>
                <h6 class="alert-heading mb-1 fw-bold">Yêu cầu này đã được phê duyệt & thực thi thành công</h6>
                <div class="small">
                    Bởi: <strong><?= htmlspecialchars($request['reviewed_by_name'] ?? 'Manager') ?></strong> 
                    vào lúc <?= date('H:i d/m/Y', strtotime($request['reviewed_at'])) ?>.
                    <?php if (!empty($request['review_note'])): ?>
                        <div class="mt-1">Ghi chú duyệt: <em>"<?= htmlspecialchars($request['review_note']) ?>"</em></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php elseif ($request['status'] === 'rejected'): ?>
        <div class="alert alert-danger d-flex align-items-center gap-3 shadow-sm border-0 rounded-3 mb-4">
            <span class="material-symbols-outlined fs-2 text-danger">cancel</span>
            <div>
                <h6 class="alert-heading mb-1 fw-bold">Yêu cầu này đã bị từ chối</h6>
                <div class="small">
                    Bởi: <strong><?= htmlspecialchars($request['reviewed_by_name'] ?? 'Manager') ?></strong> 
                    vào lúc <?= date('H:i d/m/Y', strtotime($request['reviewed_at'])) ?>.
                    <div class="mt-1 fw-semibold text-danger">
                        Lý do từ chối: "<?= htmlspecialchars($request['review_note'] ?? 'Không có lý do') ?>"
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Header Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="font-monospace fs-5 fw-bold text-secondary">#CR-<?= $request['id'] ?></span>
                        <span class="badge <?= $eInfo['badge'] ?> px-2 py-1 rounded-pill d-inline-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-6"><?= $eInfo['icon'] ?></span>
                            <?= $eInfo['label'] ?>
                        </span>
                        <span class="badge <?= $aInfo['class'] ?> px-2 py-1">
                            <?= $aInfo['label'] ?>
                        </span>
                        <?php if ($request['status'] === 'pending'): ?>
                            <span class="badge bg-warning text-dark px-2 py-1 rounded-pill">Chờ Manager phê duyệt</span>
                        <?php elseif ($request['status'] === 'approved'): ?>
                            <span class="badge bg-success px-2 py-1 rounded-pill">Đã duyệt</span>
                        <?php elseif ($request['status'] === 'rejected'): ?>
                            <span class="badge bg-danger px-2 py-1 rounded-pill">Đã từ chối</span>
                        <?php endif; ?>
                    </div>
                    <h2 class="h4 fw-bold text-dark mb-2"><?= htmlspecialchars($request['title']) ?></h2>
                    <div class="text-muted small d-flex flex-wrap gap-3">
                        <span>
                            <span class="material-symbols-outlined fs-6 align-middle text-primary">person</span>
                            Người đề xuất: <strong><?= htmlspecialchars($request['requested_by_name'] ?? 'Hệ thống') ?></strong> (ID: #<?= $request['requested_by'] ?>)
                        </span>
                        <span>
                            <span class="material-symbols-outlined fs-6 align-middle text-primary">schedule</span>
                            Gửi lúc: <?= date('H:i:s d/m/Y', strtotime($request['created_at'])) ?>
                        </span>
                        <?php if (!empty($request['target_id'])): ?>
                            <span>
                                <span class="material-symbols-outlined fs-6 align-middle text-primary">link</span>
                                Đối tượng mục tiêu: <strong>#<?= $request['target_id'] ?></strong>
                            </span>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($request['description'])): ?>
                        <div class="alert alert-light border mt-3 mb-0 py-2 px-3 small">
                            <strong>Ghi chú đề xuất:</strong> <?= htmlspecialchars($request['description']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Sticky Actions for Pending Status -->
                <?php if ($request['status'] === 'pending'): ?>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-danger d-inline-flex align-items-center gap-1 px-3 py-2" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <span class="material-symbols-outlined fs-5">close</span>
                            <span>Từ chối yêu cầu</span>
                        </button>
                        <button type="button" class="btn btn-success d-inline-flex align-items-center gap-1 px-3 py-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#approveModal">
                            <span class="material-symbols-outlined fs-5">check</span>
                            <span>Phê duyệt & Thực thi</span>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Diff Table Card -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">compare</span>
                    Bảng So sánh Toàn diện Thông tin Trước & Sau Thay đổi
                </h5>
                <small class="text-muted">Xem xét kỹ lưỡng mọi giá trị trước khi đưa ra quyết định phê duyệt</small>
            </div>
            <div class="btn-group btn-group-sm" role="group">
                <button type="button" class="btn btn-outline-secondary active" id="btnShowAll" onclick="toggleDiffFilter('all')">
                    Xem toàn bộ thông tin
                </button>
                <button type="button" class="btn btn-outline-secondary" id="btnShowChanged" onclick="toggleDiffFilter('changed')">
                    Chỉ xem trường thay đổi
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0" id="diffTable">
                    <thead class="table-light">
                        <tr class="text-muted small text-uppercase">
                            <th style="width: 25%;">Thuộc tính / Thông tin</th>
                            <th style="width: 35%;">Trước khi thay đổi (Dữ liệu hiện tại)</th>
                            <th style="width: 35%;">Sau khi thay đổi (Đề xuất mới)</th>
                            <th style="width: 5%;" class="text-center">Thay đổi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $changeCount = 0;
                        foreach ($allKeys as $key):
                            $valBefore = $before[$key] ?? null;
                            $valAfter  = $after[$key] ?? null;

                            // Xác định loại thay đổi
                            if ($action === 'create') {
                                $isChanged = true;
                                $changeLabel = '<span class="badge bg-success">Thêm mới</span>';
                                $rowClass = 'table-success-subtle';
                                $changeCount++;
                            } elseif ($action === 'delete') {
                                $isChanged = true;
                                $changeLabel = '<span class="badge bg-danger">Xóa bỏ</span>';
                                $rowClass = 'table-danger-subtle';
                                $changeCount++;
                            } elseif ($action === 'add_student' || $action === 'remove_student') {
                                $isChanged = !empty($valAfter) || !empty($valBefore);
                                $changeLabel = '<span class="badge bg-info text-dark">Thành viên</span>';
                                $rowClass = 'table-info-subtle';
                                if ($isChanged) $changeCount++;
                            } else {
                                // Action update
                                if (is_array($valBefore) || is_array($valAfter)) {
                                    $isChanged = json_encode($valBefore) !== json_encode($valAfter);
                                } else {
                                    $isChanged = (string)($valBefore ?? '') !== (string)($valAfter ?? '');
                                }

                                if ($isChanged) {
                                    $changeCount++;
                                    $changeLabel = '<span class="badge bg-warning text-dark">Thay đổi</span>';
                                    $rowClass = 'table-warning-subtle';
                                } else {
                                    $changeLabel = '<span class="badge bg-light text-muted border">Giữ nguyên</span>';
                                    $rowClass = '';
                                }
                            }

                            $fInfo = $fieldLabels[$key] ?? ['label' => ucfirst(str_replace('_', ' ', $key)), 'icon' => 'info'];
                        ?>
                            <tr class="diff-row <?= $rowClass ?> <?= $isChanged ? 'is-changed' : 'is-unchanged' ?>">
                                <td class="fw-semibold text-dark">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined text-secondary fs-5"><?= $fInfo['icon'] ?></span>
                                        <span><?= htmlspecialchars($fInfo['label']) ?></span>
                                    </div>
                                    <div class="text-muted font-monospace" style="font-size: 0.72rem; margin-left: 28px;"><?= htmlspecialchars($key) ?></div>
                                </td>

                                <!-- Dữ liệu Trước -->
                                <td class="align-top">
                                    <?php if ($action === 'create'): ?>
                                        <span class="text-muted fst-italic">(Chưa có dữ liệu - Tạo mới)</span>
                                    <?php elseif ($valBefore === null || $valBefore === ''): ?>
                                        <span class="text-muted fst-italic">(Trống)</span>
                                    <?php else: ?>
                                        <div class="<?= ($isChanged && $action !== 'delete') ? 'text-decoration-line-through text-muted' : '' ?>">
                                            <?= ChangeRequestModel::formatDisplayValue($key, $valBefore, $entity, $extra) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Dữ liệu Sau -->
                                <td class="align-top">
                                    <?php if ($action === 'delete'): ?>
                                        <span class="text-danger fw-semibold">
                                            <span class="material-symbols-outlined fs-6 align-middle">delete_forever</span>
                                            (Bản ghi sẽ bị xóa vĩnh viễn khỏi CSDL)
                                        </span>
                                    <?php elseif ($valAfter === null || $valAfter === ''): ?>
                                        <span class="text-muted fst-italic">(Trống)</span>
                                    <?php else: ?>
                                        <div class="<?= $isChanged ? 'fw-bold text-dark' : '' ?>">
                                            <?= ChangeRequestModel::formatDisplayValue($key, $valAfter, $entity, $extra) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Badge Trạng thái thay đổi -->
                                <td class="text-center">
                                    <?= $changeLabel ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Phê duyệt -->
<?php if ($request['status'] === 'pending'): ?>
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="<?= url('manager/change-requests/approve/' . $request['id']) ?>">
                <?= csrf_field() ?>
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title d-flex align-items-center gap-2" id="approveModalLabel">
                        <span class="material-symbols-outlined">task_alt</span>
                        Xác nhận Phê duyệt & Áp dụng thay đổi
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-3">
                        Bạn có chắc chắn muốn phê duyệt yêu cầu: <strong>"<?= htmlspecialchars($request['title']) ?>"</strong>?
                    </p>
                    <div class="alert alert-info py-2 px-3 small mb-3">
                        <span class="material-symbols-outlined fs-6 align-middle me-1">info</span>
                        Sau khi duyệt, dữ liệu sẽ được cập nhật trực tiếp vào hệ thống ngay lập tức và ghi nhận vào Nhật ký Kiểm toán.
                    </div>
                    <div class="mb-0">
                        <label for="approveNote" class="form-label fw-semibold">Ghi chú phê duyệt (Tùy chọn):</label>
                        <textarea class="form-control" id="approveNote" name="note" rows="3" placeholder="Nhập lời dặn hoặc ghi chú cho Admin..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success fw-semibold">
                        <span class="material-symbols-outlined fs-6 align-middle me-1">check</span>
                        Xác nhận Phê duyệt
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Từ chối -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="<?= url('manager/change-requests/reject/' . $request['id']) ?>">
                <?= csrf_field() ?>
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title d-flex align-items-center gap-2" id="rejectModalLabel">
                        <span class="material-symbols-outlined">cancel</span>
                        Từ chối Yêu cầu Thay đổi
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-3">
                        Bạn đang từ chối yêu cầu: <strong>"<?= htmlspecialchars($request['title']) ?>"</strong>.
                    </p>
                    <div class="mb-3">
                        <label for="rejectReason" class="form-label fw-semibold text-danger">Lý do từ chối <span class="text-danger">*</span>:</label>
                        <textarea class="form-control" id="rejectReason" name="reason" rows="3" required placeholder="Vui lòng nêu rõ lý do từ chối để Admin nắm bắt và điều chỉnh..."></textarea>
                    </div>
                    <div class="text-muted small">
                        Hành động này sẽ hủy bỏ đề xuất và giữ nguyên vẹn dữ liệu trong hệ thống.
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger fw-semibold">
                        <span class="material-symbols-outlined fs-6 align-middle me-1">close</span>
                        Xác nhận Từ chối
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function toggleDiffFilter(mode) {
    const btnAll = document.getElementById('btnShowAll');
    const btnChanged = document.getElementById('btnShowChanged');
    const unchangedRows = document.querySelectorAll('.diff-row.is-unchanged');

    if (mode === 'changed') {
        btnChanged.classList.add('active');
        btnAll.classList.remove('active');
        unchangedRows.forEach(row => row.style.display = 'none');
    } else {
        btnAll.classList.add('active');
        btnChanged.classList.remove('active');
        unchangedRows.forEach(row => row.style.display = '');
    }
}
</script>
