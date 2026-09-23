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
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill d-inline-flex align-items-center gap-1 px-3.5 py-2 fw-semibold shadow-xs" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <span class="material-symbols-outlined fs-6">close</span>
                            <span>Từ chối yêu cầu</span>
                        </button>
                        <button type="button" class="btn btn-success btn-sm rounded-pill d-inline-flex align-items-center gap-1 px-3.5 py-2 fw-semibold shadow-xs" data-bs-toggle="modal" data-bs-target="#approveModal">
                            <span class="material-symbols-outlined fs-6">check</span>
                            <span>Phê duyệt &amp; Thực thi</span>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php
    $diffSummary = ChangeRequestModel::getHumanReadableDiffSummary($before, $after, $action, $entity, $extra);
    $changeCount = count($diffSummary);
    ?>

    <!-- ═══ BẢNG SO SÁNH THAY ĐỔI 2 BÊN TRỰC QUAN (VISUAL DIFF 2-COLUMN) ═══ -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <!-- Header -->
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-5">compare_arrows</span>
                <h5 class="fw-bold mb-0 text-dark">So sánh Thay đổi Dữ liệu (Trước &amp; Sau)</h5>
            </div>
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1.5 fw-bold">
                <?= $changeCount ?> thuộc tính thay đổi
            </span>
        </div>

        <!-- 2 Cột Tiêu đề Trước & Sau -->
        <div class="row g-0 border-bottom bg-light">
            <div class="col-12 col-md-6 p-3 border-end">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-danger fs-5">history</span>
                        <span class="fw-bold text-danger text-uppercase small">Trước khi thay đổi</span>
                    </div>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0.5 rounded-pill small fw-semibold">Dữ liệu ban đầu</span>
                </div>
            </div>
            <div class="col-12 col-md-6 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-success fs-5">update</span>
                        <span class="fw-bold text-success text-uppercase small">Sau khi thay đổi</span>
                    </div>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 rounded-pill small fw-semibold">Đề xuất mới</span>
                </div>
            </div>
        </div>

        <!-- Danh sách từng thuộc tính so sánh 2 bên -->
        <div class="card-body p-0">
            <?php if (empty($diffSummary)): ?>
                <div class="text-center py-5 text-muted">
                    <span class="material-symbols-outlined fs-1 text-secondary opacity-50 d-block mb-2">done_all</span>
                    <div class="fw-semibold">Không có thông tin nào bị thay đổi.</div>
                </div>
            <?php else: ?>
                <div>
                    <?php foreach ($diffSummary as $item): ?>
                        <div class="border-bottom">
                            <!-- Nhãn thuộc tính -->
                            <div class="px-4 py-2 bg-light border-bottom d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined text-primary fs-6"><?= $item['icon'] ?></span>
                                    <span class="fw-bold text-dark small"><?= htmlspecialchars($item['label']) ?></span>
                                </div>
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill extra-small fw-semibold">Có thay đổi</span>
                            </div>

                            <!-- 2 Cột dữ liệu Trước & Sau -->
                            <div class="row g-0">
                                <div class="col-12 col-md-6 p-3 border-end" style="background-color: #FEF2F2;">
                                    <div class="text-muted small mb-1 d-flex align-items-center gap-1">
                                        <span class="material-symbols-outlined fs-6 text-danger">remove_circle_outline</span>
                                        <span class="text-danger fw-semibold">Trước:</span>
                                    </div>
                                    <div class="text-danger-emphasis small" style="line-height: 1.6;">
                                        <?= $item['before_html'] ?>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 p-3" style="background-color: #F0FDF4;">
                                    <div class="text-muted small mb-1 d-flex align-items-center gap-1">
                                        <span class="material-symbols-outlined fs-6 text-success">add_circle_outline</span>
                                        <span class="text-success fw-semibold">Sau:</span>
                                    </div>
                                    <div class="text-success-emphasis fw-bold small" style="line-height: 1.6;">
                                        <?= $item['after_html'] ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php
    $newMaterials = $extra['new_materials'] ?? [];
    $deletedMaterials = $extra['deleted_materials'] ?? [];
    ?>
    <?php if (!empty($newMaterials) || !empty($deletedMaterials)): ?>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary fs-5">folder</span>
                    <h5 class="fw-bold mb-0 text-dark">Tài liệu học tập / Giảng dạy đề xuất thay đổi</h5>
                </div>
                <div class="d-flex gap-2">
                    <?php if (!empty($newMaterials)): ?>
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1.5 fw-bold">
                            +<?= count($newMaterials) ?> tài liệu mới
                        </span>
                    <?php endif; ?>
                    <?php if (!empty($deletedMaterials)): ?>
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1.5 fw-bold">
                            -<?= count($deletedMaterials) ?> tài liệu đề xuất xóa
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($newMaterials)): ?>
                    <h6 class="fw-bold text-success mb-3 d-flex align-items-center gap-1.5">
                        <span class="material-symbols-outlined fs-5">upload_file</span>
                        Tài liệu mới tải lên (Sẽ được lưu vào lớp khi phê duyệt)
                    </h6>
                    <div class="d-flex flex-column gap-2 mb-4">
                        <?php foreach ($newMaterials as $nMat): 
                            $sizeKB = round(($nMat['file_size'] ?? 0) / 1024);
                        ?>
                            <div class="d-flex align-items-center justify-content-between p-3 rounded-3" style="background:#F0FDF4; border:1px solid #BBF7D0;">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="material-symbols-outlined text-success fs-3">description</span>
                                    <div>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($nMat['title'] ?? '') ?></div>
                                        <div class="text-muted small"><?= $sizeKB ?> KB · <?= htmlspecialchars($nMat['file_type'] ?? '') ?></div>
                                    </div>
                                </div>
                                <span class="badge bg-success text-white px-2.5 py-1 rounded-pill small">Thêm mới</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($deletedMaterials)): ?>
                    <h6 class="fw-bold text-danger mb-3 d-flex align-items-center gap-1.5">
                        <span class="material-symbols-outlined fs-5">delete</span>
                        Tài liệu đề xuất xóa (Sẽ bị gỡ khỏi lớp khi phê duyệt)
                    </h6>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($deletedMaterials as $dMat): ?>
                            <div class="d-flex align-items-center justify-content-between p-3 rounded-3" style="background:#FEF2F2; border:1px solid #FECACA;">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="material-symbols-outlined text-danger fs-3">delete_forever</span>
                                    <div>
                                        <div class="fw-bold text-danger text-decoration-line-through"><?= htmlspecialchars($dMat['title'] ?? '') ?></div>
                                        <div class="text-muted small">Mã tài liệu: #<?= (int)($dMat['id'] ?? 0) ?></div>
                                    </div>
                                </div>
                                <span class="badge bg-danger text-white px-2.5 py-1 rounded-pill small">Xóa bỏ</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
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
</script>
