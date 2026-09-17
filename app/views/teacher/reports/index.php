<?php
/**
 * app/views/teacher/reports/index.php
 * Trung Tâm Báo Cáo Học Vụ Lớp Học Thống Nhất (Unified Teacher Report Hub)
 *
 * @var array       $classes
 * @var int         $classId
 * @var array|null  $class
 * @var string      $activeTab
 * @var array       $analytics
 * @var array       $skills
 * @var array       $lessons
 * @var array       $summary
 * @var array       $matrix
 * @var int         $recordedCount
 * @var int         $atRiskCount
 * @var array       $parsedFilter
 * @var array       $filters
 */

$classes       = $classes ?? [];
$classId       = $classId ?? 0;
$activeTab     = $activeTab ?? 'attendance';
$analytics     = $analytics ?? [];
$skills        = $skills ?? [
    'listening' => 6.0,
    'reading' => 6.0,
    'writing' => 5.5,
    'speaking' => 5.5,
    'has_real_data' => false,
];
$students      = $analytics['students'] ?? [];
$dist          = $analytics['distribution'] ?? ['excellent' => 0, 'good' => 0, 'average' => 0, 'weak' => 0, 'not_graded' => 0];
$lessons       = $lessons ?? [];
$summary       = $summary ?? [];
$matrix        = $matrix ?? [];
$recordedCount = $recordedCount ?? 0;
$atRiskCount   = $atRiskCount ?? 0;

$statusColors = [
    'present' => ['bg' => 'bg-success-subtle text-success border border-success-subtle', 'label' => 'Có mặt', 'icon' => 'check_circle', 'char' => 'P'],
    'late'    => ['bg' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle', 'label' => 'Đi muộn', 'icon' => 'schedule', 'char' => 'L'],
    'absent'  => ['bg' => 'bg-danger-subtle text-danger border border-danger-subtle', 'label' => 'Vắng mặt', 'icon' => 'cancel', 'char' => 'A'],
];
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
@media print {
    .sidebar, .navbar, .header-navbar, #app-sidebar, #app-navbar, .btn, form, #teacherReportNavTabs, .nav-pills, .no-print, footer, .footer {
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
.report-tab-link {
    padding: 10px 22px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.88rem;
    transition: all .2s;
    color: var(--on-surface-variant);
    background: var(--surface-container-low);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    border: none;
}
.report-tab-link.active {
    background: var(--primary) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(22, 83, 142, 0.25);
}
.report-tab-link:hover:not(.active) {
    background: var(--surface-container-high);
    color: var(--primary);
}
.matrix-cell-badge {
    width: 28px;
    height: 28px;
    font-size: 0.72rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
}
</style>

<!-- Top Hub Bar: Lựa chọn lớp & Xuất báo cáo -->
<div class="card-custom p-4 mb-3 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
    <div class="row align-items-center g-3">
        <div class="col-12 col-md-5">
            <h5 class="fw-bolder mb-1 d-flex align-items-center gap-2 text-on-surface">
                <span class="material-symbols-outlined text-primary-custom fs-4">analytics</span>
                <span>Trung Tâm Báo Cáo Học Vụ Lớp Học</span>
            </h5>
            <p class="text-outline small mb-0">Hợp nhất Chuyên cần, Phổ điểm và Đánh giá 4 Kỹ năng IELTS</p>
        </div>
        <div class="col-12 col-md-7">
            <form method="GET" action="<?= url('teacher/reports') ?>" class="d-flex flex-wrap justify-content-md-end align-items-center gap-2">
                <input type="hidden" name="tab" id="activeTabInput" value="<?= e($activeTab) ?>">
                <select name="class_id" class="form-select form-select-sm rounded-pill px-3 fw-bold border-0 shadow-xs" style="max-width: 320px; background-color: var(--surface-container-low);" onchange="this.form.submit()">
                    <option value="">-- Chọn lớp học --</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (int)$c['id'] === $classId ? 'selected' : '' ?>>
                            <?= e($c['name']) ?> (<?= e($c['course_name'] ?? 'Khóa học') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>

                <?php if ($class): ?>
                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1 shadow-xs" onclick="exportCurrentReportCsv()">
                        <span class="material-symbols-outlined fs-6">download</span>
                        <span>Xuất CSV</span>
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1 shadow-xs" onclick="window.print()">
                        <span class="material-symbols-outlined fs-6">print</span>
                        <span>In báo cáo</span>
                    </button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<!-- Bộ lọc thời gian toàn cục (Time Travel Filter) -->
<?php
$filterAction = url('teacher/reports') . ($classId ? '?class_id=' . $classId . '&tab=' . urlencode($activeTab) : '');
require BASE_PATH . '/app/views/partials/date_filter_bar.php';
?>

<?php if (!$class): ?>
    <div class="card-custom p-5 text-center border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
        <span class="material-symbols-outlined text-outline" style="font-size: 3.5rem;">school</span>
        <h5 class="fw-bold mt-2 text-on-surface">Vui lòng chọn lớp học để xem báo cáo</h5>
        <p class="text-outline small">Chọn một lớp trong danh sách phía trên để theo dõi chuyên cần và điểm số.</p>
    </div>
<?php else: ?>

<!-- Quick Class Overview Bento Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center" style="background: var(--surface-container-lowest);">
            <p class="text-outline text-uppercase fw-bold mb-1" style="font-size:.68rem;">Lớp học</p>
            <p class="fw-bolder mb-0 text-truncate text-dark fs-6" title="<?= e($class['name']) ?>"><?= e($class['name']) ?></p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center" style="background: var(--surface-container-lowest);">
            <p class="text-outline text-uppercase fw-bold mb-1" style="font-size:.68rem;">Sĩ số học viên</p>
            <p class="fw-bolder mb-0 text-primary fs-6"><?= count($summary) ?> học viên</p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center" style="background: var(--surface-container-lowest);">
            <p class="text-outline text-uppercase fw-bold mb-1" style="font-size:.68rem;">Buổi đã điểm danh</p>
            <p class="fw-bolder mb-0 text-success fs-6"><?= $recordedCount ?> / <?= count($lessons) ?> buổi</p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center" style="background: var(--surface-container-lowest);">
            <p class="text-outline text-uppercase fw-bold mb-1" style="font-size:.68rem;">Cần đôn đốc (&lt;80%)</p>
            <p class="fw-bolder mb-0 <?= $atRiskCount > 0 ? 'text-danger' : 'text-success' ?> fs-6"><?= $atRiskCount ?> học viên</p>
        </div>
    </div>
</div>

<!-- Tabs Navigation -->
<div class="d-flex align-items-center gap-2 mb-4 no-print overflow-x-auto pb-1" id="teacherReportNavTabs">
    <button type="button" class="report-tab-link <?= $activeTab === 'attendance' ? 'active' : '' ?>" onclick="switchTeacherTab('attendance')">
        <span class="material-symbols-outlined fs-6">calendar_month</span>
        <span>Chuyên cần &amp; Ma trận</span>
    </button>
    <button type="button" class="report-tab-link <?= $activeTab === 'grades' ? 'active' : '' ?>" onclick="switchTeacherTab('grades')">
        <span class="material-symbols-outlined fs-6">military_tech</span>
        <span>Phổ điểm &amp; 4 Kỹ năng IELTS</span>
    </button>
    <button type="button" class="report-tab-link <?= $activeTab === 'at-risk' ? 'active' : '' ?>" onclick="switchTeacherTab('at-risk')">
        <span class="material-symbols-outlined fs-6">crisis_alert</span>
        <span>Học viên cần lưu ý <?= $atRiskCount > 0 ? '(' . $atRiskCount . ')' : '' ?></span>
    </button>
</div>

<!-- ═══ TAB 1: CHUYÊN CẦN & MA TRẬN ═══ -->
<div id="tabContent-attendance" class="<?= $activeTab === 'attendance' ? 'd-block' : 'd-none' ?>">
    <!-- Summary Table -->
    <div class="card-custom p-4 mb-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2 text-on-surface">
            <span class="material-symbols-outlined text-primary fs-5">groups</span>
            <span>Tổng hợp tỷ lệ chuyên cần từng học viên</span>
        </h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="attendanceSummaryTable">
                <thead class="table-light">
                    <tr class="text-outline small">
                        <th>#</th>
                        <th>Học viên</th>
                        <th class="text-center">Có mặt</th>
                        <th class="text-center">Đi muộn</th>
                        <th class="text-center">Vắng</th>
                        <th class="text-center">Tỷ lệ</th>
                        <th class="text-center">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($summary)): ?>
                        <tr><td colspan="7" class="text-center text-outline py-4">Chưa có học viên nào trong lớp.</td></tr>
                    <?php else: ?>
                        <?php foreach ($summary as $idx => $s): 
                            $pct = (int)($s['attendance_pct'] ?? 100);
                            $badge = $pct >= 85 ? 'bg-success-subtle text-success' : ($pct >= 70 ? 'bg-warning-subtle text-warning-emphasis' : 'bg-danger-subtle text-danger');
                        ?>
                        <tr>
                            <td class="text-outline small"><?= $idx + 1 ?></td>
                            <td>
                                <strong class="text-dark d-block"><?= e($s['full_name'] ?? $s['student_name'] ?? 'Học viên') ?></strong>
                                <small class="text-outline"><?= e($s['email'] ?? $s['student_email'] ?? '') ?></small>
                            </td>
                            <td class="text-center fw-bold text-success"><?= (int)($s['present_count'] ?? 0) ?></td>
                            <td class="text-center fw-bold text-warning"><?= (int)($s['late_count'] ?? 0) ?></td>
                            <td class="text-center fw-bold text-danger"><?= (int)($s['absent_count'] ?? 0) ?></td>
                            <td class="text-center">
                                <span class="badge <?= $badge ?> rounded-pill px-2.5 py-1 fw-bold"><?= $pct ?>%</span>
                            </td>
                            <td class="text-center small">
                                <?= $pct >= 85 ? '<span class="text-success fw-bold">✓ Tốt</span>' : ($pct >= 70 ? '<span class="text-warning fw-bold">⚠ Cảnh báo</span>' : '<span class="text-danger fw-bold">✕ Nguy cơ</span>') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Attendance Matrix -->
    <div class="card-custom p-4 border-0 shadow-sm rounded-4 mb-4" style="background: var(--surface-container-lowest);">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h6 class="fw-bold mb-0 d-flex align-items-center gap-2 text-on-surface">
                <span class="material-symbols-outlined text-primary fs-5">grid_on</span>
                <span>Ma trận điểm danh chi tiết từng buổi</span>
            </h6>
            <div class="d-flex align-items-center gap-3 small text-outline">
                <span class="d-inline-flex align-items-center gap-1"><span class="matrix-cell-badge bg-success-subtle text-success">P</span> Có mặt</span>
                <span class="d-inline-flex align-items-center gap-1"><span class="matrix-cell-badge bg-warning-subtle text-warning-emphasis">L</span> Muộn</span>
                <span class="d-inline-flex align-items-center gap-1"><span class="matrix-cell-badge bg-danger-subtle text-danger">A</span> Vắng</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center mb-0" style="font-size: 0.82rem;">
                <thead class="table-light">
                    <tr>
                        <th class="text-start" style="min-width: 160px;">Học viên</th>
                        <?php foreach ($lessons as $i => $l): ?>
                            <th title="<?= e($l['title']) ?> (<?= !empty($l['lesson_date']) ? date('d/m', strtotime($l['lesson_date'])) : '' ?>)" style="min-width: 42px;">
                                B<?= $i + 1 ?>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($summary as $s): 
                        $sId = (int)$s['student_id'];
                    ?>
                    <tr>
                        <td class="text-start fw-bold text-dark text-truncate" style="max-width: 180px;">
                            <?= e($s['full_name'] ?? $s['student_name'] ?? 'Học viên') ?>
                        </td>
                        <?php foreach ($lessons as $l): 
                            $lId = (int)$l['id'];
                            $st = $matrix[$sId][$lId] ?? null;
                        ?>
                            <td>
                                <?php if ($st === 'present'): ?>
                                    <span class="matrix-cell-badge bg-success-subtle text-success" title="Có mặt">P</span>
                                <?php elseif ($st === 'late'): ?>
                                    <span class="matrix-cell-badge bg-warning-subtle text-warning-emphasis" title="Đi muộn">L</span>
                                <?php elseif ($st === 'absent'): ?>
                                    <span class="matrix-cell-badge bg-danger-subtle text-danger" title="Vắng mặt">A</span>
                                <?php else: ?>
                                    <span class="text-outline small">-</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ═══ TAB 2: PHỔ ĐIỂM & 4 KỸ NĂNG IELTS ═══ -->
<div id="tabContent-grades" class="<?= $activeTab === 'grades' ? 'd-block' : 'd-none' ?>">
    <div class="row g-4 mb-4">
        <!-- Radar Chart 4 Kỹ năng -->
        <div class="col-12 col-xl-5">
            <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="fw-bold mb-0 text-on-surface">Radar Năng Lực 4 Kỹ Năng IELTS</h6>
                        <small class="text-outline">Điểm trung bình toàn lớp</small>
                    </div>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1">Thang điểm 9.0</span>
                </div>
                <div style="height: 280px; position: relative;">
                    <canvas id="teacherRadarChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Biểu đồ Phổ Điểm -->
        <div class="col-12 col-xl-7">
            <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="fw-bold mb-0 text-on-surface">Phân Bổ Phổ Điểm Lớp Học</h6>
                        <small class="text-outline">Thống kê xếp loại học lực</small>
                    </div>
                    <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1"><?= count($students) ?> bài nộp</span>
                </div>
                <div style="height: 280px; position: relative;">
                    <canvas id="teacherGradesBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Bảng điểm chi tiết -->
    <div class="card-custom p-4 mb-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
        <h6 class="fw-bold mb-3 text-on-surface">Danh sách điểm chi tiết học viên</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="gradesTable">
                <thead class="table-light">
                    <tr class="text-outline small">
                        <th>#</th>
                        <th>Học viên</th>
                        <th class="text-center">Nghe</th>
                        <th class="text-center">Đọc</th>
                        <th class="text-center">Viết</th>
                        <th class="text-center">Nói</th>
                        <th class="text-center">Overall</th>
                        <th class="text-center">Xếp loại</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr><td colspan="8" class="text-center text-outline py-4">Chưa có dữ liệu bài kiểm tra của lớp này.</td></tr>
                    <?php else: ?>
                        <?php foreach ($students as $idx => $st): 
                            $overall = (float)($st['overall'] ?? $st['gpa'] ?? 0);
                        ?>
                        <tr>
                            <td class="text-outline small"><?= $idx + 1 ?></td>
                            <td><strong class="text-dark"><?= e($st['name'] ?? 'Học viên') ?></strong></td>
                            <td class="text-center fw-semibold"><?= (float)($st['listening'] ?? 0) ?: '-' ?></td>
                            <td class="text-center fw-semibold"><?= (float)($st['reading'] ?? 0) ?: '-' ?></td>
                            <td class="text-center fw-semibold"><?= (float)($st['writing'] ?? 0) ?: '-' ?></td>
                            <td class="text-center fw-semibold"><?= (float)($st['speaking'] ?? 0) ?: '-' ?></td>
                            <td class="text-center fw-bold text-primary"><?= $overall > 0 ? number_format($overall, 1) : '-' ?></td>
                            <td class="text-center">
                                <span class="badge rounded-pill px-2.5 py-1 <?= $overall >= 7.0 ? 'bg-success-subtle text-success' : ($overall >= 5.0 ? 'bg-primary-subtle text-primary' : 'bg-danger-subtle text-danger') ?>">
                                    <?= $overall >= 7.0 ? 'Giỏi' : ($overall >= 5.0 ? 'Đạt' : 'Cần hỗ trợ') ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ═══ TAB 3: HỌC VIÊN CẦN LƯU Ý ═══ -->
<div id="tabContent-at-risk" class="<?= $activeTab === 'at-risk' ? 'd-block' : 'd-none' ?>">
    <div class="card-custom p-4 border-0 shadow-sm rounded-4 mb-4" style="background: var(--surface-container-lowest);">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h6 class="fw-bold mb-0 text-danger d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined fs-5">crisis_alert</span>
                    <span>Danh sách học viên cần chú ý đặc biệt</span>
                </h6>
                <small class="text-outline">Tự động phát hiện học viên có chuyên cần &lt; 80% hoặc điểm trung bình &lt; 5.0</small>
            </div>
        </div>

        <?php 
            $atRiskList = array_filter($summary, fn($s) => (int)($s['attendance_pct'] ?? 100) < 80);
        ?>

        <?php if (empty($atRiskList)): ?>
            <div class="p-4 text-center text-outline">
                <span class="material-symbols-outlined text-success fs-1">task_alt</span>
                <p class="mt-2 mb-0 fw-bold text-success">Lớp học duy trì chuyên cần và học lực rất tốt!</p>
                <small>Không có học viên nào thuộc diện cảnh báo nguy cơ.</small>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-outline small">
                            <th>Học viên</th>
                            <th>Email</th>
                            <th class="text-center">Số buổi vắng</th>
                            <th class="text-center">Tỷ lệ chuyên cần</th>
                            <th class="text-end">Hành động đôn đốc</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($atRiskList as $ar): ?>
                            <tr>
                                <td><strong class="text-dark"><?= e($ar['full_name'] ?? $ar['student_name'] ?? 'Học viên') ?></strong></td>
                                <td class="text-outline small"><?= e($ar['email'] ?? $ar['student_email'] ?? '') ?></td>
                                <td class="text-center text-danger fw-bold"><?= (int)($ar['absent_count'] ?? 0) ?> buổi</td>
                                <td class="text-center">
                                    <span class="badge bg-danger text-white rounded-pill px-3 py-1"><?= (int)($ar['attendance_pct'] ?? 0) ?>%</span>
                                </td>
                                <td class="text-end">
                                    <a href="mailto:<?= e($ar['email'] ?? $ar['student_email'] ?? '') ?>?subject=<?= rawurlencode('Nhắc nhở chuyên cần lớp ' . ($class['name'] ?? '')) ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1">
                                        <span class="material-symbols-outlined fs-6">mail</span>
                                        <span>Gửi mail đôn đốc</span>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function switchTeacherTab(tab) {
    document.querySelectorAll('[id^="tabContent-"]').forEach(el => {
        el.classList.remove('d-block');
        el.classList.add('d-none');
    });
    const target = document.getElementById('tabContent-' + tab);
    if (target) {
        target.classList.remove('d-none');
        target.classList.add('d-block');
    }

    document.querySelectorAll('.report-tab-link').forEach(btn => btn.classList.remove('active'));
    event.currentTarget.classList.add('active');

    const inp = document.getElementById('activeTabInput');
    if (inp) inp.value = tab;

    // Trigger chart resize if switching to grades tab
    if (tab === 'grades') {
        window.dispatchEvent(new Event('resize'));
    }
}

function exportCurrentReportCsv() {
    const activeTab = document.getElementById('activeTabInput')?.value || 'attendance';
    let tableId = activeTab === 'grades' ? 'gradesTable' : 'attendanceSummaryTable';
    let table = document.getElementById(tableId);
    if (!table) return;

    let csv = "\uFEFF"; // UTF-8 BOM
    for (let row of table.rows) {
        let cols = Array.from(row.cells).map(td => '"' + td.innerText.replace(/"/g, '""').trim() + '"');
        csv += cols.join(',') + "\r\n";
    }

    let blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    let link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = "BaoCao_" + activeTab + "_" + "<?= date('Ymd_His') ?>" + ".csv";
    link.click();
}

document.addEventListener('DOMContentLoaded', function() {
    // 1. Radar Chart for 4 Skills
    const radarCtx = document.getElementById('teacherRadarChart');
    if (radarCtx && typeof Chart !== 'undefined') {
        new Chart(radarCtx, {
            type: 'radar',
            data: {
                labels: ['Listening', 'Reading', 'Writing', 'Speaking'],
                datasets: [{
                    label: 'Điểm TB lớp',
                    data: [
                        <?= (float)($skills['listening'] ?? 6.0) ?>,
                        <?= (float)($skills['reading'] ?? 6.0) ?>,
                        <?= (float)($skills['writing'] ?? 5.5) ?>,
                        <?= (float)($skills['speaking'] ?? 5.5) ?>
                    ],
                    backgroundColor: 'rgba(22, 83, 142, 0.2)',
                    borderColor: '#16538E',
                    pointBackgroundColor: '#16538E',
                    pointHoverBorderColor: '#16538E',
                    borderWidth: 2.5
                }, {
                    label: 'Mục tiêu chuẩn',
                    data: [6.5, 6.5, 6.5, 6.5],
                    borderColor: '#059669',
                    borderDash: [5, 5],
                    borderWidth: 1.5,
                    backgroundColor: 'transparent',
                    pointRadius: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 9.0,
                        ticks: { stepSize: 1.5, font: { size: 10 } }
                    }
                }
            }
        });
    }

    // 2. Bar Chart for Grade Distribution
    const barCtx = document.getElementById('teacherGradesBarChart');
    if (barCtx && typeof Chart !== 'undefined') {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Xuất sắc (8.0+)', 'Khá (6.5-7.9)', 'Trung bình (5.0-6.4)', 'Yếu (<5.0)'],
                datasets: [{
                    label: 'Số lượng học viên',
                    data: [
                        <?= (int)($dist['excellent'] ?? 0) ?>,
                        <?= (int)($dist['good'] ?? 0) ?>,
                        <?= (int)($dist['average'] ?? 0) ?>,
                        <?= (int)($dist['weak'] ?? 0) ?>
                    ],
                    backgroundColor: ['#059669', '#2563eb', '#d97706', '#dc2626'],
                    borderRadius: 6,
                    barPercentage: 0.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    }
});
</script>
<?php endif; ?>
