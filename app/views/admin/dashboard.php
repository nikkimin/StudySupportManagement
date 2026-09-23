<?php
/** @var array $overview */
/** @var array $trend */
/** @var array $filters */
/** @var array $managerData */
/** @var array $currentUser */

$overview = $overview ?? [];
$trend = $trend ?? ['labels' => [], 'values' => []];
$filters = $filters ?? ['date_preset' => '', 'start_date' => '', 'end_date' => ''];
$preset = $filters['date_preset'] ?? '';
$currentUser = $currentUser ?? [];
$isManager = ($currentUser['role'] ?? '') === ROLE_MANAGER;

$managerData = $managerData ?? [
    'compliance' => ['not_recorded' => [], 'late_recorded' => [], 'content_gaps' => [], 'total_alerts' => 0],
    'grade_distribution' => ['excellent' => 0, 'good' => 0, 'average' => 0, 'weak' => 0, 'total' => 0],
    'at_risk_students' => [],
    'top_teachers' => [],
    'pending_support_count' => 0,
    'pending_contracts_count' => 0,
    'pending_enrollments_count' => 0,
    'capacity' => ['total_active_classes' => 0, 'total_max_capacity' => 0, 'total_active_enrolled' => 0, 'utilization_rate' => 0],
    'recent_logs' => []
];

$compliance = $managerData['compliance'] ?? ['not_recorded' => [], 'late_recorded' => [], 'content_gaps' => [], 'total_alerts' => 0];
$gradeDist = $managerData['grade_distribution'] ?? ['excellent' => 0, 'good' => 0, 'average' => 0, 'weak' => 0, 'total' => 0];
$quizStats = $quizStats ?? ['total' => 0, 'active' => 0, 'hidden' => 0, 'questions' => 0, 'skills' => ['listening' => 0, 'reading' => 0, 'writing' => 0]];
$atRiskStudents = $managerData['at_risk_students'] ?? [];
$topTeachers = $managerData['top_teachers'] ?? [];
$recentLogs = $managerData['recent_logs'] ?? [];
$activeClasses = $overview['active_classes'] ?? [];
$recentStudents = $overview['recent_students'] ?? [];
$capacity = $overview['capacity'] ?? $managerData['capacity'] ?? ['total_active_classes' => 0, 'total_max_capacity' => 0, 'total_active_enrolled' => 0, 'utilization_rate' => 0];
$pendingEnrollments = (int)($managerData['pending_enrollments_count'] ?? 0);
$pendingSupport = (int)($managerData['pending_support_count'] ?? 0);
$pendingContracts = (int)($managerData['pending_contracts_count'] ?? 0);
$pendingChangeRequests = (int)($managerData['pending_change_requests_count'] ?? 0);
$myRequests = $myRequests ?? [];
$pendingMyRequestsCount = $pendingMyRequestsCount ?? 0;
$rejectedMyRequestsCount = $rejectedMyRequestsCount ?? 0;
$pendingSupportList = $managerData['pending_support_list'] ?? [];
$pendingContractsList = $managerData['pending_contracts_list'] ?? [];
$pendingEnrollmentsList = $managerData['pending_enrollments_list'] ?? [];
$notRecordedSessions = $compliance['not_recorded'] ?? [];
$lateRecordedSessions = $compliance['late_recorded'] ?? [];
$contentGaps = $compliance['content_gaps'] ?? [];
$cntContentGaps = count($contentGaps);
$totalActionItems = count($notRecordedSessions) + $cntContentGaps + $pendingSupport + $pendingContracts + $pendingEnrollments + $rejectedMyRequestsCount;
?>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* ─── Segmented Pill Filter Controls (Modern SaaS / Capsule UI) ─── */
.dashboard-pill-filter {
    display: inline-flex !important;
    align-items: center !important;
    background: #eef2f6 !important;
    border: 1px solid rgba(0, 0, 0, 0.08) !important;
    border-radius: 50rem !important;
    padding: 3px !important;
    gap: 3px !important;
}
.dashboard-pill-filter .pill-filter-btn {
    border: none !important;
    outline: none !important;
    background: transparent !important;
    color: #475569 !important;
    font-size: 0.76rem !important;
    font-weight: 600 !important;
    padding: 4px 12px !important;
    border-radius: 50rem !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    transition: all 0.18s ease-in-out !important;
    line-height: 1.35 !important;
    min-height: 26px !important;
}
.dashboard-pill-filter .pill-filter-btn:hover {
    color: var(--primary, #16538E) !important;
    background: rgba(22, 83, 142, 0.08) !important;
}
.dashboard-pill-filter .pill-filter-btn.active {
    background: var(--primary, #16538E) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 2px 6px rgba(22, 83, 142, 0.28) !important;
}
[data-theme="dark"] .dashboard-pill-filter {
    background: #1e293b !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
}
[data-theme="dark"] .dashboard-pill-filter .pill-filter-btn {
    color: #94a3b8 !important;
}
[data-theme="dark"] .dashboard-pill-filter .pill-filter-btn:hover {
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.08) !important;
}
[data-theme="dark"] .dashboard-pill-filter .pill-filter-btn.active {
    background: var(--primary, #16538E) !important;
    color: #ffffff !important;
}

@media print {
    .sidebar, .navbar, .header-navbar, #app-sidebar, #app-navbar, .btn, form, #reportNavTabs, .nav-pills, .badge-action-bar, .no-print, footer, .footer {
        display: none !important;
    }
    body, .main-content, .content-wrapper, .container-fluid, main {
        margin: 0 !important;
        padding: 0 !important;
        background: #ffffff !important;
    }
    .card-custom {
        box-shadow: none !important;
        border: 1px solid #cbd5e1 !important;
        break-inside: avoid;
    }
    /* Đảm bảo trung tâm xử lý khẩn cấp và bảng KPI hiển thị trang trọng, rõ ràng khi in */
    #complianceActionCenter {
        display: block !important;
        border: 1px solid #cbd5e1 !important;
        box-shadow: none !important;
        background: #ffffff !important;
        break-inside: avoid;
    }
    #complianceActionCenter .hover-shadow {
        box-shadow: none !important;
    }
    .collapse:not(.show) {
        display: block !important;
    }
    .d-print-block {
        display: block !important;
    }
    .d-print-none {
        display: none !important;
    }
.action-card-tab {
    transition: all 0.2s ease-in-out;
    cursor: pointer;
}
.action-card-tab:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
.action-card-tab.active-card {
    border-color: #2563eb !important;
    box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.25), 0 4px 12px rgba(0,0,0,0.08) !important;
    position: relative;
}
.action-card-tab.active-card::after {
    content: '';
    position: absolute;
    bottom: -9px;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 0;
    border-left: 7px solid transparent;
    border-right: 7px solid transparent;
    border-top: 7px solid #2563eb;
}
.bento-target-active {
    outline: 2px solid rgba(37, 99, 235, 0.45);
    outline-offset: 2px;
}
#complianceActionCenter > .p-3 {
    padding: 1rem !important;
}
#complianceActionCenter h5 {
    font-size: 1.05rem;
}
#complianceActionCenter .text-outline.small {
    max-width: 40rem;
    line-height: 1.35;
}
#complianceActionCenter .rounded-circle {
    width: 38px !important;
    height: 38px !important;
}
#complianceActionCenter #actionCenterCards {
    margin-top: .75rem !important;
    padding-top: .75rem !important;
}
#complianceActionCenter .action-card-tab {
    padding: .55rem .65rem !important;
}
#complianceActionCenter .action-card-tab .fw-bold {
    font-size: .78rem !important;
}
#complianceActionCenter .action-card-tab .extra-small {
    font-size: .66rem !important;
}
#complianceActionCenter #alertDetailsCollapse {
    margin-top: .75rem !important;
    padding-top: .75rem !important;
}
</style>

<!-- ═══ OFFICIAL PRINTABLE EXECUTIVE REPORT HEADER (Chỉ hiện khi In/Xuất PDF) ═══ -->
<div class="d-none d-print-block mb-4 pb-3 border-bottom border-2 border-dark" id="printableExecutiveReportHeader">
    <div class="row align-items-center">
        <div class="col-7">
            <h6 class="text-uppercase fw-bold text-secondary mb-1" style="font-size: 0.75rem; letter-spacing: 1px;">HỆ THỐNG QUẢN LÝ ĐÀO TẠO NGOẠI NGỮ</h6>
            <h4 class="fw-bolder mb-1 text-dark" style="font-size: 1.3rem;">BÁO CÁO TỔNG QUAN QUẢN TRỊ HỆ THỐNG & ĐIỀU HÀNH HỌC VỤ</h4>
            <p class="text-muted small mb-0">
                Kỳ báo cáo: 
                <strong>
                    <?= match($preset) {
                        'today'  => 'Hôm nay - ' . date('d/m/Y'),
                        'week'   => 'Tuần này',
                        'month'  => 'Tháng ' . date('m/Y'),
                        'custom' => (!empty($filters['start_date']) && !empty($filters['end_date']) ? ('Từ ngày ' . date('d/m/Y', strtotime($filters['start_date'])) . ' đến ' . date('d/m/Y', strtotime($filters['end_date']))) : 'Tùy chỉnh ngày'),
                        default  => 'Toàn thời gian - Lũy kế đến ngày ' . date('d/m/Y')
                    } ?>
                </strong>
            </p>
        </div>
        <div class="col-5 text-end small">
            <div>Thời điểm xuất: <strong><?= date('d/m/Y H:i:s') ?></strong></div>
            <div>Người lập báo cáo: <strong><?= e($currentUser['full_name'] ?? 'Ban Quản Trị') ?></strong></div>
            <div>Chức danh: <strong>Quản trị viên Hệ thống / Admin</strong></div>
        </div>
    </div>
</div>

<?php
$daysOfWeekVi = [
    'Sunday' => 'Chủ Nhật', 'Monday' => 'Thứ Hai', 'Tuesday' => 'Thứ Ba',
    'Wednesday' => 'Thứ Tư', 'Thursday' => 'Thứ Năm', 'Friday' => 'Thứ Sáu', 'Saturday' => 'Thứ Bảy'
];
$todayVi = ($daysOfWeekVi[date('l')] ?? 'Hôm nay') . ', ' . date('d/m/Y');
$parsedFilter = $parsedFilter ?? DateFilterHelper::parse($filters);
$filterLabel  = $parsedFilter['label'] ?? 'Toàn bộ thời gian';
$hasFilter    = !empty($parsedFilter['has_filter']);
?>

<!-- ═══════════════════════════════════════════════════════════════════
     1. ADMIN EXECUTIVE HEADER & INTEGRATED CONTROLS
     ═══════════════════════════════════════════════════════════════════ -->
<div class="card-custom p-3 px-4 bg-surface-container-lowest border-0 shadow-sm rounded-4 mb-4 no-print">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <!-- Left: Simple Clean Title -->
        <div class="d-flex align-items-center gap-2">
            <h4 class="fw-bolder mb-0 text-on-surface">Tổng quan</h4>
        </div>

        <!-- Right: Actions & Compact Date Range Picker -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            <!-- Bộ lọc khoảng thời gian -->
            <div class="d-flex align-items-center gap-1.5 flex-wrap">
                <div class="dashboard-pill-filter shadow-xs" role="group" aria-label="Bộ lọc khoảng thời gian">
                    <a href="<?= url('admin/dashboard') ?>" class="pill-filter-btn <?= empty($preset) ? 'active' : '' ?>">Toàn thời gian</a>
                    <a href="<?= url('admin/dashboard?date_preset=today') ?>" class="pill-filter-btn <?= $preset === 'today' ? 'active' : '' ?>">Hôm nay</a>
                    <a href="<?= url('admin/dashboard?date_preset=week') ?>" class="pill-filter-btn <?= $preset === 'week' ? 'active' : '' ?>">Tuần</a>
                    <a href="<?= url('admin/dashboard?date_preset=month') ?>" class="pill-filter-btn <?= $preset === 'month' ? 'active' : '' ?>">Tháng này</a>
                    <a href="<?= url('admin/dashboard?date_preset=3months') ?>" class="pill-filter-btn <?= $preset === '3months' ? 'active' : '' ?>">3T</a>
                    <a href="<?= url('admin/dashboard?date_preset=year') ?>" class="pill-filter-btn <?= $preset === 'year' ? 'active' : '' ?>">Năm nay</a>
                </div>

                <?php if ($hasFilter): ?>
                    <?php
                    $resetParams = $_GET;
                    unset($resetParams['date_preset'], $resetParams['specific_date'], $resetParams['start_date'], $resetParams['end_date']);
                    $resetUrl = explode('?', $_SERVER['REQUEST_URI'] ?? '')[0] . (!empty($resetParams) ? '?' . http_build_query($resetParams) : '');
                    ?>
                    <a href="<?= e($resetUrl) ?>" class="btn btn-outline-secondary btn-sm rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;" title="Xóa bộ lọc để xem toàn thời gian">
                        <span class="material-symbols-outlined fs-6">close</span>
                    </a>
                <?php endif; ?>
            </div>

            <div class="vr mx-1 d-none d-sm-block" style="height: 24px; opacity: 0.15;"></div>

            <!-- Ghost/Secondary Actions -->
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill fw-semibold px-2.5 py-1.5 d-flex align-items-center gap-1" onclick="window.print()" title="In hoặc xuất PDF báo cáo Dashboard">
                <span class="material-symbols-outlined fs-6">print</span>
                <span class="d-none d-md-inline" style="font-size: 0.82rem;">In / Xuất PDF</span>
            </button>

            <!-- Single Standout Primary CTA -->
            <a href="<?= url('admin/users/create') ?>" class="btn btn-sm btn-primary rounded-pill fw-bold px-3 py-1.5 d-flex align-items-center gap-1.5 shadow-sm" style="font-size: 0.85rem;">
                <span class="material-symbols-outlined fs-6">person_add</span>
                <span>+ Thêm người dùng</span>
            </a>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     2. TIER 1: 4 FOCUS BENTO STAT CARDS (V4 - ANTI-AI-SLOP)
     ═══════════════════════════════════════════════════════════════════ -->
<?php
    $adminApprovalPending = (int)($approvalStats['pending'] ?? 0);
    $adminApprovalApproved = (int)($approvalStats['approved'] ?? 0);
    $adminApprovalRejected = (int)($approvalStats['rejected'] ?? 0);
    $adminApprovalTotal = (int)($approvalStats['total'] ?? 0);
    $adminApprovalProgress = $adminApprovalTotal > 0 ? round((($adminApprovalApproved + $adminApprovalRejected) / $adminApprovalTotal) * 100) : 100;
    $adminAttendanceRate = (int)($overview['attendance_rate'] ?? 0);
    $adminPassRate = (int)($overview['pass_rate'] ?? 0);
    $adminStudents = (int)($overview['total_students'] ?? 0);
    $adminNewStudents = (int)($overview['new_students_this_month'] ?? 0);
    $adminNotRecorded = count($compliance['not_recorded'] ?? []);
    $adminContentGaps = count($contentGaps);
    $adminPendingContracts = (int)($managerData['pending_contracts_count'] ?? $pendingContracts ?? 0);
    $adminPendingEnrollmentsCount = count($managerData['pending_enrollments_list'] ?? $pendingEnrollmentsList ?? []);
    $adminPeriodLabel = match($preset ?? '') {
        'today' => '/ngày',
        'this_week', 'last_week' => '/tuần',
        'this_quarter' => '/kỳ',
        'this_year' => '/năm',
        default => '/tháng'
    };
?>

<div class="row g-3 mb-4" id="unifiedBentoRow">
    <!-- Bento 1 (Ưu tiên #1): Hàng đợi duyệt -->
    <div class="col-12 col-sm-6 col-xl-3" id="bento-admin-approval">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('admin/change-requests' . ($adminApprovalPending > 0 ? '?status=pending' : '')) ?>'" title="Bấm để mở trang Phê duyệt Đề xuất">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Hàng đợi duyệt</span>
                    <span class="bento-value mono-num"><?= $adminApprovalPending + $adminPendingContracts ?></span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Hồ sơ chờ phê duyệt</span>
                    <span class="fw-semibold" style="color: var(--dashboard-primary);"><?= $adminApprovalPending ?> Đề xuất &bull; <?= $adminPendingContracts ?> HĐ</span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= min(100, $adminApprovalProgress) ?>%"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-between gap-1 flex-wrap">
                <?php if ($adminApprovalPending > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-warning border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-admin-requests', this);" title="Xổ danh sách đề xuất cần duyệt">
                        <span class="bento-status-dot"></span><?= $adminApprovalPending ?> đề xuất chờ <span class="action-arrow">&darr;</span>
                    </button>
                <?php endif; ?>
                <?php if ($adminPendingContracts > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-primary border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-admin-contracts', this);" title="Xổ danh sách hợp đồng đào tạo cần ký">
                        <span class="bento-status-dot"></span><?= $adminPendingContracts ?> HĐ cần ký <span class="action-arrow">&darr;</span>
                    </button>
                <?php endif; ?>
                <?php if ($adminApprovalPending === 0 && $adminPendingContracts === 0): ?>
                    <a href="<?= url('admin/change-requests') ?>" class="bento-action-pill pill-action-primary border-0 text-decoration-none" onclick="event.stopPropagation();" title="Mở danh sách đề xuất thay đổi">
                        <span class="bento-status-dot"></span>Quản lý phê duyệt <span class="action-arrow">&rarr;</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bento 2 (Ưu tiên #2): Kỷ luật điểm danh -->
    <div class="col-12 col-sm-6 col-xl-3" id="bento-admin-attendance">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('admin/reports/compliance#attendanceComplianceSection') ?>'" title="Bấm để mở Báo cáo Tuân thủ Điểm danh">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Kỷ luật điểm danh</span>
                    <span class="bento-value mono-num"><?= $adminAttendanceRate ?>%</span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Ghi nhận ca <?= $adminPeriodLabel ?></span>
                    <span class="fw-semibold text-dark"><?= $adminNotRecorded > 0 ? ($adminNotRecorded . ' ca trễ hạn') : 'Đúng giờ' ?></span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= min(100, $adminAttendanceRate) ?>%"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-start">
                <?php if ($adminNotRecorded > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-danger border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-admin-attendance', this);" title="Xổ danh sách ca trễ điểm danh">
                        <span class="bento-status-dot"></span><?= $adminNotRecorded ?> ca trễ hạn <span class="action-arrow">&darr;</span>
                    </button>
                <?php else: ?>
                    <a href="<?= url('admin/reports/compliance#attendanceComplianceSection') ?>" class="bento-action-pill pill-action-primary border-0 text-decoration-none" onclick="event.stopPropagation();" title="Kiểm tra tuân thủ ca dạy">
                        <span class="bento-status-dot"></span>Kiểm tra ca dạy <span class="action-arrow">&rarr;</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bento 3 (Ưu tiên #3): Học viên hệ thống -->
    <div class="col-12 col-sm-6 col-xl-3" id="bento-admin-students">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('admin/users/students') ?>'" title="Bấm để mở danh sách Học viên">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Học viên hệ thống</span>
                    <span class="bento-value mono-num"><?= number_format($adminStudents) ?></span>
                </div>
                <div class="bento-desc mb-2">Tăng trưởng <?= $adminPeriodLabel ?></div>
                <div class="d-flex justify-content-between text-muted extra-small mb-1" style="font-size: 0.72rem;">
                    <span>Đăng ký mới</span>
                    <span class="fw-bold" style="color: var(--dashboard-primary);">+<?= number_format($adminNewStudents) ?> học viên</span>
                </div>
                <!-- Timeline 5 mốc chi tiết có điểm đánh dấu (Chuẩn tỷ lệ 1:1 không méo hình) -->
                <div class="px-2 py-1" style="background: rgba(22, 83, 142, 0.04); border-radius: 8px;">
                    <svg class="w-100" viewBox="0 0 240 24" style="height: 24px; overflow: visible;">
                        <line x1="15" y1="13" x2="225" y2="13" stroke="#cbd5e1" stroke-width="1.5" stroke-dasharray="3 3" />
                        <path d="M 15 17 C 45 15, 55 9, 68 9 C 85 9, 105 13, 120 13 C 145 13, 160 10, 172 10 C 190 10, 205 6, 225 6" fill="none" stroke="var(--dashboard-primary)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="15" cy="17" r="3.2" fill="#ffffff" stroke="var(--dashboard-primary)" stroke-width="2"><title>T-4: Khởi đầu chu kỳ</title></circle>
                        <circle cx="68" cy="9" r="3.2" fill="#ffffff" stroke="var(--dashboard-primary)" stroke-width="2"><title>T-3: Đang tăng trưởng</title></circle>
                        <circle cx="120" cy="13" r="3.2" fill="#ffffff" stroke="var(--dashboard-primary)" stroke-width="2"><title>T-2: Ổn định</title></circle>
                        <circle cx="172" cy="10" r="3.2" fill="#ffffff" stroke="var(--dashboard-primary)" stroke-width="2"><title>T-1: Bứt phá</title></circle>
                        <circle cx="225" cy="6" r="4" fill="var(--dashboard-primary)" stroke="#ffffff" stroke-width="2"><title>Hiện tại: <?= number_format($adminStudents) ?> học viên</title></circle>
                    </svg>
                    <div class="d-flex justify-content-between text-muted" style="font-size: 0.65rem; margin-top: 2px; padding: 0 4px;">
                        <span>T-4</span>
                        <span>T-3</span>
                        <span>T-2</span>
                        <span>T-1</span>
                        <span class="fw-bold" style="color: var(--dashboard-primary);">Nay</span>
                    </div>
                </div>
            </div>
            <div class="bento-footer justify-content-start">
                <?php if ($adminPendingEnrollmentsCount > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-warning border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-admin-enrollments', this);" title="Xổ danh sách học viên chờ xếp lớp">
                        <span class="bento-status-dot"></span><?= $adminPendingEnrollmentsCount ?> chờ xếp lớp <span class="action-arrow">&darr;</span>
                    </button>
                <?php else: ?>
                    <a href="<?= url('admin/users/students') ?>" class="bento-action-pill pill-action-primary border-0 text-decoration-none" onclick="event.stopPropagation();" title="Xem danh sách học viên">
                        <span class="bento-status-dot"></span>Xem học viên <span class="action-arrow">&rarr;</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bento 4 (Ưu tiên #4): Chuẩn đầu ra -->
    <div class="col-12 col-sm-6 col-xl-3" id="bento-admin-evaluation">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('admin/reports#academicResultsSection') ?>'" title="Bấm để mở Báo cáo Chuẩn đầu ra">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Chuẩn đầu ra</span>
                    <span class="bento-value mono-num"><?= $adminPassRate ?>%</span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Tỷ lệ đạt <?= $adminPeriodLabel ?></span>
                    <span class="fw-semibold" style="color: var(--dashboard-primary);"><?= $adminPassRate >= 85 ? 'Vượt chuẩn +' . ($adminPassRate - 85) . '%' : 'Mục tiêu 85%' ?></span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= min(100, $adminPassRate) ?>%"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-start">
                <button type="button" class="bento-action-pill pill-action-primary border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-admin-benchmark', this);" title="Xổ thông tin chuẩn đầu ra">
                    <span class="bento-status-dot"></span>Xem báo cáo chuẩn <span class="action-arrow">&darr;</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ═══ BENTO INLINE ACTION DRAWER (NGĂN KÉO XỔ XUỐNG DƯỚI HÀNG BENTO) ═══ -->
<div id="bentoActionDrawer" class="bento-action-drawer collapse mb-4">
    <div class="drawer-card rounded-4 p-3.5 p-md-4">
        <!-- Header của Drawer -->
        <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2.5">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-5">tune</span>
                <span class="drawer-header-title" id="bentoDrawerHeading">Chi tiết xử lý nhanh</span>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 extra-small fw-bold" onclick="closeBentoDrawer()">
                <i class="fa-solid fa-xmark me-1"></i> Thu gọn
            </button>
        </div>

        <!-- Pane 1: Đề xuất phê duyệt -->
        <div class="drawer-pane d-none" id="drawer-admin-requests">
            <?php if (!empty($myRequests)): ?>
                <div class="row g-2">
                    <?php foreach (array_slice($myRequests, 0, 6) as $req): 
                        $entityLabel = match ($req['entity_type'] ?? '') {
                            'course'       => 'Khóa học',
                            'class'        => 'Lớp học',
                            'contract'     => 'Hợp đồng',
                            'enrollment'   => 'Ghi danh',
                            'assessment'   => 'Đánh giá',
                            'grade_appeal' => 'Phúc khảo',
                            default        => !empty($req['table_display']) ? $req['table_display'] : (!empty($req['table_name']) ? $req['table_name'] : 'Đề xuất')
                        };
                        $crTitle = !empty($req['title']) ? $req['title'] : ($entityLabel . ' #' . ($req['target_id'] ?? $req['record_id'] ?? $req['id'] ?? 0));
                    ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-warning fs-5 flex-shrink-0">pending_actions</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small" title="<?= e($crTitle) ?>"><?= e($crTitle) ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate"><?= !empty($req['created_at']) ? date('d/m H:i', strtotime($req['created_at'])) : '' ?> · Trạng thái: <?= e($req['status'] ?? 'pending') ?></p>
                                </div>
                            </div>
                            <a href="<?= url('admin/change-requests/show/' . (int)($req['id'] ?? 0)) ?>" class="btn btn-sm btn-warning rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Xem
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Không có đề xuất thay đổi nào đang chờ xử lý.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 2: Hợp đồng đào tạo -->
        <div class="drawer-pane d-none" id="drawer-admin-contracts">
            <?php if (!empty($pendingContractsList)): ?>
                <div class="row g-2">
                    <?php foreach (array_slice($pendingContractsList, 0, 6) as $ct): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-primary fs-5 flex-shrink-0">history_edu</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small">HĐ #<?= (int)($ct['id'] ?? 0) ?> · <?= e($ct['user_name'] ?? 'Học viên') ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate"><?= !empty($ct['created_at']) ? date('d/m/Y', strtotime($ct['created_at'])) : '' ?> · Bản nháp</p>
                                </div>
                            </div>
                            <a href="<?= url('admin/contracts') ?>" class="btn btn-sm btn-primary rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Xử lý
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Tất cả hợp đồng đào tạo đã hoàn thiện.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 3: Kỷ luật điểm danh -->
        <div class="drawer-pane d-none" id="drawer-admin-attendance">
            <?php 
            $attList = !empty($notRecordedSessions) ? $notRecordedSessions : ($lateRecordedSessions ?? []);
            if (!empty($attList)): 
            ?>
                <div class="row g-2">
                    <?php foreach (array_slice($attList, 0, 6) as $s): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-danger fs-5 flex-shrink-0">timer_off</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($s['class_name'] ?? 'Lớp') ?> - Buổi <?= (int)($s['session_number'] ?? 0) ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate">GV: <?= e($s['teacher_name'] ?? 'Giáo viên') ?> · <?= !empty($s['session_date']) ? date('d/m', strtotime($s['session_date'])) : '' ?></p>
                                </div>
                            </div>
                            <a href="<?= url('admin/reports/compliance#attendanceComplianceSection') ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Kiểm tra
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Không có ca dạy nào trễ hạn điểm danh.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 4: Học viên chờ xếp lớp -->
        <div class="drawer-pane d-none" id="drawer-admin-enrollments">
            <?php if (!empty($pendingEnrollmentsList)): ?>
                <div class="row g-2">
                    <?php foreach (array_slice($pendingEnrollmentsList, 0, 6) as $en): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-warning fs-5 flex-shrink-0">person_add</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($en['full_name'] ?? $en['name'] ?? 'Học viên mới') ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate">Khóa: <?= e($en['course_name'] ?? 'Chưa đăng ký khóa') ?></p>
                                </div>
                            </div>
                            <a href="<?= url('admin/users/students') ?>" class="btn btn-sm btn-warning rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Xếp lớp
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Tất cả học viên đăng ký mới đã được xếp lớp đầy đủ.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 5: Chuẩn đầu ra -->
        <div class="drawer-pane d-none" id="drawer-admin-benchmark">
            <div class="p-2">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                    <span class="fw-bold text-dark">Chỉ số Chuẩn đầu ra học vụ</span>
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Tỷ lệ đạt chuẩn: <?= $adminPassRate ?>%</span>
                </div>
                <p class="text-secondary small mb-3">Tỷ lệ học viên hoàn thành mục tiêu band điểm cam kết của khóa học theo chuẩn đầu ra trung tâm.</p>
                <a href="<?= url('admin/reports#academicResultsSection') ?>" class="btn btn-sm btn-primary rounded-pill px-3 py-1.5 fw-bold">
                    Mở Báo cáo Kết quả Học vụ Chi tiết &rarr;
                </a>
            </div>
        </div>
    </div>
</div>




<!-- ═══════════════════════════════════════════════════════════════════
     5. TIER 2: STRATEGIC ANALYTICAL INTERACTIVE CHARTS
     ═══════════════════════════════════════════════════════════════════ -->
<div class="row g-4 mb-4">
    <!-- Chart 1: Xu hướng Ghi danh & Tuyển sinh (7 cols) -->
    <div class="col-12 col-xl-7">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h2 class="fs-5 fw-bolder mb-0 text-on-surface">Xu hướng Ghi danh &amp; Tuyển sinh</h2>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 extra-small fw-bold">
                        <span class="material-symbols-outlined align-middle fs-6 me-1">bar_chart</span> Tuyển sinh
                    </span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted extra-small d-none d-sm-inline fw-semibold">Khoảng thời gian:</span>
                    <div class="dashboard-pill-filter shadow-xs" role="group" aria-label="Khoảng thời gian biểu đồ">
                        <button type="button" class="pill-filter-btn <?= ($chartRange ?? 6) == 1 ? 'active' : '' ?>" onclick="switchChartRange(1, this)">1T</button>
                        <button type="button" class="pill-filter-btn <?= ($chartRange ?? 6) == 3 ? 'active' : '' ?>" onclick="switchChartRange(3, this)">3T</button>
                        <button type="button" class="pill-filter-btn <?= ($chartRange ?? 6) == 6 ? 'active' : '' ?>" onclick="switchChartRange(6, this)">6T</button>
                        <button type="button" class="pill-filter-btn <?= ($chartRange ?? 6) == 12 ? 'active' : '' ?>" onclick="switchChartRange(12, this)">1N</button>
                    </div>
                </div>
            </div>
            <div style="height: 220px; position: relative;">
                <canvas id="enrollmentTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 2: Phổ điểm Học tập Toàn diện (5 cols) -->
    <div class="col-12 col-xl-5">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <h2 class="fs-5 fw-bolder mb-0 text-on-surface">Phổ điểm Học tập Toàn Trung tâm</h2>
                </div>
                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold" id="adminGradeDistTotalBadge">
                    <?= (int)$gradeDist['total'] ?> bài nộp
                </span>
            </div>
            
            <div class="row align-items-center g-3">
                <div class="col-5">
                    <div style="height: 170px; position: relative;">
                        <canvas id="gradeDistributionChart"></canvas>
                    </div>
                </div>
                <div class="col-7">
                    <div class="d-flex flex-column gap-2 small">
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 clickable-row" 
                             style="background: rgba(5, 150, 105, 0.08); cursor: pointer;" 
                             onclick="window.location.href='<?= url('admin/reports#academicResultsSection') ?>'"
                             title="Xem chi tiết kết quả học vụ">
                            <span class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: #059669;"></span>
                                <span class="fw-semibold">Xuất sắc</span>
                            </span>
                            <strong class="text-success" id="adminGradeDistExcellent"><?= (int)$gradeDist['excellent'] ?></strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 clickable-row" 
                             style="background: rgba(37, 99, 235, 0.08); cursor: pointer;" 
                             onclick="window.location.href='<?= url('admin/reports#academicResultsSection') ?>'"
                             title="Xem chi tiết kết quả học vụ">
                            <span class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: #2563eb;"></span>
                                <span class="fw-semibold">Khá</span>
                            </span>
                            <strong class="text-primary" id="adminGradeDistGood"><?= (int)$gradeDist['good'] ?></strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 clickable-row" 
                             style="background: rgba(217, 119, 6, 0.08); cursor: pointer;" 
                             onclick="window.location.href='<?= url('admin/reports#academicResultsSection') ?>'"
                             title="Xem chi tiết kết quả học vụ">
                            <span class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: #d97706;"></span>
                                <span class="fw-semibold">Trung bình</span>
                            </span>
                            <strong class="text-warning" id="adminGradeDistAverage"><?= (int)$gradeDist['average'] ?></strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 clickable-row" 
                             style="background: rgba(220, 38, 38, 0.08); cursor: pointer;" 
                             onclick="window.location.href='<?= url('admin/reports#studentAlertSection') ?>'"
                             title="Xem danh sách học viên cần hỗ trợ">
                            <span class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: #dc2626;"></span>
                                <span class="fw-semibold">Cần hỗ trợ</span>
                            </span>
                            <strong class="text-danger" id="adminGradeDistWeak"><?= (int)$gradeDist['weak'] ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     6. TIER 3: EXECUTIVE OPERATIONAL PULSE (2-Column Wide Layout)
     ═══════════════════════════════════════════════════════════════════ -->
<div class="row g-4 mb-4">
    <!-- Panel 1: Lớp học Hoạt động (6 cols) -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 overflow-hidden border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--outline-variant) !important;">
                <div class="overflow-hidden me-2">
                    <h2 class="fs-5 fw-bolder mb-0 text-on-surface text-truncate">Lớp học Hoạt động</h2>
                </div>
                <a href="<?= url('admin/classes') ?>" class="text-decoration-none fw-bold text-primary-custom small text-nowrap flex-shrink-0">Tất cả →</a>
            </div>
            <div class="p-3">
                <?php if (!empty($activeClasses)): ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach (array_slice($activeClasses, 0, 4) as $class): 
                            $max = (int)($class['max_students'] ?? 20);
                            $cnt = (int)($class['student_count'] ?? 0);
                            $pct = $max > 0 ? round(($cnt / $max) * 100) : 0;
                        ?>
                            <div class="p-3 rounded-3 hover-row" style="background: var(--surface-container-low); cursor: pointer;" onclick="window.location.href='<?= url('admin/classes/' . (int)$class['id']) ?>'">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-on-surface text-truncate flex-grow-1 me-2" title="<?= e($class['name']) ?>"><?= e($class['name']) ?></span>
                                    <span class="badge <?= $pct >= 85 ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' ?> rounded-pill text-nowrap flex-shrink-0">
                                        <?= (int)$cnt ?>/<?= (int)$max ?> HV (<?= (int)$pct ?>%)
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-outline small mb-2">
                                    <span class="text-truncate flex-grow-1 me-2" title="<?= e($class['course_name'] ?? 'Chưa gán khóa') ?>"><?= e($class['course_name'] ?? 'Chưa gán khóa') ?></span>
                                    <span class="text-nowrap flex-shrink-0">GV: <?= e(to_title_case($class['teacher_name'] ?? 'Chưa có')) ?></span>
                                </div>
                                <div class="progress" style="height: 5px; background: var(--surface-container-high); border-radius: 3px;">
                                    <div class="progress-bar" style="width: <?= min(100, $pct) ?>%; background: var(--primary); border-radius: 3px;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-center text-outline py-4 mb-0 small">Chưa có lớp học nào hoạt động.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Panel 2: Audit Trail Pulse (6 cols) -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 overflow-hidden border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--outline-variant) !important;">
                <div>
                    <h2 class="fs-5 fw-bolder mb-1 text-on-surface">Nhật ký Hoạt động Gần nhất</h2>
                    <p class="text-outline mb-0 small">Các thao tác dữ liệu quan trọng ghi nhận trong hệ thống.</p>
                </div>
                <a href="<?= url('admin/audit-logs') ?>" class="text-decoration-none fw-bold text-primary-custom small">Xem toàn bộ →</a>
            </div>
            <div class="p-3">
                <?php if (!empty($recentLogs)): ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach (array_slice($recentLogs, 0, 4) as $log): 
                            $roleName = strtoupper($log['user_role'] ?? 'SYSTEM');
                            $roleBadgeStyle = match ($log['user_role'] ?? '') {
                                'admin' => 'background-color: #dc2626; color: #ffffff;',
                                'manager' => 'background-color: #16538e; color: #ffffff;',
                                'teacher' => 'background-color: #d97706; color: #ffffff;',
                                'student' => 'background-color: #059669; color: #ffffff;',
                                default => 'background-color: #64748b; color: #ffffff;'
                            };
                            $roleIcon = match ($log['user_role'] ?? '') {
                                'admin' => 'security',
                                'manager' => 'manage_accounts',
                                'teacher' => 'school',
                                'student' => 'person',
                                default => 'settings'
                            };
                        ?>
                            <div class="p-3 rounded-3 hover-row clickable-row" 
                                 style="background: var(--surface-container-low); cursor: pointer;"
                                 onclick="window.location.href='<?= url('admin/audit-logs#log-' . (int)($log['id'] ?? 0)) ?>'"
                                 title="Xem chi tiết trong Nhật ký hệ thống">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge rounded-pill px-2 py-0.5 fw-bold d-inline-flex align-items-center gap-1" style="<?= $roleBadgeStyle ?> font-size: .68rem;">
                                            <span class="material-symbols-outlined" style="font-size: .8rem;"><?= $roleIcon ?></span>
                                            <?= e($roleName) ?>
                                        </span>
                                        <strong class="text-on-surface small"><?= e(to_title_case($log['user_name'] ?? 'Hệ thống')) ?></strong>
                                    </div>
                                    <small class="text-outline" style="font-size: .75rem;"><?= !empty($log['created_at']) ? date('H:i · d/m/Y', strtotime($log['created_at'])) : '—' ?></small>
                                </div>
                                <p class="mb-0 small text-on-surface-variant text-truncate"><?= e($log['description'] ?? $log['action']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-center text-outline py-4 mb-0 small">Chưa có nhật ký hoạt động.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     7. TIER 4: FACULTY & ACADEMIC SHORTCUTS (2-Column Balanced)
     ═══════════════════════════════════════════════════════════════════ -->
<div class="row g-4 mb-4">
    <!-- Panel 3: Đội ngũ Giảng viên (6 cols) -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 overflow-hidden border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--outline-variant) !important;">
                <div class="overflow-hidden me-2">
                    <h2 class="fs-5 fw-bolder mb-0 text-on-surface text-truncate">Đội ngũ Giảng viên</h2>
                </div>
                <a href="<?= url('admin/users/staff') ?>" class="text-decoration-none fw-bold text-primary-custom small text-nowrap flex-shrink-0">Nhân sự →</a>
            </div>
            <div class="p-3">
                <?php if (!empty($topTeachers)): ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach (array_slice($topTeachers, 0, 4) as $tc): ?>
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3 hover-row" 
                                 style="background: var(--surface-container-low); cursor: pointer;" 
                                 onclick="window.location.href='<?= url('admin/users/edit/' . (int)$tc['id']) ?>'">
                                <?= renderAvatar($tc['avatar'] ?? null, $tc['full_name'], 38, '.75rem', '', 'teacher') ?>
                                <div class="flex-grow-1 overflow-hidden" style="min-width: 0;">
                                    <p class="fw-bold mb-0 text-truncate text-on-surface" title="<?= e($tc['full_name']) ?>"><?= e(to_title_case($tc['full_name'])) ?></p>
                                    <span class="text-outline small text-truncate d-block"><?= (int)$tc['active_classes_count'] ?> lớp phụ trách</span>
                                </div>
                                <div class="text-end flex-shrink-0 text-nowrap ms-2">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill mb-1 d-inline-block fw-bold">
                                        <?= (int)$tc['sessions_taught'] ?> ca dạy
                                    </span>
                                    <small class="text-outline d-block" style="font-size: .72rem;"><?= (int)$tc['assignments_graded'] ?> bài đã chấm</small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-center text-outline py-4 mb-0 small">Chưa có dữ liệu giáo viên.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Panel 4: Ngân hàng Đề thi & Lối tắt Quản trị (6 cols) -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4 d-flex flex-column justify-content-between" style="background: var(--surface-container-lowest);">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary fs-4">quiz</span>
                        <h2 class="fs-5 fw-bolder mb-0 text-on-surface">Kho Đề thi &amp; Tiện ích Nhanh</h2>
                    </div>
                    <a href="<?= url('admin/quizzes') ?>" class="text-decoration-none fw-bold text-primary-custom small">Quản lý kho →</a>
                </div>
                
                <div class="p-3 rounded-3 mb-3 bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <strong class="text-dark d-block"><?= number_format($quizStats['total'] ?? 0) ?> Đề thi &amp; Bài tập</strong>
                        <small class="text-outline"><?= number_format($quizStats['active'] ?? 0) ?> bài đang mở &bull; <?= number_format($quizStats['questions'] ?? 0) ?> câu hỏi</small>
                    </div>
                    <a href="<?= url('admin/quizzes') ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold extra-small">Vào kho bài</a>
                </div>

                <div class="row g-2">
                    <div class="col-6">
                        <a href="<?= url('admin/contracts') ?>" class="btn btn-outline-secondary p-2.5 rounded-3 text-start d-flex align-items-center gap-2 w-100 h-100" style="background: var(--surface-container-low);">
                            <span class="material-symbols-outlined text-primary fs-5">description</span>
                            <div class="overflow-hidden">
                                <strong class="d-block text-dark extra-small text-truncate">Hợp đồng đào tạo</strong>
                                <span class="text-muted extra-small">HĐ &amp; Cam kết</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?= url('admin/support') ?>" class="btn btn-outline-secondary p-2.5 rounded-3 text-start d-flex align-items-center gap-2 w-100 h-100" style="background: var(--surface-container-low);">
                            <span class="material-symbols-outlined text-warning fs-5">support_agent</span>
                            <div class="overflow-hidden">
                                <strong class="d-block text-dark extra-small text-truncate">Hỗ trợ &amp; Yêu cầu học vụ</strong>
                                <span class="text-muted extra-small">Giám sát xử lý</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-top mt-3 d-flex justify-content-between align-items-center text-outline extra-small">
                <span>Hệ thống quản trị <?= e(APP_NAME) ?></span>
                <a href="<?= url('admin/reports') ?>" class="fw-bold text-primary text-decoration-none">Trung tâm báo cáo &rarr;</a>
            </div>
        </div>
    </div>
</div>

<!-- ═══ OFFICIAL PRINTABLE EXECUTIVE REPORT FOOTER (3 CỘT CHỮ KÝ - Chỉ hiện khi In/Xuất PDF) ═══ -->
<div class="d-none d-print-block mt-5 pt-4 border-top border-dark" id="printableExecutiveReportFooter" style="break-inside: avoid;">
    <div class="row text-center">
        <div class="col-4">
            <p class="fw-bold mb-1 text-dark text-uppercase" style="font-size: 0.85rem;">Người lập báo cáo</p>
            <p class="text-muted small fst-italic mb-5">(Ký và ghi rõ họ tên)</p>
            <div class="mt-5 pt-3">
                <strong class="text-dark"><?= e($currentUser['full_name'] ?? 'Người lập') ?></strong>
            </div>
        </div>
        <div class="col-4">
            <p class="fw-bold mb-1 text-dark text-uppercase" style="font-size: 0.85rem;">Trưởng bộ phận học vụ</p>
            <p class="text-muted small fst-italic mb-5">(Ký và ghi rõ họ tên)</p>
            <div class="mt-5 pt-3">
                <strong class="text-dark">............................................</strong>
            </div>
        </div>
        <div class="col-4">
            <p class="fw-bold mb-1 text-dark text-uppercase" style="font-size: 0.85rem;">Giám đốc trung tâm</p>
            <p class="text-muted small fst-italic mb-5">(Ký, đóng dấu và ghi rõ họ tên)</p>
            <div class="mt-5 pt-3">
                <strong class="text-dark">............................................</strong>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     8. JAVASCRIPT CHART.JS INITIALIZATION
     ═══════════════════════════════════════════════════════════════════ -->
<script>
function toggleCustomDates(val) {
    const customDiv = document.getElementById('customDateInputs');
    if (!customDiv) return;
    if (val === 'custom') {
        customDiv.classList.remove('d-none');
    } else {
        customDiv.classList.add('d-none');
    }
}


function sendTeacherReminder(teacherId, type, title, content, linkUrl, btn) {
    if (!teacherId) {
        alert('Không tìm thấy thông tin giáo viên phụ trách ca học này.');
        return;
    }

    const originalNodes = btn ? Array.from(btn.childNodes).map(n => n.cloneNode(true)) : [];
    if (btn) {
        btn.disabled = true;
        const spinner = document.createElement('span');
        spinner.className = 'spinner-border spinner-border-sm';
        spinner.setAttribute('role', 'status');
        spinner.setAttribute('aria-hidden', 'true');
        btn.replaceChildren(spinner, document.createTextNode(' Đang gửi...'));
    }

    fetch('<?= url('admin/reminders/send') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            teacher_id: teacherId,
            type: type,
            title: title,
            content: content,
            link_url: linkUrl
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if (btn) {
                btn.className = 'btn btn-success btn-sm rounded-pill px-2.5 py-1 extra-small fw-bold d-inline-flex align-items-center gap-1';
                const checkIcon = document.createElement('span');
                checkIcon.className = 'material-symbols-outlined';
                checkIcon.style.fontSize = '0.9rem';
                checkIcon.textContent = 'check_circle';
                btn.replaceChildren(checkIcon, document.createTextNode(' Đã nhắc GV'));
            }
            if (typeof showToast === 'function') {
                showToast(data.message || 'Đã gửi nhắc nhở khẩn cấp đến giáo viên!', 'success');
            } else {
                alert(data.message || 'Đã gửi nhắc nhở khẩn cấp đến giáo viên!');
            }
        } else {
            alert(data.message || 'Có lỗi xảy ra khi gửi nhắc nhở.');
            if (btn) {
                btn.disabled = false;
                btn.replaceChildren(...originalNodes.map(n => n.cloneNode(true)));
            }
        }
    })
    .catch(err => {
        console.error(err);
        alert('Lỗi kết nối máy chủ khi gửi nhắc nhở.');
        if (btn) {
            btn.disabled = false;
            btn.replaceChildren(...originalNodes.map(n => n.cloneNode(true)));
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {

    toggleCustomDates(document.getElementById('datePresetSelect')?.value || '');


    const styles = getComputedStyle(document.body);
    const primaryColor = styles.getPropertyValue('--primary').trim() || '#16538e';
    const textColor = styles.getPropertyValue('--on-surface').trim() || '#0d1c38';
    const outlineColor = styles.getPropertyValue('--outline').trim() || '#888888';
    const gridColor = styles.getPropertyValue('--outline-variant').trim() || 'rgba(0,0,0,0.06)';

    let enrollmentChart = null;
    let gradeChartInstance = null;
    const allTrends = <?= json_encode($allTrends ?? []) ?>;
    const allGradeDist = <?= json_encode($allGradeDist ?? []) ?>;

    window.switchChartRange = function(months, btn) {
        if (btn && btn.parentElement) {
            btn.parentElement.querySelectorAll('button').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }
        // 1. Cập nhật biểu đồ Xu hướng Tuyển sinh
        if (enrollmentChart) {
            const trend = allTrends[months] || { labels: [], values: [] };
            let labels = [];
            let data = [];
            if (Array.isArray(trend)) {
                labels = trend.map(item => item.month || item.label || '');
                data = trend.map(item => item.count || item.total || item.value || 0);
            } else if (trend && typeof trend === 'object') {
                labels = trend.labels || [];
                data = trend.values || [];
            }
            enrollmentChart.data.labels = labels.length ? labels : (months === 1 ? ['Tháng này'] : ['T-' + (months - 1), 'Tháng này']);
            enrollmentChart.data.datasets[0].data = data.length ? data : [0];
            enrollmentChart.update();
        }

        // 2. Cập nhật biểu đồ Phổ điểm và số liệu thống kê đồng bộ
        if (gradeChartInstance && allGradeDist && allGradeDist[months]) {
            const gd = allGradeDist[months];
            gradeChartInstance.data.datasets[0].data = [
                gd.excellent || 0,
                gd.good || 0,
                gd.average || 0,
                gd.weak || 0
            ];
            gradeChartInstance.update();

            const elTotal = document.getElementById('adminGradeDistTotalBadge');
            if (elTotal) elTotal.textContent = (gd.total || 0) + ' bài nộp';
            const elExc = document.getElementById('adminGradeDistExcellent');
            if (elExc) elExc.textContent = gd.excellent || 0;
            const elGood = document.getElementById('adminGradeDistGood');
            if (elGood) elGood.textContent = gd.good || 0;
            const elAvg = document.getElementById('adminGradeDistAverage');
            if (elAvg) elAvg.textContent = gd.average || 0;
            const elWeak = document.getElementById('adminGradeDistWeak');
            if (elWeak) elWeak.textContent = gd.weak || 0;
        }
    };

    // ── 1. Enrollment Trend Chart (Smooth Area Chart) ────────────────
    const enrollmentCanvas = document.getElementById('enrollmentTrendChart');
    if (enrollmentCanvas && typeof Chart !== 'undefined') {
        const currentRange = <?= (int)($chartRange ?? 6) ?>;
        const initialTrend = allTrends[currentRange] || <?= json_encode($trend ?? ['labels' => [], 'values' => []], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        let initialLabels = [];
        let initialData = [];
        if (Array.isArray(initialTrend)) {
            initialLabels = initialTrend.map(item => item.month || item.label || '');
            initialData = initialTrend.map(item => item.count || item.total || item.value || 0);
        } else if (initialTrend && typeof initialTrend === 'object') {
            initialLabels = initialTrend.labels || [];
            initialData = initialTrend.values || [];
        }

        enrollmentChart = new Chart(enrollmentCanvas, {
            type: 'line',
            data: {
                labels: initialLabels.length ? initialLabels : ['T-5', 'T-4', 'T-3', 'T-2', 'T-1', 'Tháng này'],
                datasets: [
                    {
                        label: 'Học viên ghi danh',
                        data: initialData.length ? initialData : [0],
                        borderColor: primaryColor,
                        borderWidth: 2,
                        backgroundColor: (context) => {
                            const ctx = context.chart.ctx;
                            const gradient = ctx.createLinearGradient(0, 0, 0, 200);
                            gradient.addColorStop(0, 'rgba(22, 83, 142, 0.18)');
                            gradient.addColorStop(1, 'rgba(22, 83, 142, 0.02)');
                            return gradient;
                        },
                        fill: true,
                        tension: 0.35,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: primaryColor,
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#f8fafc',
                        bodyColor: '#f8fafc',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.parsed.y + ' học viên ghi danh';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            stepSize: 20,
                            color: outlineColor,
                            font: { size: 12, weight: '500' },
                            padding: 8
                        },
                        grid: {
                            color: gridColor
                        }
                    },
                    x: {
                        ticks: {
                            color: outlineColor,
                            font: { size: 12, weight: '500' },
                            padding: 8
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Click on chart drill-down
        enrollmentCanvas.onclick = function(evt) {
            const activePoints = enrollmentChart.getElementsAtEventForMode(evt, 'nearest', { intersect: false }, true);
            if (activePoints.length > 0) {
                const firstPoint = activePoints[0];
                const label = enrollmentChart.data.labels[firstPoint.index];
                const parts = label.split('/');
                if (parts.length === 2) {
                    const formattedMonth = parts[1] + '-' + parts[0];
                    window.location.href = '<?= url("admin/enrollments") ?>?enrolled_month=' + formattedMonth;
                }
            }
        };
    }

    // ── 2. Grade Distribution Chart (Doughnut) ──────────────────────
    const gradeCanvas = document.getElementById('gradeDistributionChart');
    if (gradeCanvas && typeof Chart !== 'undefined') {
        const gradeDistData = <?= json_encode($gradeDist, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        gradeChartInstance = new Chart(gradeCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Xuất sắc', 'Khá', 'Trung bình', 'Cần hỗ trợ'],
                datasets: [{
                    data: [
                        gradeDistData.excellent || 0,
                        gradeDistData.good || 0,
                        gradeDistData.average || 0,
                        gradeDistData.weak || 0
                    ],
                    backgroundColor: [
                        '#059669', // Emerald
                        '#2563eb', // Blue
                        '#d97706', // Amber
                        '#dc2626'  // Red
                    ],
                    borderWidth: 2,
                    borderColor: styles.getPropertyValue('--surface-container-lowest').trim() || '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    window.addEventListener('siteThemeChanged', function() {
        const freshStyles = getComputedStyle(document.body);
        const newOutline = freshStyles.getPropertyValue('--outline').trim() || '#888888';
        const newGrid = freshStyles.getPropertyValue('--outline-variant').trim() || 'rgba(0,0,0,0.06)';
        const newSurfaceLowest = freshStyles.getPropertyValue('--surface-container-lowest').trim() || '#ffffff';
        const newPrimary = freshStyles.getPropertyValue('--primary').trim() || '#16538e';

        const chart1 = Chart.getChart(enrollmentCanvas);
        if (chart1) {
            if (chart1.options.scales?.y?.ticks) chart1.options.scales.y.ticks.color = newOutline;
            if (chart1.options.scales?.y?.grid) chart1.options.scales.y.grid.color = newGrid;
            if (chart1.options.scales?.x?.ticks) chart1.options.scales.x.ticks.color = newOutline;
            if (chart1.data.datasets?.[0]) {
                chart1.data.datasets[0].backgroundColor = newPrimary + 'D9';
                chart1.data.datasets[0].borderColor = newPrimary;
            }
            chart1.update();
        }
        const chart2 = Chart.getChart(gradeCanvas);
        if (chart2) {
            if (chart2.data.datasets?.[0]) {
                chart2.data.datasets[0].borderColor = newSurfaceLowest;
            }
            chart2.update();
        }
    });
});
</script>
