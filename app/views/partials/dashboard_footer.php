<?php
/**
 * Dashboard Footer - Dành riêng cho giao diện quản trị & nội bộ (Admin, Manager, Teacher, Student)
 */
?>
<footer class="dashboard-footer py-3 px-4 mt-auto">
    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 text-muted" style="font-size: 0.82rem;">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="fw-bold text-primary-emphasis"><?= e(APP_NAME) ?></span>
            <span>&copy; <?= date('Y') ?></span>
            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-0.5" style="font-size: 0.72rem;">v2.5</span>
            <span class="text-secondary d-none d-sm-inline">&bull;</span>
            <span class="text-secondary d-none d-sm-inline">Hệ thống Đào tạo &amp; Quản lý IELTS</span>
        </div>

        <div class="d-flex align-items-center gap-3">
            <span class="d-inline-flex align-items-center gap-1 text-success" title="Trạng thái hệ thống bình thường">
                <span class="status-indicator-dot"></span>
                <span style="font-size: 0.75rem; font-weight: 500;">Hệ thống ổn định</span>
            </span>
            <a href="<?= url('support/requests') ?>" class="dashboard-footer-link" title="Gửi yêu cầu hỗ trợ kỹ thuật">Hỗ trợ</a>
            <a href="<?= url('tin-tuc') ?>" class="dashboard-footer-link" title="Xem tin tức &amp; thông báo">Tin tức</a>
            <a href="<?= url('tai-lieu') ?>" class="dashboard-footer-link" title="Xem kho tài liệu">Tài liệu</a>
        </div>
    </div>
</footer>

<style>
.dashboard-footer {
    background: var(--surface-container-lowest, #ffffff);
    border-top: 1px solid var(--outline-variant, rgba(0, 0, 0, 0.08));
    transition: background-color 0.3s ease, border-color 0.3s ease;
}
.dashboard-footer-link {
    color: var(--on-surface-variant, #64748b);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s ease;
}
.dashboard-footer-link:hover {
    color: var(--primary, #16538E);
    text-decoration: underline;
}
.status-indicator-dot {
    width: 7px;
    height: 7px;
    background-color: #22c55e;
    border-radius: 50%;
    display: inline-block;
    box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.2);
}
[data-theme="dark"] .dashboard-footer {
    background: var(--surface-container-low, #0d1726) !important;
    border-top: 1px solid var(--outline-variant, rgba(255, 255, 255, 0.08)) !important;
}
[data-theme="dark"] .dashboard-footer-link {
    color: var(--on-surface-variant, #94a3b8) !important;
}
[data-theme="dark"] .dashboard-footer-link:hover {
    color: var(--primary, #7BAEE8) !important;
}
</style>
