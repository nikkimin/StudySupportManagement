<?php
// Layout: admin
// View: admin/approvals/show.php

$before = $request['before_data_array'] ?? [];
$after  = $request['after_data_array'] ?? [];
$extra  = $request['extra_data_array'] ?? [];
$action = $request['action_type'];
$entity = $request['entity_type'];

$allKeys = array_unique(array_merge(
    array_keys($fieldLabels),
    array_keys($before ?: []),
    array_keys($after ?: [])
));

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
                <li class="breadcrumb-item"><a href="<?= url('admin/dashboard') ?>" class="text-decoration-none">Quản trị</a></li>
                <li class="breadcrumb-item"><a href="<?= url('admin/change-requests') ?>" class="text-decoration-none">Yêu cầu chờ duyệt</a></li>
                <li class="breadcrumb-item active" aria-current="page">Chi tiết #CR-<?= $request['id'] ?></li>
            </ol>
        </nav>
        <a href="<?= url('admin/change-requests') ?>" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
            <span class="material-symbols-outlined fs-6">arrow_back</span>
            <span>Quay lại danh sách</span>
        </a>
    </div>

    <!-- Manager Feedback Alert -->
    <?php if ($request['status'] === 'approved'): ?>
        <div class="alert alert-success d-flex align-items-center gap-3 shadow-sm border-0 rounded-3 mb-4">
            <span class="material-symbols-outlined fs-2 text-success">check_circle</span>
            <div>
                <h6 class="alert-heading mb-1 fw-bold">Yêu cầu đã được Manager phê duyệt thành công!</h6>
                <div class="small">
                    Người duyệt: <strong><?= htmlspecialchars($request['reviewed_by_name'] ?? 'Manager') ?></strong> 
                    vào lúc <?= date('H:i d/m/Y', strtotime($request['reviewed_at'])) ?>.
                    Dữ liệu đã được áp dụng vào hệ thống.
                    <?php if (!empty($request['review_note'])): ?>
                        <div class="mt-1">Ghi chú của Manager: <em>"<?= htmlspecialchars($request['review_note']) ?>"</em></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php elseif ($request['status'] === 'rejected'): ?>
        <div class="alert alert-danger d-flex align-items-center gap-3 shadow-sm border-0 rounded-3 mb-4">
            <span class="material-symbols-outlined fs-2 text-danger">cancel</span>
            <div>
                <h6 class="alert-heading mb-1 fw-bold">Yêu cầu đã bị Manager từ chối</h6>
                <div class="small">
                    Người từ chối: <strong><?= htmlspecialchars($request['reviewed_by_name'] ?? 'Manager') ?></strong> 
                    vào lúc <?= date('H:i d/m/Y', strtotime($request['reviewed_at'])) ?>.
                    <div class="mt-1 fw-semibold text-danger">
                        Lý do từ chối: "<?= htmlspecialchars($request['review_note'] ?? 'Không có lý do') ?>"
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning d-flex align-items-center gap-3 shadow-sm border-0 rounded-3 mb-4">
            <span class="material-symbols-outlined fs-2 text-warning">hourglass_top</span>
            <div>
                <h6 class="alert-heading mb-1 fw-bold">Yêu cầu đang ở trạng thái chờ Manager phê duyệt</h6>
                <div class="small">
                    Yêu cầu đã được gửi lên hệ thống lúc <?= date('H:i:s d/m/Y', strtotime($request['created_at'])) ?>. Vui lòng chờ Manager xem xét thông tin trước khi thay đổi có hiệu lực.
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Header Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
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
                    <span class="badge bg-warning text-dark px-2 py-1 rounded-pill">Đang chờ duyệt</span>
                <?php elseif ($request['status'] === 'approved'): ?>
                    <span class="badge bg-success px-2 py-1 rounded-pill">Đã được duyệt</span>
                <?php elseif ($request['status'] === 'rejected'): ?>
                    <span class="badge bg-danger px-2 py-1 rounded-pill">Bị từ chối</span>
                <?php endif; ?>
            </div>
            <h2 class="h4 fw-bold text-dark mb-2"><?= htmlspecialchars($request['title']) ?></h2>
            <div class="text-muted small d-flex flex-wrap gap-3">
                <span>
                    <span class="material-symbols-outlined fs-6 align-middle text-primary">person</span>
                    Người gửi: <strong><?= htmlspecialchars($request['requested_by_name'] ?? 'Admin') ?></strong>
                </span>
                <span>
                    <span class="material-symbols-outlined fs-6 align-middle text-primary">schedule</span>
                    Thời gian: <?= date('H:i:s d/m/Y', strtotime($request['created_at'])) ?>
                </span>
                <?php if (!empty($request['target_id'])): ?>
                    <span>
                        <span class="material-symbols-outlined fs-6 align-middle text-primary">link</span>
                        Mục tiêu: <strong>#<?= $request['target_id'] ?></strong>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Comparison Table Card -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary">compare</span>
                Nội dung Đề xuất Thay đổi (So sánh Trước & Sau)
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-muted small text-uppercase">
                            <th style="width: 25%;">Thuộc tính</th>
                            <th style="width: 35%;">Dữ liệu trước (Hiện tại)</th>
                            <th style="width: 35%;">Dữ liệu sau (Đề xuất)</th>
                            <th style="width: 5%;" class="text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allKeys as $key):
                            $valBefore = $before[$key] ?? null;
                            $valAfter  = $after[$key] ?? null;

                            if ($action === 'create') {
                                $isChanged = true;
                                $changeLabel = '<span class="badge bg-success">Thêm mới</span>';
                                $rowClass = 'table-success-subtle';
                            } elseif ($action === 'delete') {
                                $isChanged = true;
                                $changeLabel = '<span class="badge bg-danger">Xóa bỏ</span>';
                                $rowClass = 'table-danger-subtle';
                            } elseif ($action === 'add_student' || $action === 'remove_student') {
                                $isChanged = !empty($valAfter) || !empty($valBefore);
                                $changeLabel = '<span class="badge bg-info text-dark">Thành viên</span>';
                                $rowClass = 'table-info-subtle';
                            } else {
                                if (is_array($valBefore) || is_array($valAfter)) {
                                    $isChanged = json_encode($valBefore) !== json_encode($valAfter);
                                } else {
                                    $isChanged = (string)($valBefore ?? '') !== (string)($valAfter ?? '');
                                }
                                if ($isChanged) {
                                    $changeLabel = '<span class="badge bg-warning text-dark">Thay đổi</span>';
                                    $rowClass = 'table-warning-subtle';
                                } else {
                                    $changeLabel = '<span class="badge bg-light text-muted border">Giữ nguyên</span>';
                                    $rowClass = '';
                                }
                            }

                            $fInfo = $fieldLabels[$key] ?? ['label' => ucfirst(str_replace('_', ' ', $key)), 'icon' => 'info'];
                        ?>
                            <tr class="<?= $rowClass ?>">
                                <td class="fw-semibold text-dark">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined text-secondary fs-5"><?= $fInfo['icon'] ?></span>
                                        <span><?= htmlspecialchars($fInfo['label']) ?></span>
                                    </div>
                                    <div class="text-muted font-monospace" style="font-size: 0.72rem; margin-left: 28px;"><?= htmlspecialchars($key) ?></div>
                                </td>
                                <td class="align-top">
                                    <?php if ($action === 'create'): ?>
                                        <span class="text-muted fst-italic">(Chưa có dữ liệu)</span>
                                    <?php elseif ($valBefore === null || $valBefore === ''): ?>
                                        <span class="text-muted fst-italic">(Trống)</span>
                                    <?php else: ?>
                                        <div class="<?= ($isChanged && $action !== 'delete') ? 'text-decoration-line-through text-muted' : '' ?>">
                                            <?= ChangeRequestModel::formatDisplayValue($key, $valBefore, $entity, $extra) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="align-top">
                                    <?php if ($action === 'delete'): ?>
                                        <span class="text-danger fw-semibold">
                                            <span class="material-symbols-outlined fs-6 align-middle">delete_forever</span>
                                            (Đề xuất xóa vĩnh viễn)
                                        </span>
                                    <?php elseif ($valAfter === null || $valAfter === ''): ?>
                                        <span class="text-muted fst-italic">(Trống)</span>
                                    <?php else: ?>
                                        <div class="<?= $isChanged ? 'fw-bold text-dark' : '' ?>">
                                            <?= ChangeRequestModel::formatDisplayValue($key, $valAfter, $entity, $extra) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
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
