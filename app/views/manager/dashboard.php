<?php
/**
 * views/manager/dashboard.php
 * Trung tâm Điều hành & Quản lý Học vụ dành cho Giám đốc / Manager (ROLE_MANAGER).
 *
 * @var array $currentUser
 * @var array $overview
 * @var array $trend
 * @var array $managerData
 * @var array $assessments
 * @var array $filters
 */

$stats       = $overview['stats'] ?? [];
$assessStats = $assessments['stats'] ?? [];
$capacity    = $overview['capacity'] ?? ($managerData['capacity'] ?? ['total_max_capacity' => 0, 'total_active_enrolled' => 0, 'utilization_rate' => 0]);
$recentMock  = $assessments['recent_mock_tests'] ?? ($assessments['recent_reports'] ?? []);
$topTeachers = $managerData['top_teachers'] ?? [];
$atRisk      = $managerData['at_risk_students'] ?? [];
$compliance  = $managerData['compliance'] ?? [];
$alerts      = $managerData['alerts'] ?? [];
$preset      = $filters['date_preset'] ?? '';

// KPI Calculations
$totalStudents   = (int) ($overview['total_students'] ?? ($stats['total_students'] ?? 0));
$newStudents     = (int) ($overview['new_students_this_month'] ?? ($stats['new_students_this_month'] ?? 0));
$passRate        = (float) ($overview['pass_rate'] ?? ($stats['average_pass_rate'] ?? 0));
$attendanceRate  = (float) ($overview['attendance_rate'] ?? ($stats['average_attendance_rate'] ?? 0));
$utilizationRate = (float) ($capacity['utilization_rate'] ?? 0);

// Action center counts
$unrecordedCount = (int) ($alerts['unrecorded_sessions_count'] ?? count($compliance['not_recorded'] ?? []));
$lateCount       = (int) ($alerts['late_attendance_count'] ?? count($compliance['late_recorded'] ?? []));
$materialCount   = (int) ($alerts['missing_materials_count'] ?? count($compliance['content_gaps'] ?? []));
$supportCount    = (int) ($managerData['pending_support_count'] ?? ($managerData['pending_support_requests_count'] ?? 0));
$contractsCount  = (int) ($managerData['pending_contracts_count'] ?? 0);
$enrollmentsCount= (int) ($managerData['pending_enrollments_count'] ?? 0);
$changeRequestsCount = (int) ($managerData['pending_change_requests_count'] ?? ($approvalStats['pending'] ?? 0));
$pendingChangeRequestsList = $managerData['pending_change_requests_list'] ?? [];
$pendingSupportList        = $managerData['pending_support_list'] ?? [];
$pendingContractsList      = $managerData['pending_contracts_list'] ?? [];
$pendingEnrollmentsList    = $managerData['pending_enrollments_list'] ?? [];
$notRecordedSessions       = is_array($compliance['not_recorded'] ?? null) ? $compliance['not_recorded'] : [];
$lateRecordedSessions      = is_array($compliance['late_recorded'] ?? null) ? $compliance['late_recorded'] : [];
$allAttViolations          = array_merge($notRecordedSessions, $lateRecordedSessions);
$cntAttendanceViolations   = count($allAttViolations);
$contentGapSessions        = is_array($compliance['content_gaps'] ?? null) ? $compliance['content_gaps'] : [];
$contentGaps               = $contentGapSessions;
$cntContentGaps            = count($contentGapSessions);
$atRiskStudents            = $atRisk;
$atRiskCount               = count($atRisk);
$totalActionItems          = $changeRequestsCount + $contractsCount + $supportCount + ($lateCount + $unrecordedCount) + $atRiskCount + $cntContentGaps;
?>


<style>
@media print {
    .sidebar, .navbar, .header-navbar, #app-sidebar, #app-navbar, .btn, form, .nav-pills, .badge-action-bar, .no-print, footer, .footer {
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
    #managerActionCenter {
        display: block !important;
        border: 1px solid #cbd5e1 !important;
        box-shadow: none !important;
        background: #ffffff !important;
        break-inside: avoid;
    }
    #managerActionCenter .hover-shadow {
        box-shadow: none !important;
    }
    .collapse:not(.show) {
        display: block !important; /* Mở chi tiết cảnh báo khi in */
    }
    .d-print-block {
        display: block !important;
    }
    .d-print-none {
        display: none !important;
    }
}
.kpi-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.kpi-card:hover {
    transform: translateY(-3px);
}
.pulse-badge {
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { transform: scale(0.98); opacity: 0.9; }
    50% { transform: scale(1.02); opacity: 1; }
    100% { transform: scale(0.98); opacity: 0.9; }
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
#managerActionCenter > .p-3 {
    padding: 1rem !important;
}
#managerActionCenter h5 {
    font-size: 1.05rem;
}
#managerActionCenter .text-outline.small {
    max-width: 44rem;
    line-height: 1.35;
}
#managerActionCenter .rounded-circle {
    width: 38px !important;
    height: 38px !important;
}
#managerActionCenter #actionCenterCards {
    margin-top: .75rem !important;
    padding-top: .75rem !important;
}
#managerActionCenter .action-card-tab {
    padding: .55rem .65rem !important;
}
#managerActionCenter .action-card-tab .fw-bold {
    font-size: .78rem !important;
}
#managerActionCenter .action-card-tab .extra-small {
    font-size: .66rem !important;
}
#managerActionCenter #alertDetailsCollapse {
    margin-top: .75rem !important;
    padding-top: .75rem !important;
}
</style>

<!-- ═══ OFFICIAL PRINTABLE EXECUTIVE REPORT HEADER (Chỉ hiện khi In/Xuất PDF) ═══ -->
<div class="d-none d-print-block mb-4 pb-3 border-bottom border-2 border-dark" id="printableExecutiveReportHeader">
    <div class="row align-items-center">
        <div class="col-7">
            <h6 class="text-uppercase fw-bold text-secondary mb-1" style="font-size: 0.75rem; letter-spacing: 1px;">HỆ THỐNG QUẢN LÝ ĐÀO TẠO NGOẠI NGỮ</h6>
            <h4 class="fw-bolder mb-1 text-dark" style="font-size: 1.3rem;">BÁO CÁO TỔNG QUAN QUẢN TRỊ & ĐIỀU HÀNH HỌC VỤ</h4>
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
            <div>Chức danh: <strong><?= ($currentUser['role'] ?? '') === ROLE_MANAGER ? 'Giám đốc / Manager' : 'Quản trị viên / Admin' ?></strong></div>
        </div>
    </div>
</div>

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
</style>

<!-- ═══ TOP COMPACT ACTION TOOLBAR ═══ -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 no-print">
    <div>
        <h4 class="fw-bolder mb-0 text-on-surface">Tổng quan</h4>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap ms-auto">
        <!-- Bộ lọc khoảng thời gian -->
        <div class="d-flex align-items-center gap-1.5 flex-wrap">
            <div class="dashboard-pill-filter shadow-xs" role="group" aria-label="Bộ lọc khoảng thời gian">
                <a href="<?= url('manager/dashboard') ?>" class="pill-filter-btn <?= empty($preset) ? 'active' : '' ?>">Toàn thời gian</a>
                <a href="<?= url('manager/dashboard?date_preset=today') ?>" class="pill-filter-btn <?= $preset === 'today' ? 'active' : '' ?>">Hôm nay</a>
                <a href="<?= url('manager/dashboard?date_preset=week') ?>" class="pill-filter-btn <?= $preset === 'week' ? 'active' : '' ?>">Tuần</a>
                <a href="<?= url('manager/dashboard?date_preset=month') ?>" class="pill-filter-btn <?= $preset === 'month' ? 'active' : '' ?>">Tháng này</a>
                <a href="<?= url('manager/dashboard?date_preset=3months') ?>" class="pill-filter-btn <?= $preset === '3months' ? 'active' : '' ?>">3T</a>
                <a href="<?= url('manager/dashboard?date_preset=year') ?>" class="pill-filter-btn <?= $preset === 'year' ? 'active' : '' ?>">Năm nay</a>
            </div>

            <?php if (!empty($preset)): ?>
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

        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1 shadow-xs" onclick="window.print()" title="In hoặc xuất PDF toàn bộ báo cáo">
            <span class="material-symbols-outlined fs-6">print</span>
            <span>In / Xuất PDF</span>
        </button>
    </div>
</div>


<?php
$periodLabel = match($preset ?? '') {
    'today' => '/ngày',
    'this_week', 'last_week' => '/tuần',
    'this_quarter' => '/kỳ',
    'this_year' => '/năm',
    default => '/tháng'
};
$cntAttendanceViolations = $lateCount + $unrecordedCount;
?>

<!-- ═══ UNIFIED EXECUTIVE KPI ROW (6 BENTO CARDS V5 - PRIORITIZED & ACTIONABLE) ═══ -->
<div class="row g-3 mb-4" id="managerUnifiedBentoRow">
    <!-- Bento 1 (Ưu tiên #1): Hàng đợi duyệt -->
    <div class="col-12 col-sm-6 col-xl-2" id="bento-manager-approval">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('manager/change-requests?status=pending') ?>'" title="Bấm để mở trang Quản lý Hàng đợi duyệt">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Hàng đợi duyệt</span>
                    <span class="bento-value mono-num"><?= $changeRequestsCount ?></span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Đề xuất tồn đọng</span>
                    <span class="fw-semibold text-dark"><?= $changeRequestsCount > 0 ? ($changeRequestsCount . ' việc chờ') : 'Đã duyệt hết' ?></span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= $changeRequestsCount > 0 ? min(100, $changeRequestsCount * 20) : 100 ?>%"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-start">
                <?php if ($changeRequestsCount > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-warning border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-manager-approvals', this);" title="Xem nhanh danh sách đề xuất chờ duyệt">
                        <span class="bento-status-dot"></span><?= $changeRequestsCount ?> chờ duyệt <span class="action-arrow">&darr;</span>
                    </button>
                <?php else: ?>
                    <a href="<?= url('manager/change-requests') ?>" class="bento-action-pill pill-action-primary border-0 text-decoration-none" onclick="event.stopPropagation();" title="Mở danh sách đề xuất thay đổi">
                        <span class="bento-status-dot"></span>Quản lý phê duyệt <span class="action-arrow">&rarr;</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bento 2 (Ưu tiên #2): Khiếu nại hợp đồng (2 Action Pills: Trái = Khiếu nại, Phải = Hợp đồng) -->
    <div class="col-12 col-sm-6 col-xl-2" id="bento-manager-complaints">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('manager/support') ?>'" title="Bấm để mở trang Quản lý Khiếu nại & Yêu cầu hỗ trợ">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Khiếu nại & Hợp đồng</span>
                    <span class="bento-value mono-num"><?= $supportCount + $contractsCount ?></span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Hồ sơ chờ xử lý</span>
                    <span class="fw-semibold" style="color: var(--dashboard-primary);"><?= $supportCount ?> KN &bull; <?= $contractsCount ?> HĐ</span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= min(100, ($supportCount + $contractsCount) * 20) ?>%"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-between gap-1 flex-wrap">
                <?php if ($supportCount > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-danger border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-manager-complaints', this);" title="Xổ danh sách khiếu nại học vụ">
                        <span class="bento-status-dot"></span><?= $supportCount ?> khiếu nại <span class="action-arrow">&darr;</span>
                    </button>
                <?php endif; ?>
                <?php if ($contractsCount > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-primary border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-manager-contracts', this);" title="Xổ danh sách hợp đồng đào tạo chờ ký">
                        <span class="bento-status-dot"></span><?= $contractsCount ?> HĐ <span class="action-arrow">&darr;</span>
                    </button>
                <?php endif; ?>
                <?php if ($supportCount === 0 && $contractsCount === 0): ?>
                    <a href="<?= url('manager/contracts') ?>" class="bento-action-pill pill-action-primary border-0 text-decoration-none" onclick="event.stopPropagation();" title="Mở danh sách hợp đồng">
                        <span class="bento-status-dot"></span>Quản lý hợp đồng <span class="action-arrow">&rarr;</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bento 3 (Ưu tiên #3): Kỷ luật điểm danh -->
    <div class="col-12 col-sm-6 col-xl-2" id="bento-manager-attendance">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('manager/attendance') ?>'" title="Bấm để mở trang Quản lý Ca học & Điểm danh">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Kỷ luật điểm danh</span>
                    <span class="bento-value mono-num"><?= number_format($attendanceRate, 1) ?>%</span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Chuyên cần <?= $periodLabel ?></span>
                    <span class="fw-semibold text-dark"><?= count($allAttViolations) > 0 ? (count($allAttViolations) . ' vi phạm') : 'Chuẩn giờ' ?></span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= min(100, $attendanceRate) ?>%"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-start">
                <?php if ($cntAttendanceViolations > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-danger border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-manager-attendance', this);" title="Xổ danh sách ca vi phạm điểm danh">
                        <span class="bento-status-dot"></span><?= $cntAttendanceViolations ?> ca trễ hạn <span class="action-arrow">&darr;</span>
                    </button>
                <?php else: ?>
                    <a href="<?= url('manager/attendance') ?>" class="bento-action-pill pill-action-primary border-0 text-decoration-none" onclick="event.stopPropagation();" title="Kiểm tra ca dạy">
                        <span class="bento-status-dot"></span>Kiểm tra ca dạy <span class="action-arrow">&rarr;</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bento 4 (Ưu tiên #4): Học viên hệ thống -->
    <div class="col-12 col-sm-6 col-xl-2" id="bento-manager-students">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('manager/students') ?>'" title="Bấm để mở danh sách Học viên">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Học viên hệ thống</span>
                    <span class="bento-value mono-num"><?= number_format($totalStudents) ?></span>
                </div>
                <div class="bento-desc mb-2">Tuyển mới <?= $periodLabel ?></div>
                <div class="d-flex justify-content-between text-muted extra-small mb-1" style="font-size: 0.72rem;">
                    <span>Tăng trưởng</span>
                    <span class="fw-bold" style="color: var(--dashboard-primary);">+<?= number_format($newStudents) ?> HV mới</span>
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
                        <circle cx="225" cy="6" r="4" fill="var(--dashboard-primary)" stroke="#ffffff" stroke-width="2"><title>Hiện tại: <?= number_format($totalStudents) ?> học viên</title></circle>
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
                <?php if ($atRiskCount > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-danger border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-manager-at-risk', this);" title="Xổ danh sách học viên nguy cơ">
                        <span class="bento-status-dot"></span><?= $atRiskCount ?> nguy cơ cần xử lý <span class="action-arrow">&darr;</span>
                    </button>
                <?php else: ?>
                    <a href="<?= url('manager/students') ?>" class="bento-action-pill pill-action-primary border-0 text-decoration-none" onclick="event.stopPropagation();" title="Xem danh sách học viên">
                        <span class="bento-status-dot"></span>Theo dõi học viên <span class="action-arrow">&rarr;</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bento 5 (Ưu tiên #5): Tiến độ bài học -->
    <div class="col-12 col-sm-6 col-xl-2" id="bento-manager-lessons">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('manager/courses') ?>'" title="Bấm để mở Giám sát Chương trình & Khóa học">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Tiến độ bài học</span>
                    <span class="bento-value mono-num"><?= $cntContentGaps ?></span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Bài chưa cập nhật</span>
                    <span class="fw-semibold text-dark"><?= $cntContentGaps > 0 ? ($cntContentGaps . ' bài thiếu') : 'Đủ tài liệu' ?></span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= $cntContentGaps > 0 ? max(10, 100 - ($cntContentGaps * 5)) : 100 ?>%"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-start">
                <?php if ($cntContentGaps > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-warning border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-manager-curriculum', this);" title="Xổ danh sách bài học thiếu bài">
                        <span class="bento-status-dot"></span><?= $cntContentGaps ?> bài chưa nộp <span class="action-arrow">&darr;</span>
                    </button>
                <?php else: ?>
                    <a href="<?= url('manager/courses') ?>" class="bento-action-pill pill-action-primary border-0 text-decoration-none" onclick="event.stopPropagation();" title="Giám sát khóa học & bài học">
                        <span class="bento-status-dot"></span>Kiểm tra bài học <span class="action-arrow">&rarr;</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bento 6 (Ưu tiên #6): Đánh giá chuẩn -->
    <div class="col-12 col-sm-6 col-xl-2" id="bento-manager-evaluation">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('manager/reports#academicResultsSection') ?>'" title="Bấm để mở Báo cáo Chất lượng Học vụ">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Đánh giá chuẩn</span>
                    <span class="bento-value mono-num"><?= number_format($passRate, 1) ?>%</span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Tỷ lệ đạt <?= $periodLabel ?></span>
                    <span class="fw-semibold" style="color: var(--dashboard-primary);"><?= $passRate >= 85 ? 'Vượt chuẩn +' . number_format($passRate - 85, 1) . '%' : 'Mục tiêu 85%' ?></span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= min(100, $passRate) ?>%"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-start">
                <button type="button" class="bento-action-pill pill-action-primary border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-manager-benchmark', this);" title="Xổ bảng tổng quan chuẩn học vụ">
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

        <!-- Pane 1: Hàng đợi duyệt -->
        <div class="drawer-pane d-none" id="drawer-manager-approvals">
            <?php if (!empty($pendingChangeRequestsList)): ?>
                <div class="row g-2">
                    <?php foreach (array_slice($pendingChangeRequestsList, 0, 6) as $req): 
                        $entityLabel = match ($req['entity_type'] ?? '') {
                            'course'       => 'Khóa học',
                            'class'        => 'Lớp học',
                            'contract'     => 'Hợp đồng',
                            'enrollment'   => 'Ghi danh',
                            'assessment'   => 'Đánh giá',
                            'grade_appeal' => 'Phúc khảo',
                            default        => !empty($req['table_display']) ? $req['table_display'] : (!empty($req['table_name']) ? $req['table_name'] : 'Đề xuất')
                        };
                        $crTitle   = !empty($req['title']) ? $req['title'] : ($entityLabel . ' #' . ($req['target_id'] ?? $req['record_id'] ?? $req['id'] ?? 0));
                        $requester = $req['requested_by_name'] ?? $req['maker_name'] ?? 'Giáo viên';
                    ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-warning fs-5 flex-shrink-0">pending_actions</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small" title="<?= e($crTitle) ?>"><?= e($crTitle) ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate"><?= e($requester) ?> · <?= !empty($req['created_at']) ? date('d/m H:i', strtotime($req['created_at'])) : '' ?></p>
                                </div>
                            </div>
                            <a href="<?= url('manager/change-requests/show/' . (int)($req['id'] ?? 0)) ?>" class="btn btn-sm btn-warning rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Duyệt
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-end mt-2">
                    <a href="<?= url('manager/change-requests?status=pending') ?>" class="small fw-bold text-primary text-decoration-none">
                        Xem tất cả <?= count($pendingChangeRequestsList) ?> đề xuất &rarr;
                    </a>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Hiện không có đề xuất nào đang chờ phê duyệt.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 2: Khiếu nại học vụ -->
        <div class="drawer-pane d-none" id="drawer-manager-complaints">
            <?php if (!empty($pendingSupportList)): ?>
                <div class="row g-2">
                    <?php foreach (array_slice($pendingSupportList, 0, 6) as $sr): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-danger fs-5 flex-shrink-0">support_agent</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($sr['title'] ?? 'Khiếu nại / Hỗ trợ') ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate"><?= e($sr['user_name'] ?? 'Học viên') ?> · <?= !empty($sr['created_at']) ? date('d/m H:i', strtotime($sr['created_at'])) : '' ?></p>
                                </div>
                            </div>
                            <a href="<?= url('manager/support?highlight_id=' . (int)$sr['id']) ?>" class="btn btn-sm btn-danger rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Giải quyết
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Không có khiếu nại học vụ nào đang tồn đọng.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 3: Hợp đồng đào tạo -->
        <div class="drawer-pane d-none" id="drawer-manager-contracts">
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
                            <a href="<?= url('manager/contracts/show/' . (int)$ct['id']) ?>" class="btn btn-sm btn-primary rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Ký duyệt
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Không có hợp đồng nháp nào cần ký duyệt.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 4: Kỷ luật điểm danh -->
        <div class="drawer-pane d-none" id="drawer-manager-attendance">
            <?php 
            $attItems = !empty($lateAttendanceSessions) ? $lateAttendanceSessions : ($allAttViolations ?? []);
            if (!empty($attItems)): 
            ?>
                <div class="row g-2">
                    <?php foreach (array_slice($attItems, 0, 6) as $session): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-danger fs-5 flex-shrink-0">timer_off</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($session['class_name'] ?? 'Lớp học') ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate"><?= e($session['teacher_name'] ?? 'Giáo viên') ?> · <?= !empty($session['session_date']) ? date('d/m', strtotime($session['session_date'])) : '' ?></p>
                                </div>
                            </div>
                            <a href="<?= url('manager/attendance/' . (int)($session['class_id'] ?? 0)) ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Nhắc nhở
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Không có ca học vi phạm điểm danh.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 5: Học viên nguy cơ -->
        <div class="drawer-pane d-none" id="drawer-manager-at-risk">
            <?php if (!empty($atRiskStudents)): ?>
                <div class="row g-2">
                    <?php foreach (array_slice($atRiskStudents, 0, 6) as $st): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-danger fs-5 flex-shrink-0">person_alert</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($st['full_name'] ?? $st['name'] ?? 'Học viên') ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate">Lớp: <?= e($st['class_name'] ?? '—') ?> · <?= e($st['risk_reason'] ?? 'Cần can thiệp') ?></p>
                                </div>
                            </div>
                            <a href="<?= url('manager/reports/students?filter=at_risk') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Hồ sơ
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Không có học viên trong diện nguy cơ.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 6: Bài học -->
        <div class="drawer-pane d-none" id="drawer-manager-curriculum">
            <?php if (!empty($contentGaps)): ?>
                <div class="row g-2">
                    <?php foreach (array_slice($contentGaps, 0, 6) as $gap): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-warning fs-5 flex-shrink-0">menu_book</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($gap['class_name'] ?? 'Lớp') ?> - Buổi <?= (int)($gap['session_number'] ?? 0) ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate">GV: <?= e($gap['teacher_name'] ?? 'Chưa phân công') ?></p>
                                </div>
                            </div>
                            <a href="<?= url('manager/courses') ?>" class="btn btn-sm btn-warning rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Bổ sung
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Tất cả buổi học đã có bài học đầy đủ.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 7: Đánh giá chuẩn -->
        <div class="drawer-pane d-none" id="drawer-manager-benchmark">
            <div class="p-2">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                    <span class="fw-bold text-dark">Đối chuẩn chất lượng đào tạo</span>
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Đạt chuẩn: <?= number_format($passRate, 1) ?>%</span>
                </div>
                <p class="text-secondary small mb-3">Đối chuẩn đầu ra theo ngưỡng IELTS 6.5+.</p>
                <a href="<?= url('manager/reports#academicResultsSection') ?>" class="btn btn-sm btn-primary rounded-pill px-3 py-1.5 fw-bold">
                    Xem báo cáo học vụ chi tiết &rarr;
                </a>
            </div>
        </div>
    </div>
</div>






<!-- ═══ BIỂU ĐỒ VẬN HÀNH & PHỔ ĐIỂM (Interactive Analytics) ═══ -->
<div class="row g-4 mb-4">
    <!-- Biểu đồ Tuyển sinh 6 tháng -->
    <div class="col-12 col-lg-8">
        <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="fw-bolder mb-0">Xu hướng Tuyển sinh &amp; Ghi danh mới</h5>
                    <span class="badge bg-light text-muted border fw-normal extra-small">
                        <i class="fa-solid fa-clock-rotate-left me-1"></i>Tháng hiện tại đang cập nhật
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
            <div style="position: relative; height: 260px;">
                <canvas id="enrollmentTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Biểu đồ Phổ điểm Trung tâm -->
    <div class="col-12 col-lg-4">
        <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bolder mb-0">Phổ điểm Trung tâm</h5>
                </div>
                <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 extra-small fw-bold" id="mgrGradeDistTotalBadge">
                    <?= (int)($gradeDist['total'] ?? 0) ?> bài nộp
                </span>
            </div>
            <div style="position: relative; height: 220px;">
                <canvas id="gradeDistChart"></canvas>
            </div>
            <div class="d-flex justify-content-around text-center pt-2 border-top mt-2" style="font-size:0.75rem;">
                <div><span class="d-inline-block rounded-circle me-1" style="width:9px;height:9px;background-color:#10b981;"></span>Giỏi: <strong id="mgrGradeDistExcellent"><?= (int)($gradeDist['excellent'] ?? 0) ?></strong></div>
                <div><span class="d-inline-block rounded-circle me-1" style="width:9px;height:9px;background-color:#16538E;"></span>Khá: <strong id="mgrGradeDistGood"><?= (int)($gradeDist['good'] ?? 0) ?></strong></div>
                <div><span class="d-inline-block rounded-circle me-1" style="width:9px;height:9px;background-color:#f59e0b;"></span>TB: <strong id="mgrGradeDistAverage"><?= (int)($gradeDist['average'] ?? 0) ?></strong></div>
                <div><span class="d-inline-block rounded-circle me-1" style="width:9px;height:9px;background-color:#ef4444;"></span>Yếu: <strong id="mgrGradeDistWeak"><?= (int)($gradeDist['weak'] ?? 0) ?></strong></div>
            </div>
        </div>
    </div>
</div>

<!-- ═══ BẢNG QUẢN LÝ ĐIỀU HÀNH: Xếp hạng Giảng viên & Khảo sát 4 Kỹ năng (Không trùng lặp) ═══ -->
<div class="row g-4 mb-4">
    <!-- Top Giảng viên Xuất Sắc -->
    <div class="col-12 col-lg-8">
        <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-warning-emphasis">workspace_premium</span>
                    <h5 class="fw-bolder mb-0">Xếp hạng Hiệu suất Giảng viên</h5>
                </div>
                <a href="<?= url('manager/reports') ?>" class="small text-decoration-none fw-bold">Xem tất cả &rarr;</a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size:0.875rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start">Giảng viên</th>
                            <th class="text-end">Số lớp phụ trách</th>
                            <th class="text-end">Điểm TB lớp</th>
                            <th class="text-end">Chuyên cần</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($topTeachers, 0, 5) as $t): ?>
                        <tr>
                            <td class="text-start fw-bold text-dark"><?= to_title_case($t['full_name']) ?></td>
                            <td class="text-end text-secondary"><?= (int)$t['active_classes_count'] ?></td>
                            <td class="text-end fw-bold text-success"><?= number_format((float)$t['avg_class_gpa'], 1) ?></td>
                            <td class="text-end">
                                <span class="badge rounded-pill bg-success-subtle text-success px-2 py-1 fw-bold"><?= (int)$t['avg_attendance_rate'] ?>%</span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($topTeachers)): ?>
                        <tr><td colspan="4" class="text-center text-outline py-3">Chưa có dữ liệu xếp hạng giảng viên.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Khảo sát Năng lực 4 Kỹ năng (Quick Glance) -->
    <div class="col-12 col-lg-4">
        <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4 d-flex flex-column justify-content-between" style="background: var(--surface-container-lowest);">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary-custom">psychology</span>
                        <h5 class="fw-bolder mb-0">Khảo sát 4 Kỹ năng</h5>
                    </div>
                    <a href="<?= url('assessments') ?>" class="small text-decoration-none fw-bold">Tất cả &rarr;</a>
                </div>
                <p class="text-outline small mb-3">Điểm chuẩn đối sánh theo kỳ thi thử và đánh giá định kỳ.</p>
                <?php
                $avgL = (float)($assessStats['avg_listening'] ?? 0);
                $avgR = (float)($assessStats['avg_reading'] ?? 0);
                $avgS = (float)($assessStats['avg_speaking'] ?? 0);
                $avgW = (float)($assessStats['avg_writing'] ?? 0);
                ?>
                <div class="d-flex flex-column gap-2 mb-3">
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light extra-small">
                        <span>Listening</span>
                        <strong class="text-dark"><?= $avgL > 0 ? format_ielts_score($avgL) : '—' ?> / 9.0</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light extra-small">
                        <span>Reading</span>
                        <strong class="text-dark"><?= $avgR > 0 ? format_ielts_score($avgR) : '—' ?> / 9.0</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light extra-small">
                        <span>Speaking</span>
                        <strong class="text-dark"><?= $avgS > 0 ? format_ielts_score($avgS) : '—' ?> / 9.0</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light extra-small">
                        <span>Writing</span>
                        <strong class="text-dark"><?= $avgW > 0 ? format_ielts_score($avgW) : '—' ?> / 9.0</strong>
                    </div>
                </div>
            </div>
            <a href="<?= url('manager/reports') ?>#assessmentReportsSection" class="btn btn-outline-primary btn-sm rounded-pill fw-bold w-100">
                Báo cáo học vụ chi tiết &rarr;
            </a>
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

<!-- ═══ CHART.JS SCRIPTS ═══ -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // 1. Enrollment Trend Chart
    const trendCtx = document.getElementById('enrollmentTrendChart');
    let enrollmentChart = null;
    let gradeDistChartInstance = null;
    const allTrends = <?= json_encode($allTrends ?? []) ?>;
    const allGradeDist = <?= json_encode($allGradeDist ?? []) ?>;

    window.switchChartRange = function(months, btn) {
        if (btn && btn.parentElement) {
            btn.parentElement.querySelectorAll('button').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }
        // 1. Cập nhật biểu đồ Tuyển sinh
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

        // 2. Cập nhật biểu đồ Phổ điểm Trung tâm & số liệu thống kê
        if (gradeDistChartInstance && allGradeDist && allGradeDist[months]) {
            const gd = allGradeDist[months];
            gradeDistChartInstance.data.datasets[0].data = [
                gd.excellent || 0,
                gd.good || 0,
                gd.average || 0,
                gd.weak || 0
            ];
            gradeDistChartInstance.update();

            const elTotal = document.getElementById('mgrGradeDistTotalBadge');
            if (elTotal) elTotal.textContent = (gd.total || 0) + ' bài nộp';
            const elExc = document.getElementById('mgrGradeDistExcellent');
            if (elExc) elExc.textContent = gd.excellent || 0;
            const elGood = document.getElementById('mgrGradeDistGood');
            if (elGood) elGood.textContent = gd.good || 0;
            const elAvg = document.getElementById('mgrGradeDistAverage');
            if (elAvg) elAvg.textContent = gd.average || 0;
            const elWeak = document.getElementById('mgrGradeDistWeak');
            if (elWeak) elWeak.textContent = gd.weak || 0;
        }
    };

    if (trendCtx) {
        const currentRange = <?= (int)($chartRange ?? 6) ?>;
        const initialTrend = allTrends[currentRange] || <?= json_encode($trend ?? ['labels' => [], 'values' => []]) ?>;
        let labels = [];
        let data = [];
        if (Array.isArray(initialTrend)) {
            labels = initialTrend.map(item => item.month || item.label || '');
            data = initialTrend.map(item => item.count || item.total || item.value || 0);
        } else if (initialTrend && typeof initialTrend === 'object') {
            labels = initialTrend.labels || [];
            data = initialTrend.values || [];
        }

        enrollmentChart = new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: labels.length ? labels : ['T-5', 'T-4', 'T-3', 'T-2', 'T-1', 'Tháng này'],
                datasets: [{
                    label: 'Học viên đăng ký mới',
                    data: data.length ? data : [0, 0, 0, 0, 0, 0],
                    borderColor: '#16538E',
                    backgroundColor: 'rgba(22, 83, 142, 0.12)',
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#16538E',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    borderWidth: 2.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#f8fafc',
                        bodyColor: '#f8fafc',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.parsed.y + ' học viên đăng ký mới';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        suggestedMax: 50,
                        ticks: {
                            precision: 0,
                            stepSize: 25
                        }
                    }
                }
            }
        });
    }

    // 2. Grade Distribution Chart
    const gradeCtx = document.getElementById('gradeDistChart');
    if (gradeCtx) {
        const gradeStats = <?= json_encode($managerData['grade_distribution'] ?? ['excellent' => 0, 'good' => 0, 'average' => 0, 'weak' => 0]) ?>;
        gradeDistChartInstance = new Chart(gradeCtx, {
            type: 'doughnut',
            data: {
                labels: ['Giỏi (8-10)', 'Khá (6.5-7.9)', 'Trung bình (5-6.4)', 'Yếu (<5)'],
                datasets: [{
                    data: [
                        gradeStats.excellent || 0,
                        gradeStats.good || 0,
                        gradeStats.average || 0,
                        gradeStats.weak || 0
                    ],
                    backgroundColor: ['#10b981', '#16538E', '#f59e0b', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

    window.addEventListener('siteThemeChanged', function() {
        const freshStyles = getComputedStyle(document.body);
        const newOutline = freshStyles.getPropertyValue('--outline').trim() || '#888888';
        const newGrid = freshStyles.getPropertyValue('--outline-variant').trim() || 'rgba(0,0,0,0.06)';

        const chart1 = Chart.getChart(trendCtx);
        if (chart1) {
            if (chart1.options.scales?.y?.ticks) chart1.options.scales.y.ticks.color = newOutline;
            if (chart1.options.scales?.y?.grid) chart1.options.scales.y.grid.color = newGrid;
            if (chart1.options.scales?.x?.ticks) chart1.options.scales.x.ticks.color = newOutline;
            chart1.update();
        }
        const chart2 = Chart.getChart(gradeCtx);
        if (chart2) {
            chart2.update();
        }
    });
});
</script>
