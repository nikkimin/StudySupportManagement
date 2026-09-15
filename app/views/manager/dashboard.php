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
$changeRequestsCount = (int) ($managerData['pending_change_requests_count'] ?? 0);
if ($changeRequestsCount === 0 && class_exists('ChangeRequestModel')) {
    try {
        $changeRequestsCount = (new ChangeRequestModel())->countPending();
    } catch (\Throwable $e) {}
}
$pendingChangeRequestsList = $managerData['pending_change_requests_list'] ?? [];
$pendingSupportList = $managerData['pending_support_list'] ?? [];
$pendingContractsList = $managerData['pending_contracts_list'] ?? [];
$pendingEnrollmentsList = $managerData['pending_enrollments_list'] ?? [];
$notRecordedSessions = $compliance['not_recorded'] ?? [];
$lateRecordedSessions = $compliance['late_recorded'] ?? [];
$contentGapSessions = $compliance['content_gaps'] ?? [];
$cntContentGaps = count($contentGapSessions);
$atRiskCount = count($atRisk);
$totalActionItems = $changeRequestsCount + $contractsCount + $supportCount + ($lateCount + $unrecordedCount) + $atRiskCount + $cntContentGaps;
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
                        'today'  => 'Hôm nay (' . date('d/m/Y') . ')',
                        'week'   => 'Tuần này',
                        'month'  => 'Tháng này (' . date('m/Y') . ')',
                        'custom' => (!empty($filters['start_date']) && !empty($filters['end_date']) ? ('Từ ngày ' . date('d/m/Y', strtotime($filters['start_date'])) . ' đến ' . date('d/m/Y', strtotime($filters['end_date']))) : 'Tùy chỉnh ngày'),
                        default  => 'Toàn thời gian (Lũy kế đến ngày ' . date('d/m/Y') . ')'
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

<!-- ═══ EXECUTIVE HEADER AREA ═══ -->
<div class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
        <div>
            <h1 class="fs-4 fw-bolder mb-1 text-on-surface">Bảng Điều Hành Quản Trị &amp; Học Vụ</h1>
            <?php
            $vietnameseDays = [
                1 => 'Thứ Hai', 2 => 'Thứ Ba', 3 => 'Thứ Tư',
                4 => 'Thứ Năm', 5 => 'Thứ Sáu', 6 => 'Thứ Bảy', 7 => 'Chủ Nhật'
            ];
            $dayOfWeek = $vietnameseDays[(int)date('N')] ?? 'Hôm nay';
            $todayFormatted = $dayOfWeek . ', ' . date('d/m/Y');
            ?>
            <p class="text-outline mb-0 small">
                Xin chào, <strong class="text-on-surface"><?= e($currentUser['full_name'] ?? 'Quản lý') ?></strong> • <?= $todayFormatted ?>
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap w-100 w-lg-auto justify-content-lg-end no-print">
            <!-- Compact Quick Date Filter Dropdown -->
            <form method="GET" action="<?= url('manager/dashboard') ?>" class="d-flex align-items-center gap-1.5 m-0" id="managerHeaderDateFilterForm">
                <?php foreach ($_GET as $key => $val): ?>
                    <?php if (!in_array($key, ['date_preset', 'specific_date', 'start_date', 'end_date'])): ?>
                        <input type="hidden" name="<?= e($key) ?>" value="<?= e((string)$val) ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
                
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-surface-container-high border-0 rounded-start-pill text-outline px-2.5">
                        <span class="material-symbols-outlined fs-6 text-primary">calendar_month</span>
                    </span>
                    <select name="date_preset" id="managerHeaderDateSelect" class="form-select form-select-sm bg-surface-container-high border-0 fw-semibold rounded-end-pill px-2.5" style="max-width: 170px; font-size: 0.8rem;" onchange="this.form.submit()">
                        <option value="" <?= empty($preset) ? 'selected' : '' ?>>Toàn bộ thời gian</option>
                        <option value="today" <?= $preset === 'today' ? 'selected' : '' ?>>Hôm nay</option>
                        <option value="week" <?= $preset === 'week' ? 'selected' : '' ?>>Tuần này</option>
                        <option value="month" <?= $preset === 'month' ? 'selected' : '' ?>>Tháng này</option>
                        <option value="3months" <?= $preset === '3months' ? 'selected' : '' ?>>3 tháng qua (Quý)</option>
                        <option value="year" <?= $preset === 'year' ? 'selected' : '' ?>>Năm nay (<?= date('Y') ?>)</option>
                    </select>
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
            </form>

            <div class="vr mx-1 d-none d-sm-block" style="height: 24px; opacity: 0.15;"></div>

            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1 shadow-xs" onclick="window.print()" title="In hoặc xuất PDF toàn bộ báo cáo">
                <span class="material-symbols-outlined fs-6">print</span>
                <span class="d-none d-sm-inline">In / Xuất PDF</span>
            </button>
            <a href="<?= url('manager/change-requests') ?>" class="btn btn-primary btn-sm rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1.5 shadow-xs">
                <span class="material-symbols-outlined fs-6">rule</span>
                <span>Hàng đợi duyệt</span>
                <?php if ($changeRequestsCount > 0): ?>
                    <span class="badge bg-danger rounded-pill ms-1" style="font-size: 0.7rem;"><?= $changeRequestsCount ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>
</div>

<!-- ═══ UNIFIED EXECUTIVE KPI ROW (6 BENTO CARDS) ═══ -->
<div class="row g-3 mb-4" id="managerUnifiedBentoRow">
    <div class="col-12 col-sm-6 col-xl-2" id="bento-manager-students">
        <a href="<?= url('manager/students') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 hover-elevate transition-all" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-outline text-uppercase fw-bold" style="font-size: .68rem; letter-spacing: .05em;">Học viên</div>
                        <h4 class="fw-extrabold mb-0 mt-1 text-primary"><?= number_format($totalStudents) ?></h4>
                    </div>
                    <span class="material-symbols-outlined fs-5 text-primary">school</span>
                </div>
                <div class="small text-outline mb-1">Tuyển mới: +<?= $newStudents ?></div>
                <svg width="100%" height="28" viewBox="0 0 120 28" fill="none" class="w-100" role="img" aria-label="Xu hướng tuyển sinh, tuyển mới tháng này: +<?= $newStudents ?> học viên" title="Xu hướng tuyển sinh, tuyển mới tháng này: +<?= $newStudents ?> học viên">
                    <path d="M2 18Q22 16 35 12T62 15T86 9T118 5" stroke="#2563eb" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                </svg>
            </div>
        </a>
    </div>

    <div class="col-12 col-sm-6 col-xl-2" id="bento-manager-evaluation">
        <a href="<?= url('manager/reports') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 hover-elevate transition-all" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-outline text-uppercase fw-bold" style="font-size: .68rem; letter-spacing: .05em;">Đánh giá</div>
                        <h4 class="fw-extrabold mb-0 mt-1 text-success"><?= number_format($passRate, 1) ?>%</h4>
                    </div>
                    <span class="material-symbols-outlined fs-5 text-success">verified</span>
                </div>
                <div class="small text-outline mb-1">Đạt chuẩn</div>
                <div class="progress" style="height: 6px; border-radius: 999px;">
                    <div class="progress-bar bg-success" style="width: <?= min(100, $passRate) ?>%" title="Tỷ lệ đánh giá đạt chuẩn: <?= number_format($passRate, 1) ?>%" aria-label="Tỷ lệ đánh giá đạt chuẩn: <?= number_format($passRate, 1) ?>%"></div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-12 col-sm-6 col-xl-2" id="bento-manager-attendance">
        <a href="<?= url('manager/reports/compliance') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 hover-elevate transition-all" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-outline text-uppercase fw-bold" style="font-size: .68rem; letter-spacing: .05em;">Điểm danh</div>
                        <h4 class="fw-extrabold mb-0 mt-1 text-primary"><?= number_format($attendanceRate, 1) ?>%</h4>
                    </div>
                    <span class="material-symbols-outlined fs-5 text-primary">event_busy</span>
                </div>
                <div class="small text-outline mb-1">Chuyên cần trung bình</div>
                <div class="progress" style="height: 6px; border-radius: 999px;">
                    <div class="progress-bar bg-primary" style="width: <?= min(100, $attendanceRate) ?>%" title="Tỷ lệ chuyên cần trung bình: <?= number_format($attendanceRate, 1) ?>%" aria-label="Tỷ lệ chuyên cần trung bình: <?= number_format($attendanceRate, 1) ?>%"></div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-12 col-sm-6 col-xl-2" id="bento-manager-lessons">
        <a href="<?= url('manager/reports/compliance#contentGapSection') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 hover-elevate transition-all" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-outline text-uppercase fw-bold" style="font-size: .68rem; letter-spacing: .05em;">Bài học</div>
                        <h4 class="fw-extrabold mb-0 mt-1 text-warning"><?= $cntContentGaps ?></h4>
                    </div>
                    <span class="material-symbols-outlined fs-5 text-warning">menu_book</span>
                </div>
                <div class="small text-outline mb-2">Bài chưa cập nhật</div>
                <div class="d-flex gap-1 align-items-end" style="height: 30px;" role="img" aria-label="Số bài học chưa cập nhật: <?= $cntContentGaps ?>" title="Số bài học chưa cập nhật: <?= $cntContentGaps ?>">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <span class="flex-grow-1 rounded-top" style="height: <?= 10 + (($i + 1) * 4) ?>px; background: <?= $i % 2 === 0 ? '#f59e0b' : '#fbbf24' ?>;"></span>
                    <?php endfor; ?>
                </div>
            </div>
        </a>
    </div>

    <div class="col-12 col-sm-6 col-xl-2" id="bento-manager-approval">
        <a href="<?= url('manager/change-requests') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 hover-elevate transition-all" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-outline text-uppercase fw-bold" style="font-size: .68rem; letter-spacing: .05em;">Phê duyệt</div>
                        <h4 class="fw-extrabold mb-0 mt-1 text-warning-emphasis"><?= $changeRequestsCount ?></h4>
                    </div>
                    <span class="material-symbols-outlined fs-5 text-warning">pending_actions</span>
                </div>
                <div class="small text-outline">Yêu cầu cần xử lý</div>
                <div class="progress mt-2" style="height: 6px; border-radius: 999px;">
                    <div class="progress-bar bg-warning" style="width: <?= min(100, ($changeRequestsCount * 25)) ?>%" title="Yêu cầu phê duyệt cần xử lý: <?= $changeRequestsCount ?>" aria-label="Yêu cầu phê duyệt cần xử lý: <?= $changeRequestsCount ?>"></div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-12 col-sm-6 col-xl-2" id="bento-manager-complaints">
        <a href="<?= url('manager/support') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 hover-elevate transition-all" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-outline text-uppercase fw-bold" style="font-size: .68rem; letter-spacing: .05em;">Khiếu nại</div>
                        <h4 class="fw-extrabold mb-0 mt-1 text-secondary"><?= $supportCount + $contractsCount ?></h4>
                    </div>
                    <span class="material-symbols-outlined fs-5 text-secondary">description</span>
                </div>
                <div class="small text-outline">Khiếu nại / hợp đồng</div>
                <div class="progress mt-2" style="height: 6px; border-radius: 999px;">
                    <div class="progress-bar bg-secondary" style="width: <?= min(100, (($supportCount + $contractsCount) * 20)) ?>%" title="Khiếu nại và hợp đồng cần xử lý: <?= $supportCount + $contractsCount ?>" aria-label="Khiếu nại và hợp đồng cần xử lý: <?= $supportCount + $contractsCount ?>"></div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- ═══ SMART EXECUTIVE ACTION CENTER (Trung tâm Xử lý Khẩn cấp & Cần Phê duyệt) ═══ -->
<div class="card-custom border-0 shadow-sm rounded-4 overflow-hidden mb-4" id="managerActionCenter" 
     style="background: linear-gradient(135deg, var(--surface-container-lowest) 0%, var(--surface-container-low) 100%); border-left: 5px solid <?= $totalActionItems > 0 ? '#DC2626' : '#059669' ?> !important;">
    <div class="p-3">
        <!-- Compact Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 <?= $totalActionItems > 0 ? 'bg-danger-subtle text-danger pulse-badge' : 'bg-success-subtle text-success' ?>" style="width: 44px; height: 44px;">
                    <span class="material-symbols-outlined fs-4"><?= $totalActionItems > 0 ? 'crisis_alert' : 'task_alt' ?></span>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h5 class="fw-bolder mb-0 text-dark">Trung tâm Điều hành & Phê duyệt Thẩm quyền Giám đốc</h5>
                        <span class="badge <?= $totalActionItems > 0 ? 'bg-danger' : 'bg-success' ?> rounded-pill px-3 py-1 small fw-bold">
                            <?= $totalActionItems > 0 ? $totalActionItems . ' thẩm quyền cần xử lý ngay' : 'Hệ thống vận hành tối ưu' ?>
                        </span>
                    </div>
                    <p class="text-outline small mb-0 mt-1">
                        <?= $totalActionItems > 0 
                            ? 'Ưu tiên giám sát 6 thẩm quyền: 1. Chờ duyệt đề xuất, 2. Học viên nguy cơ cao, 3. Bài học chưa cập nhật, 4. Kỷ luật điểm danh, 5. Đơn khiếu nại học vụ, 6. Hợp đồng chờ ký.' 
                            : 'Không có vi phạm kỷ luật điểm danh hay thiếu bài học, mọi đề xuất phê duyệt và hợp đồng đã được xử lý!' ?>
                    </p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap flex-shrink-0 no-print">
                <?php if ($totalActionItems > 0): ?>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1 shadow-xs" 
                            id="btnToggleAlertDetails" onclick="toggleAlertDetails()">
                        <span class="material-symbols-outlined fs-6" id="iconAlertToggle">unfold_more</span>
                        <span id="textAlertToggle">Chi tiết</span>
                    </button>
                <?php endif; ?>
                <a href="<?= url('manager/reports/compliance#attendanceComplianceSection') ?>" class="btn btn-light btn-sm rounded-pill px-3 fw-bold border d-inline-flex align-items-center gap-1 text-dark">
                    <span class="material-symbols-outlined fs-6 text-danger">fact_check</span>
                    <span>Báo cáo Tuân thủ</span>
                </a>
                <a href="<?= url('manager/change-requests') ?>" class="btn btn-light btn-sm rounded-pill px-3 fw-bold border d-inline-flex align-items-center gap-1 text-dark">
                    <span class="material-symbols-outlined fs-6 text-warning">pending_actions</span>
                    <span>Phê duyệt</span>
                </a>
            </div>
        </div>

        <!-- 6 Compact Executive Status Cards (Reordered by Priority) -->
        <div class="row g-2 mt-3 pt-3 border-top" id="actionCenterCards" style="border-color: rgba(0,0,0,0.06) !important;">
            <!-- 1. Chờ duyệt (Ưu tiên #1) -->
            <div class="col-6 col-md-4 col-xl-2">
                <div class="action-card-tab p-2 px-2.5 rounded-3 border h-100 <?= $changeRequestsCount > 0 ? 'border-warning-subtle bg-warning-subtle bg-opacity-25 active-card' : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-approvals" data-target-tab="tab-approvals" data-bento-target="bento-manager-approval" onclick="openAlertTab('tab-approvals')" role="button" title="Yêu cầu phê duyệt thay đổi">
                    <div class="d-flex align-items-center justify-content-between gap-1.5">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $changeRequestsCount > 0 ? 'text-warning-emphasis' : 'text-success' ?> fs-5 flex-shrink-0"><?= $changeRequestsCount > 0 ? 'pending_actions' : 'check_circle' ?></span>
                            <div class="overflow-hidden">
                                <div class="fw-bold <?= $changeRequestsCount > 0 ? 'text-warning-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.82rem; line-height: 1.25;">Chờ duyệt</div>
                                <div class="<?= $changeRequestsCount > 0 ? 'text-warning-emphasis' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.7rem; line-height: 1.25;">Đề xuất mới</div>
                            </div>
                        </div>
                        <span class="badge <?= $changeRequestsCount > 0 ? 'bg-warning text-dark' : 'bg-success text-white' ?> flex-shrink-0" style="min-width: 22px; height: 22px; padding: 0 6px; display: inline-flex; align-items: center; justify-content: center; border-radius: 9999px; font-size: 0.72rem; font-weight: 800; line-height: 1;"><?= $changeRequestsCount ?></span>
                    </div>
                </div>
            </div>

            <!-- 2. Học viên nguy cơ cao (Ưu tiên #2) -->
            <div class="col-6 col-md-4 col-xl-2">
                <div class="action-card-tab p-2 px-2.5 rounded-3 border h-100 <?= $atRiskCount > 0 ? 'border-danger-subtle bg-danger-subtle bg-opacity-20' : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-at-risk" data-target-tab="tab-at-risk" data-bento-target="bento-manager-students" onclick="openAlertTab('tab-at-risk')" role="button" title="Học viên nguy cơ cao: Dưới chuẩn cần can thiệp">
                    <div class="d-flex align-items-center justify-content-between gap-1.5">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $atRiskCount > 0 ? 'text-danger pulse-badge' : 'text-success' ?> fs-5 flex-shrink-0"><?= $atRiskCount > 0 ? 'warning' : 'check_circle' ?></span>
                            <div class="overflow-hidden">
                                <div class="fw-bold <?= $atRiskCount > 0 ? 'text-danger-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.82rem; line-height: 1.25;">Học viên</div>
                                <div class="<?= $atRiskCount > 0 ? 'text-danger' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.7rem; line-height: 1.25;">Nguy cơ cao</div>
                            </div>
                        </div>
                        <span class="badge <?= $atRiskCount > 0 ? 'bg-danger text-white' : 'bg-success text-white' ?> flex-shrink-0 <?= $atRiskCount > 0 ? 'pulse-badge' : '' ?>" style="min-width: 22px; height: 22px; padding: 0 6px; display: inline-flex; align-items: center; justify-content: center; border-radius: 9999px; font-size: 0.72rem; font-weight: 800; line-height: 1;"><?= $atRiskCount ?></span>
                    </div>
                </div>
            </div>

            <!-- 3. Bài học chưa cập nhật (Ưu tiên #3) -->
            <div class="col-6 col-md-4 col-xl-2">
                <div class="action-card-tab p-2 px-2.5 rounded-3 border h-100 <?= $cntContentGaps > 0 ? 'border-warning-subtle bg-warning-subtle bg-opacity-25' : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-content-gaps" data-target-tab="tab-content-gaps" data-bento-target="bento-manager-lessons" onclick="openAlertTab('tab-content-gaps')" role="button" title="Cảnh báo bài học chưa cập nhật: Chưa soạn giáo án">
                    <div class="d-flex align-items-center justify-content-between gap-1.5">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $cntContentGaps > 0 ? 'text-warning-emphasis' : 'text-success' ?> fs-5 flex-shrink-0"><?= $cntContentGaps > 0 ? 'menu_book' : 'check_circle' ?></span>
                            <div class="overflow-hidden">
                                <div class="fw-bold <?= $cntContentGaps > 0 ? 'text-warning-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.82rem; line-height: 1.25;">Bài học</div>
                                <div class="<?= $cntContentGaps > 0 ? 'text-warning-emphasis' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.7rem; line-height: 1.25;">Chưa cập nhật</div>
                            </div>
                        </div>
                        <span class="badge <?= $cntContentGaps > 0 ? 'bg-warning text-dark' : 'bg-success text-white' ?> flex-shrink-0" style="min-width: 22px; height: 22px; padding: 0 6px; display: inline-flex; align-items: center; justify-content: center; border-radius: 9999px; font-size: 0.72rem; font-weight: 800; line-height: 1;"><?= $cntContentGaps ?></span>
                    </div>
                </div>
            </div>

            <!-- 4. Kỷ luật điểm danh (Ưu tiên #4) -->
            <?php $cntAttendanceViolations = $lateCount + $unrecordedCount; ?>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="action-card-tab p-2 px-2.5 rounded-3 border h-100 <?= $cntAttendanceViolations > 0 ? 'border-danger-subtle bg-danger-subtle bg-opacity-20' : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-late-recorded" data-target-tab="tab-late-recorded" data-bento-target="bento-manager-attendance" onclick="openAlertTab('tab-late-recorded')" role="button" title="Vi phạm kỷ luật điểm danh: Quá hạn quy định">
                    <div class="d-flex align-items-center justify-content-between gap-1.5">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $cntAttendanceViolations > 0 ? 'text-danger' : 'text-success' ?> fs-5 flex-shrink-0"><?= $cntAttendanceViolations > 0 ? 'event_busy' : 'check_circle' ?></span>
                            <div class="overflow-hidden">
                                <div class="fw-bold <?= $cntAttendanceViolations > 0 ? 'text-danger-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.82rem; line-height: 1.25;">Kỷ luật</div>
                                <div class="<?= $cntAttendanceViolations > 0 ? 'text-danger' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.7rem; line-height: 1.25;">Điểm danh</div>
                            </div>
                        </div>
                        <span class="badge <?= $cntAttendanceViolations > 0 ? 'bg-danger text-white' : 'bg-success text-white' ?> flex-shrink-0" style="min-width: 22px; height: 22px; padding: 0 6px; display: inline-flex; align-items: center; justify-content: center; border-radius: 9999px; font-size: 0.72rem; font-weight: 800; line-height: 1;"><?= $cntAttendanceViolations ?></span>
                    </div>
                </div>
            </div>

            <!-- 5. Đơn khiếu nại học vụ (Ưu tiên #5) -->
            <div class="col-6 col-md-4 col-xl-2">
                <div class="action-card-tab p-2 px-2.5 rounded-3 border h-100 <?= $supportCount > 0 ? 'border-info-subtle bg-info-subtle bg-opacity-25' : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-support" data-target-tab="tab-support" data-bento-target="bento-manager-complaints" onclick="openAlertTab('tab-support')" role="button" title="Đơn khiếu nại & hỗ trợ học vụ cần xử lý">
                    <div class="d-flex align-items-center justify-content-between gap-1.5">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $supportCount > 0 ? 'text-info-emphasis' : 'text-success' ?> fs-5 flex-shrink-0"><?= $supportCount > 0 ? 'support_agent' : 'check_circle' ?></span>
                            <div class="overflow-hidden">
                                <div class="fw-bold <?= $supportCount > 0 ? 'text-info-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.82rem; line-height: 1.25;">Khiếu nại</div>
                                <div class="<?= $supportCount > 0 ? 'text-info-emphasis' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.7rem; line-height: 1.25;">Cần xử lý</div>
                            </div>
                        </div>
                        <span class="badge <?= $supportCount > 0 ? 'bg-info text-dark' : 'bg-success text-white' ?> flex-shrink-0" style="min-width: 22px; height: 22px; padding: 0 6px; display: inline-flex; align-items: center; justify-content: center; border-radius: 9999px; font-size: 0.72rem; font-weight: 800; line-height: 1;"><?= $supportCount ?></span>
                    </div>
                </div>
            </div>

            <!-- 6. Hợp đồng chờ ký (Ưu tiên #6) -->
            <div class="col-6 col-md-4 col-xl-2">
                <div class="action-card-tab p-2 px-2.5 rounded-3 border h-100 <?= $contractsCount > 0 ? 'border-secondary-subtle bg-secondary-subtle bg-opacity-25' : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-contracts" data-target-tab="tab-contracts" data-bento-target="bento-manager-complaints" onclick="openAlertTab('tab-contracts')" role="button" title="Hợp đồng đào tạo chờ ký duyệt">
                    <div class="d-flex align-items-center justify-content-between gap-1.5">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $contractsCount > 0 ? 'text-secondary-emphasis' : 'text-success' ?> fs-5 flex-shrink-0"><?= $contractsCount > 0 ? 'draw' : 'check_circle' ?></span>
                            <div class="overflow-hidden">
                                <div class="fw-bold <?= $contractsCount > 0 ? 'text-secondary-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.82rem; line-height: 1.25;">Hợp đồng</div>
                                <div class="<?= $contractsCount > 0 ? 'text-secondary-emphasis' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.7rem; line-height: 1.25;">Chờ ký duyệt</div>
                            </div>
                        </div>
                        <span class="badge <?= $contractsCount > 0 ? 'bg-secondary text-white' : 'bg-success text-white' ?> flex-shrink-0" style="min-width: 22px; height: 22px; padding: 0 6px; display: inline-flex; align-items: center; justify-content: center; border-radius: 9999px; font-size: 0.72rem; font-weight: 800; line-height: 1;"><?= $contractsCount ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Collapsible Details Section -->
        <?php if ($totalActionItems > 0): ?>
        <div class="collapse mt-3 pt-3 border-top" id="alertDetailsCollapse" style="border-color: rgba(0,0,0,0.06) !important;">
            <!-- Tab Content Panes -->
            <div class="tab-content" id="alertTabsContent">
                <!-- 1. Yêu cầu phê duyệt Tab (Ưu tiên #1) -->
                <div class="tab-pane fade show active" id="tab-approvals" role="tabpanel">
                    <?php if (!empty($pendingChangeRequestsList)): ?>
                        <div class="row g-2">
                            <?php foreach ($pendingChangeRequestsList as $req): ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="p-2.5 px-3 rounded-3 border border-warning-subtle d-flex align-items-center justify-content-between shadow-xs" style="background: var(--surface-container-lowest);">
                                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 bg-warning-subtle text-warning-emphasis" style="width:36px;height:36px;">
                                            <span class="material-symbols-outlined" style="font-size:1.1rem;">pending_actions</span>
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="mb-0 fw-bold text-on-surface text-truncate small"><?= e($req['title'] ?? 'Yêu cầu thay đổi') ?></p>
                                            <p class="mb-0 text-outline extra-small text-truncate" style="font-size:0.75rem;">
                                                <?= e($req['requested_by_name'] ?? 'Admin') ?> · <span class="badge bg-secondary-subtle text-secondary-emphasis"><?= e($req['entity_type'] ?? '') ?></span>
                                            </p>
                                        </div>
                                    </div>
                                    <a href="<?= url('manager/change-requests/show/' . (int)$req['id'] . '?highlight=review_note_box') ?>" class="btn btn-warning text-dark btn-sm rounded-pill px-2.5 py-1 extra-small fw-bold ms-2 flex-shrink-0" style="font-size:0.75rem;">
                                        Xem & Duyệt
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Không có yêu cầu phê duyệt thay đổi nào đang chờ.</p>
                    <?php endif; ?>
                </div>

                <!-- 2. Học viên nguy cơ cao Tab (Ưu tiên #2) -->
                <div class="tab-pane fade" id="tab-at-risk" role="tabpanel">
                    <?php if (!empty($atRisk)): ?>
                        <div class="row g-2">
                            <?php foreach ($atRisk as $st): 
                                $attRate = (float)($st['attendance_rate'] ?? 100);
                                $gpa = (float)($st['gpa'] ?? 0);
                            ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="p-2.5 px-3 rounded-3 border border-danger-subtle bg-white d-flex flex-column justify-content-between shadow-xs h-100">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-1.5">
                                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 bg-danger-subtle text-danger fw-bold" style="width:34px;height:34px;font-size:0.8rem;">
                                                    <?= mb_substr($st['full_name'] ?? 'U', 0, 1) ?>
                                                </div>
                                                <div class="text-truncate">
                                                    <div class="fw-bold text-dark text-truncate small"><?= e($st['full_name'] ?? 'Học viên') ?></div>
                                                    <div class="text-muted extra-small text-truncate" style="font-size:0.7rem;"><?= e($st['email'] ?? $st['phone'] ?? '') ?></div>
                                                </div>
                                            </div>
                                            <span class="badge bg-danger rounded-pill fw-bold extra-small flex-shrink-0">Nguy cơ</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-3 my-2 p-2 rounded-2 bg-light">
                                            <div>
                                                <span class="text-muted extra-small d-block" style="font-size:0.68rem;">Chuyên cần:</span>
                                                <strong class="<?= $attRate < 75 ? 'text-danger fw-bolder' : 'text-success' ?>" style="font-size:0.85rem;"><?= $attRate ?>%</strong>
                                            </div>
                                            <div class="vr"></div>
                                            <div>
                                                <span class="text-muted extra-small d-block" style="font-size:0.68rem;">Điểm TB (GPA):</span>
                                                <strong class="<?= ($gpa > 0 && $gpa < 5.0) ? 'text-danger fw-bolder' : 'text-primary' ?>" style="font-size:0.85rem;"><?= $gpa > 0 ? $gpa : 'N/A' ?></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-end gap-2 pt-2 border-top" style="border-color: rgba(0,0,0,0.06) !important;">
                                        <a href="<?= url('manager/reports/students?highlight_id=' . (int)($st['id'] ?? 0)) ?>" class="btn btn-outline-danger btn-sm rounded-pill px-2.5 py-1 extra-small fw-bold">
                                            Hồ sơ học vụ
                                        </a>
                                        <a href="<?= url('manager/users/students?highlight_id=' . (int)($st['id'] ?? 0)) ?>" class="btn btn-danger btn-sm rounded-pill px-2.5 py-1 extra-small fw-bold text-white">
                                            Can thiệp ngay
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Không có học viên nào thuộc diện nguy cơ cao (Chuyên cần &lt; 75% hoặc GPA &lt; 5.0).</p>
                    <?php endif; ?>
                </div>

                <!-- 3. Cảnh báo bài học chưa cập nhật Tab (Ưu tiên #3) -->
                <div class="tab-pane fade" id="tab-content-gaps" role="tabpanel">
                    <?php if (!empty($contentGapSessions)): ?>
                        <div class="row g-2">
                            <?php foreach ($contentGapSessions as $gap): 
                                $gapLessonId = (int)($gap['lesson_id'] ?? 0);
                                $gapClassId = (int)($gap['class_id'] ?? 0);
                                $gapDate = !empty($gap['lesson_date']) ? date('d/m', strtotime($gap['lesson_date'])) : '';
                                $daysUntil = (int)($gap['days_until'] ?? 0);
                                $urgencyBadge = $daysUntil <= 1 
                                    ? '<span class="badge bg-danger text-white">Khẩn: ' . ($daysUntil === 0 ? 'Hôm nay' : 'Ngày mai') . '</span>' 
                                    : '<span class="badge bg-warning text-dark">Còn ' . $daysUntil . ' ngày</span>';
                            ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="p-3 rounded-3 border border-warning-subtle d-flex flex-column justify-content-between shadow-xs h-100" style="background: var(--surface-container-lowest);">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                                <div class="rounded-3 d-flex flex-column align-items-center justify-content-center bg-warning-subtle text-warning-emphasis fw-bold flex-shrink-0" style="width:38px;height:38px;font-size:0.7rem;line-height:1.2;">
                                                    <span><?= $gapDate ?></span>
                                                </div>
                                                <div class="overflow-hidden">
                                                    <h6 class="mb-0 fw-bold text-dark text-truncate small"><?= e($gap['class_name'] ?? '') ?></h6>
                                                    <div class="text-outline extra-small text-truncate"><?= e($gap['lesson_title'] ?: 'Chưa đặt tiêu đề') ?></div>
                                                </div>
                                            </div>
                                            <?= $urgencyBadge ?>
                                        </div>

                                        <div class="p-2 rounded-2 bg-light border mb-2" style="font-size:0.75rem;">
                                            <div class="d-flex justify-content-between text-secondary mb-1">
                                                <span>Giảng viên:</span>
                                                <strong class="text-dark"><?= e($gap['teacher_name'] ?? 'Chưa phân công') ?></strong>
                                            </div>
                                            <div class="text-warning-emphasis fw-medium">
                                                <i class="fa-solid fa-circle-exclamation me-1"></i>Chưa soạn nội dung bài học &amp; chưa gắn tài liệu
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: rgba(0,0,0,0.06) !important;">
                                        <a href="<?= url('manager/reports/compliance#contentGapsSection') ?>" class="text-decoration-none text-muted extra-small">
                                            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">fact_check</span> Xem báo cáo
                                        </a>
                                        <a href="<?= url('manager/classes/' . $gapClassId . '?tab=lessons#lesson-' . $gapLessonId) ?>" 
                                            class="btn btn-warning text-dark btn-sm rounded-pill px-3 py-1 extra-small fw-bold d-inline-flex align-items-center gap-1 shadow-xs">
                                            <span class="material-symbols-outlined" style="font-size:0.9rem;">visibility</span>
                                            <span>Xem bài học</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Tất cả các buổi học trong 7 ngày tới đều đã được cập nhật bài học đầy đủ.</p>
                    <?php endif; ?>
                </div>

                <!-- 4. Vi phạm kỷ luật điểm danh Tab (Ưu tiên #4) -->
                <div class="tab-pane fade" id="tab-late-recorded" role="tabpanel">
                    <?php 
                    $allAttViolations = array_merge($notRecordedSessions, $lateRecordedSessions);
                    if (!empty($allAttViolations)): 
                    ?>
                        <div class="row g-2">
                            <?php foreach ($allAttViolations as $ses): 
                                $isNotRec = (int)($ses['attendance_count'] ?? 0) === 0;
                                $classId = (int)($ses['class_id'] ?? 0);
                                $sessionId = (int)($ses['session_id'] ?? 0);
                                $shiftInfo = !empty($ses['session_start_time']) ? substr($ses['session_start_time'], 0, 5) . ($ses['session_end_time'] ? ' - ' . substr($ses['session_end_time'], 0, 5) : '') : '';
                                $roomRaw = trim($ses['session_room'] ?? '');
                                $roomInfo = !empty($roomRaw) ? (stripos($roomRaw, 'Phòng') === 0 ? e($roomRaw) : 'Phòng ' . e($roomRaw)) : '';
                                $enrolledInfo = isset($ses['enrolled_count']) ? ((int)$ses['enrolled_count'] . ' học viên') : '';
                                $metaParts = array_filter([$shiftInfo, $roomInfo, $enrolledInfo]);
                            ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="p-3 rounded-3 border <?= $isNotRec ? 'border-danger-subtle bg-danger-subtle bg-opacity-10' : 'border-warning-subtle bg-warning-subtle bg-opacity-10' ?> d-flex flex-column justify-content-between h-100 shadow-xs">
                                    <div>
                                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge <?= $isNotRec ? 'bg-danger text-white' : 'bg-warning text-dark' ?> fw-bold px-2 py-1 rounded-pill" style="font-size:0.72rem;">
                                                    <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;"><?= $isNotRec ? 'cancel' : 'schedule' ?></span>
                                                    <?= $isNotRec ? 'Chưa điểm danh' : ('Trễ ' . (int)($ses['hours_late'] ?? 0) . 'h') ?>
                                                </span>
                                                <span class="text-secondary small fw-semibold">
                                                    <?= !empty($ses['lesson_date']) ? date('d/m/Y', strtotime($ses['lesson_date'])) : '' ?>
                                                </span>
                                            </div>
                                            <?php if ($sessionId > 0): ?>
                                                <span class="badge bg-light text-secondary border fw-normal" style="font-size:0.7rem;">Buổi #<?= $sessionId ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="fw-bold text-dark text-truncate mb-1" title="<?= e($ses['class_name'] ?? '') ?>">
                                            <?= e($ses['class_name'] ?? '') ?>
                                        </div>
                                        <div class="text-muted extra-small d-flex flex-wrap gap-2 mb-2" style="font-size:0.75rem;">
                                            <span><i class="fa-solid fa-chalkboard-user me-1 text-primary"></i><?= e($ses['teacher_name'] ?? 'Chưa phân công') ?></span>
                                            <?php if (!empty($metaParts)): ?>
                                                <span>• <?= implode(' • ', $metaParts) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="pt-2 border-top border-light-subtle d-flex justify-content-between align-items-center mt-2">
                                        <a href="<?= url('manager/reports/compliance#' . ($isNotRec ? 'tabNotRecorded' : 'tabLate')) ?>" class="text-decoration-none text-muted extra-small">
                                            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">fact_check</span> Xem báo cáo
                                        </a>
                                        <?php if ($classId > 0 && $sessionId > 0): ?>
                                            <a href="<?= url('manager/classes/' . $classId . '?highlight_session=' . $sessionId) ?>" class="btn <?= $isNotRec ? 'btn-danger' : 'btn-warning text-dark' ?> btn-sm rounded-pill px-3 py-1 extra-small fw-bold shadow-xs">
                                                <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">how_to_reg</span> Điểm danh ngay
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= url('manager/classes/' . $classId) ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-2.5 py-1 extra-small fw-bold">
                                                Xem lớp
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Không có vi phạm kỷ luật điểm danh nào.</p>
                    <?php endif; ?>
                </div>

                <!-- 5. Yêu cầu hỗ trợ & Khiếu nại Tab (Ưu tiên #5) -->
                <div class="tab-pane fade" id="tab-support" role="tabpanel">
                    <?php if (!empty($pendingSupportList)): ?>
                        <div class="row g-2">
                            <?php foreach ($pendingSupportList as $sr): ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="p-2.5 px-3 rounded-3 border border-info-subtle d-flex align-items-center justify-content-between shadow-xs" style="background: var(--surface-container-lowest);">
                                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 bg-info-subtle text-info-emphasis" style="width:36px;height:36px;">
                                            <span class="material-symbols-outlined" style="font-size:1.1rem;">support_agent</span>
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="mb-0 fw-bold text-on-surface text-truncate small"><?= e($sr['title'] ?? 'Yêu cầu hỗ trợ') ?></p>
                                            <p class="mb-0 text-outline extra-small text-truncate" style="font-size:0.75rem;">
                                                <?= e($sr['user_name'] ?? 'Người dùng') ?> · <?= !empty($sr['created_at']) ? date('d/m H:i', strtotime($sr['created_at'])) : '' ?>
                                            </p>
                                        </div>
                                    </div>
                                    <a href="<?= url('manager/support?highlight_id=' . (int)$sr['id']) ?>" class="btn btn-info text-dark btn-sm rounded-pill px-2.5 py-1 extra-small fw-bold ms-2 flex-shrink-0" style="font-size:0.75rem;">
                                        Xử lý
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Không có yêu cầu hỗ trợ nào đang chờ xử lý.</p>
                    <?php endif; ?>
                </div>

                <!-- 6. Hợp đồng chờ ký Tab (Ưu tiên #6) -->
                <div class="tab-pane fade" id="tab-contracts" role="tabpanel">
                    <?php if (!empty($pendingContractsList)): ?>
                        <div class="row g-2">
                            <?php foreach ($pendingContractsList as $ct): ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="p-2.5 px-3 rounded-3 border border-secondary-subtle d-flex align-items-center justify-content-between shadow-xs" style="background: var(--surface-container-lowest);">
                                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 bg-secondary-subtle text-secondary-emphasis" style="width:36px;height:36px;">
                                            <span class="material-symbols-outlined" style="font-size:1.1rem;">draw</span>
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="mb-0 fw-bold text-on-surface text-truncate small">HĐ #<?= (int)($ct['id'] ?? 0) ?> · <?= e($ct['user_name'] ?? 'Học viên') ?></p>
                                            <p class="mb-0 text-outline extra-small text-truncate" style="font-size:0.75rem;">
                                                <?= !empty($ct['created_at']) ? date('d/m/Y', strtotime($ct['created_at'])) : '' ?> · <span class="badge bg-secondary-subtle text-secondary-emphasis">Bản nháp</span>
                                            </p>
                                        </div>
                                    </div>
                                    <a href="<?= url('manager/contracts?highlight_id=' . (int)$ct['id']) ?>" class="btn btn-secondary btn-sm rounded-pill px-2.5 py-1 extra-small fw-bold ms-2 flex-shrink-0" style="font-size:0.75rem;">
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
            </div>
        </div>

        <?php endif; ?>
    </div>
</div>



<!-- ═══ BIỂU ĐỒ VẬN HÀNH & PHỔ ĐIỂM (Interactive Analytics) ═══ -->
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
                    <span class="text-muted extra-small d-none d-sm-inline">Khoảng thời gian:</span>
                    <div class="btn-group btn-group-sm rounded-pill border overflow-hidden shadow-xs" role="group" aria-label="Khoảng thời gian biểu đồ">
                        <button type="button" class="btn btn-outline-primary <?= ($chartRange ?? 6) == 1 ? 'active' : '' ?>" onclick="switchChartRange(1, this)">1T</button>
                        <button type="button" class="btn btn-outline-primary <?= ($chartRange ?? 6) == 3 ? 'active' : '' ?>" onclick="switchChartRange(3, this)">3T</button>
                        <button type="button" class="btn btn-outline-primary <?= ($chartRange ?? 6) == 6 ? 'active' : '' ?>" onclick="switchChartRange(6, this)">6T</button>
                        <button type="button" class="btn btn-outline-primary <?= ($chartRange ?? 6) == 12 ? 'active' : '' ?>" onclick="switchChartRange(12, this)">1N</button>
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
            </div>
            <div style="position: relative; height: 220px;">
                <canvas id="gradeDistChart"></canvas>
            </div>
            <div class="d-flex justify-content-around text-center pt-2 border-top mt-2" style="font-size:0.75rem;">
                <div><span class="d-inline-block rounded-circle me-1" style="width:9px;height:9px;background-color:#10b981;"></span>Giỏi (8-10)</div>
                <div><span class="d-inline-block rounded-circle me-1" style="width:9px;height:9px;background-color:#16538E;"></span>Khá (6.5-7.9)</div>
                <div><span class="d-inline-block rounded-circle me-1" style="width:9px;height:9px;background-color:#f59e0b;"></span>TB (5-6.4)</div>
                <div><span class="d-inline-block rounded-circle me-1" style="width:9px;height:9px;background-color:#ef4444;"></span>Yếu (&lt;5)</div>
            </div>
        </div>
    </div>
</div>

<!-- ═══ MODULE ĐÁNH GIÁ 4 KỸ NĂNG & THI THỬ ĐỊNH KỲ (Assessment Reports) ═══ -->
<div class="card-custom border-0 shadow-sm rounded-4 overflow-hidden mb-4" style="background: var(--surface-container-lowest);">
    <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3" style="border-color: var(--outline-variant) !important;">
        <div class="d-flex align-items-center gap-3">
            <div class="p-3 rounded-circle bg-primary-subtle text-primary-emphasis flex-shrink-0">
                <span class="material-symbols-outlined fs-4">psychology</span>
            </div>
            <div>
                <h5 class="fw-bolder mb-0">Khảo sát Năng lực 4 Kỹ năng &amp; Thi thử định kỳ</h5>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 no-print">
            <a href="<?= url('assessments') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6">list_alt</span>
                <span>Xem tất cả phiếu</span>
            </a>
        </div>
    </div>
    
    <div class="p-4">
        <!-- 4 Kỹ năng KPI Mini-Boxes (Standardized Slate Color, Alert only if < 5.0) -->
        <?php
        $avgL = (float)($assessStats['avg_listening'] ?? 0);
        $avgR = (float)($assessStats['avg_reading'] ?? 0);
        $avgS = (float)($assessStats['avg_speaking'] ?? 0);
        $avgW = (float)($assessStats['avg_writing'] ?? 0);
        ?>
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 border bg-light text-center">
                    <span class="text-outline small fw-semibold d-block mb-1">Nghe (Listening)</span>
                    <h4 class="fw-bolder mb-0" style="color: <?= ($avgL > 0 && $avgL < 5.0) ? '#ef4444' : '#1e293b' ?>;">
                        <?= number_format($avgL, 1) ?> <span class="small text-muted fw-normal">/ 9.0</span>
                        <?php if ($avgL > 0 && $avgL < 5.0): ?>
                            <span class="badge bg-danger-subtle text-danger extra-small ms-1">Cảnh báo</span>
                        <?php endif; ?>
                    </h4>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 border bg-light text-center">
                    <span class="text-outline small fw-semibold d-block mb-1">Đọc (Reading)</span>
                    <h4 class="fw-bolder mb-0" style="color: <?= ($avgR > 0 && $avgR < 5.0) ? '#ef4444' : '#1e293b' ?>;">
                        <?= number_format($avgR, 1) ?> <span class="small text-muted fw-normal">/ 9.0</span>
                        <?php if ($avgR > 0 && $avgR < 5.0): ?>
                            <span class="badge bg-danger-subtle text-danger extra-small ms-1">Cảnh báo</span>
                        <?php endif; ?>
                    </h4>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 border bg-light text-center">
                    <span class="text-outline small fw-semibold d-block mb-1">Nói (Speaking)</span>
                    <h4 class="fw-bolder mb-0" style="color: <?= ($avgS > 0 && $avgS < 5.0) ? '#ef4444' : '#1e293b' ?>;">
                        <?= number_format($avgS, 1) ?> <span class="small text-muted fw-normal">/ 9.0</span>
                        <?php if ($avgS > 0 && $avgS < 5.0): ?>
                            <span class="badge bg-danger-subtle text-danger extra-small ms-1">Cảnh báo</span>
                        <?php endif; ?>
                    </h4>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 border bg-light text-center">
                    <span class="text-outline small fw-semibold d-block mb-1">Viết (Writing)</span>
                    <h4 class="fw-bolder mb-0" style="color: <?= ($avgW > 0 && $avgW < 5.0) ? '#ef4444' : '#1e293b' ?>;">
                        <?= number_format($avgW, 1) ?> <span class="small text-muted fw-normal">/ 9.0</span>
                        <?php if ($avgW > 0 && $avgW < 5.0): ?>
                            <span class="badge bg-danger-subtle text-danger extra-small ms-1">Cảnh báo</span>
                        <?php endif; ?>
                    </h4>
                </div>
            </div>
        </div>

        <!-- Bảng 5 Bài Đánh Giá Gần Nhất -->
        <?php if (!empty($recentMock)): ?>
        <h6 class="fw-bold mb-3 text-dark">Các đợt thi thử &amp; Đánh giá gần nhất</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:0.875rem;">
                <thead class="table-light">
                    <tr>
                        <th class="px-3 py-2 text-start">Học viên</th>
                        <th class="px-3 py-2 text-start">Lớp</th>
                        <th class="px-2 py-2 text-end">Listening</th>
                        <th class="px-2 py-2 text-end">Reading</th>
                        <th class="px-2 py-2 text-end">Speaking</th>
                        <th class="px-2 py-2 text-end">Writing</th>
                        <th class="px-2 py-2 text-end">Band IELTS</th>
                        <th class="px-3 py-2 text-end">Ngày tạo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentMock as $mock): 
                        $lScore = is_numeric($mock['listening_ielts'] ?? null) ? (float)$mock['listening_ielts'] : (is_numeric($mock['listening_score'] ?? null) ? (float)$mock['listening_score'] : null);
                        $rScore = is_numeric($mock['reading_ielts'] ?? null) ? (float)$mock['reading_ielts'] : (is_numeric($mock['reading_score'] ?? null) ? (float)$mock['reading_score'] : null);
                        $sScore = is_numeric($mock['speaking_ielts'] ?? null) ? (float)$mock['speaking_ielts'] : (is_numeric($mock['speaking_score'] ?? null) ? (float)$mock['speaking_score'] : null);
                        $wScore = is_numeric($mock['writing_ielts'] ?? null) ? (float)$mock['writing_ielts'] : (is_numeric($mock['writing_score'] ?? null) ? (float)$mock['writing_score'] : null);
                        $bandVal = is_numeric($mock['overall_band'] ?? null) ? (float)$mock['overall_band'] : (is_numeric($mock['overall_ielts'] ?? null) ? (float)$mock['overall_ielts'] : null);
                    ?>
                    <tr>
                        <td class="px-3 py-2 text-start fw-bold text-dark"><?= to_title_case($mock['student_name']) ?></td>
                        <td class="px-3 py-2 text-start text-outline"><?= e($mock['class_name']) ?></td>
                        <td class="px-2 py-2 text-end fw-semibold text-secondary"><?= $lScore !== null ? number_format($lScore, 1) : '—' ?></td>
                        <td class="px-2 py-2 text-end fw-semibold text-secondary"><?= $rScore !== null ? number_format($rScore, 1) : '—' ?></td>
                        <td class="px-2 py-2 text-end fw-semibold text-secondary"><?= $sScore !== null ? number_format($sScore, 1) : '—' ?></td>
                        <td class="px-2 py-2 text-end fw-semibold text-secondary"><?= $wScore !== null ? number_format($wScore, 1) : '—' ?></td>
                        <td class="px-2 py-2 text-end">
                            <span class="badge bg-primary rounded-pill px-2.5 py-1 fw-bold"><?= $bandVal !== null ? number_format($bandVal, 1) : (!empty($mock['overall_band']) ? e($mock['overall_band']) : '—') ?></span>
                        </td>
                        <td class="px-3 py-2 text-end text-outline small"><?= date('d/m/Y', strtotime($mock['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <p class="text-center text-outline small py-3 mb-0">Chưa có bài đánh giá 4 kỹ năng nào trong khoảng thời gian này.</p>
        <?php endif; ?>
    </div>
</div>

<!-- ═══ 2 BẢNG QUẢN LÝ ĐIỀU HÀNH: Top Giảng viên & Học viên Cảnh báo ═══ -->
<div class="row g-4">
    <!-- Top Giảng viên Xuất Sắc -->
    <div class="col-12 col-lg-6">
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
                            <th class="text-end">Số lớp</th>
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

    <!-- Học viên Cảnh báo Cần Hỗ trợ -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-danger">warning</span>
                    <h5 class="fw-bolder mb-0">Học viên Cảnh báo Cần Hỗ trợ</h5>
                </div>
                <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1 small fw-bold"><?= count($atRisk) ?> học viên</span>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size:0.875rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start">Học viên</th>
                            <th class="text-end">Chuyên cần</th>
                            <th class="text-end">GPA</th>
                            <th class="text-end">Tình trạng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($atRisk, 0, 5) as $s): ?>
                        <tr>
                            <td class="text-start fw-bold text-dark"><?= to_title_case($s['full_name']) ?></td>
                            <td class="text-end">
                                <span class="badge rounded-pill <?= (int)$s['attendance_rate'] < 75 ? 'bg-danger text-white' : 'bg-success text-white' ?>">
                                    <?= (int)$s['attendance_rate'] ?>%
                                </span>
                            </td>
                            <td class="text-end">
                                <span class="badge rounded-pill <?= (float)$s['gpa'] < 5.0 ? 'bg-danger text-white' : 'bg-success text-white' ?>">
                                    <?= number_format((float)$s['gpa'], 1) ?>
                                </span>
                            </td>
                            <td class="text-end small text-danger fw-bold">
                                <?= (int)$s['attendance_rate'] < 75 && (float)$s['gpa'] < 5.0 ? 'Nguy cơ cao' : ((int)$s['attendance_rate'] < 75 ? 'Vắng nhiều' : 'Điểm thấp') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($atRisk)): ?>
                        <tr><td colspan="4" class="text-center text-outline py-3 text-success">Tuyệt vời! Không có học viên nào bị cảnh báo.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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

<!-- ═══ CHART.JS SCRIPTS ═══ -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
function toggleCustomDates(value) {
    const customDiv = document.getElementById('customDateRange');
    if (customDiv) {
        customDiv.classList.toggle('d-none', value !== 'custom');
    }
}

function validateDates() {
    const start = document.getElementById('global_start_date');
    const end = document.getElementById('global_end_date');
    if (start && end && start.value && end.value && start.value > end.value) {
        end.value = start.value;
    }
}

function openAlertTab(tabId) {
    // 1. Highlight active card tab
    document.querySelectorAll('#actionCenterCards .action-card-tab').forEach(card => {
        if (card.getAttribute('data-target-tab') === tabId) {
            card.classList.add('active-card');
        } else {
            card.classList.remove('active-card');
        }
    });

    // 1b. Keep the operational pill visually tied to its Bento card.
    document.querySelectorAll('.bento-target-active').forEach(card => card.classList.remove('bento-target-active'));
    const bentoTargetId = document.querySelector('#actionCenterCards [data-target-tab="' + tabId + '"]')?.dataset.bentoTarget;
    if (bentoTargetId) {
        document.getElementById(bentoTargetId)?.classList.add('bento-target-active');
    }

    // 2. Open collapse section if not already open
    const collapseEl = document.getElementById('alertDetailsCollapse');
    if (collapseEl) {
        if (typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
            const bsCollapse = bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
            bsCollapse.show();
        } else {
            collapseEl.classList.add('show');
        }
        updateAlertToggleButton(true);
    }

    // 3. Switch active tab pane directly
    const tabPanes = document.querySelectorAll('#alertTabsContent .tab-pane');
    tabPanes.forEach(pane => {
        if (pane.id === tabId) {
            pane.classList.add('show', 'active');
        } else {
            pane.classList.remove('show', 'active');
        }
    });

    // 4. Smooth scroll to details
    if (collapseEl) {
        setTimeout(() => {
            collapseEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 150);
    }
}

function toggleAlertDetails() {
    const collapseEl = document.getElementById('alertDetailsCollapse');
    if (collapseEl) {
        if (typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
            const bsCollapse = bootstrap.Collapse.getOrCreateInstance(collapseEl);
            bsCollapse.toggle();
        } else {
            collapseEl.classList.toggle('show');
            updateAlertToggleButton(collapseEl.classList.contains('show'));
        }
    }
}

function updateAlertToggleButton(isOpen) {
    const icon = document.getElementById('iconAlertToggle');
    const text = document.getElementById('textAlertToggle');
    if (icon && text) {
        if (isOpen) {
            icon.textContent = 'unfold_less';
            text.textContent = 'Thu gọn';
        } else {
            icon.textContent = 'unfold_more';
            text.textContent = 'Chi tiết cần xử lý';
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const collapseEl = document.getElementById('alertDetailsCollapse');
    if (collapseEl) {
        collapseEl.addEventListener('show.bs.collapse', function() {
            updateAlertToggleButton(true);
        });
        collapseEl.addEventListener('hide.bs.collapse', function() {
            updateAlertToggleButton(false);
        });
    }

    // 1. Enrollment Trend Chart
    const trendCtx = document.getElementById('enrollmentTrendChart');
    let enrollmentChart = null;
    const allTrends = <?= json_encode($allTrends ?? []) ?>;

    window.switchChartRange = function(months, btn) {
        if (btn && btn.parentElement) {
            btn.parentElement.querySelectorAll('button').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }
        if (!enrollmentChart) return;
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
        new Chart(gradeCtx, {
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
