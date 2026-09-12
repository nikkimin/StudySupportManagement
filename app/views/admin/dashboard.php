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
            <div>Chức danh: <strong>Quản trị viên Hệ thống / Admin</strong></div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     1. ADMIN EXECUTIVE HEADER & CONTROLS
     ═══════════════════════════════════════════════════════════════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 pb-2 border-bottom" style="border-color: var(--outline-variant) !important;">
    <div>
        <span class="badge rounded-pill px-3 py-1 fw-bold bg-primary text-white" style="font-size: 0.78rem;">
            <span class="material-symbols-outlined align-middle fs-6 me-1">admin_panel_settings</span>
            Administrator
        </span>
    </div>

    <!-- Quick Switcher Tabs & Print -->
    <div class="d-flex align-items-center gap-2 no-print">
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1" onclick="window.print()" title="In hoặc xuất PDF báo cáo Dashboard">
            <span class="material-symbols-outlined fs-6">print</span>
            <span class="d-none d-sm-inline">In / Xuất PDF</span>
        </button>
        <a href="<?= url('admin/users/create') ?>" class="btn btn-sm btn-primary rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 shadow-sm" style="font-size: 0.85rem;">
            <span class="material-symbols-outlined fs-6">person_add</span>
            <span>Thêm người dùng</span>
        </a>
        <a href="<?= url('admin/courses/create') ?>" class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1" style="font-size: 0.85rem;">
            <span class="material-symbols-outlined fs-6">add_circle</span>
            <span>Tạo khóa học</span>
        </a>
        <a href="<?= url('admin/audit-logs') ?>" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1" style="font-size: 0.85rem;">
            <span class="material-symbols-outlined fs-6">manage_history</span>
            <span>Nhật ký bảo mật</span>
        </a>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     2. GLOBAL TIME FILTER BAR
     ═══════════════════════════════════════════════════════════════════ -->
<form method="GET" action="" class="card-custom p-3 mb-4 bg-surface-container-low border-0 shadow-sm rounded-4 no-print">
    <div class="row g-3 align-items-center">
        <div class="col-auto">
            <div class="d-flex align-items-center gap-1">
                <span class="material-symbols-outlined text-primary-custom">tune</span>
                <span class="fw-bold text-on-surface small">Khung thời gian phân tích:</span>
            </div>
        </div>
        <div class="col-sm-3">
            <select name="date_preset" id="datePresetSelect" class="form-select form-select-sm rounded-pill px-3" onchange="toggleCustomDates(this.value)">
                <option value="" <?= $preset === '' ? 'selected' : '' ?>>Toàn bộ thời gian</option>
                <option value="today" <?= $preset === 'today' ? 'selected' : '' ?>>Hôm nay</option>
                <option value="week" <?= $preset === 'week' ? 'selected' : '' ?>>Tuần này</option>
                <option value="month" <?= $preset === 'month' ? 'selected' : '' ?>>Tháng này</option>
                <option value="custom" <?= $preset === 'custom' ? 'selected' : '' ?>>Tùy chọn khoảng ngày</option>
            </select>
        </div>
        <div class="col-sm-auto d-none" id="customDateInputs">
            <div class="d-flex align-items-center gap-2">
                <input type="date" name="start_date" class="form-control form-control-sm rounded-pill px-3" value="<?= e($filters['start_date'] ?? '') ?>">
                <span class="text-outline small">đến</span>
                <input type="date" name="end_date" class="form-control form-control-sm rounded-pill px-3" value="<?= e($filters['end_date'] ?? '') ?>">
            </div>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">
                <span class="material-symbols-outlined align-middle fs-6 me-1">filter_alt</span> Áp dụng
            </button>
        </div>
        <?php if (!empty($preset) || !empty($filters['start_date'])): ?>
        <div class="col-auto ms-auto">
            <a href="<?= url('admin/dashboard') ?>" class="text-decoration-none small text-outline d-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6">restart_alt</span> Đặt lại bộ lọc
            </a>
        </div>
        <?php endif; ?>
    </div>
</form>
<!-- ═══════════════════════════════════════════════════════════════════
     3. TIER 1: 4 EXECUTIVE BENTO METRIC CARDS
     ═══════════════════════════════════════════════════════════════════ -->
<div class="row g-3 mb-4">
    <!-- Card 1: Học viên & Ghi danh -->
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="<?= url('admin/users/students') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4 position-relative overflow-hidden" 
                 style="background: var(--surface-container-lowest); transition: transform .2s, box-shadow .2s;" 
                 onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 28px rgba(0,0,0,0.08)';" 
                 onmouseout="this.style.transform=''; this.style.boxShadow='';">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-outline text-uppercase fw-bold small" style="letter-spacing: .05em; font-size: .72rem;">Quy mô Học viên</span>
                        <h3 class="fw-extrabold mb-0 mt-1 text-on-surface"><?= number_format((int)($overview['total_students'] ?? 0)) ?></h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" 
                         style="width: 44px; height: 44px; background: rgba(22, 83, 142, 0.12); color: var(--primary);">
                        <span class="material-symbols-outlined fs-4">school</span>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: var(--outline-variant) !important;">
                    <span class="text-outline small">Lượt ghi danh mới:</span>
                    <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill fw-bold">
                        <?= number_format((int)($overview['total_enrollments'] ?? 0)) ?> lượt
                    </span>
                </div>
            </div>
        </a>
    </div>

    <!-- Card 2: Chất lượng Đào tạo (Pass Rate) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="<?= url('admin/reports#academicResultsSection') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4 position-relative overflow-hidden" 
                 style="background: var(--surface-container-lowest); transition: transform .2s, box-shadow .2s;" 
                 onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 28px rgba(0,0,0,0.08)';" 
                 onmouseout="this.style.transform=''; this.style.boxShadow='';">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-outline text-uppercase fw-bold small" style="letter-spacing: .05em; font-size: .72rem;">Chất lượng Học vụ</span>
                        <h3 class="fw-extrabold mb-0 mt-1" style="color: #059669;"><?= (int)($overview['pass_rate'] ?? 0) ?>%</h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" 
                         style="width: 44px; height: 44px; background: rgba(5, 150, 105, 0.12); color: #059669;">
                        <span class="material-symbols-outlined fs-4">verified</span>
                    </div>
                </div>
                <div class="progress mb-2" style="height: 6px; background: var(--surface-container-high); border-radius: 4px;">
                    <div class="progress-bar" style="width: <?= min(100, max(0, (int)($overview['pass_rate'] ?? 0))) ?>%; background: #059669; border-radius: 4px;"></div>
                </div>
                <div class="d-flex align-items-center justify-content-between text-outline small">
                    <span>Đạt chuẩn \(\ge 5.0\)</span>
                    <span class="fw-bold text-success"><?= (int)($overview['pass_rate'] ?? 0) >= 70 ? 'Ổn định' : 'Cần cải thiện' ?></span>
                </div>
            </div>
        </a>
    </div>

    <!-- Card 3: Kỷ luật Chuyên cần (Attendance Rate) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="<?= url('admin/reports/compliance#absenceStatsSection') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4 position-relative overflow-hidden" 
                 style="background: var(--surface-container-lowest); transition: transform .2s, box-shadow .2s;" 
                 onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 28px rgba(0,0,0,0.08)';" 
                 onmouseout="this.style.transform=''; this.style.boxShadow='';">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-outline text-uppercase fw-bold small" style="letter-spacing: .05em; font-size: .72rem;">Tỷ lệ Chuyên cần</span>
                        <h3 class="fw-extrabold mb-0 mt-1" style="color: #2563eb;"><?= (int)($overview['attendance_rate'] ?? 0) ?>%</h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" 
                         style="width: 44px; height: 44px; background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                        <span class="material-symbols-outlined fs-4">co_present</span>
                    </div>
                </div>
                <div class="progress mb-2" style="height: 6px; background: var(--surface-container-high); border-radius: 4px;">
                    <div class="progress-bar" style="width: <?= min(100, max(0, (int)($overview['attendance_rate'] ?? 0))) ?>%; background: #2563eb; border-radius: 4px;"></div>
                </div>
                <div class="d-flex align-items-center justify-content-between text-outline small">
                    <span>Mục tiêu \(\ge 85\%\)</span>
                    <span class="fw-bold <?= (int)($overview['attendance_rate'] ?? 0) >= 85 ? 'text-primary' : 'text-warning' ?>">
                        <?= (int)($overview['attendance_rate'] ?? 0) >= 85 ? 'Đạt chuẩn' : 'Cần đôn đốc' ?>
                    </span>
                </div>
            </div>
        </a>
    </div>

    <!-- Card 4: Quy mô Lớp học & Tỷ lệ Lấp đầy chỗ ngồi -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4 position-relative overflow-hidden" 
             style="background: var(--surface-container-lowest); transition: transform .2s, box-shadow .2s;" 
             onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 28px rgba(0,0,0,0.08)';" 
             onmouseout="this.style.transform=''; this.style.boxShadow='';">
            <a href="<?= url('admin/classes') ?>" class="text-decoration-none text-body d-block">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-outline text-uppercase fw-bold small" style="letter-spacing: .05em; font-size: .72rem;">Lớp Học & Lấp Đầy Chỗ</span>
                        <h3 class="fw-extrabold mb-0 mt-1" style="color: #7c3aed;">
                            <?= (int)($capacity['utilization_rate'] ?? 0) ?>%
                            <small class="fs-6 fw-bold text-outline">(<?= number_format((int)($overview['total_active_classes'] ?? 0)) ?> lớp)</small>
                        </h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" 
                         style="width: 44px; height: 44px; background: rgba(124, 58, 237, 0.12); color: #7c3aed;">
                        <span class="material-symbols-outlined fs-4">meeting_room</span>
                    </div>
                </div>
                <div class="progress mb-2" style="height: 6px; background: var(--surface-container-high); border-radius: 4px;">
                    <div class="progress-bar" style="width: <?= min(100, max(0, (int)($capacity['utilization_rate'] ?? 0))) ?>%; background: #7c3aed; border-radius: 4px;"></div>
                </div>
            </a>
            <a href="<?= url('admin/classes') ?>" class="d-flex align-items-center justify-content-between pt-1 border-top text-decoration-none" style="border-color: var(--outline-variant) !important;">
                <span class="text-outline small">Sĩ số thực / Tối đa:</span>
                <span class="fw-bold text-on-surface small">
                    <?= (int)($capacity['total_active_enrolled'] ?? 0) ?> / <?= (int)($capacity['total_max_capacity'] ?? 0) ?> chỗ
                </span>
            </a>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     4. TIER 2: TRUNG TÂM VẬN HÀNH & XỬ LÝ TÁC VỤ KHẨN CẤP (ADMIN OPERATIONS)
     ═══════════════════════════════════════════════════════════════════ -->
<div class="card-custom border-0 shadow-sm rounded-4 overflow-hidden mb-4" id="complianceActionCenter" 
     style="background: linear-gradient(135deg, var(--surface-container-lowest) 0%, var(--surface-container-low) 100%); border-left: 5px solid <?= $totalActionItems > 0 ? '#DC2626' : '#059669' ?> !important;">
    <div class="p-3 p-md-4">
        <!-- Compact Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 <?= $totalActionItems > 0 ? 'bg-danger-subtle text-danger pulse-badge' : 'bg-success-subtle text-success' ?>" style="width: 44px; height: 44px;">
                    <span class="material-symbols-outlined fs-4"><?= $totalActionItems > 0 ? 'crisis_alert' : 'task_alt' ?></span>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h5 class="fw-bolder mb-0 text-dark">Trung tâm Vận hành & Xử lý Tác vụ Khẩn cấp</h5>
                        <span class="badge <?= $totalActionItems > 0 ? 'bg-danger' : 'bg-success' ?> rounded-pill px-3 py-1 small fw-bold">
                            <?= $totalActionItems > 0 ? $totalActionItems . ' tác vụ cần xử lý ngay' : 'Hệ thống vận hành tối ưu' ?>
                        </span>
                    </div>
                    <p class="text-outline small mb-0 mt-1">
                        <?= $totalActionItems > 0 
                            ? 'Giám sát 6 hạng mục vận hành: Kỷ luật điểm danh, Bài học chưa cập nhật, Học viên chờ lớp, Hỗ trợ học viên, Hợp đồng &amp; Theo dõi đề xuất của tôi.' 
                            : 'Không có ca học nào bị trễ điểm danh hay thiếu bài học, mọi đề xuất và hợp đồng đã được xử lý!' ?>
                    </p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap flex-shrink-0 no-print">
                <?php if ($totalActionItems > 0): ?>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1 shadow-xs" 
                            id="btnToggleAlertDetails" onclick="toggleAlertDetails()">
                        <span class="material-symbols-outlined fs-6" id="iconAlertToggle">unfold_more</span>
                        <span id="textAlertToggle">Chi tiết cần xử lý</span>
                    </button>
                <?php endif; ?>
                <a href="<?= url('admin/reports/compliance#attendanceComplianceSection') ?>" class="btn btn-light btn-sm rounded-pill px-3 fw-bold border d-inline-flex align-items-center gap-1 text-dark">
                    <span class="material-symbols-outlined fs-6 text-danger">fact_check</span>
                    <span>Báo cáo Tuân thủ</span>
                </a>
                <a href="<?= url('admin/change-requests') ?>" class="btn btn-light btn-sm rounded-pill px-3 fw-bold border d-inline-flex align-items-center gap-1 text-dark">
                    <span class="material-symbols-outlined fs-6 text-warning">rule</span>
                    <span>Lịch sử Đề xuất</span>
                </a>
            </div>
        </div>

        <!-- 6 Compact Operational Status Cards (Responsive Row acting as Tabs) -->
        <div class="row g-2 mt-3 pt-3 border-top" id="actionCenterCards" style="border-color: rgba(0,0,0,0.06) !important;">
            <!-- 1. Ca học chưa điểm danh -->
            <?php $cntNotRec = count($compliance['not_recorded'] ?? []); ?>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="action-card-tab p-2.5 px-3 rounded-3 border h-100 <?= $cntNotRec > 0 ? 'border-danger-subtle bg-danger-subtle bg-opacity-20 ' . ($rejectedMyRequestsCount <= 0 ? 'active-card' : '') : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-not-recorded" data-target-tab="tab-not-recorded" style="padding: 10px 12px;" onclick="openAlertTab('tab-not-recorded')">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $cntNotRec > 0 ? 'text-danger' : 'text-success' ?> fs-5 flex-shrink-0"><?= $cntNotRec > 0 ? 'event_busy' : 'check_circle' ?></span>
                            <div class="text-truncate">
                                <div class="fw-bold <?= $cntNotRec > 0 ? 'text-danger-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.83rem;">Chưa điểm danh</div>
                                <div class="<?= $cntNotRec > 0 ? 'text-danger' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.7rem;">Quá hạn ca dạy</div>
                            </div>
                        </div>
                        <span class="badge <?= $cntNotRec > 0 ? 'bg-danger' : 'bg-success' ?> rounded-pill fw-bolder px-2 py-1 flex-shrink-0"><?= $cntNotRec ?></span>
                    </div>
                </div>
            </div>

            <!-- 2. Cảnh báo bài học chưa cập nhật -->
            <div class="col-6 col-md-4 col-xl-2">
                <div class="action-card-tab p-2.5 px-3 rounded-3 border h-100 <?= $cntContentGaps > 0 ? 'border-warning-subtle bg-warning-subtle bg-opacity-25' : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-content-gaps" data-target-tab="tab-content-gaps" style="padding: 10px 12px;" onclick="openAlertTab('tab-content-gaps')">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $cntContentGaps > 0 ? 'text-warning-emphasis' : 'text-success' ?> fs-5 flex-shrink-0"><?= $cntContentGaps > 0 ? 'menu_book' : 'check_circle' ?></span>
                            <div class="text-truncate">
                                <div class="fw-bold <?= $cntContentGaps > 0 ? 'text-warning-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.83rem;">Chưa cập nhật bài</div>
                                <div class="<?= $cntContentGaps > 0 ? 'text-warning-emphasis' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.7rem;">Chưa soạn bài</div>
                            </div>
                        </div>
                        <span class="badge <?= $cntContentGaps > 0 ? 'bg-warning text-dark' : 'bg-success' ?> rounded-pill fw-bolder px-2 py-1 flex-shrink-0"><?= $cntContentGaps ?></span>
                    </div>
                </div>
            </div>

            <!-- 3. Ghi danh chờ xếp lớp -->
            <div class="col-6 col-md-4 col-xl-2">
                <div class="action-card-tab p-2.5 px-3 rounded-3 border h-100 <?= $pendingEnrollments > 0 ? 'border-primary-subtle bg-primary-subtle bg-opacity-25' : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-enrollments" data-target-tab="tab-enrollments" style="padding: 10px 12px;" onclick="openAlertTab('tab-enrollments')">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $pendingEnrollments > 0 ? 'text-primary-emphasis' : 'text-success' ?> fs-5 flex-shrink-0"><?= $pendingEnrollments > 0 ? 'how_to_reg' : 'check_circle' ?></span>
                            <div class="text-truncate">
                                <div class="fw-bold <?= $pendingEnrollments > 0 ? 'text-primary-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.83rem;">Chờ xếp lớp</div>
                                <div class="<?= $pendingEnrollments > 0 ? 'text-primary-emphasis' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.7rem;">Học viên mới</div>
                            </div>
                        </div>
                        <span class="badge <?= $pendingEnrollments > 0 ? 'bg-primary' : 'bg-success' ?> rounded-pill fw-bolder px-2 py-1 flex-shrink-0"><?= $pendingEnrollments ?></span>
                    </div>
                </div>
            </div>

            <!-- 4. Yêu cầu hỗ trợ & khiếu nại -->
            <div class="col-6 col-md-4 col-xl-2">
                <div class="action-card-tab p-2.5 px-3 rounded-3 border h-100 <?= $pendingSupport > 0 ? 'border-info-subtle bg-info-subtle bg-opacity-25' : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-support" data-target-tab="tab-support" style="padding: 10px 12px;" onclick="openAlertTab('tab-support')">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $pendingSupport > 0 ? 'text-info-emphasis' : 'text-success' ?> fs-5 flex-shrink-0"><?= $pendingSupport > 0 ? 'support_agent' : 'check_circle' ?></span>
                            <div class="text-truncate">
                                <div class="fw-bold <?= $pendingSupport > 0 ? 'text-info-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.83rem;">Hỗ trợ</div>
                                <div class="<?= $pendingSupport > 0 ? 'text-info-emphasis' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.7rem;">Đơn khiếu nại</div>
                            </div>
                        </div>
                        <span class="badge <?= $pendingSupport > 0 ? 'bg-info text-dark' : 'bg-success' ?> rounded-pill fw-bolder px-2 py-1 flex-shrink-0"><?= $pendingSupport ?></span>
                    </div>
                </div>
            </div>

            <!-- 5. Hợp đồng nháp cần hoàn thiện -->
            <div class="col-6 col-md-4 col-xl-2">
                <div class="action-card-tab p-2.5 px-3 rounded-3 border h-100 <?= $pendingContracts > 0 ? 'border-secondary-subtle bg-secondary-subtle bg-opacity-25' : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-contracts" data-target-tab="tab-contracts" style="padding: 10px 12px;" onclick="openAlertTab('tab-contracts')">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $pendingContracts > 0 ? 'text-secondary-emphasis' : 'text-success' ?> fs-5 flex-shrink-0"><?= $pendingContracts > 0 ? 'draw' : 'check_circle' ?></span>
                            <div class="text-truncate">
                                <div class="fw-bold <?= $pendingContracts > 0 ? 'text-secondary-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.83rem;">Hợp đồng</div>
                                <div class="<?= $pendingContracts > 0 ? 'text-secondary-emphasis' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.7rem;">Bản nháp</div>
                            </div>
                        </div>
                        <span class="badge <?= $pendingContracts > 0 ? 'bg-secondary' : 'bg-success' ?> rounded-pill fw-bolder px-2 py-1 flex-shrink-0"><?= $pendingContracts ?></span>
                    </div>
                </div>
            </div>

            <!-- 6. Đề xuất của tôi (Maker Tracking) -->
            <div class="col-6 col-md-4 col-xl-2">
                <div class="action-card-tab p-2.5 px-3 rounded-3 border h-100 <?= $rejectedMyRequestsCount > 0 ? 'border-danger-subtle bg-danger-subtle bg-opacity-20 active-card' : ($pendingMyRequestsCount > 0 ? 'border-warning-subtle bg-warning-subtle bg-opacity-25' : 'border-success-subtle bg-success-subtle bg-opacity-10') ?>" 
                     id="card-tab-my-requests" data-target-tab="tab-my-requests" style="padding: 10px 12px;" onclick="openAlertTab('tab-my-requests')">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $rejectedMyRequestsCount > 0 ? 'text-danger pulse-badge' : ($pendingMyRequestsCount > 0 ? 'text-warning-emphasis' : 'text-success') ?> fs-5 flex-shrink-0">
                                <?= $rejectedMyRequestsCount > 0 ? 'error' : ($pendingMyRequestsCount > 0 ? 'pending_actions' : 'task_alt') ?>
                            </span>
                            <div class="text-truncate">
                                <div class="fw-bold <?= $rejectedMyRequestsCount > 0 ? 'text-danger-emphasis' : ($pendingMyRequestsCount > 0 ? 'text-warning-emphasis' : 'text-success-emphasis') ?> text-truncate" style="font-size:0.83rem;">Đề xuất của tôi</div>
                                <div class="<?= $rejectedMyRequestsCount > 0 ? 'text-danger fw-bold' : ($pendingMyRequestsCount > 0 ? 'text-warning-emphasis' : 'text-muted') ?> extra-small text-truncate" style="font-size:0.7rem;">
                                    <?= $rejectedMyRequestsCount > 0 ? $rejectedMyRequestsCount . ' bị từ chối!' : ($pendingMyRequestsCount > 0 ? $pendingMyRequestsCount . ' chờ duyệt' : 'Đã hoàn tất') ?>
                                </div>
                            </div>
                        </div>
                        <?php if ($rejectedMyRequestsCount > 0): ?>
                            <span class="badge bg-danger text-white rounded-pill fw-bolder px-2 py-1 flex-shrink-0 pulse-badge"><?= $rejectedMyRequestsCount ?></span>
                        <?php elseif ($pendingMyRequestsCount > 0): ?>
                            <span class="badge bg-warning text-dark rounded-pill fw-bolder px-2 py-1 flex-shrink-0"><?= $pendingMyRequestsCount ?></span>
                        <?php else: ?>
                            <span class="badge bg-success rounded-pill fw-bolder px-2 py-1 flex-shrink-0">0</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Collapsible Details Section -->
        <?php if ($totalActionItems > 0): ?>
        <div class="collapse mt-3 pt-3 border-top" id="alertDetailsCollapse" style="border-color: rgba(0,0,0,0.06) !important;">
            <!-- Tab Content Panes -->
            <div class="tab-content" id="alertTabsContent">
                <!-- 6. Đề xuất của tôi Tab -->
                <div class="tab-pane fade <?= $rejectedMyRequestsCount > 0 ? 'show active' : '' ?>" id="tab-my-requests" role="tabpanel">
                    <?php if (!empty($myRequests)): ?>
                        <div class="row g-2">
                            <?php foreach ($myRequests as $req): ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="p-2.5 px-3 rounded-3 border <?= $req['status'] === 'rejected' ? 'border-danger bg-danger-subtle bg-opacity-10' : ($req['status'] === 'pending' ? 'border-warning-subtle' : 'border-success-subtle') ?> d-flex flex-column justify-content-between shadow-xs h-100" style="background: var(--surface-container-lowest);">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                            <span class="badge <?= $req['status'] === 'rejected' ? 'bg-danger text-white pulse-badge' : ($req['status'] === 'pending' ? 'bg-warning text-dark' : 'bg-success') ?> rounded-pill extra-small fw-bold">
                                                <?= $req['status'] === 'rejected' ? 'Bị từ chối' : ($req['status'] === 'pending' ? 'Chờ duyệt' : 'Đã duyệt') ?>
                                            </span>
                                            <span class="text-muted extra-small"><?= date('H:i d/m/Y', strtotime($req['created_at'])) ?></span>
                                        </div>
                                        <p class="mb-1 fw-bold text-on-surface small"><?= e($req['title'] ?? 'Đề xuất thay đổi') ?></p>
                                        <p class="mb-2 text-outline extra-small" style="font-size:0.75rem;">
                                            Mục: <span class="badge bg-secondary-subtle text-secondary-emphasis"><?= e($req['entity_type'] ?? '') ?></span>
                                            · Hành động: <span class="badge bg-light text-dark border"><?= e($req['action_type'] ?? '') ?></span>
                                        </p>

                                        <?php if ($req['status'] === 'rejected'): ?>
                                            <div class="p-2 rounded-2 border border-danger-subtle bg-white mb-2" style="font-size:0.78rem;">
                                                <div class="text-danger fw-bold d-flex align-items-center gap-1 mb-0.5">
                                                    <span class="material-symbols-outlined fs-6">error</span>
                                                    <span>Lý do từ chối từ Giám đốc:</span>
                                                </div>
                                                <div class="text-dark fst-italic">
                                                    "<?= e($req['review_note'] ?: 'Không có ghi chú chi tiết.') ?>"
                                                </div>
                                                <?php if (!empty($req['reviewer_name'])): ?>
                                                    <div class="text-muted extra-small mt-1 text-end">— <?= e($req['reviewer_name']) ?></div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-end gap-2 pt-2 border-top" style="border-color: rgba(0,0,0,0.06) !important;">
                                        <a href="<?= url('admin/change-requests/show/' . $req['id']) ?>" class="btn <?= $req['status'] === 'rejected' ? 'btn-danger' : 'btn-outline-primary' ?> btn-sm rounded-pill px-3 py-1 extra-small fw-bold">
                                            <?= $req['status'] === 'rejected' ? 'Xem chi tiết & Sửa lại' : 'Xem chi tiết' ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Bạn chưa gửi đề xuất thay đổi nào.</p>
                    <?php endif; ?>
                </div>


                <!-- 2. Chưa điểm danh Tab -->
                <!-- 2. Chưa điểm danh Tab (Detailed Operational Cards) -->
                <div class="tab-pane fade <?= $rejectedMyRequestsCount <= 0 ? 'show active' : '' ?>" id="tab-not-recorded" role="tabpanel">
                    <?php if (!empty($notRecordedSessions)): ?>
                        <div class="row g-2">
                            <?php foreach ($notRecordedSessions as $ses): 
                                $isToday = (!empty($ses['lesson_date']) && $ses['lesson_date'] === date('Y-m-d'));
                                $minsSinceStart = (int)($ses['minutes_since_start'] ?? 0);
                                $sesId = (int)($ses['session_id'] ?? 0);
                                $clsId = (int)($ses['class_id'] ?? 0);
                                $timeDisplay = !empty($ses['session_start_time']) ? substr($ses['session_start_time'], 0, 5) . (!empty($ses['session_end_time']) ? ' - ' . substr($ses['session_end_time'], 0, 5) : '') : '';
                                
                                // Phân cấp mức độ vi phạm
                                if ($isToday) {
                                    if ($minsSinceStart >= 15 && $minsSinceStart <= 60) {
                                        $sevBadge = '<span class="badge bg-warning text-dark border border-warning">Nguy cơ trễ giờ (' . $minsSinceStart . 'p)</span>';
                                    } else {
                                        $sevBadge = '<span class="badge bg-danger text-white">Quá hạn ca dạy trong ngày</span>';
                                    }
                                } else {
                                    $daysOverdue = (int) floor((strtotime('today') - strtotime($ses['lesson_date'])) / 86400);
                                    $sevBadge = '<span class="badge bg-danger text-white">Vi phạm kỷ luật (trễ ' . max(1, $daysOverdue) . ' ngày)</span>';
                                }
                            ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="p-3 rounded-3 border border-danger-subtle d-flex flex-column justify-content-between shadow-xs h-100" style="background: var(--surface-container-lowest);">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-3 d-flex flex-column align-items-center justify-content-center bg-danger-subtle text-danger fw-bold" style="width:38px;height:38px;font-size:0.7rem;line-height:1.2;">
                                                    <span><?= !empty($ses['lesson_date']) ? date('d/m', strtotime($ses['lesson_date'])) : '' ?></span>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-bold text-dark text-truncate small"><?= e($ses['class_name'] ?? '') ?></h6>
                                                    <div class="text-outline extra-small"><?= $timeDisplay ? $timeDisplay . ' · ' : '' ?>Phòng <?= e($ses['session_room'] ?: 'Chưa xếp') ?></div>
                                                </div>
                                            </div>
                                            <?= $sevBadge ?>
                                        </div>

                                        <div class="p-2 rounded-2 bg-light border mb-2" style="font-size:0.75rem;">
                                            <div class="d-flex justify-content-between text-secondary mb-1">
                                                <span>Giảng viên phụ trách:</span>
                                                <strong class="text-dark"><?= e($ses['teacher_name'] ?? 'Chưa phân công') ?></strong>
                                            </div>
                                            <div class="d-flex justify-content-between text-secondary">
                                                <span>Sĩ số lớp:</span>
                                                <strong class="text-primary"><?= (int)($ses['enrolled_count'] ?? 0) ?> học viên</strong>
                                            </div>
                                            <?php if (!empty($ses['session_note'])): ?>
                                                <div class="text-warning-emphasis fw-medium mt-1 pt-1 border-top border-light">
                                                    <i class="fa-solid fa-triangle-exclamation me-1"></i><?= e($ses['session_note']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-end gap-1 pt-2 border-top" style="border-color: rgba(0,0,0,0.06) !important;">
                                        <?php if (!empty($ses['teacher_id'])): ?>
                                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-2.5 py-1 extra-small fw-bold d-inline-flex align-items-center gap-1"
                                                onclick="sendTeacherReminder(<?= (int)$ses['teacher_id'] ?>, 'unrecorded_attendance', 'Nhắc nhở: Điểm danh ca học <?= htmlspecialchars(addslashes($ses['class_name'] ?? '')) ?>', 'Ca học lớp <?= htmlspecialchars(addslashes($ses['class_name'] ?? '')) ?> ngày <?= !empty($ses['lesson_date']) ? date('d/m/Y', strtotime($ses['lesson_date'])) : '' ?> hiện chưa có thông tin điểm danh. Thầy/Cô vui lòng cập nhật điểm danh.', '<?= url('teacher/attendance/' . $clsId) ?>', this)">
                                            <span class="material-symbols-outlined" style="font-size:0.85rem;">campaign</span>
                                            <span>Nhắc GV</span>
                                        </button>
                                        <?php endif; ?>
                                        <a href="<?= url('admin/classes/' . $clsId . '?highlight_session=' . $sesId . '&focus=attendance#session-' . $sesId) ?>" 
                                           class="btn btn-primary btn-sm rounded-pill px-3 py-1 extra-small fw-bold d-inline-flex align-items-center gap-1 shadow-xs">
                                            <span class="material-symbols-outlined" style="font-size:0.9rem;">visibility</span>
                                            <span>Chi tiết buổi học</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Tất cả các ca học đã qua đều được điểm danh đầy đủ.</p>
                    <?php endif; ?>
                </div>

                <!-- 3. Điểm danh trễ Tab (Detailed Operational Cards) -->
                <div class="tab-pane fade" id="tab-late-recorded" role="tabpanel">
                    <?php if (!empty($lateRecordedSessions)): ?>
                        <div class="row g-2">
                            <?php foreach ($lateRecordedSessions as $ses): 
                                $sesId = (int)($ses['session_id'] ?? 0);
                                $clsId = (int)($ses['class_id'] ?? 0);
                                $timeDisplay = !empty($ses['session_start_time']) ? substr($ses['session_start_time'], 0, 5) . (!empty($ses['session_end_time']) ? ' - ' . substr($ses['session_end_time'], 0, 5) : '') : '';
                            ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="p-3 rounded-3 border border-warning-subtle d-flex flex-column justify-content-between shadow-xs h-100" style="background: var(--surface-container-lowest);">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-3 d-flex flex-column align-items-center justify-content-center bg-warning-subtle text-warning-emphasis fw-bold" style="width:38px;height:38px;font-size:0.7rem;line-height:1.2;">
                                                    <span><?= !empty($ses['lesson_date']) ? date('d/m', strtotime($ses['lesson_date'])) : '' ?></span>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-bold text-dark text-truncate small"><?= e($ses['class_name'] ?? '') ?></h6>
                                                    <div class="text-outline extra-small"><?= $timeDisplay ? $timeDisplay . ' · ' : '' ?>Phòng <?= e($ses['session_room'] ?: 'Chưa xếp') ?></div>
                                                </div>
                                            </div>
                                            <span class="badge bg-warning-subtle text-warning-emphasis fw-bold">Trễ <?= (int)($ses['hours_late'] ?? 0) ?>h</span>
                                        </div>

                                        <div class="p-2 rounded-2 bg-light border mb-2" style="font-size:0.75rem;">
                                            <div class="d-flex justify-content-between text-secondary mb-1">
                                                <span>Giảng viên:</span>
                                                <strong class="text-dark"><?= e($ses['teacher_name'] ?? '') ?></strong>
                                            </div>
                                            <div class="d-flex justify-content-between text-secondary">
                                                <span>Ghi nhận lúc:</span>
                                                <strong class="text-secondary"><?= !empty($ses['last_recorded_at']) ? date('H:i d/m', strtotime($ses['last_recorded_at'])) : '—' ?></strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-end gap-1 pt-2 border-top" style="border-color: rgba(0,0,0,0.06) !important;">
                                        <a href="<?= url('admin/classes/' . $clsId . '?highlight_session=' . $sesId . '&focus=attendance#session-' . $sesId) ?>" 
                                           class="btn btn-outline-warning text-dark btn-sm rounded-pill px-3 py-1 extra-small fw-bold d-inline-flex align-items-center gap-1">
                                            <span class="material-symbols-outlined" style="font-size:0.9rem;">visibility</span>
                                            <span>Chi tiết buổi học</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Không có ca học nào bị điểm danh trễ quá 24h.</p>
                    <?php endif; ?>
                </div>

                <!-- 4. Cảnh báo bài học chưa cập nhật Tab -->
                <div class="tab-pane fade" id="tab-content-gaps" role="tabpanel">
                    <?php if (!empty($contentGaps)): ?>
                        <div class="row g-2">
                            <?php foreach ($contentGaps as $gap): 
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

                                    <div class="d-flex align-items-center justify-content-end gap-1 pt-2 border-top" style="border-color: rgba(0,0,0,0.06) !important;">
                                        <?php if (!empty($gap['teacher_id'])): ?>
                                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-2.5 py-1 extra-small fw-bold d-inline-flex align-items-center gap-1"
                                                onclick="sendTeacherReminder(<?= (int)$gap['teacher_id'] ?>, 'missing_lesson_plan', 'Nhắc nhở: Cập nhật bài học lớp <?= htmlspecialchars(addslashes($gap['class_name'] ?? '')) ?>', 'Buổi học ngày <?= !empty($gap['lesson_date']) ? date('d/m/Y', strtotime($gap['lesson_date'])) : '' ?> lớp <?= htmlspecialchars(addslashes($gap['class_name'] ?? '')) ?> hiện chưa có nội dung bài học. Thầy/Cô vui lòng cập nhật sớm.', '<?= url('teacher/lessons/create?class_id=' . $gapClassId) ?>', this)">
                                            <span class="material-symbols-outlined" style="font-size:0.85rem;">campaign</span>
                                            <span>Nhắc GV</span>
                                        </button>
                                        <?php endif; ?>
                                        <a href="<?= url('admin/classes/' . $gapClassId . '?tab=lessons#lesson-' . $gapLessonId) ?>" 
                                           class="btn btn-warning text-dark btn-sm rounded-pill px-3 py-1 extra-small fw-bold d-inline-flex align-items-center gap-1 shadow-xs">
                                            <span class="material-symbols-outlined" style="font-size:0.9rem;">edit_note</span>
                                            <span>Cập nhật bài</span>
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

                <!-- 5. Yêu cầu hỗ trợ Tab (Deep-linked) -->
                <div class="tab-pane fade" id="tab-support" role="tabpanel">
                    <?php if (!empty($pendingSupportList)): ?>
                        <div class="row g-2">
                            <?php foreach ($pendingSupportList as $sr): 
                                $srId = (int)($sr['id'] ?? 0);
                            ?>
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
                                    <a href="<?= url(($isManager ? 'manager' : 'admin') . '/support?highlight_id=' . $srId . '#ticket-' . $srId) ?>" 
                                       class="btn btn-info text-dark btn-sm rounded-pill px-3 py-1 extra-small fw-bold ms-2 flex-shrink-0 shadow-xs" style="font-size:0.75rem;">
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

                <!-- 6. Hợp đồng chờ ký Tab (Deep-linked) -->
                <div class="tab-pane fade" id="tab-contracts" role="tabpanel">
                    <?php if (!empty($pendingContractsList)): ?>
                        <div class="row g-2">
                            <?php foreach ($pendingContractsList as $ct): 
                                $ctId = (int)($ct['id'] ?? 0);
                            ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="p-2.5 px-3 rounded-3 border border-secondary-subtle d-flex align-items-center justify-content-between shadow-xs" style="background: var(--surface-container-lowest);">
                                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 bg-secondary-subtle text-secondary-emphasis" style="width:36px;height:36px;">
                                            <span class="material-symbols-outlined" style="font-size:1.1rem;">draw</span>
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="mb-0 fw-bold text-on-surface text-truncate small">HĐ #<?= $ctId ?> · <?= e($ct['user_name'] ?? 'Học viên') ?></p>
                                            <p class="mb-0 text-outline extra-small text-truncate" style="font-size:0.75rem;">
                                                <?= !empty($ct['created_at']) ? date('d/m/Y', strtotime($ct['created_at'])) : '' ?> · <span class="badge bg-secondary-subtle text-secondary-emphasis">Bản nháp</span>
                                            </p>
                                        </div>
                                    </div>
                                    <a href="<?= url(($isManager ? 'manager' : 'admin') . '/contracts?highlight_id=' . $ctId . '#contract-' . $ctId) ?>" 
                                       class="btn btn-secondary btn-sm rounded-pill px-3 py-1 extra-small fw-bold ms-2 flex-shrink-0 shadow-xs" style="font-size:0.75rem;">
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

                <!-- 7. Ghi danh chờ xếp lớp Tab (Deep-linked) -->
                <div class="tab-pane fade" id="tab-enrollments" role="tabpanel">
                    <?php if (!empty($pendingEnrollmentsList)): ?>
                        <div class="row g-2">
                            <?php foreach ($pendingEnrollmentsList as $enr): 
                                $enrId = (int)($enr['id'] ?? 0);
                            ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="p-2.5 px-3 rounded-3 border border-primary-subtle d-flex align-items-center justify-content-between shadow-xs" style="background: var(--surface-container-lowest);">
                                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 bg-primary-subtle text-primary-emphasis" style="width:36px;height:36px;">
                                            <span class="material-symbols-outlined" style="font-size:1.1rem;">how_to_reg</span>
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="mb-0 fw-bold text-on-surface text-truncate small"><?= e($enr['student_name'] ?? 'Học viên') ?></p>
                                            <p class="mb-0 text-outline extra-small text-truncate" style="font-size:0.75rem;">
                                                <?= e($enr['course_name'] ?? 'Khóa học') ?> · <span class="text-primary fw-semibold">Chờ xếp lớp</span>
                                            </p>
                                        </div>
                                    </div>
                                    <a href="<?= url(($isManager ? 'manager' : 'admin') . '/enrollments?highlight_id=' . $enrId . '#enrollment-' . $enrId) ?>" 
                                       class="btn btn-primary btn-sm rounded-pill px-3 py-1 extra-small fw-bold ms-2 flex-shrink-0 shadow-xs" style="font-size:0.75rem;">
                                        Xếp lớp
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Tất cả học viên ghi danh mới đều đã được xếp lớp.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     TIER 1.5: MAKER-CHECKER & ACADEMIC REPOSITORY BENTO PULSE
     ═══════════════════════════════════════════════════════════════════ -->
<div class="row g-4 mb-4">
    <!-- Panel 1: Yêu cầu Phê duyệt Maker-Checker (7 cols on xl) -->
    <div class="col-12 col-xl-7">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h2 class="fs-5 fw-bolder mb-0 text-on-surface d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary fs-4">pending_actions</span>
                        Yêu cầu Phê duyệt Thay đổi
                    </h2>
                </div>
                <a href="<?= url('admin/change-requests') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold small">
                    Xem danh sách →
                </a>
            </div>

            <!-- Bento 4 Mini Cards -->
            <div class="row g-2 mb-3">
                <div class="col-6 col-md-3">
                    <a href="<?= url('admin/change-requests') ?>" class="text-decoration-none">
                        <div class="p-3 rounded-3 border-start border-4 border-primary h-100 hover-elevate" style="background: var(--surface-container-low);">
                            <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Tổng yêu cầu</span>
                            <div class="h4 mb-0 fw-extrabold text-on-surface mt-1"><?= number_format($approvalStats['total'] ?? 0) ?></div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="<?= url('admin/change-requests?status=pending') ?>" class="text-decoration-none">
                        <div class="p-3 rounded-3 border-start border-4 border-warning h-100 hover-elevate" style="background: var(--surface-container-low);">
                            <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Chờ duyệt</span>
                            <div class="h4 mb-0 fw-extrabold text-warning mt-1"><?= number_format($approvalStats['pending'] ?? 0) ?></div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="<?= url('admin/change-requests?status=approved') ?>" class="text-decoration-none">
                        <div class="p-3 rounded-3 border-start border-4 border-success h-100 hover-elevate" style="background: var(--surface-container-low);">
                            <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Đã duyệt</span>
                            <div class="h4 mb-0 fw-extrabold text-success mt-1"><?= number_format($approvalStats['approved'] ?? 0) ?></div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="<?= url('admin/change-requests?status=rejected') ?>" class="text-decoration-none">
                        <div class="p-3 rounded-3 border-start border-4 border-danger h-100 hover-elevate" style="background: var(--surface-container-low);">
                            <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Từ chối</span>
                            <div class="h4 mb-0 fw-extrabold text-danger mt-1"><?= number_format($approvalStats['rejected'] ?? 0) ?></div>
                        </div>
                    </a>
                </div>
            </div>

            <?php 
                $appTotal = (int)($approvalStats['total'] ?? 0);
                $appDone = (int)($approvalStats['approved'] ?? 0) + (int)($approvalStats['rejected'] ?? 0);
                $processRate = $appTotal > 0 ? round(($appDone / $appTotal) * 100) : 100;
            ?>
            <div class="d-flex align-items-center justify-content-between text-outline small pt-2 border-top" style="border-color: var(--outline-variant) !important;">
                <span>Tiến độ xử lý phê duyệt:</span>
                <span class="fw-bold <?= $processRate >= 90 ? 'text-success' : 'text-warning' ?>"><?= $processRate ?>% (<?= $appDone ?>/<?= $appTotal ?> đã xử lý)</span>
            </div>
        </div>
    </div>

    <!-- Panel 2: Ngân hàng Đề thi & Bài tập (5 cols on xl) -->
    <div class="col-12 col-xl-5">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h2 class="fs-5 fw-bolder mb-0 text-on-surface d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary fs-4">quiz</span>
                        Ngân hàng Đề thi & Bài tập
                    </h2>
                </div>
                <a href="<?= url('admin/quizzes') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold small">
                    Quản lý →
                </a>
            </div>

            <!-- Bento 4 Mini Cards -->
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <div class="p-3 rounded-3 d-flex align-items-center gap-3" style="background: var(--surface-container-low);">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: rgba(22, 83, 142, 0.12); color: var(--primary);">
                            <span class="material-symbols-outlined fs-5">assignment</span>
                        </div>
                        <div>
                            <div class="h5 mb-0 fw-extrabold text-on-surface"><?= number_format($quizStats['total'] ?? 0) ?></div>
                            <span class="text-outline small fw-semibold" style="font-size: .72rem;">Tổng bài tập</span>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-3 d-flex align-items-center gap-3" style="background: var(--surface-container-low);">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: rgba(5, 150, 105, 0.12); color: #059669;">
                            <span class="material-symbols-outlined fs-5">visibility</span>
                        </div>
                        <div>
                            <div class="h5 mb-0 fw-extrabold text-success"><?= number_format($quizStats['active'] ?? 0) ?></div>
                            <span class="text-outline small fw-semibold" style="font-size: .72rem;">Đang mở thi</span>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-3 d-flex align-items-center gap-3" style="background: var(--surface-container-low);">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: rgba(217, 119, 6, 0.12); color: #d97706;">
                            <span class="material-symbols-outlined fs-5">format_list_numbered</span>
                        </div>
                        <div>
                            <div class="h5 mb-0 fw-extrabold text-warning"><?= number_format($quizStats['questions'] ?? 0) ?></div>
                            <span class="text-outline small fw-semibold" style="font-size: .72rem;">Tổng câu hỏi</span>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-3 d-flex align-items-center gap-3" style="background: var(--surface-container-low);">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: rgba(220, 38, 38, 0.12); color: #dc2626;">
                            <span class="material-symbols-outlined fs-5">visibility_off</span>
                        </div>
                        <div>
                            <div class="h5 mb-0 fw-extrabold text-danger"><?= number_format($quizStats['hidden'] ?? 0) ?></div>
                            <span class="text-outline small fw-semibold" style="font-size: .72rem;">Tạm ẩn</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between gap-2 pt-2 border-top small" style="border-color: var(--outline-variant) !important;">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1">Nghe: <?= (int)($quizStats['skills']['listening'] ?? 0) ?></span>
                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">Đọc: <?= (int)($quizStats['skills']['reading'] ?? 0) ?></span>
                <span class="badge bg-warning-subtle text-dark rounded-pill px-2 py-1">Viết: <?= (int)($quizStats['skills']['writing'] ?? 0) ?></span>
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
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <h2 class="fs-5 fw-bolder mb-0 text-on-surface">Xu hướng Ghi danh & Tuyển sinh</h2>
                </div>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold">
                    <span class="material-symbols-outlined align-middle fs-6 me-1">bar_chart</span> Tuyển sinh
                </span>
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
                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold">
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
                                <span class="fw-semibold">Xuất sắc (8.0+)</span>
                            </span>
                            <strong class="text-success"><?= (int)$gradeDist['excellent'] ?></strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 clickable-row" 
                             style="background: rgba(37, 99, 235, 0.08); cursor: pointer;" 
                             onclick="window.location.href='<?= url('admin/reports#academicResultsSection') ?>'"
                             title="Xem chi tiết kết quả học vụ">
                            <span class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: #2563eb;"></span>
                                <span class="fw-semibold">Khá (6.5 – 7.9)</span>
                            </span>
                            <strong class="text-primary"><?= (int)$gradeDist['good'] ?></strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 clickable-row" 
                             style="background: rgba(217, 119, 6, 0.08); cursor: pointer;" 
                             onclick="window.location.href='<?= url('admin/reports#academicResultsSection') ?>'"
                             title="Xem chi tiết kết quả học vụ">
                            <span class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: #d97706;"></span>
                                <span class="fw-semibold">Trung bình (5.0 – 6.4)</span>
                            </span>
                            <strong class="text-warning"><?= (int)$gradeDist['average'] ?></strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 clickable-row" 
                             style="background: rgba(220, 38, 38, 0.08); cursor: pointer;" 
                             onclick="window.location.href='<?= url('admin/reports#studentAlertSection') ?>'"
                             title="Xem danh sách học viên cần hỗ trợ">
                            <span class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: #dc2626;"></span>
                                <span class="fw-semibold">Cần hỗ trợ (Dưới 5.0)</span>
                            </span>
                            <strong class="text-danger"><?= (int)$gradeDist['weak'] ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     6. TIER 3: EXECUTIVE OPERATIONAL PULSE (Bento 3 Panels)
     ═══════════════════════════════════════════════════════════════════ -->
<div class="row g-4 mb-4">
    <!-- Panel 1: Lớp học đang mở & Tỷ lệ lấp đầy (4 cols on xl, responsive on smaller screens) -->
    <div class="col-12 col-md-6 col-xl-4">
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
                            <div class="p-3 rounded-3 hover-row" style="background: var(--surface-container-low); cursor: pointer;" onclick="window.location.href='<?= url('admin/classes/' . $class['id']) ?>'">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-on-surface text-truncate flex-grow-1 me-2" title="<?= e($class['name']) ?>"><?= e($class['name']) ?></span>
                                    <span class="badge <?= $pct >= 85 ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' ?> rounded-pill text-nowrap flex-shrink-0">
                                        <?= $cnt ?>/<?= $max ?> HV (<?= $pct ?>%)
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-outline small mb-2">
                                    <span class="text-truncate flex-grow-1 me-2" title="<?= e($class['course_name'] ?? 'Chưa gán khóa') ?>"><?= e($class['course_name'] ?? 'Chưa gán khóa') ?></span>
                                    <span class="text-nowrap flex-shrink-0">GV: <?= e($class['teacher_name'] ?? 'Chưa có') ?></span>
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

    <!-- Panel 2: Học viên Cần lưu ý / Nguy cơ bỏ học (4 cols on xl, responsive on smaller screens) -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card-custom h-100 overflow-hidden border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--outline-variant) !important;">
                <div class="overflow-hidden me-2">
                    <h2 class="fs-5 fw-bolder mb-0 text-on-surface text-truncate">Cảnh báo Học viên</h2>
                </div>
                <a href="<?= url('admin/reports') ?>" class="text-decoration-none fw-bold text-primary-custom small text-nowrap flex-shrink-0">Báo cáo →</a>
            </div>
            <div class="p-3">
                <?php if (!empty($atRiskStudents)): ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach (array_slice($atRiskStudents, 0, 4) as $st): ?>
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3 hover-row" 
                                 style="background: var(--surface-container-low); cursor: pointer;" 
                                 onclick="window.location.href='<?= url('admin/users/edit/' . $st['id']) ?>'">
                                <?= renderAvatar($st['avatar'] ?? null, $st['full_name'], 38, '.75rem', '', 'student') ?>
                                <div class="flex-grow-1 overflow-hidden" style="min-width: 0;">
                                    <p class="fw-bold mb-0 text-truncate text-on-surface" title="<?= e($st['full_name']) ?>"><?= e($st['full_name']) ?></p>
                                    <p class="text-outline mb-0 small text-truncate" title="<?= e($st['email']) ?>"><?= e($st['email']) ?></p>
                                </div>
                                <div class="text-end flex-shrink-0 text-nowrap ms-2">
                                    <span class="badge bg-danger-subtle text-danger fw-bold rounded-pill mb-1 d-inline-block">
                                        <?= (int)$st['attendance_rate'] ?>% CC
                                    </span>
                                    <small class="text-outline d-block" style="font-size: .72rem;">GPA: <?= number_format((float)$st['gpa'], 1) ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center text-outline py-4">
                        <span class="material-symbols-outlined fs-2 text-success mb-1">verified</span>
                        <p class="mb-0 small text-success fw-semibold">Tất cả học viên đều duy trì chuyên cần & kết quả tốt.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Panel 3: Hiệu suất & Xếp hạng Giảng viên (4 cols on xl, responsive on smaller screens) -->
    <div class="col-12 col-md-12 col-xl-4">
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
                                 onclick="window.location.href='<?= url('admin/users/edit/' . $tc['id']) ?>'">
                                <?= renderAvatar($tc['avatar'] ?? null, $tc['full_name'], 38, '.75rem', '', 'teacher') ?>
                                <div class="flex-grow-1 overflow-hidden" style="min-width: 0;">
                                    <p class="fw-bold mb-0 text-truncate text-on-surface" title="<?= e($tc['full_name']) ?>"><?= e($tc['full_name']) ?></p>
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
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     7. TIER 4: RECENT AUDIT TRAIL & QUICK ACTIVITY
     ═══════════════════════════════════════════════════════════════════ -->
<div class="row g-4">
    <!-- Audit Trail Pulse (7 cols) -->
    <div class="col-12 col-xl-7">
        <div class="card-custom h-100 overflow-hidden border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--outline-variant) !important;">
                <div>
                    <h2 class="fs-5 fw-bolder mb-1 text-on-surface">Nhật ký Hoạt động</h2>
                    <p class="text-outline mb-0 small">Các thao tác dữ liệu quan trọng gần nhất.</p>
                </div>
                <a href="<?= url('admin/audit-logs') ?>" class="text-decoration-none fw-bold text-primary-custom small">Xem toàn bộ →</a>
            </div>
            <div class="p-3">
                <?php if (!empty($recentLogs)): ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($recentLogs as $log): 
                            $badgeColor = match ($log['user_role'] ?? '') {
                                'admin' => 'bg-danger-subtle text-danger',
                                'manager' => 'bg-primary-subtle text-primary',
                                'teacher' => 'bg-warning-subtle text-warning',
                                default => 'bg-secondary-subtle text-secondary'
                            };
                        ?>
                            <div class="p-3 rounded-3 hover-row clickable-row" 
                                 style="background: var(--surface-container-low); cursor: pointer;"
                                 onclick="window.location.href='<?= url('admin/audit-logs#log-' . ($log['id'] ?? '')) ?>'"
                                 title="Xem chi tiết trong Nhật ký hệ thống">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge <?= $badgeColor ?> rounded-pill px-2 py-1" style="font-size: .68rem;">
                                            <?= strtoupper(e($log['user_role'] ?? 'SYSTEM')) ?>
                                        </span>
                                        <strong class="text-on-surface small"><?= e($log['user_name'] ?? 'Hệ thống') ?></strong>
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

    <!-- Quick Links & System Shortcuts (5 cols) -->
    <div class="col-12 col-xl-5">
        <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4 d-flex flex-column justify-content-between" style="background: var(--surface-container-lowest);">
            <div>
                <div class="mb-3">
                    <h2 class="fs-5 fw-bolder mb-0 text-on-surface">Trung tâm Thao tác Nhanh</h2>
                </div>

                <div class="d-grid gap-2">
                    <a href="<?= url('admin/contracts') ?>" class="btn btn-outline-secondary p-3 rounded-3 text-start d-flex align-items-center gap-3 border" style="background: var(--surface-container-low);">
                        <span class="material-symbols-outlined text-primary fs-3">description</span>
                        <div class="flex-grow-1">
                            <strong class="d-block text-on-surface" style="font-size: .9rem;">Quản lý Hợp đồng & Cam kết</strong>
                            <small class="text-outline">Kiểm tra hợp đồng đào tạo học viên & HĐLĐ giáo viên</small>
                        </div>
                        <span class="material-symbols-outlined text-outline">chevron_right</span>
                    </a>

                    <a href="<?= url('assessments') ?>" class="btn btn-outline-secondary p-3 rounded-3 text-start d-flex align-items-center gap-3 border" style="background: var(--surface-container-low);">
                        <span class="material-symbols-outlined text-success fs-3">assignment_turned_in</span>
                        <div class="flex-grow-1">
                            <strong class="d-block text-on-surface" style="font-size: .9rem;">Khảo sát & Đánh giá Chất lượng</strong>
                            <small class="text-outline">Xem phiếu đánh giá kết quả học tập</small>
                        </div>
                        <span class="material-symbols-outlined text-outline">chevron_right</span>
                    </a>

                    <a href="<?= url('admin/support') ?>" class="btn btn-outline-secondary p-3 rounded-3 text-start d-flex align-items-center gap-3 border" style="background: var(--surface-container-low);">
                        <span class="material-symbols-outlined text-warning fs-3">support_agent</span>
                        <div class="flex-grow-1">
                            <strong class="d-block text-on-surface" style="font-size: .9rem;">Yêu cầu Hỗ trợ & Khiếu nại</strong>
                            <small class="text-outline">Giám sát tiến độ giải quyết thắc mắc của học viên</small>
                        </div>
                        <span class="material-symbols-outlined text-outline">chevron_right</span>
                    </a>
                </div>
            </div>

            <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center text-outline small" style="border-color: var(--outline-variant) !important;">
                <span>Hệ thống: <?= APP_NAME ?></span>
                <span>Phiên bản Quản trị 2.0</span>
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

function openAlertTab(tabId) {
    // 1. Highlight active card tab
    document.querySelectorAll('#actionCenterCards .action-card-tab').forEach(card => {
        if (card.getAttribute('data-target-tab') === tabId) {
            card.classList.add('active-card');
        } else {
            card.classList.remove('active-card');
        }
    });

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

function sendTeacherReminder(teacherId, type, title, content, linkUrl, btn) {
    if (!teacherId) {
        alert('Không tìm thấy thông tin giáo viên phụ trách ca học này.');
        return;
    }

    const originalHtml = btn ? btn.innerHTML : '';
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Đang gửi...';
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
                btn.innerHTML = '<span class="material-symbols-outlined" style="font-size:0.9rem;">check_circle</span> Đã nhắc GV';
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
                btn.innerHTML = originalHtml;
            }
        }
    })
    .catch(err => {
        console.error(err);
        alert('Lỗi kết nối máy chủ khi gửi nhắc nhở.');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {

    toggleCustomDates(document.getElementById('datePresetSelect')?.value || '');

    const collapseEl = document.getElementById('alertDetailsCollapse');
    if (collapseEl) {
        collapseEl.addEventListener('show.bs.collapse', function() {
            updateAlertToggleButton(true);
        });
        collapseEl.addEventListener('hide.bs.collapse', function() {
            updateAlertToggleButton(false);
        });
    }

    const styles = getComputedStyle(document.body);
    const primaryColor = styles.getPropertyValue('--primary').trim() || '#16538e';
    const textColor = styles.getPropertyValue('--on-surface').trim() || '#0d1c38';
    const outlineColor = styles.getPropertyValue('--outline').trim() || '#888888';
    const gridColor = styles.getPropertyValue('--outline-variant').trim() || 'rgba(0,0,0,0.06)';

    // ── 1. Enrollment Trend Chart (Bar + Line) ──────────────────────
    const enrollmentCanvas = document.getElementById('enrollmentTrendChart');
    if (enrollmentCanvas && typeof Chart !== 'undefined') {
        const trend = <?= json_encode($trend, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        const enrollmentChart = new Chart(enrollmentCanvas, {
            data: {
                labels: trend.labels || [],
                datasets: [
                    {
                        type: 'bar',
                        label: 'Ghi danh thực tế',
                        data: trend.values || [],
                        backgroundColor: primaryColor + 'D9',
                        borderColor: primaryColor,
                        borderWidth: 1,
                        borderRadius: 6,
                        barPercentage: 0.45
                    },
                    {
                        type: 'line',
                        label: 'Đường xu hướng',
                        data: trend.values || [],
                        borderColor: '#F49819',
                        backgroundColor: 'transparent',
                        borderWidth: 2.5,
                        tension: 0.35,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#F49819'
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
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: outlineColor,
                            font: { size: 11 }
                        },
                        grid: {
                            color: gridColor
                        }
                    },
                    x: {
                        ticks: {
                            color: outlineColor,
                            font: { size: 11 }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Click on bar drill-down
        enrollmentCanvas.onclick = function(evt) {
            const activePoints = enrollmentChart.getElementsAtEventForMode(evt, 'nearest', { intersect: true }, true);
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

        let gradeChartInstance = new Chart(gradeCanvas, {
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
