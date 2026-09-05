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
$totalActionItems= $unrecordedCount + $lateCount + $materialCount + $supportCount + $contractsCount + $enrollmentsCount + $changeRequestsCount;
?>

<style>
@media print {
    .sidebar, .navbar, .header-navbar, #app-sidebar, #app-navbar, .btn, form, #managerActionCenter, .nav-pills, .badge-action-bar, .no-print, footer, .footer {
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
</style>

<!-- ═══ HEADER BAR: Title, Date Filter & Quick Export ═══ -->
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h1 class="fs-3 fw-bolder mb-0 text-dark">Trung tâm Điều hành & Quản lý Học vụ</h1>
            <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-1 rounded-pill fw-bold" style="font-size: 0.75rem;">
                <span class="material-symbols-outlined align-middle me-1" style="font-size: 0.9rem;">shield_person</span>
                Giám đốc / Manager
            </span>
        </div>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2 no-print">
        <!-- Bộ lọc thời gian -->
        <form method="GET" action="<?= url('manager/dashboard') ?>" class="d-flex flex-wrap align-items-center gap-2" id="managerFilterForm">
            <select name="date_preset" id="datePresetSelect" class="form-select form-select-sm rounded-pill px-3 fw-semibold" onchange="toggleCustomDates(this.value)" style="min-width: 150px;">
                <option value="" <?= empty($preset) ? 'selected' : '' ?>>Toàn thời gian</option>
                <option value="today" <?= $preset === 'today' ? 'selected' : '' ?>>Hôm nay</option>
                <option value="week" <?= $preset === 'week' ? 'selected' : '' ?>>Tuần này</option>
                <option value="month" <?= $preset === 'month' ? 'selected' : '' ?>>Tháng này</option>
                <option value="custom" <?= $preset === 'custom' ? 'selected' : '' ?>>Tùy chỉnh ngày</option>
            </select>
            
            <div id="customDateRange" class="d-flex align-items-center gap-1 <?= $preset === 'custom' ? '' : 'd-none' ?>">
                <input type="date" name="start_date" id="global_start_date" class="form-control form-control-sm rounded-pill px-2" value="<?= e($filters['start_date'] ?? '') ?>" onchange="validateDates()">
                <span class="text-outline small">-</span>
                <input type="date" name="end_date" id="global_end_date" class="form-control form-control-sm rounded-pill px-2" value="<?= e($filters['end_date'] ?? '') ?>" onchange="validateDates()">
            </div>
            
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6">filter_alt</span>
                <span>Lọc</span>
            </button>
        </form>

        <!-- In / Xuất PDF -->
        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1" onclick="window.print()" title="In hoặc xuất PDF toàn bộ báo cáo">
            <span class="material-symbols-outlined fs-6">print</span>
            <span class="d-none d-sm-inline">In / Xuất PDF</span>
        </button>
    </div>
</div>

<!-- ═══ SMART EXECUTIVE ACTION CENTER (Trung tâm Xử lý Khẩn cấp & Cần Phê duyệt) ═══ -->
<div class="card-custom border-0 shadow-sm rounded-4 overflow-hidden mb-4" id="managerActionCenter" style="background: linear-gradient(135deg, var(--surface-container-lowest) 0%, var(--surface-container-low) 100%); border-left: 4px solid var(--primary) !important;">
    <div class="p-3 p-md-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 <?= $totalActionItems > 0 ? 'bg-danger-subtle text-danger pulse-badge' : 'bg-success-subtle text-success' ?>" style="width: 48px; height: 48px;">
                    <span class="material-symbols-outlined fs-4"><?= $totalActionItems > 0 ? 'priority_high' : 'task_alt' ?></span>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="fw-bolder mb-0 text-dark">Trung tâm Xử lý Khẩn cấp & Cần Phê duyệt</h5>
                        <span class="badge <?= $totalActionItems > 0 ? 'bg-danger' : 'bg-success' ?> rounded-pill px-2 py-1 small fw-bold">
                            <?= $totalActionItems > 0 ? $totalActionItems . ' tác vụ cần xử lý' : 'Hệ thống vận hành tối ưu' ?>
                        </span>
                    </div>
                    <p class="text-outline small mb-0">Tự động phát hiện các vi phạm kỷ luật giảng dạy, đơn hỗ trợ tồn đọng và học viên cần xếp lớp.</p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="<?= url('manager/reports/compliance') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1">
                    <span class="material-symbols-outlined fs-6">fact_check</span>
                    <span>Báo cáo Tuân thủ</span>
                </a>
            </div>
        </div>

        <?php if ($totalActionItems > 0): ?>
        <div class="row g-2 mt-3 pt-3 border-top" style="border-color: rgba(0,0,0,0.06) !important;">
            <!-- Yêu cầu phê duyệt thay đổi dữ liệu -->
            <?php if ($changeRequestsCount > 0): ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <a href="<?= url('manager/change-requests') ?>" class="d-flex align-items-center justify-content-between p-2 px-3 rounded-3 text-decoration-none border border-warning-subtle bg-warning-subtle bg-opacity-25 hover-shadow transition-all">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-warning-emphasis fs-5">pending_actions</span>
                        <span class="small fw-bold text-warning-emphasis">Phê duyệt thay đổi chờ xử lý</span>
                    </div>
                    <span class="badge bg-warning text-dark rounded-pill fw-bolder"><?= $changeRequestsCount ?></span>
                </a>
            </div>
            <?php endif; ?>

            <!-- Ca học chưa điểm danh -->
            <?php if ($unrecordedCount > 0): ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <a href="<?= url('manager/reports/compliance') ?>" class="d-flex align-items-center justify-content-between p-2 px-3 rounded-3 text-decoration-none border border-danger-subtle bg-danger-subtle bg-opacity-25 hover-shadow transition-all">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-danger fs-5">event_busy</span>
                        <span class="small fw-bold text-danger-emphasis">Chưa điểm danh (Quá hạn)</span>
                    </div>
                    <span class="badge bg-danger rounded-pill fw-bolder"><?= $unrecordedCount ?></span>
                </a>
            </div>
            <?php endif; ?>

            <!-- Điểm danh trễ > 24h -->
            <?php if ($lateCount > 0): ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <a href="<?= url('manager/reports/compliance') ?>" class="d-flex align-items-center justify-content-between p-2 px-3 rounded-3 text-decoration-none border border-warning-subtle bg-warning-subtle bg-opacity-25 hover-shadow transition-all">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-warning-emphasis fs-5">history_toggle_off</span>
                        <span class="small fw-bold text-warning-emphasis">Điểm danh trễ &gt;24 giờ</span>
                    </div>
                    <span class="badge bg-warning text-dark rounded-pill fw-bolder"><?= $lateCount ?></span>
                </a>
            </div>
            <?php endif; ?>

            <!-- Buổi học thiếu giáo án -->
            <?php if ($materialCount > 0): ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <a href="<?= url('manager/reports/compliance') ?>" class="d-flex align-items-center justify-content-between p-2 px-3 rounded-3 text-decoration-none border border-warning-subtle bg-warning-subtle bg-opacity-25 hover-shadow transition-all">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-warning-emphasis fs-5">menu_book</span>
                        <span class="small fw-bold text-warning-emphasis">Chưa soạn giáo án (&lt;7 ngày)</span>
                    </div>
                    <span class="badge bg-warning text-dark rounded-pill fw-bolder"><?= $materialCount ?></span>
                </a>
            </div>
            <?php endif; ?>

            <!-- Yêu cầu hỗ trợ / Khiếu nại chờ duyệt -->
            <?php if ($supportCount > 0): ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <a href="<?= url('manager/support') ?>" class="d-flex align-items-center justify-content-between p-2 px-3 rounded-3 text-decoration-none border border-info-subtle bg-info-subtle bg-opacity-25 hover-shadow transition-all">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-info-emphasis fs-5">support_agent</span>
                        <span class="small fw-bold text-info-emphasis">Yêu cầu hỗ trợ chờ duyệt</span>
                    </div>
                    <span class="badge bg-info text-dark rounded-pill fw-bolder"><?= $supportCount ?></span>
                </a>
            </div>
            <?php endif; ?>

            <!-- Hợp đồng nháp chờ ký -->
            <?php if ($contractsCount > 0): ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <a href="<?= url('manager/contracts') ?>" class="d-flex align-items-center justify-content-between p-2 px-3 rounded-3 text-decoration-none border border-secondary-subtle bg-secondary-subtle bg-opacity-25 hover-shadow transition-all">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-secondary fs-5">draw</span>
                        <span class="small fw-bold text-secondary-emphasis">Hợp đồng chờ phê duyệt</span>
                    </div>
                    <span class="badge bg-secondary rounded-pill fw-bolder"><?= $contractsCount ?></span>
                </a>
            </div>
            <?php endif; ?>

            <!-- Ghi danh mới chờ xếp lớp -->
            <?php if ($enrollmentsCount > 0): ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <a href="<?= url('manager/enrollments') ?>" class="d-flex align-items-center justify-content-between p-2 px-3 rounded-3 text-decoration-none border border-primary-subtle bg-primary-subtle bg-opacity-25 hover-shadow transition-all">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary-emphasis fs-5">person_add</span>
                        <span class="small fw-bold text-primary-emphasis">Học viên chờ xếp lớp</span>
                    </div>
                    <span class="badge bg-primary rounded-pill fw-bolder"><?= $enrollmentsCount ?></span>
                </a>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ═══ 4 BENTO KPI CARDS (Executive Performance & Capacity) ═══ -->
<div class="row g-3 mb-4">
    <!-- Card 1: Học viên & Tuyển sinh -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-custom kpi-card h-100 p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-outline text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Tổng Học viên Active</span>
                <div class="p-2 rounded-3 bg-primary-subtle text-primary-emphasis">
                    <span class="material-symbols-outlined fs-5">school</span>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2 mb-1">
                <h3 class="fs-2 fw-bolder mb-0 text-dark"><?= number_format($totalStudents) ?></h3>
                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-0 small fw-bold">+<?= $newStudents ?> tháng này</span>
            </div>
            <p class="text-outline small mb-0">Quy mô học viên đang học tập</p>
        </div>
    </div>

    <!-- Card 2: Chất lượng Đào tạo (Pass Rate) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-custom kpi-card h-100 p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-outline text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Tỷ lệ Đạt Chuẩn (Pass Rate)</span>
                <div class="p-2 rounded-3 bg-success-subtle text-success">
                    <span class="material-symbols-outlined fs-5">verified</span>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2 mb-1">
                <h3 class="fs-2 fw-bolder mb-0 <?= $passRate >= 80 ? 'text-success' : ($passRate >= 65 ? 'text-warning-emphasis' : 'text-danger') ?>">
                    <?= number_format($passRate, 1) ?>%
                </h3>
                <span class="text-outline small">toàn trung tâm</span>
            </div>
            <div class="progress" style="height: 6px; border-radius: 4px;">
                <div class="progress-bar <?= $passRate >= 80 ? 'bg-success' : ($passRate >= 65 ? 'bg-warning' : 'bg-danger') ?>" style="width: <?= min(100, $passRate) ?>%"></div>
            </div>
        </div>
    </div>

    <!-- Card 3: Kỷ luật Chuyên cần (Attendance Rate) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-custom kpi-card h-100 p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-outline text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Chuyên cần Trung bình</span>
                <div class="p-2 rounded-3 bg-info-subtle text-info-emphasis">
                    <span class="material-symbols-outlined fs-5">co_present</span>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2 mb-1">
                <h3 class="fs-2 fw-bolder mb-0 <?= $attendanceRate >= 85 ? 'text-success' : ($attendanceRate >= 75 ? 'text-warning-emphasis' : 'text-danger') ?>">
                    <?= number_format($attendanceRate, 1) ?>%
                </h3>
                <span class="text-outline small">tỷ lệ tham gia</span>
            </div>
            <div class="progress" style="height: 6px; border-radius: 4px;">
                <div class="progress-bar <?= $attendanceRate >= 85 ? 'bg-success' : ($attendanceRate >= 75 ? 'bg-info' : 'bg-danger') ?>" style="width: <?= min(100, $attendanceRate) ?>%"></div>
            </div>
        </div>
    </div>

    <!-- Card 4: Tỷ lệ Lấp đầy Chỗ ngồi (Capacity Utilization) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-custom kpi-card h-100 p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-outline text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Lấp đầy Chỗ ngồi Lớp học</span>
                <div class="p-2 rounded-3 bg-warning-subtle text-warning-emphasis">
                    <span class="material-symbols-outlined fs-5">meeting_room</span>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2 mb-1">
                <h3 class="fs-2 fw-bolder mb-0 <?= $utilizationRate >= 70 ? 'text-success' : ($utilizationRate >= 40 ? 'text-warning-emphasis' : 'text-secondary') ?>">
                    <?= number_format($utilizationRate, 1) ?>%
                </h3>
                <span class="text-outline small">(<?= (int)$capacity['total_active_enrolled'] ?>/<?= (int)$capacity['total_max_capacity'] ?> chỗ)</span>
            </div>
            <div class="progress" style="height: 6px; border-radius: 4px;">
                <div class="progress-bar <?= $utilizationRate >= 70 ? 'bg-success' : ($utilizationRate >= 40 ? 'bg-warning' : 'bg-danger') ?>" style="width: <?= min(100, $utilizationRate) ?>%"></div>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     TIER 1.5: MAKER-CHECKER APPROVAL PULSE (Bento Grid)
     ═══════════════════════════════════════════════════════════════════ -->
<div class="card-custom p-4 border-0 shadow-sm rounded-4 mb-4" style="background: var(--surface-container-lowest);">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h2 class="fs-5 fw-bolder mb-1 text-on-surface d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-4">pending_actions</span>
                Yêu cầu Phê duyệt Thay đổi (Maker-Checker Pulse)
            </h2>
            <p class="text-outline mb-0 small">Giám sát các luồng đề xuất thay đổi dữ liệu nhân sự, lớp học, khóa học và hợp đồng cần duyệt.</p>
        </div>
        <a href="<?= url('manager/change-requests') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold small d-inline-flex align-items-center gap-1">
            <span>Xem danh sách xử lý</span>
            <span class="material-symbols-outlined fs-6">arrow_forward</span>
        </a>
    </div>

    <!-- Bento 4 Mini Cards -->
    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <a href="<?= url('manager/change-requests') ?>" class="text-decoration-none">
                <div class="p-3 rounded-3 border-start border-4 border-primary h-100 hover-elevate transition-all" style="background: var(--surface-container-low);">
                    <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Tổng yêu cầu</span>
                    <div class="h4 mb-0 fw-extrabold text-on-surface mt-1"><?= number_format($approvalStats['total'] ?? 0) ?></div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= url('manager/change-requests?status=pending') ?>" class="text-decoration-none">
                <div class="p-3 rounded-3 border-start border-4 border-warning h-100 hover-elevate transition-all" style="background: var(--surface-container-low);">
                    <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Chờ duyệt</span>
                    <div class="h4 mb-0 fw-extrabold text-warning-emphasis mt-1"><?= number_format($approvalStats['pending'] ?? 0) ?></div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= url('manager/change-requests?status=approved') ?>" class="text-decoration-none">
                <div class="p-3 rounded-3 border-start border-4 border-success h-100 hover-elevate transition-all" style="background: var(--surface-container-low);">
                    <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Đã phê duyệt</span>
                    <div class="h4 mb-0 fw-extrabold text-success mt-1"><?= number_format($approvalStats['approved'] ?? 0) ?></div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= url('manager/change-requests?status=rejected') ?>" class="text-decoration-none">
                <div class="p-3 rounded-3 border-start border-4 border-danger h-100 hover-elevate transition-all" style="background: var(--surface-container-low);">
                    <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Đã từ chối</span>
                    <div class="h4 mb-0 fw-extrabold text-danger mt-1"><?= number_format($approvalStats['rejected'] ?? 0) ?></div>
                </div>
            </a>
        </div>
    </div>

    <!-- Tỷ lệ giải quyết Maker-Checker -->
    <?php 
        $mgrTotalApp = (int)($approvalStats['total'] ?? 0);
        $mgrProcRate = $mgrTotalApp > 0 ? round((((int)($approvalStats['approved'] ?? 0) + (int)($approvalStats['rejected'] ?? 0)) / $mgrTotalApp) * 100) : 100;
    ?>
    <div class="d-flex align-items-center justify-content-between small text-outline pt-2 border-top" style="border-color: var(--outline-variant) !important;">
        <span>Tỷ lệ hoàn tất giải quyết đề xuất: <strong><?= $mgrProcRate ?>%</strong></span>
        <span>Cơ chế kiểm soát 4 mắt (Maker-Checker) an toàn dữ liệu</span>
    </div>
</div>

<!-- ═══ BIỂU ĐỒ VẬN HÀNH & PHỔ ĐIỂM (Interactive Analytics) ═══ -->
<div class="row g-4 mb-4">
    <!-- Biểu đồ Tuyển sinh 6 tháng -->
    <div class="col-12 col-lg-8">
        <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bolder mb-1">Xu hướng Tuyển sinh & Ghi danh mới</h5>
                    <p class="text-outline small mb-0">Biến động số lượng ghi danh qua 6 tháng gần nhất.</p>
                </div>
                <span class="badge bg-light text-dark rounded-pill px-3 py-1 border small">6 tháng</span>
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
                    <h5 class="fw-bolder mb-1">Phổ điểm Trung tâm</h5>
                    <p class="text-outline small mb-0">Phân bố xếp loại học lực toàn khóa.</p>
                </div>
            </div>
            <div style="position: relative; height: 220px;">
                <canvas id="gradeDistChart"></canvas>
            </div>
            <div class="d-flex justify-content-around text-center pt-2 border-top mt-2" style="font-size:0.75rem;">
                <div><span class="d-inline-block rounded-circle bg-success me-1" style="width:8px;height:8px;"></span>Giỏi (8-10)</div>
                <div><span class="d-inline-block rounded-circle bg-primary me-1" style="width:8px;height:8px;"></span>Khá (6.5-7.9)</div>
                <div><span class="d-inline-block rounded-circle bg-warning me-1" style="width:8px;height:8px;"></span>TB (5-6.4)</div>
                <div><span class="d-inline-block rounded-circle bg-danger me-1" style="width:8px;height:8px;"></span>Yếu (&lt;5)</div>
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
                <h5 class="fw-bolder mb-1">Khảo sát Năng lực 4 Kỹ năng & Thi thử định kỳ (IELTS / Cambridge)</h5>
                <p class="text-outline small mb-0">Dữ liệu tổng hợp từ các đợt thi thử và phiếu đánh giá định kỳ của học viên.</p>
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
        <!-- 4 Kỹ năng KPI Mini-Boxes -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 border bg-light text-center">
                    <span class="text-outline small fw-semibold d-block mb-1">Nghe (Listening)</span>
                    <h4 class="fw-bolder text-primary-emphasis mb-0"><?= number_format((float)($assessStats['avg_listening'] ?? 0), 1) ?> <span class="small text-muted fw-normal">/ 9.0</span></h4>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 border bg-light text-center">
                    <span class="text-outline small fw-semibold d-block mb-1">Đọc (Reading)</span>
                    <h4 class="fw-bolder text-success mb-0"><?= number_format((float)($assessStats['avg_reading'] ?? 0), 1) ?> <span class="small text-muted fw-normal">/ 9.0</span></h4>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 border bg-light text-center">
                    <span class="text-outline small fw-semibold d-block mb-1">Nói (Speaking)</span>
                    <h4 class="fw-bolder text-warning-emphasis mb-0"><?= number_format((float)($assessStats['avg_speaking'] ?? 0), 1) ?> <span class="small text-muted fw-normal">/ 9.0</span></h4>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 border bg-light text-center">
                    <span class="text-outline small fw-semibold d-block mb-1">Viết (Writing)</span>
                    <h4 class="fw-bolder text-danger mb-0"><?= number_format((float)($assessStats['avg_writing'] ?? 0), 1) ?> <span class="small text-muted fw-normal">/ 9.0</span></h4>
                </div>
            </div>
        </div>

        <!-- Bảng 5 Bài Đánh Giá Gần Nhất -->
        <?php if (!empty($recentMock)): ?>
        <h6 class="fw-bold mb-3 text-dark">Các đợt thi thử & Đánh giá gần nhất</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:0.875rem;">
                <thead class="table-light">
                    <tr>
                        <th class="px-3 py-2">Học viên</th>
                        <th class="px-3 py-2">Lớp</th>
                        <th class="px-2 py-2 text-center">Listening</th>
                        <th class="px-2 py-2 text-center">Reading</th>
                        <th class="px-2 py-2 text-center">Speaking</th>
                        <th class="px-2 py-2 text-center">Writing</th>
                        <th class="px-2 py-2 text-center">Band IELTS</th>
                        <th class="px-3 py-2 text-end">Ngày tạo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentMock as $mock): ?>
                    <tr>
                        <td class="px-3 py-2 fw-bold text-dark"><?= e($mock['student_name']) ?></td>
                        <td class="px-3 py-2 text-outline"><?= e($mock['class_name']) ?></td>
                        <td class="px-2 py-2 text-center fw-semibold text-primary-emphasis"><?= $mock['listening_ielts'] ?? $mock['listening_score'] ?? '—' ?></td>
                        <td class="px-2 py-2 text-center fw-semibold text-success"><?= $mock['reading_ielts'] ?? $mock['reading_score'] ?? '—' ?></td>
                        <td class="px-2 py-2 text-center fw-semibold text-warning-emphasis"><?= $mock['speaking_ielts'] ?? $mock['speaking_score'] ?? '—' ?></td>
                        <td class="px-2 py-2 text-center fw-semibold text-danger"><?= $mock['writing_ielts'] ?? $mock['writing_score'] ?? '—' ?></td>
                        <td class="px-2 py-2 text-center">
                            <span class="badge bg-primary rounded-pill px-2 py-1 fw-bold"><?= !empty($mock['overall_band']) ? e($mock['overall_band']) : (!empty($mock['overall_ielts']) ? number_format((float)$mock['overall_ielts'], 1) : '—') ?></span>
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
                            <th>Giảng viên</th>
                            <th class="text-center">Số lớp</th>
                            <th class="text-center">Điểm TB lớp</th>
                            <th class="text-end">Chuyên cần</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($topTeachers, 0, 5) as $t): ?>
                        <tr>
                            <td class="fw-bold text-dark"><?= e($t['full_name']) ?></td>
                            <td class="text-center"><?= (int)$t['active_classes_count'] ?></td>
                            <td class="text-center fw-bold text-success"><?= number_format((float)$t['avg_class_gpa'], 1) ?></td>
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
                            <th>Học viên</th>
                            <th class="text-center">Chuyên cần</th>
                            <th class="text-center">GPA</th>
                            <th class="text-end">Tình trạng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($atRisk, 0, 5) as $s): ?>
                        <tr>
                            <td class="fw-bold text-dark"><?= e($s['full_name']) ?></td>
                            <td class="text-center">
                                <span class="badge rounded-pill <?= (int)$s['attendance_rate'] < 75 ? 'bg-danger text-white' : 'bg-success text-white' ?>">
                                    <?= (int)$s['attendance_rate'] ?>%
                                </span>
                            </td>
                            <td class="text-center">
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

document.addEventListener('DOMContentLoaded', function () {
    // 1. Enrollment Trend Chart
    const trendCtx = document.getElementById('enrollmentTrendChart');
    if (trendCtx) {
        const trend = <?= json_encode($trend ?? ['labels' => [], 'values' => []]) ?>;
        let labels = [];
        let data = [];
        if (Array.isArray(trend)) {
            labels = trend.map(item => item.month || item.label || '');
            data = trend.map(item => item.count || item.total || item.value || 0);
        } else if (trend && typeof trend === 'object') {
            labels = trend.labels || [];
            data = trend.values || [];
        }

        new Chart(trendCtx, {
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
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 }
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
