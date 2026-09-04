<?php
/** @var array $report */
/** @var array $filters */
$report = $report ?? [];
$filters = $filters ?? ['date_preset' => '', 'start_date' => '', 'end_date' => ''];
$preset = $filters['date_preset'] ?? '';

$overview = $report['overview'] ?? [];
$trend = $report['enrollment_trend'] ?? ['labels' => [], 'values' => []];
$growth = $report['enrollment_growth'] ?? null;
$roles = $report['role_distribution'] ?? ['student' => 0, 'teacher' => 0, 'manager' => 0, 'admin' => 0];
$statuses = $report['account_status_distribution'] ?? ['active' => 0, 'inactive' => 0];
$academic = $report['academic'] ?? [];
$quiz = $academic['quiz'] ?? ['graded' => 0, 'passed' => 0, 'pass_rate' => 0];
$submission = $academic['submission'] ?? ['graded' => 0, 'passed' => 0, 'pass_rate' => 0];
$attendance = $academic['attendance'] ?? ['present' => 0, 'absent' => 0, 'late' => 0, 'total' => 0, 'rate' => 0];
$courseAnalytics = $report['course_analytics'] ?? [];
$contentAnalytics = $report['content_analytics'] ?? [];
$students = $report['students'] ?? [];
$teachersPerformance = $report['teachers_performance'] ?? [];
$assessments = $report['assessments'] ?? ['total_reports' => 0, 'total_assessed_students' => 0, 'total_assessed_classes' => 0, 'recent_reports' => []];

$roleTotal = max(1, array_sum($roles));
$statusTotal = max(1, array_sum($statuses));
$growthText = $growth === null ? 'Chưa đủ dữ liệu' : (($growth > 0 ? '+' : '') . number_format($growth, 1) . '%');
$growthColor = $growth !== null && $growth < 0 ? '#dc2626' : '#059669';
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
@media print {
    .sidebar, .navbar, .header-navbar, #app-sidebar, #app-navbar, .btn, form, #reportNavTabs, .nav-pills, .badge-action-bar, .no-print, footer, .footer, .pagination {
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

<?php $reportPrefix = hasRole(ROLE_MANAGER) ? 'manager' : 'admin'; ?>
<!-- Tab điều hướng chuyển đổi Báo cáo -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 pb-2 border-bottom">
    <ul class="nav nav-pills gap-2 no-print" id="reportNavTabs">
        <li class="nav-item">
            <a class="nav-link rounded-pill fw-bold px-4 py-2 d-flex align-items-center gap-2" href="<?= url($reportPrefix . '/reports/compliance') ?>" style="font-size: 0.9rem; background: var(--surface-container-low); color: var(--on-surface-variant);">
                <span class="material-symbols-outlined" style="font-size: 1.15rem;">fact_check</span>
                <span>Báo cáo tuân thủ</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active rounded-pill fw-bold px-4 py-2 d-flex align-items-center gap-2 shadow-sm" href="<?= url($reportPrefix . '/reports') ?>" style="font-size: 0.9rem;">
                <span class="material-symbols-outlined" style="font-size: 1.15rem;">trending_up</span>
                <span>Chỉ số hoạt động & Hiệu suất</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill fw-bold px-4 py-2 d-flex align-items-center gap-2" href="<?= url($reportPrefix . '/dashboard') ?>" style="font-size: 0.9rem; background: var(--surface-container-low); color: var(--on-surface-variant);">
                <span class="material-symbols-outlined" style="font-size: 1.15rem;">analytics</span>
                <span>Tổng quan</span>
            </a>
        </li>
    </ul>
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 no-print" onclick="window.print()" title="In hoặc xuất PDF báo cáo">
            <span class="material-symbols-outlined fs-6">print</span>
            <span class="d-none d-sm-inline">In báo cáo</span>
        </button>
        <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">
            <span class="material-symbols-outlined align-middle me-1" style="font-size: 1rem;">insights</span>
            Thống kê học vụ & Hiệu suất
        </span>
    </div>
</div>

<!-- Bộ lọc thời gian toàn cục -->
<form method="GET" action="" class="card-custom p-3 mb-4 bg-surface-container-low border-0 shadow-sm rounded-4">
    <div class="row g-3 align-items-center">
        <div class="col-auto">
            <div class="d-flex align-items-center gap-1">
                <span class="material-symbols-outlined text-primary-custom">filter_alt</span>
                <span class="fw-bold text-on-surface">Bộ lọc thời gian:</span>
            </div>
        </div>
        <div class="col-sm-3">
            <select name="date_preset" id="datePresetSelect" class="form-select form-select-sm rounded-pill px-3" onchange="toggleCustomDates(this.value)">
                <option value="" <?= $preset === '' ? 'selected' : '' ?>>Tất cả thời gian</option>
                <option value="today" <?= $preset === 'today' ? 'selected' : '' ?>>Hôm nay</option>
                <option value="week" <?= $preset === 'week' ? 'selected' : '' ?>>Tuần này</option>
                <option value="month" <?= $preset === 'month' ? 'selected' : '' ?>>Tháng này</option>
                <option value="custom" <?= $preset === 'custom' ? 'selected' : '' ?>>Tự chọn khoảng ngày</option>
            </select>
        </div>
        <div class="col-sm-auto d-none" id="customDateInputs">
            <div class="d-flex align-items-center gap-2">
                <input type="date" id="global_start_date" name="start_date" min="2020-01-01" max="<?= date('Y-m-d') ?>" class="form-control form-control-sm rounded-pill px-3" value="<?= e($filters['start_date'] ?? '') ?>" onchange="validateGlobalReportDates()">
                <span class="text-outline small">đến</span>
                <input type="date" id="global_end_date" name="end_date" min="2020-01-01" max="<?= date('Y-m-d') ?>" class="form-control form-control-sm rounded-pill px-3" value="<?= e($filters['end_date'] ?? '') ?>" onchange="validateGlobalReportDates()">
            </div>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">Áp dụng</button>
        </div>
    </div>
</form>

<!-- KPIs Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a href="<?= url('admin/users/students') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4" style="transition:transform .15s; background: var(--surface-container-lowest);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Tổng học viên</p>
                <p class="fs-3 fw-bolder mb-0 text-primary-custom"><?= number_format((int)($overview['total_students'] ?? 0)) ?></p>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="<?= url('admin/enrollments') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4" style="transition:transform .15s; background: var(--surface-container-lowest);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Lượt ghi danh</p>
                <p class="fs-3 fw-bolder mb-0 text-primary-custom"><?= number_format((int)($overview['total_enrollments'] ?? 0)) ?></p>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="#academicResultsSection" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 clickable-interactive" style="transition:transform .15s; background: var(--surface-container-lowest);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Tỷ lệ đạt học tập</p>
                <p class="fs-3 fw-bolder mb-0" style="color: #059669;"><?= (int)($overview['pass_rate'] ?? 0) ?>%</p>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="<?= url('admin/reports/compliance#absenceStatsSection') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 clickable-interactive" style="transition:transform .15s; background: var(--surface-container-lowest);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Chuyên cần trung bình</p>
                <p class="fs-3 fw-bolder mb-0" style="color: #2563eb;"><?= (int)($overview['attendance_rate'] ?? 0) ?>%</p>
            </div>
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Cảnh báo & khuyến nghị -->
    <div class="col-12 col-xl-5">
        <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <h2 class="fs-5 fw-bolder mb-1">Cảnh báo & Khuyến nghị</h2>
            <p class="text-outline small mb-4">Các vấn đề cần lưu ý từ hệ thống dữ liệu hiện tại.</p>
            <div class="overflow-y-auto" style="max-height: 290px;">
                <?php foreach (($academic['alerts'] ?? []) as $alert): ?>
                    <?php $alertStyle = $alert['type'] === 'warning' ? ['#fff7ed', '#d97706', 'warning'] : ($alert['type'] === 'success' ? ['#ecfdf5', '#059669', 'check_circle'] : ['#eff6ff', '#2563eb', 'info']); ?>
                    <div class="d-flex gap-3 p-3 rounded-3 mb-3 clickable-row" 
                         style="background:<?= $alertStyle[0] ?>; cursor: pointer;"
                         onclick="window.location.href='<?= url('admin/reports/compliance#absenceStatsSection') ?>'">
                        <span class="material-symbols-outlined" style="color:<?= $alertStyle[1] ?>;font-size:1.25rem;"><?= $alertStyle[2] ?></span>
                        <p class="mb-0 small" style="color:var(--on-surface-variant);"><?= e($alert['message']) ?></p>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($academic['alerts'])): ?>
                    <p class="text-center text-outline py-4 small">Chưa có cảnh báo nào.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Chất lượng học tập chi tiết -->
    <div class="col-12 col-xl-7">
        <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4" id="academicResultsSection" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <h2 class="fs-5 fw-bolder mb-1">Chất lượng học vụ & Điểm danh</h2>
                    <p class="text-outline small mb-0">Biểu đồ kết quả học tập và chuyên cần chi tiết.</p>
                </div>
                <span class="material-symbols-outlined text-primary-custom">school</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6 clickable-interactive p-2 rounded-3" onclick="window.location.href='<?= url('admin/quizzes') ?>'" title="Xem chi tiết danh sách đề thi trắc nghiệm">
                    <p class="fw-bold mb-2">Bài trắc nghiệm</p>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-outline"><?= (int)$quiz['passed'] ?>/<?= (int)$quiz['graded'] ?> bài đạt</span>
                        <strong><?= (int)$quiz['pass_rate'] ?>%</strong>
                    </div>
                    <div class="progress mb-1" style="height:8px;background:var(--surface-container-high); border-radius: 4px;">
                        <div class="progress-bar" style="width:<?= (int)$quiz['pass_rate'] ?>%;background:var(--primary); border-radius: 4px;"></div>
                    </div>
                    <small class="text-outline">Điểm từ 5.0 trở lên &rarr;</small>
                </div>
                <div class="col-md-6 clickable-interactive p-2 rounded-3" onclick="window.location.href='<?= url('admin/quizzes') ?>'" title="Xem chi tiết danh sách bài tự luận">
                    <p class="fw-bold mb-2">Bài tập tự luận</p>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-outline"><?= (int)$submission['passed'] ?>/<?= (int)$submission['graded'] ?> bài đạt</span>
                        <strong><?= (int)$submission['pass_rate'] ?>%</strong>
                    </div>
                    <div class="progress mb-1" style="height:8px;background:var(--surface-container-high); border-radius: 4px;">
                        <div class="progress-bar" style="width:<?= (int)$submission['pass_rate'] ?>%;background:#7c3aed; border-radius: 4px;"></div>
                    </div>
                    <small class="text-outline">Điểm từ 5.0 trở lên &rarr;</small>
                </div>
            </div>
            <div class="border-top mt-4 pt-4" style="border-color:var(--outline-variant)!important;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold">Phân bổ chuyên cần</span>
                    <a href="<?= url('admin/reports/compliance#absenceStatsSection') ?>" class="text-decoration-none fw-bold" style="color:#059669;">
                        <?= (int)$attendance['rate'] ?>% (Chi tiết &rarr;)
                    </a>
                </div>
                <div class="row g-2 text-center clickable-row" onclick="window.location.href='<?= url('admin/reports/compliance#absenceStatsSection') ?>'" title="Xem phân bổ chuyên cần chi tiết">
                    <div class="col-4"><div class="rounded-3 p-2" style="background:rgba(5,150,105,.1);"><strong class="d-block" style="color:#059669;"><?= (int)$attendance['present'] ?></strong><small class="text-outline">Có mặt</small></div></div>
                    <div class="col-4"><div class="rounded-3 p-2" style="background:rgba(220,38,38,.1);"><strong class="d-block" style="color:#dc2626;"><?= (int)$attendance['absent'] ?></strong><small class="text-outline">Vắng</small></div></div>
                    <div class="col-4"><div class="rounded-3 p-2" style="background:rgba(217,119,6,.1);"><strong class="d-block" style="color:#d97706;"><?= (int)$attendance['late'] ?></strong><small class="text-outline">Muộn</small></div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Khóa học & Lớp học -->
<div class="row g-4 mb-4">
    <div class="col-12 col-xl-7">
        <div class="card-custom h-100 overflow-hidden border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <a href="<?= url('admin/classes') ?>" class="text-decoration-none text-body d-block">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
                    <div>
                        <h2 class="fs-5 fw-bolder mb-1">Khóa học có lượt ghi danh cao</h2>
                        <p class="text-outline small mb-0">Các khóa học đang có số lượng học viên hoạt động cao nhất.</p>
                    </div>
                    <span class="badge rounded-pill px-3 py-2" style="background:var(--primary-container);color:var(--on-primary-container);">TB <?= number_format((float)($courseAnalytics['average_students_per_class'] ?? 0), 1) ?> HV/lớp</span>
                </div>
            </a>
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Khóa học</th>
                            <th class="px-3 py-3">Giáo viên phụ trách</th>
                            <th class="px-4 py-3 text-end">Sĩ số học viên</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($courseAnalytics['top_courses'] ?? []) as $course): ?>
                            <tr style="cursor:pointer;" onclick="window.location='<?= url('admin/courses/' . $course['id'] . '/show') ?>'">
                                <td class="px-4 py-3"><strong><?= e($course['name']) ?></strong><small class="d-block text-outline text-capitalize"><?= e($course['level']) ?></small></td>
                                <td class="px-3 py-3 text-outline"><?= e($course['teacher_name'] ?? 'Chưa phân công') ?></td>
                                <td class="px-4 py-3 text-end fw-bold"><?= (int)$course['student_count'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($courseAnalytics['top_courses'])): ?>
                            <tr><td colspan="3" class="text-center text-outline py-4">Chưa có dữ liệu khóa học.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-5">
        <a href="<?= url('admin/documents') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
                <h2 class="fs-5 fw-bolder mb-1">Cơ cấu nội dung học tập</h2>
                <p class="text-outline small mb-4">Phân bố tin tức và tài liệu học liệu.</p>
                <div class="d-flex gap-3 mb-4">
                    <div class="rounded-3 flex-grow-1 p-3" style="background:var(--surface-container);" onclick="window.location='<?= url('admin/news') ?>'; return false;">
                        <span class="text-outline small d-block">Tin đã xuất bản</span><strong class="fs-4"><?= (int)(($contentAnalytics['news_by_status'] ?? [])['published'] ?? 0) ?></strong>
                    </div>
                    <div class="rounded-3 flex-grow-1 p-3" style="background:var(--surface-container);" onclick="window.location='<?= url('admin/news') ?>'; return false;">
                        <span class="text-outline small d-block">Tin nháp</span><strong class="fs-4"><?= (int)(($contentAnalytics['news_by_status'] ?? [])['draft'] ?? 0) ?></strong>
                    </div>
                </div>
                <?php foreach (($contentAnalytics['documents_by_category'] ?? []) as $document): ?>
                    <div class="d-flex justify-content-between align-items-center py-2 border-top" style="border-color:var(--outline-variant)!important;">
                        <span class="text-capitalize small"><?= e(str_replace('-', ' ', $document['category'])) ?></span>
                        <span class="badge rounded-pill px-2 py-1" style="background:var(--primary-container);color:var(--on-primary-container);"><?= (int)$document['total'] ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($contentAnalytics['documents_by_category'])): ?>
                    <p class="text-outline small mb-0">Chưa có tài liệu học tập.</p>
                <?php endif; ?>
            </div>
        </a>
    </div>
</div>

<!-- Báo cáo Đánh giá Năng lực 4 Kỹ năng (Assessment Reports Analytics) -->
<div class="card-custom mb-4 border-0 shadow-sm rounded-4 overflow-hidden" id="assessmentReportsSection" style="background: var(--surface-container-lowest);">
    <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3" style="border-color:var(--outline-variant)!important;">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h2 class="fs-5 fw-bolder mb-0">Đánh giá Năng lực 4 Kỹ năng & Thi thử định kỳ</h2>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold"><?= (int)($assessments['total_reports'] ?? 0) ?> bài đánh giá</span>
            </div>
            <p class="text-outline small mb-0 mt-1">Tổng hợp kết quả kiểm tra năng lực Listening, Reading, Speaking, Writing và thang điểm IELTS theo lớp.</p>
        </div>
        <div class="d-flex align-items-center gap-2 no-print">
            <a href="<?= url('assessments') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1">
                <span>Xem tất cả bài đánh giá</span>
                <span class="material-symbols-outlined fs-6">arrow_forward</span>
            </a>
        </div>
    </div>
    <div class="p-4">
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="p-3 rounded-3" style="background: var(--surface-container-low);">
                    <span class="text-outline small d-block">Tổng số lượt đánh giá</span>
                    <h4 class="fw-extrabold mb-0 text-primary-custom"><?= number_format((int)($assessments['total_reports'] ?? 0)) ?> <small class="fs-6 text-outline fw-normal">lượt</small></h4>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="p-3 rounded-3" style="background: var(--surface-container-low);">
                    <span class="text-outline small d-block">Học viên được đánh giá</span>
                    <h4 class="fw-extrabold mb-0 text-success"><?= number_format((int)($assessments['total_assessed_students'] ?? 0)) ?> <small class="fs-6 text-outline fw-normal">học viên</small></h4>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="p-3 rounded-3" style="background: var(--surface-container-low);">
                    <span class="text-outline small d-block">Lớp học có bài đánh giá</span>
                    <h4 class="fw-extrabold mb-0" style="color: #7c3aed;"><?= number_format((int)($assessments['total_assessed_classes'] ?? 0)) ?> <small class="fs-6 text-outline fw-normal">lớp</small></h4>
                </div>
            </div>
        </div>

        <?php if (!empty($assessments['recent_reports'])): ?>
            <h6 class="fw-bold mb-3 text-on-surface">Bài đánh giá định kỳ mới nhất:</h6>
            <div class="row g-3">
                <?php foreach ($assessments['recent_reports'] as $ar): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="p-3 rounded-3 border h-100 d-flex flex-column justify-content-between clickable-interactive" 
                             style="background: var(--surface-container-lowest); border-color: var(--outline-variant) !important; cursor: pointer;"
                             onclick="window.location.href='<?= url('assessments/' . $ar['id']) ?>'">
                            <div>
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <?= renderAvatar($ar['student_avatar'] ?? null, $ar['student_name'], 32, '0.7rem', '', 'student') ?>
                                        <div>
                                            <strong class="d-block text-on-surface small text-truncate" style="max-width: 140px;"><?= e($ar['student_name']) ?></strong>
                                            <small class="text-outline" style="font-size: 0.72rem;"><?= e($ar['class_name']) ?></small>
                                        </div>
                                    </div>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-2 py-1" style="font-size: 0.7rem;"><?= e($ar['level'] ?: 'IELTS') ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center gap-1 p-2 rounded-2 mb-2" style="background: var(--surface-container-low); font-size: 0.75rem;">
                                    <div class="text-center"><span class="text-outline d-block" style="font-size: 0.65rem;">Nghe</span><strong><?= e($ar['listening_ielts'] ?: ($ar['listening_score'] ?: '—')) ?></strong></div>
                                    <div class="text-center"><span class="text-outline d-block" style="font-size: 0.65rem;">Đọc</span><strong><?= e($ar['reading_ielts'] ?: ($ar['reading_score'] ?: '—')) ?></strong></div>
                                    <div class="text-center"><span class="text-outline d-block" style="font-size: 0.65rem;">Nói</span><strong><?= e($ar['speaking_ielts'] ?: ($ar['speaking_score'] ?: '—')) ?></strong></div>
                                    <div class="text-center"><span class="text-outline d-block" style="font-size: 0.65rem;">Viết</span><strong><?= e($ar['writing_ielts'] ?: ($ar['writing_score'] ?: '—')) ?></strong></div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="border-color: var(--outline-variant) !important; font-size: 0.75rem;">
                                <span class="text-outline"><?= !empty($ar['created_at']) ? date('d/m/Y', strtotime($ar['created_at'])) : '—' ?></span>
                                <span class="fw-bold text-primary-custom">Chi tiết →</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Báo cáo hiệu suất giảng dạy giáo viên (Có phân trang, tìm kiếm, sắp xếp) -->
<div class="card-custom mb-4 border-0 shadow-sm rounded-4 overflow-hidden" id="teacherSection" style="background: var(--surface-container-lowest);">
    <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3" style="border-color:var(--outline-variant)!important;">
        <div>
            <h2 class="fs-5 fw-bolder mb-1">Hiệu suất Giảng dạy & Chấm điểm (Giáo viên)</h2>
            <p class="text-outline small mb-0">Thống kê số buổi đã dạy và tổng số bài đã chấm điểm.</p>
        </div>
        <div class="d-flex align-items-center gap-2 no-print">
            <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1" onclick="exportTableToCSV('teacherTable', 'Bao_cao_hieu_suat_giao_vien.csv')" title="Xuất file CSV cho Excel">
                <span class="material-symbols-outlined fs-6">download</span>
                <span class="d-none d-sm-inline">Xuất CSV</span>
            </button>
            <input type="text" id="teacherSearchInput" class="form-control form-control-sm rounded-pill px-3" placeholder="Tìm giáo viên..." style="max-width: 250px;">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0" id="teacherTable">
            <thead>
                <tr>
                    <th class="px-4 py-3" style="cursor: pointer;" onclick="sortTable('teacherTable', 0)">Giáo viên <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-3 py-3" style="cursor: pointer;" onclick="sortTable('teacherTable', 1)">Email <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-3 py-3 text-center" style="cursor: pointer;" onclick="sortTable('teacherTable', 2)">Số buổi đã dạy <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-4 py-3 text-center" style="cursor: pointer;" onclick="sortTable('teacherTable', 3)">Số bài đã chấm <span class="sort-icon small text-muted">↕</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($teachersPerformance as $t): ?>
                    <tr id="teacher-row-<?= $t['id'] ?>" class="clickable-row" style="cursor: pointer;" onclick="window.location='<?= url('admin/users/edit/' . $t['id']) ?>'">
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <?= renderAvatar($t['avatar'] ?? null, $t['full_name'], 30, '0.65rem', '', 'teacher') ?>
                                <span class="fw-bold"><?= e($t['full_name']) ?></span>
                            </div>
                        </td>
                        <td class="px-3 py-3 text-outline small"><?= e($t['email']) ?></td>
                        <td class="px-3 py-3 text-center fw-semibold"><?= (int)$t['sessions_taught'] ?></td>
                        <td class="px-4 py-3 text-center fw-semibold text-primary-custom"><?= (int)$t['assignments_graded'] ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($teachersPerformance)): ?>
                    <tr class="no-data"><td colspan="4" class="text-center text-outline py-4">Chưa có dữ liệu giáo viên.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
        <span class="small text-outline" id="teacherTableInfo">Đang hiển thị...</span>
        <nav>
            <ul class="pagination pagination-sm mb-0" id="teacherPagination"></ul>
        </nav>
    </div>
</div>

<!-- Báo cáo Học viên Cảnh báo học tập (GPA thấp hoặc Chuyên cần thấp) -->
<div class="card-custom border-0 shadow-sm rounded-4 overflow-hidden mb-4" id="studentAlertSection" style="background: var(--surface-container-lowest);">
    <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3" style="border-color:var(--outline-variant)!important;">
        <div>
            <h2 class="fs-5 fw-bolder mb-1">Cảnh báo Học lực & Điểm chuyên cần (Học viên)</h2>
            <p class="text-outline small mb-0">Học viên có nguy cơ cần hỗ trợ: Chuyên cần < 75% hoặc Điểm TB < 5.0.</p>
        </div>
        <div class="d-flex align-items-center gap-2 no-print">
            <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1" onclick="exportTableToCSV('studentTable', 'Bao_cao_canh_bao_hoc_vien.csv')" title="Xuất file CSV cho Excel">
                <span class="material-symbols-outlined fs-6">download</span>
                <span class="d-none d-sm-inline">Xuất CSV</span>
            </button>
            <select id="studentAlertFilter" class="form-select form-select-sm rounded-pill px-3" style="max-width: 200px;">
                <option value="all">Tất cả học viên cảnh báo</option>
                <option value="attendance">Cảnh báo chuyên cần (< 75%)</option>
                <option value="gpa">Cảnh báo điểm số (< 5.0)</option>
            </select>
            <input type="text" id="studentSearchInput" class="form-control form-control-sm rounded-pill px-3" placeholder="Tìm học viên..." style="max-width: 250px;">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0" id="studentTable">
            <thead>
                <tr>
                    <th class="px-4 py-3" style="cursor: pointer;" onclick="sortTable('studentTable', 0)">Học viên <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-3 py-3" style="cursor: pointer;" onclick="sortTable('studentTable', 1)">Email <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-3 py-3 text-center" style="cursor: pointer;" onclick="sortTable('studentTable', 2)">Chuyên cần <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-3 py-3 text-center" style="cursor: pointer;" onclick="sortTable('studentTable', 3)">Điểm trung bình <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-4 py-3 text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $alertCount = 0;
                foreach ($students as $s): 
                    $isAttendanceAlert = (int)$s['attendance_rate'] < 75;
                    $isGpaAlert = (float)$s['gpa'] < 5.0;
                    if (!$isAttendanceAlert && !$isGpaAlert) continue; // Chỉ hiển thị học sinh bị cảnh báo
                    $alertCount++;
                ?>
                    <tr id="student-row-<?= $s['id'] ?>" class="clickable-row" data-alert-type="<?= $isAttendanceAlert && $isGpaAlert ? 'both' : ($isAttendanceAlert ? 'attendance' : 'gpa') ?>" style="cursor: pointer;" onclick="window.location='<?= url('admin/users/edit/' . $s['id']) ?>'">
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <?= renderAvatar($s['avatar'] ?? null, $s['full_name'], 30, '0.65rem', '', 'student') ?>
                                <span class="fw-bold"><?= e($s['full_name']) ?></span>
                            </div>
                        </td>
                        <td class="px-3 py-3 text-outline small"><?= e($s['email']) ?></td>
                        <td class="px-3 py-3 text-center">
                            <span class="badge rounded-pill px-2 py-1 <?= $isAttendanceAlert ? 'bg-danger text-white' : 'bg-success text-white' ?>">
                                <?= (int)$s['attendance_rate'] ?>%
                            </span>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <span class="badge rounded-pill px-2 py-1 <?= $isGpaAlert ? 'bg-danger text-white' : 'bg-success text-white' ?>">
                                <?= number_format((float)$s['gpa'], 1) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-end" onclick="event.stopPropagation();">
                            <a href="<?= url('admin/users/edit/' . $s['id']) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold" style="font-size: 0.75rem;">Chi tiết</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($alertCount === 0): ?>
                    <tr class="no-data"><td colspan="5" class="text-center text-outline py-4">Chúc mừng! Không có học viên nào bị cảnh báo.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
        <span class="small text-outline" id="studentTableInfo">Đang hiển thị...</span>
        <nav>
            <ul class="pagination pagination-sm mb-0" id="studentPagination"></ul>
        </nav>
    </div>
</div>

<!-- Báo cáo Giám sát Tuân thủ Giảng viên (Attendance Compliance Auditing) -->
<div class="card-custom mb-4 border-0 shadow-sm rounded-4 overflow-hidden" style="background: var(--surface-container-lowest);">
    <div class="p-4 border-bottom" style="border-color:var(--outline-variant)!important;">
        <h2 class="fs-5 fw-bolder mb-1">Giám sát & Đánh giá Tuân thủ Giảng viên</h2>
        <p class="text-outline small mb-3">Quản lý và theo dõi thời gian điểm danh, chất lượng giáo án và tình hình chuyên cần của các lớp học.</p>
        
        <!-- Điều hướng Tabs -->
        <ul class="nav nav-pills gap-2 no-print" id="complianceTabs" role="tablist" style="border: none;">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill fw-bold" id="compliance-tab" data-bs-toggle="tab" data-bs-target="#compliance-pane" type="button" role="tab" style="font-size: 0.8rem; padding: 8px 16px;">
                    Giám sát điểm danh (<?= count($report['compliance']['attendance_compliance'] ?? []) ?>)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill fw-bold" id="absentee-tab" data-bs-toggle="tab" data-bs-target="#absentee-pane" type="button" role="tab" style="font-size: 0.8rem; padding: 8px 16px;">
                    Tỷ lệ vắng học (<?= count($report['compliance']['high_absentee_classes'] ?? []) ?>)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill fw-bold" id="materials-alert-tab" data-bs-toggle="tab" data-bs-target="#materials-alert-pane" type="button" role="tab" style="font-size: 0.8rem; padding: 8px 16px;">
                    Cảnh báo giáo án (<?= count($report['compliance']['lesson_material_alerts'] ?? []) ?>)
                </button>
            </li>
        </ul>
    </div>
    
    <div class="tab-content" id="complianceTabContent">
        <!-- TAB 1: Giám sát điểm danh -->
        <div class="tab-pane fade show active" id="compliance-pane" role="tabpanel" aria-labelledby="compliance-tab">
            <div class="p-3 bg-light d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom" style="border-color:var(--outline-variant)!important;">
                <span class="small text-outline">Danh sách ca học quá hạn chưa điểm danh hoặc điểm danh trễ > 24 giờ.</span>
                <div class="d-flex align-items-center gap-2 no-print">
                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1" onclick="exportTableToCSV('complianceTable', 'Bao_cao_tuan_thu_diem_danh.csv')" title="Xuất file CSV cho Excel">
                        <span class="material-symbols-outlined fs-6">download</span>
                        <span class="d-none d-sm-inline">Xuất CSV</span>
                    </button>
                    <input type="text" id="complianceSearchInput" class="form-control form-control-sm rounded-pill px-3" placeholder="Tìm kiếm..." style="max-width: 250px;">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0" id="complianceTable">
                    <thead>
                        <tr>
                            <th class="px-4 py-3" style="cursor: pointer;" onclick="sortTable('complianceTable', 0)">Lớp học <span class="sort-icon small text-muted">↕</span></th>
                            <th class="px-3 py-3" style="cursor: pointer;" onclick="sortTable('complianceTable', 1)">Giáo viên <span class="sort-icon small text-muted">↕</span></th>
                            <th class="px-3 py-3">Buổi học</th>
                            <th class="px-3 py-3 text-center">Ca học</th>
                            <th class="px-3 py-3 text-center" style="cursor: pointer;" onclick="sortTable('complianceTable', 4)">Thời gian lưu <span class="sort-icon small text-muted">↕</span></th>
                            <th class="px-4 py-3 text-end">Tình trạng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($report['compliance']['attendance_compliance'] ?? []) as $row): ?>
                            <tr>
                                <td class="px-4 py-3 fw-bold"><?= e($row['class_name']) ?></td>
                                <td class="px-3 py-3"><?= e($row['teacher_name']) ?></td>
                                <td class="px-3 py-3 small text-outline"><?= e($row['lesson_title']) ?></td>
                                <td class="px-3 py-3 text-center small"><?= e($row['session_time']) ?></td>
                                <td class="px-3 py-3 text-center small text-outline"><?= $row['recorded_at'] ? date('d/m/Y H:i:s', strtotime($row['recorded_at'])) : 'N/A' ?></td>
                                <td class="px-4 py-3 text-end">
                                    <?php if ($row['issue_type'] === 'unrecorded'): ?>
                                        <span class="badge bg-danger text-white px-2 py-1 rounded-pill small fw-bold" style="font-size:0.75rem;">Chưa điểm danh (Trễ <?= $row['delay_hours'] ?>h)</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark px-2 py-1 rounded-pill small fw-bold" style="font-size:0.75rem;">Điểm danh trễ (<?= $row['delay_hours'] ?>h)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($report['compliance']['attendance_compliance'])): ?>
                            <tr class="no-data"><td colspan="6" class="text-center text-outline py-4">Tuyệt vời! Không phát hiện vi phạm điểm danh nào.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
                <span class="small text-outline" id="complianceTableInfo">Đang hiển thị...</span>
                <nav><ul class="pagination pagination-sm mb-0" id="compliancePagination"></ul></nav>
            </div>
        </div>

        <!-- TAB 2: Tỷ lệ vắng học -->
        <div class="tab-pane fade" id="absentee-pane" role="tabpanel" aria-labelledby="absentee-tab">
            <div class="p-3 bg-light d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom" style="border-color:var(--outline-variant)!important;">
                <span class="small text-outline">Danh sách các lớp học có học viên vắng học cần lưu ý.</span>
                <div class="d-flex align-items-center gap-2 no-print">
                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1" onclick="exportTableToCSV('absenteeTable', 'Bao_cao_ty_le_vang_hoc.csv')" title="Xuất file CSV cho Excel">
                        <span class="material-symbols-outlined fs-6">download</span>
                        <span class="d-none d-sm-inline">Xuất CSV</span>
                    </button>
                    <input type="text" id="absenteeSearchInput" class="form-control form-control-sm rounded-pill px-3" placeholder="Tìm lớp..." style="max-width: 250px;">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0" id="absenteeTable">
                    <thead>
                        <tr>
                            <th class="px-4 py-3" style="cursor: pointer;" onclick="sortTable('absenteeTable', 0)">Lớp học <span class="sort-icon small text-muted">↕</span></th>
                            <th class="px-3 py-3" style="cursor: pointer;" onclick="sortTable('absenteeTable', 1)">Giáo viên <span class="sort-icon small text-muted">↕</span></th>
                            <th class="px-3 py-3 text-center" style="cursor: pointer;" onclick="sortTable('absenteeTable', 2)">Tổng lượt điểm danh <span class="sort-icon small text-muted">↕</span></th>
                            <th class="px-3 py-3 text-center" style="cursor: pointer;" onclick="sortTable('absenteeTable', 3)">Lượt học sinh vắng <span class="sort-icon small text-muted">↕</span></th>
                            <th class="px-4 py-3 text-end" style="cursor: pointer;" onclick="sortTable('absenteeTable', 4)">Tỷ lệ vắng <span class="sort-icon small text-muted">↕</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($report['compliance']['high_absentee_classes'] ?? []) as $row): ?>
                            <tr>
                                <td class="px-4 py-3 fw-bold"><?= e($row['class_name']) ?></td>
                                <td class="px-3 py-3"><?= e($row['teacher_name']) ?></td>
                                <td class="px-3 py-3 text-center fw-semibold"><?= (int)$row['total_records'] ?></td>
                                <td class="px-3 py-3 text-center text-danger fw-semibold"><?= (int)$row['absent_count'] ?></td>
                                <td class="px-4 py-3 text-end">
                                    <span class="badge rounded-pill px-2 py-1 <?= $row['absent_rate'] >= 20 ? 'bg-danger text-white' : 'bg-warning text-dark' ?> fw-bold">
                                        <?= $row['absent_rate'] ?>%
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($report['compliance']['high_absentee_classes'])): ?>
                            <tr class="no-data"><td colspan="5" class="text-center text-outline py-4">Chưa có dữ liệu chuyên cần vắng học.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
                <span class="small text-outline" id="absenteeTableInfo">Đang hiển thị...</span>
                <nav><ul class="pagination pagination-sm mb-0" id="absenteePagination"></ul></nav>
            </div>
        </div>

        <!-- TAB 3: Cảnh báo giáo án -->
        <div class="tab-pane fade" id="materials-alert-pane" role="tabpanel" aria-labelledby="materials-alert-tab">
            <div class="p-3 bg-light d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom" style="border-color:var(--outline-variant)!important;">
                <span class="small text-outline">Danh sách các buổi học đã dạy nhưng giáo viên chưa cập nhật tóm tắt nội dung giáo án.</span>
                <div class="d-flex align-items-center gap-2 no-print">
                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1" onclick="exportTableToCSV('materialsTable', 'Bao_cao_canh_bao_giao_an.csv')" title="Xuất file CSV cho Excel">
                        <span class="material-symbols-outlined fs-6">download</span>
                        <span class="d-none d-sm-inline">Xuất CSV</span>
                    </button>
                    <input type="text" id="materialsSearchInput" class="form-control form-control-sm rounded-pill px-3" placeholder="Tìm kiếm..." style="max-width: 250px;">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0" id="materialsTable">
                    <thead>
                        <tr>
                            <th class="px-4 py-3" style="cursor: pointer;" onclick="sortTable('materialsTable', 0)">Lớp học <span class="sort-icon small text-muted">↕</span></th>
                            <th class="px-3 py-3" style="cursor: pointer;" onclick="sortTable('materialsTable', 1)">Giáo viên <span class="sort-icon small text-muted">↕</span></th>
                            <th class="px-3 py-3">Buổi học</th>
                            <th class="px-3 py-3 text-center" style="cursor: pointer;" onclick="sortTable('materialsTable', 3)">Ngày dạy <span class="sort-icon small text-muted">↕</span></th>
                            <th class="px-4 py-3 text-end">Tình trạng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($report['compliance']['lesson_material_alerts'] ?? []) as $row): ?>
                            <tr>
                                <td class="px-4 py-3 fw-bold"><?= e($row['class_name']) ?></td>
                                <td class="px-3 py-3"><?= e($row['teacher_name']) ?></td>
                                <td class="px-3 py-3 small text-outline"><?= e($row['title']) ?></td>
                                <td class="px-3 py-3 text-center small"><?= date('d/m/Y', strtotime($row['lesson_date'])) ?></td>
                                <td class="px-4 py-3 text-end">
                                    <span class="badge bg-warning text-dark px-2 py-1 rounded-pill small fw-bold" style="font-size:0.75rem;">Chưa soạn nội dung giáo án</span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($report['compliance']['lesson_material_alerts'])): ?>
                            <tr class="no-data"><td colspan="5" class="text-center text-outline py-4">Tốt lắm! 100% buổi học đã được cập nhật giáo án đầy đủ.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
                <span class="small text-outline" id="materialsTableInfo">Đang hiển thị...</span>
                <nav><ul class="pagination pagination-sm mb-0" id="materialsPagination"></ul></nav>
            </div>
        </div>
    </div>
</div>

<script>
function toggleCustomDates(val) {
    const customDiv = document.getElementById('customDateInputs');
    if (val === 'custom') {
        customDiv.classList.remove('d-none');
    } else {
        customDiv.classList.add('d-none');
    }
}

// Javascript Phân trang & Tìm kiếm & Sắp xếp cho bảng
function initTableControls(tableId, searchInputId, paginationId, infoId, selectFilterId = null) {
    const table = document.getElementById(tableId);
    if (!table) return;
    const searchInput = document.getElementById(searchInputId);
    const pagination = document.getElementById(paginationId);
    const info = document.getElementById(infoId);
    const filterSelect = selectFilterId ? document.getElementById(selectFilterId) : null;
    
    let currentPage = 1;
    const rowsPerPage = 5;
    
    function updateTable() {
        const rows = Array.from(table.querySelectorAll('tbody tr:not(.no-data)'));
        const keyword = searchInput.value.toLowerCase().trim();
        const filterVal = filterSelect ? filterSelect.value : 'all';
        
        let visibleRows = [];
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const matchesKeyword = text.includes(keyword);
            
            let matchesFilter = true;
            if (filterSelect) {
                const alertType = row.getAttribute('data-alert-type');
                if (filterVal === 'attendance') {
                    matchesFilter = (alertType === 'attendance' || alertType === 'both');
                } else if (filterVal === 'gpa') {
                    matchesFilter = (alertType === 'gpa' || alertType === 'both');
                }
            }
            
            if (matchesKeyword && matchesFilter) {
                visibleRows.push(row);
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        
        const totalRows = visibleRows.length;
        const totalPages = Math.ceil(totalRows / rowsPerPage) || 1;
        if (currentPage > totalPages) currentPage = totalPages;
        
        // Hide/show row slice for current page
        visibleRows.forEach((row, index) => {
            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            if (index >= start && index < end) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        
        // Info text
        const startIdx = totalRows > 0 ? (currentPage - 1) * rowsPerPage + 1 : 0;
        const endIdx = Math.min(currentPage * rowsPerPage, totalRows);
        info.textContent = `Hiển thị từ ${startIdx} đến ${endIdx} trong tổng số ${totalRows} dòng`;
        
        // Pagination buttons
        pagination.innerHTML = '';
        if (totalPages > 1) {
            // Prev
            const prevLi = document.createElement('li');
            prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
            prevLi.innerHTML = `<a class="page-link" href="#" onclick="event.preventDefault();">Trước</a>`;
            prevLi.onclick = () => { if (currentPage > 1) { currentPage--; updateTable(); } };
            pagination.appendChild(prevLi);
            
            // Numbers
            for (let i = 1; i <= totalPages; i++) {
                const li = document.createElement('li');
                li.className = `page-item ${currentPage === i ? 'active' : ''}`;
                li.innerHTML = `<a class="page-link" href="#" onclick="event.preventDefault();">${i}</a>`;
                li.onclick = () => { currentPage = i; updateTable(); };
                pagination.appendChild(li);
            }
            
            // Next
            const nextLi = document.createElement('li');
            nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
            nextLi.innerHTML = `<a class="page-link" href="#" onclick="event.preventDefault();">Sau</a>`;
            nextLi.onclick = () => { if (currentPage < totalPages) { currentPage++; updateTable(); } };
            pagination.appendChild(nextLi);
        }
    }
    
    searchInput.oninput = () => { currentPage = 1; updateTable(); };
    if (filterSelect) {
        filterSelect.onchange = () => { currentPage = 1; updateTable(); };
    }
    
    updateTable();
}

// Sắp xếp cột bảng (Sort)
function sortTable(tableId, colIndex) {
    const table = document.getElementById(tableId);
    if (!table) return;
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr:not(.no-data)'));
    const isAsc = table.getAttribute('data-sort-asc') !== 'true';
    table.setAttribute('data-sort-asc', isAsc ? 'true' : 'false');
    
    rows.sort((a, b) => {
        let cellA = a.cells[colIndex].textContent.trim();
        let cellB = b.cells[colIndex].textContent.trim();
        
        // Check numeric
        let numA = parseFloat(cellA.replace(/[^0-9.-]/g, ''));
        let numB = parseFloat(cellB.replace(/[^0-9.-]/g, ''));
        
        if (!isNaN(numA) && !isNaN(numB)) {
            return isAsc ? numA - numB : numB - numA;
        }
        
        return isAsc ? cellA.localeCompare(cellB) : cellB.localeCompare(cellA);
    });
    
    // Clear icons
    table.querySelectorAll('.sort-icon').forEach(icon => icon.textContent = '↕');
    const currentHeader = table.querySelectorAll('th')[colIndex];
    if (currentHeader) {
        currentHeader.querySelector('.sort-icon').textContent = isAsc ? '↑' : '↓';
    }
    
    rows.forEach(row => tbody.appendChild(row));
    
    // Trigger update (will keep pagination/filtering synced)
    if (tableId === 'teacherTable') {
        initTableControls('teacherTable', 'teacherSearchInput', 'teacherPagination', 'teacherTableInfo');
    } else if (tableId === 'studentTable') {
        initTableControls('studentTable', 'studentSearchInput', 'studentPagination', 'studentTableInfo', 'studentAlertFilter');
    } else if (tableId === 'complianceTable') {
        initTableControls('complianceTable', 'complianceSearchInput', 'compliancePagination', 'complianceTableInfo');
    } else if (tableId === 'absenteeTable') {
        initTableControls('absenteeTable', 'absenteeSearchInput', 'absenteePagination', 'absenteeTableInfo');
    } else if (tableId === 'materialsTable') {
        initTableControls('materialsTable', 'materialsSearchInput', 'materialsPagination', 'materialsTableInfo');
    }
}

function validateGlobalReportDates() {
    const start = document.getElementById('global_start_date');
    const end = document.getElementById('global_end_date');
    if (!start || !end) return;

    if (start.value && start.value < '2020-01-01') {
        alert('Năm bắt đầu tối thiểu là 2020.');
        start.value = '2020-01-01';
    }

    if (start.value && end.value && start.value > end.value) {
        end.value = start.value;
    }
}

function exportTableToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        if (row.classList.contains('no-data')) return;
        let rowData = [];
        const cols = row.querySelectorAll('th, td');
        cols.forEach((col, idx) => {
            if (col.querySelector('a.btn, button.btn') && idx === cols.length - 1) return;
            let text = col.innerText.replace(/(\r\n|\n|\r)/gm, ' ').replace(/\s+/g, ' ').trim();
            text = text.replace(/[↕↑↓]/g, '').trim();
            text = text.replace(/"/g, '""');
            rowData.push('"' + text + '"');
        });
        if (rowData.length > 0) {
            csv.push(rowData.join(','));
        }
    });

    const csvContent = "\uFEFF" + csv.join('\r\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.setAttribute('download', filename || 'bao_cao.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

document.addEventListener('DOMContentLoaded', function () {
    toggleCustomDates(document.getElementById('datePresetSelect').value);
    
    initTableControls('teacherTable', 'teacherSearchInput', 'teacherPagination', 'teacherTableInfo');
    initTableControls('studentTable', 'studentSearchInput', 'studentPagination', 'studentTableInfo', 'studentAlertFilter');
    initTableControls('complianceTable', 'complianceSearchInput', 'compliancePagination', 'complianceTableInfo');
    initTableControls('absenteeTable', 'absenteeSearchInput', 'absenteePagination', 'absenteeTableInfo');
    initTableControls('materialsTable', 'materialsSearchInput', 'materialsPagination', 'materialsTableInfo');
});
</script>
