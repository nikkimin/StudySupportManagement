<?php
// Helper to output status badges
if (!function_exists('getStatusBadgeHtml')) {
    function getStatusBadgeHtml(string $status): string {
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

if (!function_exists('getTypeLabelText')) {
    function getTypeLabelText(string $type): string {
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

if (!function_exists('getTypeIconName')) {
    function getTypeIconName(string $type): string {
        return match ($type) {
            'class_transfer' => 'move_down',
            'course_registration' => 'app_registration',
            'account_support' => 'manage_accounts',
            'error_report' => 'bug_report',
            'contract_support' => 'history_edu',
            'class_opening' => 'school',
            'feedback' => 'forum',
            'leave_request' => 'event_busy',
            default => 'help',
        };
    }
}
?>

<style>
    .support-card {
        background: var(--surface-container-lowest, #ffffff);
        border-radius: 12px;
        border: 1px solid rgba(195,201,176,.15);
        box-shadow: 0 4px 20px rgba(25,29,18,.04);
    }
    .filter-tab {
        border-bottom: 2px solid transparent;
        color: var(--outline, #6B7A99);
        font-weight: 600;
        font-size: 0.9rem;
        padding: 10px 16px;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .filter-tab:hover {
        color: var(--primary, #16538E);
    }
    .filter-tab.active {
        border-bottom-color: var(--primary, #16538E);
        color: var(--primary, #16538E);
    }
    .table-hover-custom tbody tr {
        transition: background-color 0.15s ease;
    }
    .table-hover-custom tbody tr:hover {
        background-color: var(--surface-container-low, #F5F7FF) !important;
    }
</style>

<div class="container-fluid p-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: var(--on-surface, #0d1c38);">Yêu cầu hỗ trợ</h1>
            <p class="text-muted small mb-0">Theo dõi trạng thái và quản lý các yêu cầu của bạn</p>
        </div>
        <div class="d-flex gap-2 w-100 w-sm-auto justify-content-end">
            <a class="btn btn-primary d-inline-flex align-items-center gap-1 fw-semibold px-3 py-2" href="<?= url('support/create') ?>">
                <span class="material-symbols-outlined fs-5">add_circle</span>
                Tạo yêu cầu
            </a>
        </div>
    </div>

    <!-- Filter Tabs Card -->
    <div class="support-card mb-4">
        <div class="d-flex overflow-auto border-bottom px-2">
            <a href="javascript:void(0)" class="filter-tab active" data-filter="all">Tất cả</a>
            <a href="javascript:void(0)" class="filter-tab" data-filter="pending">Chờ xử lý / Đã gửi</a>
            <a href="javascript:void(0)" class="filter-tab" data-filter="in_progress">Đang xử lý</a>
            <a href="javascript:void(0)" class="filter-tab" data-filter="completed">Đã hoàn thành</a>
            <a href="javascript:void(0)" class="filter-tab" data-filter="rejected">Bị từ chối</a>
        </div>

        <!-- Table View -->
        <div class="table-responsive">
            <table class="table table-hover-custom align-middle mb-0 text-nowrap" id="requestsTable">
                <thead>
                    <tr class="table-light">
                        <th class="ps-4 py-3" style="font-weight: 700; font-size: 0.85rem; text-transform: uppercase; color: var(--outline, #6B7A99);">Tiêu đề</th>
                        <th class="py-3" style="font-weight: 700; font-size: 0.85rem; text-transform: uppercase; color: var(--outline, #6B7A99);">Loại yêu cầu</th>
                        <th class="py-3" style="font-weight: 700; font-size: 0.85rem; text-transform: uppercase; color: var(--outline, #6B7A99);">Trạng thái</th>
                        <th class="py-3" style="font-weight: 700; font-size: 0.85rem; text-transform: uppercase; color: var(--outline, #6B7A99);">Ngày gửi</th>
                        <th class="pe-4 py-3 text-end" style="font-weight: 700; font-size: 0.85rem; text-transform: uppercase; color: var(--outline, #6B7A99);">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($requests)): ?>
                    <tr id="emptyRowGlobal">
                        <td colspan="5" class="text-center text-muted py-5">
                            <span class="material-symbols-outlined d-block mb-2 text-muted" style="font-size: 3rem;">support_agent</span>
                            <p class="mb-0 fw-medium">Bạn chưa gửi yêu cầu hỗ trợ nào.</p>
                            <a class="btn btn-sm btn-primary mt-3 px-3 rounded-pill fw-semibold" href="<?= url('support/create') ?>">Gửi yêu cầu ngay</a>
                        </td>
                    </tr>
                <?php else: foreach ($requests as $request): ?>
                    <tr data-status="<?= e($request['status']) ?>">
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px; height:36px;">
                                    <span class="material-symbols-outlined text-primary fs-5"><?= getTypeIconName($request['request_type']) ?></span>
                                </div>
                                <div style="max-width: 320px; white-space: normal;">
                                    <a class="fw-bold text-decoration-none d-block mb-1 text-dark text-hover-primary" href="<?= url('support/show?id=' . $request['id']) ?>">
                                        <?= e($request['title']) ?>
                                    </a>
                                    <span class="text-muted small text-truncate d-block" style="max-width: 300px;">
                                        <?= e(mb_strimwidth($request['content'], 0, 80, "...")) ?>
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <span class="fw-semibold text-secondary" style="font-size: 0.9rem;"><?= getTypeLabelText($request['request_type']) ?></span>
                        </td>
                        <td class="py-3">
                            <?= getStatusBadgeHtml($request['status']) ?>
                        </td>
                        <td class="py-3 text-muted small">
                            <span class="d-block fw-semibold"><?= e(date('d/m/Y', strtotime($request['created_at']))) ?></span>
                            <span><?= e(date('H:i', strtotime($request['created_at']))) ?></span>
                        </td>
                        <td class="pe-4 py-3 text-end">
                            <div class="d-flex justify-content-end gap-2 align-items-center">
                                <a class="btn btn-sm btn-light border rounded-pill d-inline-flex align-items-center gap-1 px-3 fw-semibold" href="<?= url('support/show?id=' . $request['id']) ?>">
                                    <span class="material-symbols-outlined fs-6">visibility</span>
                                    Chi tiết
                                </a>
                                <?php 
                                $canEditOrDelete = in_array($request['status'], ['sent', 'pending_approval', 'rejected'], true);
                                if ($canEditOrDelete):
                                ?>
                                    <a class="btn btn-sm btn-outline-secondary rounded-pill d-inline-flex align-items-center gap-1 px-3 fw-semibold" href="<?= url('support/edit?id=' . $request['id']) ?>">
                                        <span class="material-symbols-outlined fs-6">edit</span>
                                        Sửa
                                    </a>
                                    <button class="btn btn-sm btn-outline-danger rounded-pill d-inline-flex align-items-center gap-1 px-3 fw-semibold" onclick="clientDeleteRequest(<?= (int)$request['id'] ?>)">
                                        <span class="material-symbols-outlined fs-6">delete</span>
                                        Xóa
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Custom JS-based Empty State Row (Hidden by default) -->
        <div id="emptyRowFiltered" class="text-center text-muted py-5 border-top d-none">
            <span class="material-symbols-outlined d-block mb-2 text-muted" style="font-size: 3rem;">filter_alt_off</span>
            <p class="mb-0 fw-medium">Không tìm thấy yêu cầu nào phù hợp với bộ lọc này.</p>
        </div>
    </div>
</div>

<script>
const csrfToken = <?= json_encode($_SESSION[CSRF_TOKEN_NAME] ?? '') ?>;

function clientDeleteRequest(id) {
    if (!confirm('Bạn có chắc chắn muốn xóa yêu cầu hỗ trợ này?')) return;
    
    fetch('<?= url('support/delete') ?>', {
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

document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.filter-tab');
    const rows = document.querySelectorAll('#requestsTable tbody tr:not(#emptyRowGlobal)');
    const emptyRowGlobal = document.getElementById('emptyRowGlobal');
    const emptyRowFiltered = document.getElementById('emptyRowFiltered');

    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            // Remove active class from all tabs, add to clicked one
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');
            let visibleCount = 0;

            if (emptyRowGlobal) {
                return;
            }

            rows.forEach(row => {
                const status = row.getAttribute('data-status');
                let matches = false;

                if (filter === 'all') {
                    matches = true;
                } else if (filter === 'pending') {
                    matches = (status === 'sent' || status === 'pending_approval');
                } else if (filter === 'in_progress') {
                    matches = (status === 'processing');
                } else if (filter === 'completed') {
                    matches = (status === 'completed');
                } else if (filter === 'rejected') {
                    matches = (status === 'rejected');
                }

                if (matches) {
                    row.classList.remove('d-none');
                    visibleCount++;
                } else {
                    row.classList.add('d-none');
                }
            });

            // Toggle filtered empty state row
            if (visibleCount === 0) {
                emptyRowFiltered.classList.remove('d-none');
                document.querySelector('#requestsTable').classList.add('d-none');
            } else {
                emptyRowFiltered.classList.add('d-none');
                document.querySelector('#requestsTable').classList.remove('d-none');
            }
        });
    });
});
</script>
