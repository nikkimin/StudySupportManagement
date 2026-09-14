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
$ignoredKeys = ['password', 'created_at', 'updated_at', 'enrolled_month', 'id', 'deleted_at', 'remember_token', 'token', 'email_verified_at'];
$allKeys = array_diff($allKeys, $ignoredKeys);

$fieldDict = [
    'student_ids'   => ['label' => 'Danh sách học viên', 'icon' => 'group'],
    'teacher_id'    => ['label' => 'Giảng viên phụ trách', 'icon' => 'person'],
    'teacher_name'  => ['label' => 'Tên giảng viên', 'icon' => 'person'],
    'course_id'     => ['label' => 'Khóa học', 'icon' => 'auto_stories'],
    'course_name'   => ['label' => 'Tên khóa học', 'icon' => 'auto_stories'],
    'class_id'      => ['label' => 'Lớp học', 'icon' => 'local_library'],
    'class_name'    => ['label' => 'Tên lớp học', 'icon' => 'local_library'],
    'user_id'       => ['label' => 'Khách hàng / Học viên', 'icon' => 'person'],
    'user_name'     => ['label' => 'Họ tên khách hàng', 'icon' => 'person'],
    'student_id'    => ['label' => 'Học viên', 'icon' => 'person'],
    'student_name'  => ['label' => 'Họ tên học viên', 'icon' => 'person'],
    'status'        => ['label' => 'Trạng thái hoạt động', 'icon' => 'toggle_on'],
    'price'         => ['label' => 'Học phí', 'icon' => 'payments'],
    'name'          => ['label' => 'Tên gọi', 'icon' => 'label'],
    'title'         => ['label' => 'Tiêu đề', 'icon' => 'title'],
    'description'   => ['label' => 'Mô tả tóm tắt', 'icon' => 'description'],
    'note'          => ['label' => 'Ghi chú', 'icon' => 'notes'],
    'content'       => ['label' => 'Nội dung điều khoản', 'icon' => 'article'],
    'type'          => ['label' => 'Phân loại', 'icon' => 'category'],
    'max_students'  => ['label' => 'Sĩ số tối đa', 'icon' => 'groups'],
    'room'          => ['label' => 'Phòng học', 'icon' => 'meeting_room'],
    'schedule'      => ['label' => 'Lịch học trong tuần', 'icon' => 'calendar_month'],
    'enrolled_at'   => ['label' => 'Thời gian ghi danh', 'icon' => 'event'],
];

$entityLabels = [
    'course'       => ['label' => 'Khóa học', 'badge' => 'bg-info-subtle text-info-emphasis border border-info-subtle', 'icon' => 'auto_stories'],
    'class'        => ['label' => 'Lớp học', 'badge' => 'bg-primary-subtle text-primary border border-primary-subtle', 'icon' => 'local_library'],
    'contract'     => ['label' => 'Hợp đồng', 'badge' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle', 'icon' => 'description'],
    'enrollment'   => ['label' => 'Ghi danh', 'badge' => 'bg-purple-subtle text-purple border border-purple-subtle', 'icon' => 'how_to_reg'],
    'assessment'   => ['label' => 'Phiếu đánh giá', 'badge' => 'bg-info-subtle text-primary border border-info-subtle', 'icon' => 'assignment_turned_in'],
    'grade_appeal' => ['label' => 'Phúc khảo điểm', 'badge' => 'bg-danger-subtle text-danger border border-danger-subtle', 'icon' => 'military_tech'],
];
$eInfo = $entityLabels[$entity] ?? ['label' => $entity, 'badge' => 'bg-light text-dark', 'icon' => 'folder'];

$actionBadges = [
    'create'         => ['label' => 'Thêm mới', 'class' => 'bg-success text-white'],
    'update'         => ['label' => 'Cập nhật', 'class' => 'bg-primary text-white'],
    'delete'         => ['label' => 'Xóa bỏ', 'class' => 'bg-danger text-white'],
    'add_student'    => ['label' => 'Thêm học viên', 'class' => 'bg-info text-dark'],
    'remove_student' => ['label' => 'Xóa học viên', 'class' => 'bg-warning text-dark'],
    'appeal'         => ['label' => 'Phúc khảo', 'class' => 'bg-warning text-dark'],
];
$aInfo = $actionBadges[$action] ?? ['label' => $action, 'class' => 'bg-secondary text-white'];
?>

<div class="container-fluid px-4 py-4">
    <!-- Breadcrumb & Top Navigation -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= url('manager/dashboard') ?>" class="text-decoration-none text-muted">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= url('manager/change-requests') ?>" class="text-decoration-none text-muted">Phê duyệt Thay đổi</a></li>
                <li class="breadcrumb-item active fw-semibold text-primary" aria-current="page">#CR-<?= $request['id'] ?></li>
            </ol>
        </nav>
        <a href="<?= url('manager/change-requests') ?>" class="btn btn-outline-secondary rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1 shadow-xs small">
            <span class="material-symbols-outlined fs-6">arrow_back</span>
            <span>Quay lại danh sách</span>
        </a>
    </div>

    <!-- Alert Status Notice -->
    <?php if ($request['status'] === 'approved'): ?>
        <div class="alert bg-success-subtle border border-success-subtle d-flex align-items-center gap-3 shadow-xs rounded-4 mb-4 p-3">
            <span class="material-symbols-outlined fs-2 text-success">check_circle</span>
            <div>
                <h6 class="alert-heading mb-1 fw-bold text-success-emphasis">Yêu cầu này đã được phê duyệt & thực thi thành công</h6>
                <div class="small text-secondary">
                    Bởi: <strong class="text-dark"><?= htmlspecialchars($request['reviewed_by_name'] ?? 'Manager') ?></strong> 
                    vào lúc <?= date('H:i d/m/Y', strtotime($request['reviewed_at'])) ?>.
                    <?php if (!empty($request['review_note'])): ?>
                        <div class="mt-1">Ghi chú duyệt: <em>"<?= htmlspecialchars($request['review_note']) ?>"</em></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php elseif ($request['status'] === 'rejected'): ?>
        <div class="alert bg-danger-subtle border border-danger-subtle d-flex align-items-center gap-3 shadow-xs rounded-4 mb-4 p-3">
            <span class="material-symbols-outlined fs-2 text-danger">cancel</span>
            <div>
                <h6 class="alert-heading mb-1 fw-bold text-danger-emphasis">Yêu cầu này đã bị từ chối</h6>
                <div class="small text-secondary">
                    Bởi: <strong class="text-dark"><?= htmlspecialchars($request['reviewed_by_name'] ?? 'Manager') ?></strong> 
                    vào lúc <?= date('H:i d/m/Y', strtotime($request['reviewed_at'])) ?>.
                    <div class="mt-1 fw-semibold text-danger">
                        Lý do từ chối: "<?= htmlspecialchars($request['review_note'] ?? 'Không có lý do') ?>"
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Header Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: var(--surface-container-lowest);">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge bg-secondary-subtle text-secondary font-monospace fs-6 px-2.5 py-1 rounded-pill">#CR-<?= $request['id'] ?></span>
                        <span class="badge <?= $eInfo['badge'] ?> px-2.5 py-1 rounded-pill d-inline-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-6"><?= $eInfo['icon'] ?></span>
                            <?= $eInfo['label'] ?>
                        </span>
                        <span class="badge <?= $aInfo['class'] ?> px-2.5 py-1 rounded-pill">
                            <?= $aInfo['label'] ?>
                        </span>
                        <?php if ($request['status'] === 'pending'): ?>
                            <span class="badge bg-warning text-dark px-2.5 py-1 rounded-pill pulse-badge d-inline-flex align-items-center gap-1">
                                <span class="material-symbols-outlined fs-6">hourglass_top</span>
                                Chờ Bạn phê duyệt
                            </span>
                        <?php elseif ($request['status'] === 'approved'): ?>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill d-inline-flex align-items-center gap-1">
                                <span class="material-symbols-outlined fs-6">check_circle</span>
                                Đã duyệt
                            </span>
                        <?php elseif ($request['status'] === 'rejected'): ?>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 rounded-pill d-inline-flex align-items-center gap-1">
                                <span class="material-symbols-outlined fs-6">cancel</span>
                                Đã từ chối
                            </span>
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
                        <div class="alert bg-light border mt-3 mb-0 py-2.5 px-3 small rounded-3 text-secondary">
                            <strong class="text-dark">Ghi chú đề xuất:</strong> <?= htmlspecialchars($request['description']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Sticky Actions for Pending Status -->
                <?php if ($request['status'] === 'pending'): ?>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-danger rounded-pill d-inline-flex align-items-center gap-1 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <span class="material-symbols-outlined fs-5">close</span>
                            <span>Từ chối yêu cầu</span>
                        </button>
                        <button type="button" class="btn btn-success rounded-pill d-inline-flex align-items-center gap-1 px-4 py-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#approveModal">
                            <span class="material-symbols-outlined fs-5">check</span>
                            <span>Phê duyệt & Thực thi</span>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Diff Table Card (Visual Diff Cards) -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 fw-bold d-flex align-items-center gap-2 text-dark">
                    <span class="material-symbols-outlined text-primary">compare</span>
                    Chi tiết Thay đổi Dữ liệu (Visual Diff)
                </h5>
                <small class="text-muted">Mặc định chỉ hiển thị các thuộc tính có sự thay đổi giữa phiên bản cũ và mới</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <?php
                $changeCount = 0;
                foreach ($allKeys as $k) {
                    $vb = $before[$k] ?? null;
                    $va = $after[$k] ?? null;
                    if ($action === 'create' || $action === 'delete') {
                        $changeCount++;
                    } elseif ($action === 'add_student' || $action === 'remove_student') {
                        if (!empty($vb) || !empty($va)) $changeCount++;
                    } else {
                        if (is_array($vb) || is_array($va)) {
                            if (json_encode($vb) !== json_encode($va)) $changeCount++;
                        } else {
                            if ((string)($vb ?? '') !== (string)($va ?? '')) $changeCount++;
                        }
                    }
                }
                ?>
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1.5 rounded-pill fw-bold" id="changedCountBadge">
                    <?= $changeCount ?> thuộc tính thay đổi
                </span>
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1 shadow-xs" id="btnToggleAllFields" onclick="toggleDiffMode()">
                    <span class="material-symbols-outlined fs-6" id="toggleDiffIcon">visibility</span>
                    <span id="toggleDiffText">Xem tất cả các thuộc tính (<?= count($allKeys) ?>)</span>
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0" id="diffTable">
                    <thead class="table-light">
                        <tr class="text-muted small text-uppercase">
                            <th style="width: 25%;">Thuộc tính</th>
                            <th style="width: 35%;">Dữ liệu trước (Hiện tại)</th>
                            <th style="width: 35%;">Dữ liệu sau (Đề xuất)</th>
                            <th style="width: 5%;" class="text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($changeCount === 0 && ($action !== 'create' && $action !== 'delete')): ?>
                            <tr id="noChangesRow">
                                <td colspan="4" class="text-center py-4 text-muted">
                                    <span class="material-symbols-outlined fs-2 text-secondary d-block mb-1">done_all</span>
                                    Không có trường dữ liệu nào bị thay đổi.
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($allKeys as $key):
                            $valBefore = $before[$key] ?? null;
                            $valAfter  = $after[$key] ?? null;

                            // Xác định loại thay đổi
                            if ($action === 'create') {
                                $isChanged = true;
                                $changeLabel = '<span class="badge bg-success">Thêm mới</span>';
                            } elseif ($action === 'delete') {
                                $isChanged = true;
                                $changeLabel = '<span class="badge bg-danger">Xóa bỏ</span>';
                            } elseif ($action === 'add_student' || $action === 'remove_student') {
                                $isChanged = !empty($valAfter) || !empty($valBefore);
                                $changeLabel = '<span class="badge bg-info text-dark">Thành viên</span>';
                            } else {
                                if (is_array($valBefore) || is_array($valAfter)) {
                                    $isChanged = json_encode($valBefore) !== json_encode($valAfter);
                                } else {
                                    $isChanged = (string)($valBefore ?? '') !== (string)($valAfter ?? '');
                                }

                                $changeLabel = $isChanged 
                                    ? '<span class="badge bg-warning text-dark">Thay đổi</span>' 
                                    : '<span class="badge bg-light text-muted border">Giữ nguyên</span>';
                            }

                            $fInfo = $fieldLabels[$key] ?? $fieldDict[$key] ?? ['label' => ucfirst(str_replace('_', ' ', $key)), 'icon' => 'info'];
                        ?>
                            <tr class="diff-row <?= $isChanged ? 'is-changed' : 'is-unchanged d-none' ?>">
                                <td class="fw-semibold text-dark">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined text-primary fs-5"><?= $fInfo['icon'] ?></span>
                                        <span><?= htmlspecialchars($fInfo['label']) ?></span>
                                    </div>
                                </td>

                                <!-- Dữ liệu Trước -->
                                <td class="align-top">
                                    <?php if ($action === 'create'): ?>
                                        <div class="p-2.5 rounded-3 border bg-light text-muted fst-italic small">
                                            (Chưa có dữ liệu - Tạo mới)
                                        </div>
                                    <?php elseif ($isChanged && $action !== 'delete'): ?>
                                        <div class="p-2.5 rounded-3 border" style="background-color: #FEF2F2; border-color: #FECACA !important;">
                                            <div class="extra-small text-danger fw-bold mb-1 d-flex align-items-center gap-1">
                                                <span class="material-symbols-outlined fs-6">remove_circle_outline</span>
                                                <span>Trước khi thay đổi:</span>
                                            </div>
                                            <div class="text-decoration-line-through text-danger-emphasis small" style="opacity: 0.85;">
                                                <?= ($valBefore === null || $valBefore === '') ? '<span class="fst-italic text-muted">(Trống)</span>' : ChangeRequestModel::formatDisplayValue($key, $valBefore, $entity, $extra) ?>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="p-2 small text-muted">
                                            <?= ($valBefore === null || $valBefore === '') ? '<span class="fst-italic">(Trống)</span>' : ChangeRequestModel::formatDisplayValue($key, $valBefore, $entity, $extra) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Dữ liệu Sau -->
                                <td class="align-top">
                                    <?php if ($action === 'delete'): ?>
                                        <div class="p-2.5 rounded-3 border bg-danger-subtle text-danger fw-bold small">
                                            <span class="material-symbols-outlined fs-6 align-middle me-1">delete_forever</span>
                                            (Đề xuất xóa bản ghi khỏi hệ thống)
                                        </div>
                                    <?php elseif ($isChanged): ?>
                                        <div class="p-2.5 rounded-3 border" style="background-color: #F0FDF4; border-color: #BBF7D0 !important;">
                                            <div class="extra-small text-success fw-bold mb-1 d-flex align-items-center gap-1">
                                                <span class="material-symbols-outlined fs-6">add_circle_outline</span>
                                                <span>Sau khi thay đổi:</span>
                                            </div>
                                            <div class="fw-bold text-success-emphasis small">
                                                <?= ($valAfter === null || $valAfter === '') ? '<span class="fst-italic text-muted">(Trống)</span>' : ChangeRequestModel::formatDisplayValue($key, $valAfter, $entity, $extra) ?>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="p-2 small text-muted">
                                            <?= ($valAfter === null || $valAfter === '') ? '<span class="fst-italic">(Trống)</span>' : ChangeRequestModel::formatDisplayValue($key, $valAfter, $entity, $extra) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Badge Trạng thái thay đổi -->
                                <td class="text-center align-middle">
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
                    <?php if ($entity === 'grade_appeal'): ?>
                        <div class="mb-3 p-3 bg-light rounded-3 border">
                            <label class="form-label fw-bold small mb-1 text-primary">Điểm số phê duyệt chính thức (/9.0):</label>
                            <input type="number" step="0.5" min="0" max="9" name="approved_score" class="form-control fw-bold fs-6" value="<?= htmlspecialchars((string)($after['desired_score'] ?? $after['score'] ?? $before['current_score'] ?? '')) ?>" required>
                            <div class="text-muted extra-small mt-1" style="font-size: 0.75rem;">Điểm này sẽ được ghi đè trực tiếp vào kết quả bài thi của học viên ngay khi bạn duyệt.</div>
                        </div>
                    <?php endif; ?>
                    <div class="mb-0">
                        <label for="approveNote" class="form-label fw-semibold">Ghi chú phê duyệt (Tùy chọn):</label>
                        <textarea class="form-control" id="approveNote" name="note" rows="3" placeholder="Nhập lời dặn hoặc ghi chú phản hồi cho học viên..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light gap-2">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">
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
                        <div class="mb-2">
                            <span class="text-muted extra-small d-block mb-1.5" style="font-size: .75rem;">Gợi ý lý do nhanh (bấm để điền):</span>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0.5 px-2.5" style="font-size: .75rem;" onclick="setRejectReason('Sai thông tin học phí / giá tiền so với chính sách')">Sai học phí</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0.5 px-2.5" style="font-size: .75rem;" onclick="setRejectReason('Trùng lịch giảng dạy của giáo viên hoặc trùng phòng học')">Trùng lịch/phòng</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0.5 px-2.5" style="font-size: .75rem;" onclick="setRejectReason('Vượt quá sĩ số tối đa quy định của lớp học')">Quá sĩ số</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0.5 px-2.5" style="font-size: .75rem;" onclick="setRejectReason('Thiếu minh chứng hoặc thông tin biên lai thu học phí')">Thiếu minh chứng</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0.5 px-2.5" style="font-size: .75rem;" onclick="setRejectReason('Nội dung đề xuất chưa đúng quy định vận hành trung tâm')">Chưa đúng quy định</button>
                            </div>
                        </div>
                        <textarea class="form-control rounded-3" id="rejectReason" name="reason" rows="3" required placeholder="Vui lòng nêu rõ lý do từ chối để Admin nắm bắt và điều chỉnh..."></textarea>
                    </div>
                    <div class="text-muted small">
                        Hành động này sẽ hủy bỏ đề xuất và giữ nguyên vẹn dữ liệu trong hệ thống.
                    </div>
                </div>
                <div class="modal-footer bg-light gap-2">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold">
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
function setRejectReason(text) {
    const textarea = document.getElementById('rejectReason');
    if (textarea) {
        textarea.value = text;
        textarea.focus();
    }
}

let showingAll = false;
function toggleDiffMode() {
    showingAll = !showingAll;
    const unchangedRows = document.querySelectorAll('.diff-row.is-unchanged');
    const icon = document.getElementById('toggleDiffIcon');
    const text = document.getElementById('toggleDiffText');
    const btn = document.getElementById('btnToggleAllFields');
    
    unchangedRows.forEach(row => {
        if (showingAll) {
            row.classList.remove('d-none');
        } else {
            row.classList.add('d-none');
        }
    });

    if (showingAll) {
        icon.textContent = 'filter_alt';
        text.textContent = 'Chỉ xem trường thay đổi (<?= $changeCount ?>)';
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-secondary');
    } else {
        icon.textContent = 'visibility';
        text.textContent = 'Xem tất cả các thuộc tính (<?= count($allKeys) ?>)';
        btn.classList.remove('btn-secondary');
        btn.classList.add('btn-outline-secondary');
    }
}
</script>
