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
$academicSkills = $academic['skills'] ?? [];
$skillWriting = $academicSkills['writing'] ?? ['graded' => 0, 'passed' => 0, 'pass_rate' => 0];
$skillReading = $academicSkills['reading'] ?? ['graded' => 0, 'passed' => 0, 'pass_rate' => 0];
$skillListening = $academicSkills['listening'] ?? ['graded' => 0, 'passed' => 0, 'pass_rate' => 0];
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
    </ul>
    <div class="d-flex align-items-center gap-2">
        <a href="<?= url($reportPrefix . '/reports/export?' . http_build_query($_GET)) ?>" class="btn btn-sm btn-success rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 no-print text-white shadow-sm" title="Tải file Excel (CSV)">
            <span class="material-symbols-outlined fs-6">download</span>
            <span class="d-none d-sm-inline">Xuất CSV</span>
        </a>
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

<!-- Bộ lọc thời gian toàn cục (Time Travel Filter Engine) -->
<?php
$parsedFilter = $parsedFilter ?? DateFilterHelper::parse($filters);
require BASE_PATH . '/app/views/partials/date_filter_bar.php';
?>

<!-- 2 Consolidating Tabs -->
<ul class="nav nav-pills gap-2 mb-4" id="reportTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active rounded-pill fw-bold d-flex align-items-center gap-2 px-3 py-2" id="tab-academic-btn" data-bs-toggle="pill" data-bs-target="#tab-academic" type="button" role="tab" style="font-size:0.85rem;">
            <span class="material-symbols-outlined fs-6">analytics</span>
            Khóa học & Năng lực 4 Kỹ năng
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-pill fw-bold d-flex align-items-center gap-2 px-3 py-2" id="tab-faculty-students-btn" data-bs-toggle="pill" data-bs-target="#tab-faculty-students" type="button" role="tab" style="font-size:0.85rem;">
            <span class="material-symbols-outlined fs-6">groups</span>
            Hiệu suất Giảng viên & Học viên Can thiệp
        </button>
    </li>
</ul>

<div class="tab-content" id="reportTabsContent">
    <!-- ══════════════════════════════════════════
         TAB 1: KHÓA HỌC & NĂNG LỰC 4 KỸ NĂNG
         ══════════════════════════════════════════ -->
    <div class="tab-pane fade show active" id="tab-academic" role="tabpanel" aria-labelledby="tab-academic-btn">
        <!-- Chất lượng học tập chi tiết -->
        <div class="card-custom mb-4 p-4 border-0 shadow-sm rounded-4" id="academicResultsSection" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <h2 class="fs-5 fw-bolder mb-1">Chất lượng học vụ & Điểm danh</h2>
                    <p class="text-outline small mb-0">Biểu đồ kết quả học tập và chuyên cần chi tiết.</p>
                </div>
                <span class="material-symbols-outlined text-primary-custom">school</span>
            </div>
            <div class="row g-3">
                <!-- Kỹ năng Viết (Writing - W) -->
                <div class="col-12 col-md-4 clickable-interactive p-3 rounded-3 border" style="background: var(--surface-container-low); border-color: rgba(217, 119, 6, 0.2) !important;" onclick="window.location.href='<?= url('admin/quizzes?skill_type=writing') ?>'" title="Xem chi tiết đề thi kỹ năng Viết">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-1.5">
                            <span class="material-symbols-outlined fs-5" style="color: #d97706;">draw</span>
                            <span class="fw-bold text-dark">Kỹ năng Viết (W)</span>
                        </div>
                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill extra-small fw-bold">Skill W</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-outline"><?= (int)$skillWriting['passed'] ?>/<?= (int)$skillWriting['graded'] ?> bài đạt</span>
                        <strong style="color: #d97706;"><?= (int)$skillWriting['pass_rate'] ?>%</strong>
                    </div>
                    <div class="progress mb-1" style="height:7px; background:var(--surface-container-high); border-radius: 4px;">
                        <div class="progress-bar bg-warning" style="width:<?= (int)$skillWriting['pass_rate'] ?>%; border-radius: 4px;"></div>
                    </div>
                    <small class="text-outline" style="font-size: 0.75rem;">Điểm đạt từ 5.0 trở lên &rarr;</small>
                </div>

                <!-- Kỹ năng Đọc (Reading - R) -->
                <div class="col-12 col-md-4 clickable-interactive p-3 rounded-3 border" style="background: var(--surface-container-low); border-color: rgba(5, 150, 105, 0.2) !important;" onclick="window.location.href='<?= url('admin/quizzes?skill_type=reading') ?>'" title="Xem chi tiết đề thi kỹ năng Đọc">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-1.5">
                            <span class="material-symbols-outlined fs-5" style="color: #059669;">menu_book</span>
                            <span class="fw-bold text-dark">Kỹ năng Đọc (R)</span>
                        </div>
                        <span class="badge bg-success-subtle text-success rounded-pill extra-small fw-bold">Skill R</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-outline"><?= (int)$skillReading['passed'] ?>/<?= (int)$skillReading['graded'] ?> bài đạt</span>
                        <strong style="color: #059669;"><?= (int)$skillReading['pass_rate'] ?>%</strong>
                    </div>
                    <div class="progress mb-1" style="height:7px; background:var(--surface-container-high); border-radius: 4px;">
                        <div class="progress-bar bg-success" style="width:<?= (int)$skillReading['pass_rate'] ?>%; border-radius: 4px;"></div>
                    </div>
                    <small class="text-outline" style="font-size: 0.75rem;">Điểm đạt từ 5.0 trở lên &rarr;</small>
                </div>

                <!-- Kỹ năng Nghe (Listening - L) -->
                <div class="col-12 col-md-4 clickable-interactive p-3 rounded-3 border" style="background: var(--surface-container-low); border-color: rgba(22, 83, 142, 0.2) !important;" onclick="window.location.href='<?= url('admin/quizzes?skill_type=listening') ?>'" title="Xem chi tiết đề thi kỹ năng Nghe">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-1.5">
                            <span class="material-symbols-outlined fs-5" style="color: #16538e;">headphones</span>
                            <span class="fw-bold text-dark">Kỹ năng Nghe (L)</span>
                        </div>
                        <span class="badge bg-primary-subtle text-primary rounded-pill extra-small fw-bold">Skill L</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-outline"><?= (int)$skillListening['passed'] ?>/<?= (int)$skillListening['graded'] ?> bài đạt</span>
                        <strong style="color: #16538e;"><?= (int)$skillListening['pass_rate'] ?>%</strong>
                    </div>
                    <div class="progress mb-1" style="height:7px; background:var(--surface-container-high); border-radius: 4px;">
                        <div class="progress-bar bg-primary" style="width:<?= (int)$skillListening['pass_rate'] ?>%; border-radius: 4px;"></div>
                    </div>
                    <small class="text-outline" style="font-size: 0.75rem;">Điểm đạt từ 5.0 trở lên &rarr;</small>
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
                <?php 
                $catMap = [
                    'bo-de-r'    => 'Bộ đề Reading',
                    'bo-de-l'    => 'Bộ đề Listening',
                    'bo-de-s'    => 'Bộ đề Speaking',
                    'bo-de-w'    => 'Bộ đề Writing',
                    'tai-lieu'   => 'Tài liệu học tập',
                    'giao-trinh' => 'Giáo trình đào tạo',
                    'bai-tap'    => 'Bài tập bổ trợ',
                    'de-thi'     => 'Đề thi thử',
                ];
                foreach (($contentAnalytics['documents_by_category'] ?? []) as $document): 
                    $normalizedCat = strtolower(trim(str_replace([' ', '_'], '-', (string)($document['category'] ?? ''))));
                    $displayCat = $catMap[$normalizedCat] ?? ucwords(str_replace(['-', '_'], ' ', (string)($document['category'] ?? 'Tài liệu')));
                ?>
                    <div class="d-flex justify-content-between align-items-center py-2 border-top" style="border-color:var(--outline-variant)!important;">
                        <span class="small fw-semibold text-dark"><?= e($displayCat) ?></span>
                        <span class="badge rounded-pill px-2.5 py-1 fw-bold" style="background:var(--primary-container);color:var(--on-primary-container);"><?= (int)$document['total'] ?> tài liệu</span>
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
        </div>
        <div class="d-flex align-items-center gap-2 no-print">
            <a href="<?= url('assessments') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1">
                <span>Xem tất cả bài đánh giá</span>
                <span class="material-symbols-outlined fs-6">arrow_forward</span>
            </a>
        </div>
    </div>
    <div class="p-4">
        <!-- Thanh chỉ số tóm tắt phẳng (Non-Bento Summary Strip) -->
        <div class="d-flex flex-wrap align-items-center justify-content-start gap-3 mb-4 p-3 rounded-3 border" style="background: var(--surface-container-low); border-color: var(--outline-variant) !important;">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-5">fact_check</span>
                <span class="small text-outline">Tổng số lượt đánh giá:</span>
                <strong class="text-primary-custom fs-6"><?= number_format((int)($assessments['total_reports'] ?? 0)) ?> lượt</strong>
            </div>
            <span class="text-outline d-none d-md-inline" style="opacity: 0.4;">|</span>
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-success fs-5">group</span>
                <span class="small text-outline">Học viên được đánh giá:</span>
                <strong class="text-success fs-6"><?= number_format((int)($assessments['total_assessed_students'] ?? 0)) ?> học viên</strong>
            </div>
            <span class="text-outline d-none d-md-inline" style="opacity: 0.4;">|</span>
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined fs-5" style="color: #7c3aed;">domain</span>
                <span class="small text-outline">Lớp học có bài đánh giá:</span>
                <strong class="fs-6" style="color: #7c3aed;"><?= number_format((int)($assessments['total_assessed_classes'] ?? 0)) ?> lớp</strong>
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
    </div><!-- End Tab 1: tab-academic -->

    <!-- ══════════════════════════════════════════
         TAB 2: HIỆU SUẤT GIẢNG VIÊN & HỌC VIÊN CAN THIỆP
         ══════════════════════════════════════════ -->
    <div class="tab-pane fade" id="tab-faculty-students" role="tabpanel" aria-labelledby="tab-faculty-students-btn">

<!-- Báo cáo hiệu suất giảng dạy giáo viên (Có phân trang, tìm kiếm, sắp xếp) -->
<div class="card-custom mb-4 border-0 shadow-sm rounded-4 overflow-hidden" id="teacherSection" style="background: var(--surface-container-lowest);">
    <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3" style="border-color:var(--outline-variant)!important;">
        <div>
            <h2 class="fs-5 fw-bolder mb-0">Hiệu suất Giảng dạy & Chấm điểm</h2>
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
                    <tr id="teacher-row-<?= (int)$t['id'] ?>" class="clickable-row" style="cursor: pointer;" onclick="window.location='<?= url('admin/users/edit/' . (int)$t['id']) ?>'">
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
            <h2 class="fs-5 fw-bolder mb-0">Cảnh báo Học lực & Điểm chuyên cần</h2>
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
                    <th class="px-4 py-3 text-end" style="width: 80px;">Thao tác</th>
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
                    <tr id="student-row-<?= (int)$s['id'] ?>" class="clickable-row" data-alert-type="<?= $isAttendanceAlert && $isGpaAlert ? 'both' : ($isAttendanceAlert ? 'attendance' : 'gpa') ?>" style="cursor: pointer;" onclick="window.location='<?= url('admin/users/edit/' . (int)$s['id']) ?>'">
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
                            <div class="dropdown">
                                <button class="btn btn-link text-outline p-1 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác">
                                    <span class="material-symbols-outlined fs-5">settings</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 small fw-semibold py-2" href="<?= url('admin/users/edit/' . $s['id']) ?>">
                                            <span class="material-symbols-outlined fs-6 text-primary">person</span>
                                            <span>Hồ sơ học viên</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 small fw-semibold py-2" href="<?= url('admin/users/edit/' . $s['id']) ?>">
                                            <span class="material-symbols-outlined fs-6 text-secondary">visibility</span>
                                            <span>Chi tiết can thiệp</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($alertCount === 0): ?>
                    <tr class="no-data"><td colspan="5" class="text-center text-outline py-4">Không có học viên nào bị cảnh báo.</td></tr>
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

    <!-- Banner điều hướng Báo cáo Tuân thủ -->
    <div class="card-custom border-0 shadow-sm rounded-4 p-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mb-4" style="background: linear-gradient(135deg, rgba(22, 83, 142, 0.08), rgba(22, 83, 142, 0.02)); border: 1px solid rgba(22, 83, 142, 0.15) !important;">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-primary flex-shrink-0" style="width: 48px; height: 48px; background: rgba(22, 83, 142, 0.12);">
                <span class="material-symbols-outlined fs-4">verified_user</span>
            </div>
            <div>
                <h5 class="fw-bold mb-1 text-on-surface">Giám sát & Đánh giá Tuân thủ Giảng dạy</h5>
                <p class="text-outline small mb-0">Giám sát ca học trễ điểm danh, tỷ lệ vắng học và tiến độ bài học.</p>
            </div>
        </div>
        <a href="<?= url('admin/reports/compliance') ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-bold text-nowrap d-inline-flex align-items-center gap-2 shadow-xs">
            <span>Xem báo cáo tuân thủ</span>
            <span class="material-symbols-outlined fs-6">arrow_forward</span>
        </a>
    </div>
</div><!-- End Tab 2: tab-faculty-students -->
</div><!-- End reportTabsContent -->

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
    const rowsPerPage = 20;
    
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
        pagination.replaceChildren();
        if (totalPages > 1) {
            // Prev
            const prevLi = document.createElement('li');
            prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
            const prevA = document.createElement('a');
            prevA.className = 'page-link';
            prevA.href = '#';
            prevA.textContent = 'Trước';
            prevA.onclick = (e) => { e.preventDefault(); };
            prevLi.appendChild(prevA);
            prevLi.onclick = () => { if (currentPage > 1) { currentPage--; updateTable(); } };
            pagination.appendChild(prevLi);
            
            // Numbers
            for (let i = 1; i <= totalPages; i++) {
                const li = document.createElement('li');
                li.className = `page-item ${currentPage === i ? 'active' : ''}`;
                const a = document.createElement('a');
                a.className = 'page-link';
                a.href = '#';
                a.textContent = String(i);
                a.onclick = (e) => { e.preventDefault(); };
                li.appendChild(a);
                li.onclick = () => { currentPage = i; updateTable(); };
                pagination.appendChild(li);
            }
            
            // Next
            const nextLi = document.createElement('li');
            nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
            const nextA = document.createElement('a');
            nextA.className = 'page-link';
            nextA.href = '#';
            nextA.textContent = 'Sau';
            nextA.onclick = (e) => { e.preventDefault(); };
            nextLi.appendChild(nextA);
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
    if (typeof toggleCustomDates === 'function' && document.getElementById('datePresetSelect')) {
        toggleCustomDates(document.getElementById('datePresetSelect').value);
    }
    
    initTableControls('teacherTable', 'teacherSearchInput', 'teacherPagination', 'teacherTableInfo');
    initTableControls('studentTable', 'studentSearchInput', 'studentPagination', 'studentTableInfo', 'studentAlertFilter');
});
</script>
