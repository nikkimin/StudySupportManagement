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
    'rejected'         => ['bg' => '#fee2e2', 'dot' => '#dc2626', 'txt' => '#991b1b'], // Bị từ chối
    'completed'        => ['bg' => '#dcfce7', 'dot' => '#16a34a', 'txt' => '#166534'], // Đã hoàn thành
];

$statusFilter = trim($_GET['status'] ?? '');
$typeFilter = trim($_GET['request_type'] ?? '');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold d-flex align-items-center gap-2">
        <span class="material-symbols-outlined text-primary fs-3">headset_mic</span>
        Quản lý yêu cầu hỗ trợ
    </h4>
</div>

<div class="card-custom p-0 overflow-hidden border-0 shadow-sm">
    <!-- Filter -->
    <div class="px-4 py-3 border-bottom m-0 d-flex flex-wrap align-items-center justify-content-between gap-3" style="background-color:var(--surface-container-low);">
        <form class="d-flex flex-wrap gap-2" method="get">
            <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                <option value="">Tất cả trạng thái</option>
                <?php foreach (['sent' => 'Đã gửi', 'pending_approval' => 'Chờ duyệt', 'processing' => 'Đang xử lý', 'rejected' => 'Bị từ chối', 'completed' => 'Đã hoàn thành'] as $val => $lbl): ?>
                    <option value="<?= $val ?>" <?= $statusFilter === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                <?php endforeach; ?>
            </select>
            
            <select name="request_type" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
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
                    <option value="<?= $val ?>" <?= $typeFilter === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                <?php endforeach; ?>
            </select>
            
            <?php if (!empty($_GET['sort'])): ?>
                <input type="hidden" name="sort" value="<?= e($_GET['sort']) ?>">
            <?php endif; ?>
            <?php if (!empty($_GET['tab'])): ?>
                <input type="hidden" name="tab" value="<?= e($_GET['tab']) ?>">
            <?php endif; ?>
        </form>
        
        <div class="d-flex gap-2">
            <a href="?sort=<?= urlencode($sort ?? 'desc') ?>&tab=all" class="btn rounded-pill fw-medium px-3 <?= $activeTab === 'all' ? 'btn-primary' : 'btn-light border' ?>" style="font-size:0.85rem;">
                Tất cả (<?= count($requests) ?>)
            </a>
            <a href="?sort=<?= urlencode($sort ?? 'desc') ?>&tab=pending" class="btn rounded-pill fw-medium px-3 <?= $activeTab === 'pending' ? 'btn-primary' : 'btn-light border' ?>" style="font-size:0.85rem;">
                Cần xử lý (<?= count(array_filter($requests, fn($r) => $r['status'] !== 'completed' && $r['status'] !== 'rejected')) ?>)
            </a>
            <a href="?sort=<?= urlencode($sort ?? 'desc') ?>&tab=completed" class="btn rounded-pill fw-medium px-3 <?= $activeTab === 'completed' ? 'btn-primary' : 'btn-light border' ?>" style="font-size:0.85rem;">
                Đã hoàn thành (<?= count(array_filter($requests, fn($r) => $r['status'] === 'completed')) ?>)
            </a>
        </div>
        
        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <button class="btn btn-toggle-columns rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1"
                    type="button" id="toggleAllColumnsBtn"
                    style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                <span class="material-symbols-outlined" style="font-size:1rem;">view_column</span>
                Hiển thị tất cả cột
            </button>
            <select class="form-select rounded-pill fw-medium" style="background:white;border:1.5px solid var(--outline-variant);font-size:0.85rem;" onchange="window.location.href='?sort='+this.value+'&tab=<?= urlencode($activeTab) ?>&status=<?= urlencode($statusFilter) ?>&request_type=<?= urlencode($typeFilter) ?>'">
                <option value="desc" <?= ($sort ?? 'desc') === 'desc' ? 'selected' : '' ?>>Mới nhất</option>
                <option value="asc"  <?= ($sort ?? 'desc') === 'asc'  ? 'selected' : '' ?>>Cũ nhất</option>
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="bg-surface-container">
                <tr>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">STT</th>
                    <th class="column-extra px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">ID</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Người gửi</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Loại yêu cầu & Tiêu đề</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Trạng thái</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Ngày gửi</th>
                    <th class="column-extra px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Ngày cập nhật</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder text-end" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php $stt = 1; ?>
                <?php if (empty($filteredReqs)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <span class="material-symbols-outlined mb-3" style="font-size:3rem;color:var(--outline-variant);">inbox</span>
                                <span class="text-muted fw-medium">Không có yêu cầu hỗ trợ nào</span>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($filteredReqs as $req):
                        $done = in_array($req['status'], ['completed', 'rejected'], true);
                        $sc = $statusColor[$req['status']] ?? $statusColor['sent'];
                        
                        $statusLabels = [
                            'sent'             => 'Đã gửi',
                            'pending_approval' => 'Chờ duyệt',
                            'processing'       => 'Đang xử lý',
                            'rejected'         => 'Bị từ chối',
                            'completed'        => 'Đã hoàn thành'
                        ];
                        $lbl = $statusLabels[$req['status']] ?? $req['status'];

                        $typeLabels = [
                            'class_transfer'      => 'Chuyển lớp',
                            'course_registration' => 'Đăng ký học',
                            'account_support'     => 'Hỗ trợ tài khoản',
                            'error_report'        => 'Báo lỗi',
                            'contract_support'    => 'Hỗ trợ hợp đồng',
                            'class_opening'       => 'Khai giảng khóa/lớp học',
                            'feedback'            => 'Góp ý',
                            'leave_request'       => 'Xin nghỉ học',
                            'other'               => 'Khác'
                        ];
                        $typeLabel = $typeLabels[$req['request_type']] ?? 'Khác';

                        // Xác định vai trò tài khoản hiển thị
                        $roleLabels = [
                            'student' => 'Học viên',
                            'teacher' => 'Giảng viên',
                            'admin' => 'Admin',
                            'manager' => 'Manager',
                            'guest' => 'Khách'
                        ];
                        $accType = $req['account_type'] ?? $req['role'] ?? 'guest';
                        $accTypeLabel = $roleLabels[$accType] ?? 'Khách';
                    ?>
                    <tr style="border-color:var(--outline-variant);" class="hover-bg-surface-low">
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
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-0 fw-semibold"><?= $accTypeLabel ?></span>
                                    &bull; <?= e($req['email']) ?>
                                </div>
                            <?php else: ?>
                                <div class="fw-bold" style="font-size:0.9rem;color:var(--on-surface);"><?= e($req['guest_name']) ?> <span class="badge bg-light text-dark border ms-1" style="font-size:0.65rem;">Khách vãng lai</span></div>
                                <div class="text-muted small"><?= e($req['guest_email'] ?: $req['guest_phone'] ?: 'Không có thông tin liên lạc') ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3">
                            <span class="badge bg-primary-subtle text-primary border border-primary px-2 py-1 mb-1 fw-bold" style="font-size:0.75rem;">
                                <?= $typeLabel ?>
                            </span>
                            <div class="fw-bold text-dark" style="font-size:0.9rem;max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                <?= e($req['title']) ?>
                            </div>
                            <div class="text-muted small" style="max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                <?= e($req['content']) ?>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="d-inline-flex align-items-center px-2 py-1 rounded-pill fw-bold"
                                 style="background-color:<?= $sc['bg'] ?>;color:<?= $sc['txt'] ?>;font-size:0.75rem;">
                                <span style="width:6px;height:6px;border-radius:50%;background-color:<?= $sc['dot'] ?>;margin-right:6px;"></span>
                                <?= $lbl ?>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-muted" style="font-size:0.85rem;">
                            <?= !empty($req['created_at']) ? date('H:i d/m/Y', strtotime($req['created_at'])) : '—' ?>
                        </td>
                        <td class="column-extra px-4 py-3 text-muted" style="font-size:0.85rem;">
                            <?= !empty($req['updated_at']) ? date('H:i d/m/Y', strtotime($req['updated_at'])) : '<span class="text-outline fst-italic">—</span>' ?>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <div class="dropdown">
                                <button class="btn btn-link text-outline p-2 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Cài đặt">
                                    <span class="material-symbols-outlined fs-5">settings</span>
                                </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="min-width: 170px;">
                                        <li>
                                            <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="viewDetails(<?= htmlspecialchars(json_encode($req)) ?>)">
                                                <span class="material-symbols-outlined fs-6 text-info">visibility</span>
                                                <span style="font-size: 0.85rem;">Xem & Phản hồi</span>
                                            </button>
                                        </li>
                                        
                                        <!-- PHẦN THAY ĐỔI TRẠNG THÁI NHANH CỦA ADMIN -->
                                        <?php if ($isAdmin && $req['status'] !== 'pending_approval'): ?>
                                            <?php if ($req['status'] === 'sent'): ?>
                                                <li>
                                                    <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2" onclick='adminQuickChangeStatus(<?= (int)$req['id'] ?>, "processing")'>
                                                        <span class="material-symbols-outlined fs-6 text-primary">play_arrow</span>
                                                        <span style="font-size: 0.85rem;">Đổi sang: Đang xử lý</span>
                                                    </button>
                                                </li>
                                            <?php endif; ?>
                                            <?php if (in_array($req['status'], ['sent', 'processing'], true)): ?>
                                                <li>
                                                    <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2" onclick='adminQuickComplete(<?= json_encode($req) ?>)'>
                                                        <span class="material-symbols-outlined fs-6 text-success">done_all</span>
                                                        <span style="font-size: 0.85rem;">Đổi sang: Hoàn thành</span>
                                                    </button>
                                                </li>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <?php if ($isManager && $req['status'] === 'pending_approval'): ?>
                                            <li>
                                                <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="viewDetails(<?= htmlspecialchars(json_encode($req)) ?>)">
                                                    <span class="material-symbols-outlined fs-6 text-success">check_circle</span>
                                                    <span style="font-size:0.85rem;">Duyệt / Từ chối</span>
                                                </button>
                                            </li>
                                        <?php elseif ($req['status'] === 'sent' && !$isAdmin): ?>
                                            <?php 
                                            // Cho phép Manager tiếp nhận feedback/other
                                            $canStart = ($isManager && in_array($req['request_type'], ['feedback', 'other'], true));
                                            if ($canStart):
                                            ?>
                                                <li>
                                                    <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="startRequest(<?= (int)$req['id'] ?>)">
                                                        <span class="material-symbols-outlined fs-6 text-primary">play_circle</span>
                                                        <span style="font-size:0.85rem;">Tiếp nhận</span>
                                                    </button>
                                                </li>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        
                                        <?php if ($isAdmin): ?>
                                            <li>
                                                <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger" onclick="deleteRequest(<?= $req['id'] ?>)">
                                                    <span class="material-symbols-outlined fs-6">delete</span>
                                                    <span style="font-size: 0.85rem;">Xóa</span>
                                                </button>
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
</div>

<!-- Detail Modal -->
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
        <!-- Thông tin người gửi -->
        <div class="mb-3 p-3 rounded-3" style="background:var(--surface-container-low);">
          <div class="text-muted small fw-bold text-uppercase mb-2" style="letter-spacing:.05em;">Người gửi</div>
          <div class="d-flex align-items-center gap-3">
            <div style="width:40px;height:40px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;">
              <span class="material-symbols-outlined text-white" style="font-size:1.2rem;">person</span>
            </div>
            <div>
              <div class="fw-bold" id="detailSenderName" style="color:var(--on-surface);"></div>
              <div class="text-muted small" id="detailSenderMeta"></div>
            </div>
          </div>
        </div>

        <!-- Thông tin bổ sung động -->
        <div class="row g-3 mb-3" id="detailMetadataContainer" hidden>
            <div class="col-md-6" id="detailMetaCourseField" hidden>
                <div class="text-muted small fw-bold">Khóa học đăng ký / liên quan</div>
                <div class="fw-semibold text-dark" id="detailMetaCourseValue"></div>
            </div>
            <div class="col-md-6" id="detailMetaClassField" hidden>
                <div class="text-muted small fw-bold" id="detailMetaClassLabel">Lớp hiện tại</div>
                <div class="fw-semibold text-dark" id="detailMetaClassValue"></div>
            </div>
            <div class="col-md-6" id="detailMetaScheduleField" hidden>
                <div class="text-muted small fw-bold">Ca học mong muốn</div>
                <div class="fw-semibold text-dark" id="detailMetaScheduleValue"></div>
            </div>
            <div class="col-md-6" id="detailMetaContractField" hidden>
                <div class="text-muted small fw-bold">Mã hợp đồng</div>
                <div class="fw-semibold text-dark" id="detailMetaContractValue"></div>
            </div>
            <div class="col-12" id="detailMetaBugField" hidden>
                <div class="row">
                    <div class="col-6">
                        <div class="text-muted small fw-bold">Trang gặp lỗi</div>
                        <div class="text-break" id="detailMetaPageUrlValue"></div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small fw-bold">Thiết bị / Trình duyệt</div>
                        <div class="text-dark" id="detailMetaDeviceValue"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nội dung yêu cầu -->
        <div class="mb-3">
          <div class="text-muted small fw-bold text-uppercase mb-2" style="letter-spacing:.05em;">Nội dung chi tiết</div>
          <div class="p-3 rounded-3 bg-light" id="detailContent" style="white-space:pre-wrap;font-size:0.95rem;line-height:1.6;color:var(--on-surface);min-height:80px;border:1px solid #e5e7eb;"></div>
        </div>
        
        <div class="d-flex align-items-center gap-1 text-muted small mb-4">
          <span class="material-symbols-outlined" style="font-size:1rem;">schedule</span>
          Gửi lúc: <span id="detailCreatedAt" class="fw-bold text-dark ms-1"></span>
        </div>

        <!-- Phản hồi hiện tại (nếu có) -->
        <div class="mb-3 p-3 rounded-3 border-0 d-none" id="detailResponseCard" style="background-color:#f0fdf4; border-left: 4px solid #16a34a !important;">
            <div class="fw-bold text-success d-flex align-items-center gap-1 mb-1" id="detailResponseCardTitle">
                <span class="material-symbols-outlined fs-5">comment</span>
                Kết quả phản hồi của Trung tâm:
            </div>
            <div id="detailResponseText" class="text-dark small" style="white-space:pre-wrap;"></div>
        </div>

        <!-- Lý do từ chối (nếu có) -->
        <div class="mb-3 p-3 rounded-3 border-0 d-none" id="detailRejectionCard" style="background-color:#fef2f2; border-left: 4px solid #dc2626 !important;">
            <div class="fw-bold text-danger d-flex align-items-center gap-1 mb-1" id="detailRejectionCardTitle">
                <span class="material-symbols-outlined fs-5">error</span>
                Yêu cầu bị từ chối:
            </div>
            <div id="detailRejectionText" class="text-dark small" style="white-space:pre-wrap;"></div>
        </div>

        <!-- KHU VỰC PHẢN HỒI CHO ADMIN / MANAGER (CÓ NÚT GỬI ĐI KÈM TRONG KHUNG) -->
        <div class="mt-4 border-top pt-3" id="completionFormArea">
            <div class="p-3 rounded-3 shadow-sm border" style="background-color: #f8fafc; border-color: var(--primary-container) !important;">
                <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-1">
                    <span class="material-symbols-outlined fs-5">rate_review</span>
                    Phản hồi & Giải quyết yêu cầu
                </h6>
                
                <div class="mb-3 d-none" id="adminClassSelectionArea">
                    <label class="form-label small fw-semibold text-muted">Chọn lớp phân bổ/chuyển đến <span class="text-danger">*</span></label>
                    <select id="processClassId" class="form-select">
                        <option value="">Chọn lớp học...</option>
                    </select>
                </div>
                
                <div class="mb-2">
                    <label class="form-label small fw-semibold text-muted" id="responseLabel">Nội dung phản hồi / Lý do từ chối <span class="text-danger">*</span></label>
                    <textarea id="processAdminNote" class="form-control" rows="4" placeholder="Nhập nội dung phản hồi gửi đến người dùng..."></textarea>
                </div>

                <!-- CÁC NÚT GỬI & DUYỆT ĐƯỢC TÍCH HỢP TRỰC TIẾP Ở ĐÂY -->
                <div class="mt-3 d-flex gap-2 justify-content-end" id="responseActionButtons">
                     <button type="button" id="modalApproveBtn" class="btn btn-success btn-sm rounded-pill px-3 fw-bold d-none" onclick="approveCurrentRequest()">Duyệt yêu cầu</button>
                     <button type="button" id="modalRejectBtn" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold d-none" onclick="rejectCurrentRequest()">Từ chối đơn</button>
                     <button type="button" id="modalCompleteBtn" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold d-none" onclick="completeCurrentRequest()">Gửi phản hồi & Hoàn tất</button>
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

function viewDetails(req) {
    currentRequest = req;
    
    // Reset view
    document.getElementById('detailTitle').textContent = req.title;
    document.getElementById('detailSenderName').textContent = req.full_name || req.guest_name || 'Khách vãng lai';
    
    const roleLabels = {admin: 'Admin', manager: 'Manager', teacher: 'Giảng viên', student: 'Học viên', guest: 'Khách'};
    const accType = req.account_type || req.role || 'guest';
    const displayAccType = roleLabels[accType] || accType;
    document.getElementById('detailSenderMeta').textContent = (req.email || req.guest_email || req.guest_phone || '') + ' · Loại tài khoản: ' + displayAccType;
    
    document.getElementById('detailContent').textContent = req.content;
    document.getElementById('detailCreatedAt').textContent = req.created_at || '—';
    
    const labels = {
        sent: 'Đã gửi',
        pending_approval: 'Chờ duyệt',
        processing: 'Đang xử lý',
        rejected: 'Bị từ chối',
        completed: 'Hoàn thành'
    };
    document.getElementById('detailStatus').innerHTML = '<span class="badge bg-secondary rounded-pill fw-bold">' + (labels[req.status] || req.status) + '</span>';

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
        document.getElementById('detailMetaPageUrlValue').innerHTML = req.page_url ? `<a href="${req.page_url}" target="_blank">${req.page_url}</a>` : '—';
        document.getElementById('detailMetaDeviceValue').textContent = req.device_info || '—';
        metaBug.hidden = false;
        hasMeta = true;
    }
    
    document.getElementById('detailMetadataContainer').hidden = !hasMeta;

    // Hiển thị phản hồi cũ (ghi chú rõ danh tính ai phản hồi)
    const responseCard = document.getElementById('detailResponseCard');
    if (req.admin_note) {
        let responderInfo = "";
        if (req.completer_name) {
            const displayRole = roleLabels[req.completer_role] || req.completer_role || '';
            responderInfo = ` (Phản hồi bởi ${displayRole}: ${req.completer_name})`;
        }
        document.getElementById('detailResponseCardTitle').innerHTML = `<span class="material-symbols-outlined fs-5 align-middle me-1">comment</span>Kết quả phản hồi của Trung tâm${responderInfo}:`;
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
        document.getElementById('detailRejectionCardTitle').innerHTML = `<span class="material-symbols-outlined fs-5 align-middle me-1">error</span>Yêu cầu bị từ chối${reviewerInfo}:`;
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
    
    completionFormArea.classList.remove('d-none'); // Luôn hiển thị khung phản hồi
    processAdminNote.value = '';
    processAdminNote.readOnly = false;
    processAdminNote.placeholder = "Nhập nội dung phản hồi chi tiết hoặc lý do từ chối gửi đến người dùng...";
    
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
        if (isManager && req.status === 'pending_approval') {
            modalApproveBtn.classList.remove('d-none');
            modalRejectBtn.classList.remove('d-none');
            processAdminNote.placeholder = "Vui lòng nhập lý do từ chối vào đây trước khi bấm Từ chối đơn, hoặc duyệt trực tiếp...";
        }
        
        // 2. Phân quyền hoàn tất xử lý (Complete)
        const managerTypes = ['class_transfer', 'course_registration', 'contract_support', 'class_opening', 'leave_request'];
        const isFeedbackOrOther = ['feedback', 'other'].includes(req.request_type);
        
        let canComplete = false;
        if (isFeedbackOrOther) {
            canComplete = ['sent', 'processing'].includes(req.status);
        } else {
            if (isAdmin) {
                if (managerTypes.includes(req.request_type)) {
                    canComplete = (req.status === 'processing');
                } else {
                    canComplete = ['sent', 'processing'].includes(req.status);
                }
            }
        }
        
        if (canComplete) {
            modalCompleteBtn.classList.remove('d-none');
            
            // Hiển thị chọn lớp nếu là xếp lớp / chuyển lớp
            const needsClass = ['course_registration', 'class_transfer'].includes(req.request_type);
            if (needsClass && isAdmin) {
                adminClassSelectionArea.classList.remove('d-none');
                const classSelect = document.getElementById('processClassId');
                classSelect.innerHTML = '<option value="">Chọn lớp học...</option>';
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

    new bootstrap.Modal(document.getElementById('detailModal')).show();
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

function approveRequest(id) {
    currentRequest = { id: id };
    approveCurrentRequest();
}

function rejectRequest(id) {
    currentRequest = { id: id };
    rejectCurrentRequest();
}

function startRequest(id) {
    if (!confirm('Xác nhận tiếp nhận xử lý yêu cầu này?')) return;
    fetch('<?= url('admin/support/start') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id + '&_csrf_token=' + encodeURIComponent(csrfToken)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            window.location.reload();
        } else {
            alert(d.message || 'Tiếp nhận thất bại.');
        }
    });
}

function deleteRequest(id) {
    if (!confirm('Bạn có chắc chắn muốn xóa vĩnh viễn yêu cầu hỗ trợ này?')) return;
    fetch('<?= url('admin/support/delete') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id + '&_csrf_token=' + encodeURIComponent(csrfToken)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            window.location.reload();
        } else {
            alert(d.message || 'Xóa thất bại.');
        }
    });
}

// CÁC HÀM THAY ĐỔI TRẠNG THÁI NHANH CỦA ADMIN
function adminQuickChangeStatus(id, newStatus) {
    if (!confirm('Xác nhận thay đổi trạng thái của yêu cầu này sang Đang xử lý?')) return;
    
    fetch('<?= url('admin/support/change-status') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id + '&status=' + newStatus + '&_csrf_token=' + encodeURIComponent(csrfToken)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            window.location.reload();
        } else {
            alert(d.message || 'Thay đổi trạng thái thất bại.');
        }
    });
}

function adminQuickComplete(req) {
    const needsClass = ['course_registration', 'class_transfer'].includes(req.request_type);
    if (needsClass) {
        alert('Loại yêu cầu đăng ký học/chuyển lớp yêu cầu chọn lớp phân bổ. Hệ thống sẽ mở xem chi tiết để bạn xử lý.');
        viewDetails(req);
        return;
    }
    
    const adminNote = prompt('Nhập nội dung phản hồi xử lý (bắt buộc):');
    if (adminNote === null) return;
    if (adminNote.trim() === '') {
        alert('Vui lòng nhập nội dung phản hồi xử lý.');
        return;
    }
    
    fetch('<?= url('admin/support/complete') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + req.id + '&admin_note=' + encodeURIComponent(adminNote) + '&_csrf_token=' + encodeURIComponent(csrfToken)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            window.location.reload();
        } else {
            alert(d.message || 'Không thể hoàn tất yêu cầu.');
        }
    });
}
</script>