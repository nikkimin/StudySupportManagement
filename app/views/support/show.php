<?php
/**
 * View: Chi tiết yêu cầu hỗ trợ (Student / Teacher / Admin / Manager)
 * Layout được tự động wrap từ Controller: 'layouts/student', 'layouts/teacher', hoặc 'layouts/admin'
 */

// Helper functions for badges and labels
if (!function_exists('getShowStatusBadgeHtml')) {
    function getShowStatusBadgeHtml(string $status): string {
        return match ($status) {
            'sent' => '<span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis border border-secondary px-3 py-2 fw-semibold"><span class="material-symbols-outlined align-middle fs-6 me-1">mail</span>Đã gửi</span>',
            'pending_approval' => '<span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning px-3 py-2 fw-semibold"><span class="material-symbols-outlined align-middle fs-6 me-1">schedule</span>Chờ duyệt</span>',
            'processing' => '<span class="badge rounded-pill bg-info-subtle text-info-emphasis border border-info px-3 py-2 fw-semibold"><span class="material-symbols-outlined align-middle fs-6 me-1">progress_activity</span>Đang xử lý</span>',
            'completed' => '<span class="badge rounded-pill bg-success-subtle text-success-emphasis border border-success px-3 py-2 fw-semibold"><span class="material-symbols-outlined align-middle fs-6 me-1">check_circle</span>Hoàn thành</span>',
            'rejected' => '<span class="badge rounded-pill bg-danger-subtle text-danger-emphasis border border-danger px-3 py-2 fw-semibold"><span class="material-symbols-outlined align-middle fs-6 me-1">cancel</span>Bị từ chối</span>',
            default => '<span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis border border-secondary px-3 py-2 fw-semibold">' . e($status) . '</span>',
        };
    }
}

if (!function_exists('getShowTypeLabel')) {
    function getShowTypeLabel(string $type): string {
        $labels = [
            'class_transfer' => 'Chuyển lớp',
            'course_registration' => 'Đăng ký học',
            'account_support' => 'Hỗ trợ tài khoản',
            'error_report' => 'Báo lỗi',
            'contract_support' => 'Hỗ trợ hợp đồng',
            'class_opening' => 'Khai giảng khóa/lớp học',
            'feedback' => 'Góp ý',
            'leave_request' => 'Xin nghỉ học',
            'other' => 'Khác',
        ];
        return $labels[$type] ?? 'Khác';
    }
}

// Decode attachments if they exist
$attachments = [];
if (!empty($request['attachments'])) {
    $attachments = json_decode($request['attachments'], true) ?: [];
}
?>

<style>
    .show-card {
        background: var(--surface-container-lowest, #ffffff);
        border-radius: 12px;
        border: 1px solid rgba(195,201,176,.15);
        box-shadow: 0 4px 20px rgba(25,29,18,.04);
    }
    .info-label {
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        color: var(--outline, #6B7A99);
        margin-bottom: 4px;
    }
    .info-value {
        font-weight: 600;
        color: var(--on-surface, #0d1c38);
        font-size: 0.95rem;
    }
    .attachment-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        background: var(--surface-container-low, #F5F7FF);
        border: 1px solid var(--outline-variant, #C5CCE0);
        border-radius: 8px;
        color: var(--primary, #16538E);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.15s ease;
    }
    .attachment-badge:hover {
        background: var(--primary, #16538E);
        color: white;
        border-color: var(--primary, #16538E);
    }
</style>

<div class="container-fluid p-4">
    <!-- Back Header -->
    <div class="d-flex align-items-center mb-4">
        <a href="<?= url('support/requests') ?>" class="btn btn-light border rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;" title="Quay lại danh sách">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <div class="me-auto">
            <h1 class="h4 fw-bold mb-0" style="color: var(--on-surface, #0d1c38);">Chi tiết yêu cầu hỗ trợ</h1>
            <p class="text-muted small mb-0">Mã yêu cầu: #<?= e($request['id']) ?></p>
        </div>
        
        <?php 
        $canEditOrDelete = in_array($request['status'], ['sent', 'pending_approval', 'rejected'], true);
        if ($canEditOrDelete):
        ?>
            <div class="d-flex gap-2">
                <a class="btn btn-outline-secondary d-inline-flex align-items-center gap-1 fw-semibold rounded-pill px-3" href="<?= url('support/edit?id=' . $request['id']) ?>">
                    <span class="material-symbols-outlined fs-5">edit</span>
                    Sửa đổi
                </a>
                <button class="btn btn-outline-danger d-inline-flex align-items-center gap-1 fw-semibold rounded-pill px-3" onclick="deleteThisRequest(<?= (int)$request['id'] ?>)">
                    <span class="material-symbols-outlined fs-5">delete</span>
                    Xóa đơn
                </button>
            </div>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <!-- Main Request Detail Content -->
        <div class="col-12 col-lg-8">
            <div class="show-card p-4 mb-4">
                <!-- Status & Title -->
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start gap-3 border-bottom pb-3 mb-4">
                    <div>
                        <h2 class="h5 fw-bold text-primary mb-2"><?= e($request['title']) ?></h2>
                        <div class="d-flex flex-wrap align-items-center gap-3 text-muted small">
                            <span class="d-inline-flex align-items-center">
                                <span class="material-symbols-outlined fs-6 me-1">schedule</span>
                                Gửi lúc: <?= date('H:i d/m/Y', strtotime($request['created_at'])) ?>
                            </span>
                            <span class="d-inline-flex align-items-center">
                                <span class="material-symbols-outlined fs-6 me-1">folder</span>
                                Loại yêu cầu: <?= getShowTypeLabel($request['request_type']) ?>
                            </span>
                        </div>
                    </div>
                    <div class="flex-shrink-0">
                        <?= getShowStatusBadgeHtml($request['status']) ?>
                    </div>
                </div>

                <!-- Request Content -->
                <div class="mb-4">
                    <h5 class="fw-bold mb-3" style="font-size: 0.95rem; color: var(--outline, #6B7A99); text-transform: uppercase;">Nội dung yêu cầu</h5>
                    <div class="p-3 border rounded-3 bg-light-subtle" style="white-space: pre-wrap; font-size: 0.95rem; line-height: 1.6; color: var(--on-surface, #0d1c38);">
                        <?= e($request['content']) ?>
                    </div>
                </div>

                <!-- Metadata / Specific Fields Grid -->
                <?php
                $hasMetadata = !empty($request['course_name']) ||
                               !empty($request['current_class_name']) ||
                               !empty($request['requested_schedule']) ||
                               !empty($request['page_url']) ||
                               !empty($request['device_info']) ||
                               !empty($request['contract_reference']) ||
                               !empty($request['guest_name']);
                
                if ($hasMetadata):
                ?>
                    <div class="border-top pt-4 mb-4">
                        <h5 class="fw-bold mb-3" style="font-size: 0.95rem; color: var(--outline, #6B7A99); text-transform: uppercase;">Thông tin chi tiết bổ sung</h5>
                        <div class="row g-3">
                            <?php if (!empty($request['course_name'])): ?>
                                <div class="col-6 col-sm-4">
                                    <div class="info-label">Khóa học đăng ký</div>
                                    <div class="info-value"><?= e($request['course_name']) ?></div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($request['current_class_name'])): ?>
                                <div class="col-6 col-sm-4">
                                    <div class="info-label"><?= $request['request_type'] === 'leave_request' ? 'Lớp học xin nghỉ' : 'Lớp học hiện tại' ?></div>
                                    <div class="info-value"><?= e($request['current_class_name']) ?></div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($request['requested_schedule'])): ?>
                                <div class="col-6 col-sm-4">
                                    <div class="info-label">Ca học mong muốn</div>
                                    <div class="info-value"><?= e($request['requested_schedule']) ?></div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($request['contract_reference'])): ?>
                                <div class="col-6 col-sm-4">
                                    <div class="info-label">Mã hợp đồng</div>
                                    <div class="info-value"><?= e($request['contract_reference']) ?></div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($request['page_url'])): ?>
                                <div class="col-12 col-sm-6">
                                    <div class="info-label">Trang gặp lỗi</div>
                                    <div class="info-value text-break">
                                        <a href="<?= e($request['page_url']) ?>" target="_blank" class="text-decoration-none">
                                            <?= e($request['page_url']) ?>
                                            <span class="material-symbols-outlined fs-6 align-middle">open_in_new</span>
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($request['device_info'])): ?>
                                <div class="col-12 col-sm-6">
                                    <div class="info-label">Thiết bị / Trình duyệt</div>
                                    <div class="info-value"><?= e($request['device_info']) ?></div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($request['guest_name'])): ?>
                                <div class="col-12 border-top mt-3 pt-3">
                                    <div class="row g-2">
                                        <div class="col-4">
                                            <div class="info-label">Họ tên khách</div>
                                            <div class="info-value"><?= e($request['guest_name']) ?></div>
                                        </div>
                                        <div class="col-4">
                                            <div class="info-label">Email khách</div>
                                            <div class="info-value"><?= e($request['guest_email'] ?? '-') ?></div>
                                        </div>
                                        <div class="col-4">
                                            <div class="info-label">SĐT khách</div>
                                            <div class="info-value"><?= e($request['guest_phone'] ?? '-') ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Attachments Section -->
                <?php if (!empty($attachments)): ?>
                    <div class="border-top pt-4">
                        <h5 class="fw-bold mb-3" style="font-size: 0.95rem; color: var(--outline, #6B7A99); text-transform: uppercase;">Tài liệu đính kèm (<?= count($attachments) ?>)</h5>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($attachments as $index => $path): 
                                $filename = basename($path);
                                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                $icon = match($ext) {
                                    'pdf' => 'picture_as_pdf',
                                    'doc', 'docx' => 'description',
                                    'jpg', 'jpeg', 'png', 'webp' => 'image',
                                    default => 'attach_file'
                                };
                            ?>
                                <a class="attachment-badge" href="<?= url($path) ?>" target="_blank" title="Tải xuống: <?= e($filename) ?>">
                                    <span class="material-symbols-outlined fs-5"><?= $icon ?></span>
                                    <span class="text-truncate" style="max-width: 150px;"><?= e($filename) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Center Response Panel / Feedback -->
        <div class="col-12 col-lg-4">
            <div class="show-card p-4">
                <h4 class="h6 fw-bold mb-3" style="color: var(--outline, #6B7A99); text-transform: uppercase;">Phản hồi từ Trung tâm</h4>

                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="small fw-semibold text-muted">Trạng thái:</span>
                    <?= getShowStatusBadgeHtml($request['status']) ?>
                </div>

                <?php if ($request['status'] === 'sent'): ?>
                    <div class="alert alert-secondary border-0 p-3 mb-3">
                        <p class="text-muted small mb-0">Yêu cầu hỗ trợ đã được gửi và đang chờ bộ phận liên quan tiếp nhận xử lý.</p>
                    </div>
                <?php elseif ($request['status'] === 'pending_approval'): ?>
                    <div class="alert alert-warning border-0 p-3 mb-3">
                        <p class="text-warning-emphasis small mb-0">Yêu cầu này cần được Manager phê duyệt trước khi xử lý.</p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($request['admin_note'])): ?>
                    <?php 
                    $responderInfo = "";
                    if (!empty($request['completer_name'])) {
                        $roleLabels = ['admin' => 'Admin', 'manager' => 'Manager', 'teacher' => 'Giảng viên', 'student' => 'Học viên'];
                        $displayRole = $roleLabels[$request['completer_role']] ?? $request['completer_role'];
                        $responderInfo = " (Phản hồi bởi {$displayRole}: {$request['completer_name']})";
                    }
                    ?>
                    <div class="alert alert-success border-0 p-3 mb-3" style="border-left: 4px solid #16a34a !important; background-color: #f0fdf4;">
                        <div class="fw-bold text-success small mb-1">Nội dung phản hồi<?= $responderInfo ?>:</div>
                        <p class="text-dark small mb-0" style="white-space: pre-wrap;"><?= e($request['admin_note']) ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($request['rejection_reason'])): ?>
                    <?php 
                    $reviewerInfo = "";
                    if (!empty($request['reviewer_name'])) {
                        $roleLabels = ['admin' => 'Admin', 'manager' => 'Manager'];
                        $displayRole = $roleLabels[$request['reviewer_role']] ?? $request['reviewer_role'];
                        $reviewerInfo = " (Từ chối bởi {$displayRole}: {$request['reviewer_name']})";
                    }
                    ?>
                    <div class="alert alert-danger border-0 p-3 mb-3" style="border-left: 4px solid #dc2626 !important; background-color: #fef2f2;">
                        <div class="fw-bold text-danger small mb-1">Lý do từ chối<?= $reviewerInfo ?>:</div>
                        <p class="text-dark small mb-0" style="white-space: pre-wrap;"><?= e($request['rejection_reason']) ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($request['completed_at'])): ?>
                    <span class="d-block text-muted small mt-3">Hoàn thành lúc: <?= date('d/m/Y H:i', strtotime($request['completed_at'])) ?></span>
                <?php elseif (!empty($request['reviewed_at'])): ?>
                    <span class="d-block text-muted small mt-3">Cập nhật lúc: <?= date('d/m/Y H:i', strtotime($request['reviewed_at'])) ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
const csrfToken = <?= json_encode($_SESSION[CSRF_TOKEN_NAME] ?? '') ?>;
function deleteThisRequest(id) {
    if (!confirm('Bạn có chắc chắn muốn xóa vĩnh viễn yêu cầu hỗ trợ này?')) return;
    
    fetch('<?= url('support/delete') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id + '&_csrf_token=' + encodeURIComponent(csrfToken)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            alert('Đã xóa đơn hỗ trợ thành công.');
            window.location.href = '<?= url('support/requests') ?>';
        } else {
            alert(d.message || 'Xóa thất bại.');
        }
    });
}
</script>
