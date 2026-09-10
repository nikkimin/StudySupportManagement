<?php
/** @var array $notRecorded */
/** @var array $lateRecorded */
/** @var array $absenceStats */
/** @var array $contentGaps */
/** @var array $filters */
$notRecorded  = $notRecorded ?? [];
$lateRecorded = $lateRecorded ?? [];
$absenceStats = $absenceStats ?? [];
$contentGaps  = $contentGaps ?? [];
$filters      = $filters ?? ['date_preset' => 'month', 'start_date' => '', 'end_date' => ''];
$preset       = $filters['date_preset'] ?? 'month';

$totalAlerts = count($notRecorded) + count($lateRecorded);
$worstAbsence = $absenceStats[0] ?? null;
$activeTab = $_GET['tab'] ?? 'not_recorded';
?>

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

<?php $reportPrefix = hasRole(ROLE_MANAGER) ? 'manager' : 'admin'; ?>
<!-- Tab điều hướng chuyển đổi Báo cáo -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 pb-2 border-bottom">
    <ul class="nav nav-pills gap-2 no-print" id="reportNavTabs">
        <li class="nav-item">
            <a class="nav-link active rounded-pill fw-bold px-4 py-2 d-flex align-items-center gap-2 shadow-sm" href="<?= url($reportPrefix . '/reports/compliance') ?>" style="font-size: 0.9rem;">
                <span class="material-symbols-outlined" style="font-size: 1.15rem;">fact_check</span>
                <span>Báo cáo tuân thủ</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill fw-bold px-4 py-2 d-flex align-items-center gap-2" href="<?= url($reportPrefix . '/reports') ?>" style="font-size: 0.9rem; background: var(--surface-container-low); color: var(--on-surface-variant);">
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
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 no-print" onclick="window.print()" title="In hoặc xuất PDF báo cáo tuân thủ">
            <span class="material-symbols-outlined fs-6">print</span>
            <span class="d-none d-sm-inline">In báo cáo</span>
        </button>
        <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">
            <span class="material-symbols-outlined align-middle me-1" style="font-size: 1rem;">verified_user</span>
            Dành cho Quản lý & Điều hành
        </span>
    </div>
</div>

<!-- KPI tổng quan -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 clickable-interactive" 
             style="background: var(--surface-container-lowest); cursor: pointer;"
             onclick="window.scrollToAndHighlight('tabNotRecorded')"
             title="Nhấp để xem danh sách ca chưa điểm danh">
            <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Chưa điểm danh</p>
            <p class="fs-3 fw-bolder mb-0 text-danger"><?= count($notRecorded) ?></p>
            <p class="text-outline small mb-0">buổi đã tới ngày dạy &rarr;</p>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 clickable-interactive" 
             style="background: var(--surface-container-lowest); cursor: pointer;"
             onclick="window.scrollToAndHighlight('tabLate')"
             title="Nhấp để xem danh sách ca điểm danh trễ">
            <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Điểm danh trễ &gt;24h</p>
            <p class="fs-3 fw-bolder mb-0 text-warning"><?= count($lateRecorded) ?></p>
            <p class="text-outline small mb-0">buổi ghi nhận muộn &rarr;</p>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 clickable-interactive" 
             style="background: var(--surface-container-lowest); cursor: pointer;"
             onclick="window.scrollToAndHighlight('absenceStatsSection')"
             title="Nhấp để xem thống kê chuyên cần lớp">
            <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Lớp vắng nhiều nhất</p>
            <p class="fs-5 fw-bolder mb-0 text-primary-custom">
                <?= $worstAbsence ? e($worstAbsence['absent_rate']) . '%' : '—' ?>
            </p>
            <p class="text-outline small mb-0 text-truncate"><?= $worstAbsence ? e($worstAbsence['class_name']) : 'Chưa có dữ liệu' ?> &rarr;</p>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 clickable-interactive" 
             style="background: var(--surface-container-lowest); cursor: pointer;"
             onclick="window.scrollToAndHighlight('contentGapsSection')"
             title="Nhấp để xem cảnh báo giáo án chưa soạn">
            <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Chưa soạn giáo án</p>
            <p class="fs-3 fw-bolder mb-0 text-danger"><?= count($contentGaps) ?></p>
            <p class="text-outline small mb-0">buổi trong 7 ngày tới &rarr;</p>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- 1. GIÁM SÁT ĐIỂM DANH -->
<!-- ============================================================ -->
<div class="card-custom p-4 border-0 shadow-sm rounded-4 mb-4" id="attendanceComplianceSection" style="background: var(--surface-container-lowest);">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="material-symbols-outlined text-primary-custom">fact_check</span>
        <h5 class="fw-bold mb-0">Giám sát điểm danh (Attendance Compliance)</h5>
    </div>
    <p class="text-outline small mb-4">
        Buổi học đã tới ngày dạy nhưng <strong>chưa điểm danh</strong>, hoặc thời điểm lưu điểm danh
        (<code>recorded_at</code>) <strong>trễ hơn 24 giờ</strong> so với giờ kết thúc buổi học dự kiến.
    </p>

    <?php if ($totalAlerts === 0): ?>
        <div class="text-center text-outline py-4">
            <span class="material-symbols-outlined d-block mb-2" style="font-size:2.5rem; opacity:.4;">task_alt</span>
            Không có buổi học nào vi phạm quy định điểm danh.
        </div>
    <?php else: ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <ul class="nav nav-pills" id="complianceTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $activeTab !== 'late' ? 'active' : '' ?> rounded-pill fw-bold" data-bs-toggle="pill" data-bs-target="#tabNotRecorded" type="button">
                    Chưa điểm danh <span class="badge bg-danger ms-1"><?= count($notRecorded) ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $activeTab === 'late' ? 'active' : '' ?> rounded-pill fw-bold" data-bs-toggle="pill" data-bs-target="#tabLate" type="button">
                    Điểm danh trễ <span class="badge bg-warning text-dark ms-1"><?= count($lateRecorded) ?></span>
                </button>
            </li>
        </ul>
        <div class="d-flex align-items-center gap-2 no-print">
            <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1" onclick="exportTableToCSV('notRecordedTable', 'Danh_sach_chua_diem_danh.csv')" title="Xuất CSV danh sách chưa điểm danh">
                <span class="material-symbols-outlined fs-6">download</span>
                <span class="d-none d-sm-inline">Xuất CSV</span>
            </button>
        </div>
    </div>

    <div class="tab-content">
        <!-- Chưa điểm danh -->
        <div class="tab-pane fade <?= $activeTab !== 'late' ? 'show active' : '' ?>" id="tabNotRecorded">
            <?php if (empty($notRecorded)): ?>
                <p class="text-outline small text-center py-3 mb-0">Không có buổi nào chưa điểm danh.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="notRecordedTable">
                    <thead>
                        <tr class="text-outline text-uppercase" style="font-size:.72rem;">
                            <th>Buổi học</th>
                            <th>Lớp</th>
                            <th>Giáo viên</th>
                            <th>Ngày dạy</th>
                            <th>Số ngày trễ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($notRecorded as $row):
                            $daysOverdue = (int) floor((strtotime('today') - strtotime($row['lesson_date'])) / 86400);
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= e($row['lesson_title']) ?></td>
                            <td><?= e($row['class_name']) ?></td>
                            <td><?= e($row['teacher_name'] ?? '—') ?></td>
                            <td><?= formatDate($row['lesson_date']) ?></td>
                            <td><span class="badge bg-danger-subtle text-danger fw-bold"><?= $daysOverdue ?> ngày</span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- Điểm danh trễ -->
        <div class="tab-pane fade <?= $activeTab === 'late' ? 'show active' : '' ?>" id="tabLate">
            <?php if (empty($lateRecorded)): ?>
                <p class="text-outline small text-center py-3 mb-0">Không có buổi nào điểm danh trễ.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="lateRecordedTable">
                    <thead>
                        <tr class="text-outline text-uppercase" style="font-size:.72rem;">
                            <th>Buổi học</th>
                            <th>Lớp</th>
                            <th>Giáo viên</th>
                            <th>Ngày dạy</th>
                            <th>Ghi nhận lúc</th>
                            <th>Trễ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lateRecorded as $row): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($row['lesson_title']) ?></td>
                            <td><?= e($row['class_name']) ?></td>
                            <td><?= e($row['teacher_name'] ?? '—') ?></td>
                            <td><?= formatDate($row['lesson_date']) ?></td>
                            <td><?= formatDateTime($row['last_recorded_at']) ?></td>
                            <td><span class="badge bg-warning-subtle text-warning-emphasis fw-bold"><?= (int) $row['hours_late'] ?>h</span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- ============================================================ -->
<!-- 2. THỐNG KÊ CHUYÊN CẦN -->
<!-- ============================================================ -->
<div class="card-custom p-4 border-0 shadow-sm rounded-4 mb-4" id="absenceStatsSection" style="background: var(--surface-container-lowest);">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-primary-custom">groups</span>
            <h5 class="fw-bold mb-0">Thống kê chuyên cần theo lớp/giáo viên</h5>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="GET" action="" class="d-flex flex-wrap align-items-center gap-2 no-print">
                <select name="date_preset" id="absenceDatePreset" class="form-select form-select-sm rounded-pill px-3" onchange="toggleAbsenceCustomDates(this.value)">
                    <option value="today" <?= $preset === 'today' ? 'selected' : '' ?>>Hôm nay</option>
                    <option value="week" <?= $preset === 'week' ? 'selected' : '' ?>>Tuần này</option>
                    <option value="month" <?= $preset === 'month' ? 'selected' : '' ?>>Tháng này</option>
                    <option value="custom" <?= $preset === 'custom' ? 'selected' : '' ?>>Tự chọn khoảng ngày</option>
                </select>
                <div id="absenceCustomDates" class="d-flex align-items-center gap-1 <?= $preset === 'custom' ? '' : 'd-none' ?>">
                    <input type="date" id="absence_start_date" name="start_date" min="2020-01-01" max="<?= date('Y-m-d') ?>" class="form-control form-control-sm rounded-pill px-2" value="<?= e($filters['start_date'] ?? '') ?>" onchange="validateAbsenceDates()">
                    <span class="text-outline small">đến</span>
                    <input type="date" id="absence_end_date" name="end_date" min="2020-01-01" max="<?= date('Y-m-d') ?>" class="form-control form-control-sm rounded-pill px-2" value="<?= e($filters['end_date'] ?? '') ?>" onchange="validateAbsenceDates()">
                </div>
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm">Lọc</button>
            </form>
            <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1 no-print" onclick="exportTableToCSV('absenceStatsTable', 'Thong_ke_chuyen_can_theo_lop.csv')" title="Xuất CSV thống kê chuyên cần">
                <span class="material-symbols-outlined fs-6">download</span>
                <span class="d-none d-sm-inline">Xuất CSV</span>
            </button>
        </div>
    </div>

    <?php if (empty($absenceStats)): ?>
        <p class="text-outline small text-center py-3 mb-0">Chưa có dữ liệu điểm danh trong khoảng thời gian này.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="absenceStatsTable">
            <thead>
                <tr class="text-outline text-uppercase" style="font-size:.72rem;">
                    <th>Lớp</th>
                    <th>Giáo viên</th>
                    <th class="text-center">Có mặt</th>
                    <th class="text-center">Muộn</th>
                    <th class="text-center">Vắng</th>
                    <th>Tỷ lệ vắng</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($absenceStats as $s):
                    $rate = (float) $s['absent_rate'];
                    $barColor = $rate >= 25 ? '#dc2626' : ($rate >= 10 ? '#d97706' : '#059669');
                ?>
                <tr class="clickable-row" style="cursor: pointer;" onclick="window.location='<?= url('admin/classes/' . ($s['class_id'] ?? '')) ?>'" title="Xem thông tin lớp học">
                    <td class="fw-semibold text-primary-custom"><?= e($s['class_name']) ?></td>
                    <td><?= e($s['teacher_name'] ?? '—') ?></td>
                    <td class="text-center"><?= (int) $s['present_count'] ?></td>
                    <td class="text-center"><?= (int) $s['late_count'] ?></td>
                    <td class="text-center fw-bold" style="color:<?= $barColor ?>;"><?= (int) $s['absent_count'] ?></td>
                    <td style="min-width:160px;">
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:8px; border-radius:8px;">
                                <div class="progress-bar" style="width:<?= min(100, $rate) ?>%; background-color:<?= $barColor ?>;"></div>
                            </div>
                            <span class="fw-bold small" style="color:<?= $barColor ?>; min-width:42px;"><?= $rate ?>%</span>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- ============================================================ -->
<!-- 3. CẢNH BÁO GIÁO ÁN -->
<!-- ============================================================ -->
<div class="card-custom p-4 border-0 shadow-sm rounded-4 mb-3" id="contentGapsSection" style="background: var(--surface-container-lowest);">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-primary-custom">warning</span>
            <h5 class="fw-bold mb-0">Cảnh báo giáo án chưa cập nhật</h5>
        </div>
        <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1 no-print" onclick="exportTableToCSV('contentGapsTable', 'Canh_bao_giao_an_chua_cap_nhat.csv')" title="Xuất CSV cảnh báo giáo án">
            <span class="material-symbols-outlined fs-6">download</span>
            <span class="d-none d-sm-inline">Xuất CSV</span>
        </button>
    </div>
    <p class="text-outline small mb-4">
        Buổi học trong <strong>7 ngày tới</strong> mà giáo viên chưa soạn nội dung bài giảng (content) và
        chưa gắn video/tài liệu (video_url).
    </p>

    <?php if (empty($contentGaps)): ?>
        <div class="text-center text-outline py-4">
            <span class="material-symbols-outlined d-block mb-2" style="font-size:2.5rem; opacity:.4;">task_alt</span>
            Tất cả giáo viên đã chuẩn bị đầy đủ giáo án cho các buổi học sắp tới.
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="contentGapsTable">
            <thead>
                <tr class="text-outline text-uppercase" style="font-size:.72rem;">
                    <th>Buổi học</th>
                    <th>Lớp</th>
                    <th>Giáo viên</th>
                    <th>Ngày dạy</th>
                    <th>Còn lại</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contentGaps as $row):
                    $daysUntil = (int) $row['days_until'];
                    $urgencyClass = $daysUntil <= 1 ? 'bg-danger-subtle text-danger' : ($daysUntil <= 3 ? 'bg-warning-subtle text-warning-emphasis' : 'bg-secondary-subtle text-secondary');
                    $urgencyText  = $daysUntil < 0 ? abs($daysUntil) . ' ngày đã qua' : ($daysUntil === 0 ? 'Hôm nay' : $daysUntil . ' ngày nữa');
                ?>
                <tr>
                    <td class="fw-semibold"><?= e($row['lesson_title']) ?></td>
                    <td><?= e($row['class_name']) ?></td>
                    <td><?= e($row['teacher_name'] ?? '—') ?></td>
                    <td><?= formatDate($row['lesson_date']) ?></td>
                    <td><span class="badge <?= $urgencyClass ?> fw-bold"><?= $urgencyText ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<script>
function toggleAbsenceCustomDates(value) {
    const customDiv = document.getElementById('absenceCustomDates');
    if (customDiv) {
        customDiv.classList.toggle('d-none', value !== 'custom');
    }
}

function validateAbsenceDates() {
    const start = document.getElementById('absence_start_date');
    const end = document.getElementById('absence_end_date');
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
    link.setAttribute('download', filename || 'bao_cao_tuan_thu.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>
