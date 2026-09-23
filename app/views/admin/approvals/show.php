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

$ignoredKeys = ['password', 'created_at', 'updated_at', 'enrolled_month', 'id', 'deleted_at', 'remember_token', 'token', 'email_verified_at'];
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

// Calculate changes count & get human readable diff summary
$diffSummary = ChangeRequestModel::getHumanReadableDiffSummary($before, $after, $action, $entity, $extra);
$changeCount = count($diffSummary);
?>

<div class="container-fluid px-4 py-4">
    <!-- Breadcrumb & Top Navigation -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= url('admin/dashboard') ?>" class="text-decoration-none text-muted">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= url('admin/change-requests') ?>" class="text-decoration-none text-muted">Yêu cầu Phê duyệt</a></li>
                <li class="breadcrumb-item active fw-semibold text-primary" aria-current="page">#CR-<?= $request['id'] ?></li>
            </ol>
        </nav>
        <a href="<?= url('admin/change-requests') ?>" class="btn btn-outline-secondary rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1 shadow-xs small">
            <span class="material-symbols-outlined fs-6">arrow_back</span>
            <span>Quay lại danh sách</span>
        </a>
    </div>

    <!-- Manager Feedback Alert -->
    <?php if ($request['status'] === 'approved'): ?>
        <div class="alert alert-success d-flex align-items-center gap-3 shadow-sm border-0 rounded-4 mb-4 p-3.5">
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
        <div class="alert alert-danger d-flex align-items-center gap-3 shadow-sm border-0 rounded-4 mb-4 p-3.5" id="review_note_box">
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
        <div class="alert alert-warning d-flex align-items-center gap-3 shadow-sm border-0 rounded-4 mb-4 p-3.5">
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
    <div class="card-custom border-0 shadow-sm rounded-4 mb-4" style="background: var(--surface-container-lowest);">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="font-monospace fs-5 fw-bold text-secondary">#CR-<?= $request['id'] ?></span>
                <span class="badge <?= $eInfo['badge'] ?> px-2.5 py-1.5 rounded-pill d-inline-flex align-items-center gap-1 small fw-semibold">
                    <span class="material-symbols-outlined fs-6"><?= $eInfo['icon'] ?></span>
                    <?= $eInfo['label'] ?>
                </span>
                <span class="badge <?= $aInfo['class'] ?> px-2.5 py-1.5 rounded-2 small fw-semibold">
                    <?= $aInfo['label'] ?>
                </span>
                <?php if ($request['status'] === 'pending'): ?>
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1.5 rounded-pill fw-bold">Đang chờ duyệt</span>
                <?php elseif ($request['status'] === 'approved'): ?>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill fw-bold">Đã được duyệt</span>
                <?php elseif ($request['status'] === 'rejected'): ?>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1.5 rounded-pill fw-bold">Bị từ chối</span>
                <?php endif; ?>
            </div>
            <h3 class="fw-extrabold text-on-surface mb-2"><?= htmlspecialchars($request['title']) ?></h3>
            <div class="text-outline small d-flex flex-wrap gap-3">
                <span class="d-inline-flex align-items-center gap-1">
                    <span class="material-symbols-outlined fs-6 text-primary">person</span>
                    Người gửi: <strong><?= htmlspecialchars($request['requested_by_name'] ?? 'Admin') ?></strong>
                </span>
                <span class="d-inline-flex align-items-center gap-1">
                    <span class="material-symbols-outlined fs-6 text-primary">schedule</span>
                    Thời gian: <?= date('H:i:s d/m/Y', strtotime($request['created_at'])) ?>
                </span>
                <?php if (!empty($request['target_id'])): ?>
                    <span class="d-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined fs-6 text-primary">link</span>
                        ID mục tiêu: <strong>#<?= $request['target_id'] ?></strong>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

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
                        Tài liệu mới tải lên (Sẽ được lưu vào lớp khi Manager phê duyệt)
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
                        Tài liệu đề xuất xóa (Sẽ bị gỡ khỏi lớp khi Manager phê duyệt)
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
