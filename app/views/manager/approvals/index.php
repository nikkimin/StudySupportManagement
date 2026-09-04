<?php
// Layout: admin
// View: manager/approvals/index.php
?>
<div class="container-fluid px-4 py-4">
    <!-- Breadcrumb & Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= url('manager/dashboard') ?>" class="text-decoration-none">Quản lý</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Phê duyệt thay đổi</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 fw-bold text-gray-800 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-2">approval_delegation</span>
                Phê duyệt Thay đổi Dữ liệu
            </h1>
        </div>
    </div>

    <!-- 4 Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <a href="<?= url('manager/change-requests') ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-primary">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase mb-1">Tổng yêu cầu</div>
                                <div class="h3 mb-0 fw-bold text-dark"><?= number_format($stats['total'] ?? 0) ?></div>
                            </div>
                            <div class="rounded-circle p-3 bg-primary-subtle text-primary">
                                <span class="material-symbols-outlined fs-3">history_edu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-sm-6">
            <a href="<?= url('manager/change-requests?status=pending') ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase mb-1">Chờ phê duyệt</div>
                                <div class="h3 mb-0 fw-bold text-warning"><?= number_format($stats['pending'] ?? 0) ?></div>
                            </div>
                            <div class="rounded-circle p-3 bg-warning-subtle text-warning">
                                <span class="material-symbols-outlined fs-3">hourglass_top</span>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-sm-6">
            <a href="<?= url('manager/change-requests?status=approved') ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-success">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase mb-1">Đã phê duyệt</div>
                                <div class="h3 mb-0 fw-bold text-success"><?= number_format($stats['approved'] ?? 0) ?></div>
                            </div>
                            <div class="rounded-circle p-3 bg-success-subtle text-success">
                                <span class="material-symbols-outlined fs-3">task_alt</span>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-sm-6">
            <a href="<?= url('manager/change-requests?status=rejected') ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-danger">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase mb-1">Đã từ chối</div>
                                <div class="h3 mb-0 fw-bold text-danger"><?= number_format($stats['rejected'] ?? 0) ?></div>
                            </div>
                            <div class="rounded-circle p-3 bg-danger-subtle text-danger">
                                <span class="material-symbols-outlined fs-3">cancel</span>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="<?= url('manager/change-requests') ?>" class="row g-2 align-items-center">
                <!-- Status Tab Pills -->
                <div class="col-12 col-md-auto mb-2 mb-md-0">
                    <div class="btn-group btn-group-sm" role="group">
                        <a href="<?= url('manager/change-requests') ?>" class="btn <?= empty($filters['status']) ? 'btn-primary' : 'btn-outline-secondary' ?>">
                            Tất cả (<?= $stats['total'] ?>)
                        </a>
                        <a href="<?= url('manager/change-requests?status=pending') ?>" class="btn <?= ($filters['status'] ?? '') === 'pending' ? 'btn-warning text-dark fw-bold' : 'btn-outline-secondary' ?>">
                            Chờ duyệt (<?= $stats['pending'] ?>)
                        </a>
                        <a href="<?= url('manager/change-requests?status=approved') ?>" class="btn <?= ($filters['status'] ?? '') === 'approved' ? 'btn-success' : 'btn-outline-secondary' ?>">
                            Đã duyệt (<?= $stats['approved'] ?>)
                        </a>
                        <a href="<?= url('manager/change-requests?status=rejected') ?>" class="btn <?= ($filters['status'] ?? '') === 'rejected' ? 'btn-danger' : 'btn-outline-secondary' ?>">
                            Đã từ chối (<?= $stats['rejected'] ?>)
                        </a>
                    </div>
                </div>

                <!-- Entity Type Filter -->
                <div class="col-6 col-md-2">
                    <select name="entity_type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Phân hệ --</option>
                        <option value="course" <?= ($filters['entity_type'] ?? '') === 'course' ? 'selected' : '' ?>>Khóa học</option>
                        <option value="class" <?= ($filters['entity_type'] ?? '') === 'class' ? 'selected' : '' ?>>Lớp học</option>
                        <option value="contract" <?= ($filters['entity_type'] ?? '') === 'contract' ? 'selected' : '' ?>>Hợp đồng</option>
                        <option value="enrollment" <?= ($filters['entity_type'] ?? '') === 'enrollment' ? 'selected' : '' ?>>Đăng ký ghi danh</option>
                        <option value="assessment" <?= ($filters['entity_type'] ?? '') === 'assessment' ? 'selected' : '' ?>>Phiếu đánh giá</option>
                    </select>
                </div>

                <!-- Action Type Filter -->
                <div class="col-6 col-md-2">
                    <select name="action_type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Thao tác --</option>
                        <option value="create" <?= ($filters['action_type'] ?? '') === 'create' ? 'selected' : '' ?>>Thêm mới</option>
                        <option value="update" <?= ($filters['action_type'] ?? '') === 'update' ? 'selected' : '' ?>>Cập nhật</option>
                        <option value="delete" <?= ($filters['action_type'] ?? '') === 'delete' ? 'selected' : '' ?>>Xóa bỏ</option>
                        <option value="add_student" <?= ($filters['action_type'] ?? '') === 'add_student' ? 'selected' : '' ?>>Thêm học viên</option>
                        <option value="remove_student" <?= ($filters['action_type'] ?? '') === 'remove_student' ? 'selected' : '' ?>>Xóa học viên</option>
                    </select>
                </div>

                <!-- Search Input -->
                <div class="col-12 col-md-auto ms-auto d-flex gap-2">
                    <?php if (!empty($filters['status'])): ?>
                        <input type="hidden" name="status" value="<?= htmlspecialchars($filters['status']) ?>">
                    <?php endif; ?>
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Tìm theo tiêu đề, Admin..." value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>">
                        <button class="btn btn-outline-primary" type="submit">
                            <span class="material-symbols-outlined fs-6 align-middle">search</span>
                        </button>
                    </div>
                    <?php if (!empty($filters['entity_type']) || !empty($filters['action_type']) || !empty($filters['keyword']) || !empty($filters['status'])): ?>
                        <a href="<?= url('manager/change-requests') ?>" class="btn btn-sm btn-outline-secondary" title="Đặt lại bộ lọc">
                            <span class="material-symbols-outlined fs-6 align-middle">restart_alt</span>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-muted small text-uppercase">
                            <th class="ps-3" style="width: 80px;">Mã YC</th>
                            <th style="width: 130px;">Phân hệ</th>
                            <th style="width: 120px;">Hành động</th>
                            <th>Mô tả / Tiêu đề yêu cầu</th>
                            <th style="width: 160px;">Người đề xuất</th>
                            <th style="width: 150px;">Thời gian</th>
                            <th style="width: 130px;">Trạng thái</th>
                            <th class="pe-3 text-end" style="width: 130px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($requests)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <span class="material-symbols-outlined fs-1 d-block mb-2 text-secondary">inbox</span>
                                    Không có yêu cầu thay đổi nào phù hợp với bộ lọc hiện tại.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($requests as $r): ?>
                                <tr>
                                    <td class="ps-3 font-monospace fw-bold text-secondary">
                                        #CR-<?= $r['id'] ?>
                                    </td>
                                    <td>
                                        <?php
                                        $entityLabels = [
                                            'course'     => ['label' => 'Khóa học', 'badge' => 'bg-info-subtle text-info-emphasis border border-info-subtle', 'icon' => 'auto_stories'],
                                            'class'      => ['label' => 'Lớp học', 'badge' => 'bg-primary-subtle text-primary border border-primary-subtle', 'icon' => 'local_library'],
                                            'contract'   => ['label' => 'Hợp đồng', 'badge' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle', 'icon' => 'description'],
                                            'enrollment' => ['label' => 'Ghi danh', 'badge' => 'bg-purple-subtle text-purple border border-purple-subtle', 'icon' => 'how_to_reg'],
                                        ];
                                        $eInfo = $entityLabels[$r['entity_type']] ?? ['label' => $r['entity_type'], 'badge' => 'bg-light text-dark', 'icon' => 'folder'];
                                        ?>
                                        <span class="badge <?= $eInfo['badge'] ?> px-2 py-1 rounded-pill d-inline-flex align-items-center gap-1">
                                            <span class="material-symbols-outlined fs-6"><?= $eInfo['icon'] ?></span>
                                            <?= $eInfo['label'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $actionBadges = [
                                            'create'         => ['label' => 'Thêm mới', 'class' => 'bg-success text-white'],
                                            'update'         => ['label' => 'Cập nhật', 'class' => 'bg-primary text-white'],
                                            'delete'         => ['label' => 'Xóa bỏ', 'class' => 'bg-danger text-white'],
                                            'add_student'    => ['label' => 'Thêm HV', 'class' => 'bg-info text-dark'],
                                            'remove_student' => ['label' => 'Xóa HV', 'class' => 'bg-warning text-dark'],
                                        ];
                                        $aInfo = $actionBadges[$r['action_type']] ?? ['label' => $r['action_type'], 'class' => 'bg-secondary text-white'];
                                        ?>
                                        <span class="badge <?= $aInfo['class'] ?> px-2 py-1">
                                            <?= $aInfo['label'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= url('manager/change-requests/show/' . $r['id']) ?>" class="fw-bold text-decoration-none text-dark d-block">
                                            <?= htmlspecialchars($r['title']) ?>
                                        </a>
                                        <?php if (!empty($r['target_id'])): ?>
                                            <span class="text-muted small">Mục tiêu: #<?= $r['target_id'] ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($r['review_note']) && $r['status'] === 'rejected'): ?>
                                            <div class="text-danger small mt-1 fst-italic">
                                                <span class="material-symbols-outlined fs-6 align-middle">error</span>
                                                Lý do từ chối: <?= htmlspecialchars($r['review_note']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="material-symbols-outlined text-secondary fs-5">shield_person</span>
                                            <div>
                                                <div class="small fw-semibold text-dark"><?= htmlspecialchars($r['requested_by_name'] ?? 'Admin') ?></div>
                                                <div class="text-muted" style="font-size: 0.75rem;">ID: #<?= $r['requested_by'] ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-muted small">
                                        <div><?= date('H:i d/m/Y', strtotime($r['created_at'])) ?></div>
                                        <div style="font-size: 0.75rem;"><?= timeAgo($r['created_at']) ?></div>
                                    </td>
                                    <td>
                                        <?php if ($r['status'] === 'pending'): ?>
                                            <span class="badge bg-warning text-dark px-2 py-1 rounded-pill">
                                                <span class="spinner-grow spinner-grow-sm me-1" style="width: 0.5rem; height: 0.5rem;"></span>
                                                Chờ duyệt
                                            </span>
                                        <?php elseif ($r['status'] === 'approved'): ?>
                                            <span class="badge bg-success px-2 py-1 rounded-pill">
                                                <span class="material-symbols-outlined fs-6 align-middle me-1">check</span>
                                                Đã duyệt
                                            </span>
                                        <?php elseif ($r['status'] === 'rejected'): ?>
                                            <span class="badge bg-danger px-2 py-1 rounded-pill">
                                                <span class="material-symbols-outlined fs-6 align-middle me-1">close</span>
                                                Từ chối
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="pe-3 text-end">
                                        <a href="<?= url('manager/change-requests/show/' . $r['id']) ?>" class="btn btn-sm <?= $r['status'] === 'pending' ? 'btn-primary' : 'btn-outline-primary' ?> d-inline-flex align-items-center gap-1">
                                            <span class="material-symbols-outlined fs-6">visibility</span>
                                            <span><?= $r['status'] === 'pending' ? 'Duyệt' : 'Xem' ?></span>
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
                <div class="p-3 border-top d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Hiển thị <?= count($requests) ?> / <?= $total ?> yêu cầu</span>
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <?php
                                $pageQuery = array_merge($filters, ['page' => $i]);
                                $pageUrl = url('manager/change-requests') . '?' . http_build_query($pageQuery);
                                ?>
                                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= $pageUrl ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
