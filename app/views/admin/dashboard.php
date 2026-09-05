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
if ($pendingChangeRequests === 0 && class_exists('ChangeRequestModel')) {
    try {
        $pendingChangeRequests = (new ChangeRequestModel())->countPending();
    } catch (\Throwable $e) {}
}
$totalActionItems = (int)($compliance['total_alerts'] ?? 0) + $pendingSupport + $pendingContracts + $pendingEnrollments + $pendingChangeRequests;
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
        border: 1px solid #e2e8f0 !important;
        break-inside: avoid;
    }
}
</style>

<!-- ═══════════════════════════════════════════════════════════════════
     1. ADMIN EXECUTIVE HEADER & CONTROLS
     ═══════════════════════════════════════════════════════════════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 pb-2 border-bottom" style="border-color: var(--outline-variant) !important;">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h1 class="h3 fw-extrabold mb-0 text-on-surface">Bảng Điều Khiển Quản Trị Hệ Thống</h1>
            <span class="badge rounded-pill px-3 py-1 fw-bold bg-primary text-white" style="font-size: 0.78rem;">
                <span class="material-symbols-outlined align-middle fs-6 me-1">admin_panel_settings</span>
                Administrator
            </span>
        </div>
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
     3. SMART EXECUTIVE ACTION & COMPLIANCE COMMAND CENTER
     ═══════════════════════════════════════════════════════════════════ -->
<?php if ($totalActionItems > 0): ?>
<div class="card-custom p-4 mb-4 border-0 shadow-sm rounded-4 position-relative overflow-hidden" 
     id="complianceActionCenter"
     style="background: linear-gradient(135deg, rgba(244, 152, 25, 0.12) 0%, rgba(220, 38, 38, 0.08) 100%); border-left: 5px solid #F49819 !important;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-start gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" 
                 style="width: 46px; height: 46px; background: rgba(244, 152, 25, 0.2); color: #d97706;">
                <span class="material-symbols-outlined fs-4">crisis_alert</span>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h5 class="fw-bold mb-0 text-on-surface">Trung tâm Xử lý Khẩn cấp & Cần Phê duyệt</h5>
                    <span class="badge bg-danger rounded-pill px-2 py-1 small"><?= $totalActionItems ?> mục cần xử lý</span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                    <?php if ($pendingChangeRequests > 0): ?>
                        <a href="<?= url('admin/change-requests') ?>" class="badge bg-warning text-dark rounded-pill px-3 py-2 text-decoration-none fw-semibold d-inline-flex align-items-center gap-1 shadow-sm clickable-interactive">
                            <span class="material-symbols-outlined fs-6">pending_actions</span>
                            <?= $pendingChangeRequests ?> yêu cầu thay đổi chờ duyệt
                        </a>
                    <?php endif; ?>
                    <?php if (count($compliance['not_recorded'] ?? []) > 0): ?>
                        <a href="<?= url('admin/reports/compliance#tabNotRecorded') ?>" class="badge bg-danger text-white rounded-pill px-3 py-2 text-decoration-none fw-semibold d-inline-flex align-items-center gap-1 shadow-sm clickable-interactive">
                            <span class="material-symbols-outlined fs-6">event_busy</span>
                            <?= count($compliance['not_recorded']) ?> ca chưa điểm danh
                        </a>
                    <?php endif; ?>
                    <?php if (count($compliance['late_recorded'] ?? []) > 0): ?>
                        <a href="<?= url('admin/reports/compliance#tabLate') ?>" class="badge bg-warning text-dark rounded-pill px-3 py-2 text-decoration-none fw-semibold d-inline-flex align-items-center gap-1 shadow-sm clickable-interactive">
                            <span class="material-symbols-outlined fs-6">schedule</span>
                            <?= count($compliance['late_recorded']) ?> ca điểm danh trễ >24h
                        </a>
                    <?php endif; ?>
                    <?php if (count($compliance['content_gaps'] ?? []) > 0): ?>
                        <a href="<?= url('admin/reports/compliance#contentGapsSection') ?>" class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2 text-decoration-none fw-semibold d-inline-flex align-items-center gap-1 border border-danger-subtle clickable-interactive">
                            <span class="material-symbols-outlined fs-6">menu_book</span>
                            <?= count($compliance['content_gaps']) ?> ca chưa có giáo án
                        </a>
                    <?php endif; ?>
                    <?php if ($pendingSupport > 0): ?>
                        <a href="<?= url('admin/support') ?>" class="badge bg-info text-white rounded-pill px-3 py-2 text-decoration-none fw-semibold d-inline-flex align-items-center gap-1 shadow-sm clickable-interactive">
                            <span class="material-symbols-outlined fs-6">support_agent</span>
                            <?= $pendingSupport ?> yêu cầu hỗ trợ chờ duyệt
                        </a>
                    <?php endif; ?>
                    <?php if ($pendingContracts > 0): ?>
                        <a href="<?= url('admin/contracts') ?>" class="badge bg-secondary text-white rounded-pill px-3 py-2 text-decoration-none fw-semibold d-inline-flex align-items-center gap-1 shadow-sm clickable-interactive">
                            <span class="material-symbols-outlined fs-6">description</span>
                            <?= $pendingContracts ?> hợp đồng nháp cần ký
                        </a>
                    <?php endif; ?>
                    <?php if ($pendingEnrollments > 0): ?>
                        <a href="<?= url('admin/enrollments') ?>" class="badge bg-primary text-white rounded-pill px-3 py-2 text-decoration-none fw-semibold d-inline-flex align-items-center gap-1 shadow-sm clickable-interactive">
                            <span class="material-symbols-outlined fs-6">how_to_reg</span>
                            <?= $pendingEnrollments ?> ghi danh chờ xếp lớp
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 no-print">
            <a href="<?= url('admin/reports/compliance#attendanceComplianceSection') ?>" class="btn btn-warning btn-sm rounded-pill px-3 py-2 fw-bold text-dark shadow-sm clickable-interactive">
                Xử lý tuân thủ ngay <span class="material-symbols-outlined align-middle fs-6">arrow_forward</span>
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════════════════════
     4. TIER 1: 4 EXECUTIVE BENTO METRIC CARDS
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
                        <span class="text-outline text-uppercase fw-bold small" style="letter-spacing: .05em; font-size: .72rem;">Chất lượng Học vụ (Pass Rate)</span>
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
     TIER 1.5: MAKER-CHECKER & ACADEMIC REPOSITORY BENTO PULSE
     ═══════════════════════════════════════════════════════════════════ -->
<div class="row g-4 mb-4">
    <!-- Panel 1: Yêu cầu Phê duyệt Maker-Checker (7 cols on xl) -->
    <div class="col-12 col-xl-7">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h2 class="fs-5 fw-bolder mb-1 text-on-surface d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary fs-4">pending_actions</span>
                        Yêu cầu Phê duyệt Thay đổi (Maker-Checker)
                    </h2>
                    <p class="text-outline mb-0 small">Giám sát các đề xuất thay đổi dữ liệu nhân sự, lớp học, khóa học và hợp đồng.</p>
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
                    <h2 class="fs-5 fw-bolder mb-1 text-on-surface d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary fs-4">quiz</span>
                        Ngân hàng Đề thi & Bài tập
                    </h2>
                    <p class="text-outline mb-0 small">Kho học liệu kiểm tra 3 kỹ năng chuẩn IELTS.</p>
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
                    <h2 class="fs-5 fw-bolder mb-1 text-on-surface">Xu hướng Ghi danh & Tuyển sinh (6 tháng)</h2>
                    <p class="text-outline mb-0 small">Số lượng học viên đăng ký mới qua từng tháng. Click vào cột để xem chi tiết.</p>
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
                    <h2 class="fs-5 fw-bolder mb-1 text-on-surface">Phổ điểm Học tập Toàn Trung tâm</h2>
                    <p class="text-outline mb-0 small">Thống kê kết quả từ toàn bộ bài kiểm tra & bài tập đã chấm.</p>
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
                                <span class="fw-semibold">Xuất sắc (\(\ge 8.0\))</span>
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
                                <span class="fw-semibold">Cần hỗ trợ (\(< 5.0\))</span>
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
                    <h2 class="fs-5 fw-bolder mb-1 text-on-surface text-truncate">Lớp học Hoạt động</h2>
                    <p class="text-outline mb-0 small text-truncate">Sĩ số & Phòng học.</p>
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
                    <h2 class="fs-5 fw-bolder mb-1 text-on-surface text-truncate">Cảnh báo Học viên</h2>
                    <p class="text-outline mb-0 small text-truncate">Học viên chuyên cần thấp hoặc điểm yếu.</p>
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
                    <h2 class="fs-5 fw-bolder mb-1 text-on-surface text-truncate">Đội ngũ Giảng viên</h2>
                    <p class="text-outline mb-0 small text-truncate">Hiệu suất giảng dạy & chấm điểm.</p>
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
                    <h2 class="fs-5 fw-bolder mb-1 text-on-surface">Nhật ký Hoạt động & Kiểm toán Hệ thống</h2>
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
                <h2 class="fs-5 fw-bolder mb-1 text-on-surface">Trung tâm Thao tác Nhanh</h2>
                <p class="text-outline mb-3 small">Các tác vụ thường nhật dành cho Lãnh đạo & Quản trị.</p>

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
                            <small class="text-outline">Xem phản hồi của học viên về chất lượng giờ dạy</small>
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

document.addEventListener('DOMContentLoaded', function () {
    toggleCustomDates(document.getElementById('datePresetSelect')?.value || '');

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
