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

<!-- Bộ lọc thời gian toàn cục (Time Travel Filter Engine) -->
<?php
$parsedFilter = $parsedFilter ?? DateFilterHelper::parse($filters ?? []);
require BASE_PATH . '/app/views/partials/date_filter_bar.php';
?>

<!-- Compact Compliance Status Ribbon (Replaces Bento) -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-2.5 px-3 rounded-4 mb-4 bg-white border shadow-xs">
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <span class="badge <?= count($notRecorded) > 0 ? 'bg-danger text-white' : 'bg-success-subtle text-success' ?> rounded-pill px-3 py-1.5 fw-bold">
            <i class="fa-solid fa-clock-rotate-left me-1"></i>Chưa điểm danh: <?= count($notRecorded) ?> ca
        </span>
        <span class="badge <?= count($lateRecorded) > 0 ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' : 'bg-light text-secondary' ?> rounded-pill px-3 py-1.5 fw-bold">
            <i class="fa-solid fa-hourglass-end me-1"></i>Điểm danh trễ (>24h): <?= count($lateRecorded) ?> ca
        </span>
        <span class="badge <?= count($contentGaps) > 0 ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-light text-secondary' ?> rounded-pill px-3 py-1.5 fw-bold">
            <i class="fa-solid fa-file-circle-exclamation me-1"></i>Thiếu bài học: <?= count($contentGaps) ?> buổi
        </span>
    </div>
    <?php if ($worstAbsence): ?>
        <div class="small text-muted">
            Lớp vắng cao nhất: <strong class="text-danger"><?= e($worstAbsence['class_name']) ?> (<?= e($worstAbsence['absent_rate']) ?>%)</strong>
        </div>
    <?php endif; ?>
</div>


<!-- ============================================================ -->
<!-- 0. GIÁM SÁT ĐIỂM DANH HÔM NAY (THỜI GIAN THỰC) -->
<!-- ============================================================ -->
<?php 
$todaySummary = $todayMonitor['summary'] ?? [];
$todaySessions = $todayMonitor['sessions'] ?? [];
$cntToday = count($todaySessions);
?>
<div class="card-custom p-4 border-0 shadow-sm rounded-4 mb-4" id="todayAttendanceSection" style="background: var(--surface-container-lowest); border-left: 5px solid var(--primary) !important;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary-subtle text-primary flex-shrink-0" style="width:44px;height:44px;">
                <span class="material-symbols-outlined fs-4">co_present</span>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="fw-bolder mb-0 text-dark">Giám sát Điểm danh Hôm nay (Thời gian thực)</h5>
                    <span class="badge bg-primary rounded-pill px-3 py-1 small fw-bold">
                        <?= date('d/m/Y') ?>
                    </span>
                    <?php if (($todaySummary['pending_sessions'] ?? 0) > 0): ?>
                        <span class="badge bg-danger rounded-pill px-2.5 py-1 small fw-bold">
                            <?= $todaySummary['pending_sessions'] ?> ca chưa điểm danh
                        </span>
                    <?php else: ?>
                        <span class="badge bg-success rounded-pill px-2.5 py-1 small fw-bold">
                            Tất cả ca đã điểm danh
                        </span>
                    <?php endif; ?>
                </div>
                <p class="text-outline small mb-0 mt-1">
                    Tiến độ điểm danh, sĩ số và hiện diện các ca học trong ngày.
                </p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 no-print">
            <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1" onclick="exportTableToCSV('todayAttendanceTable', 'Diem_danh_hom_nay.csv')">
                <span class="material-symbols-outlined fs-6">download</span>
                <span>Xuất CSV</span>
            </button>
        </div>
    </div>

    <!-- 4 KPI mini cards -->
    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 border h-100" style="background: var(--surface-container-low);">
                <span class="text-outline text-uppercase fw-bold" style="font-size:.7rem;">Tổng ca học hôm nay</span>
                <div class="h4 mb-0 fw-extrabold text-primary mt-1"><?= (int)($todaySummary['total_sessions'] ?? 0) ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 border h-100" style="background: var(--surface-container-low);">
                <span class="text-outline text-uppercase fw-bold" style="font-size:.7rem;">Đã điểm danh</span>
                <div class="h4 mb-0 fw-extrabold text-success mt-1"><?= (int)($todaySummary['recorded_sessions'] ?? 0) ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 border h-100" style="background: var(--surface-container-low);">
                <span class="text-outline text-uppercase fw-bold" style="font-size:.7rem;">Chưa điểm danh</span>
                <div class="h4 mb-0 fw-extrabold <?= ($todaySummary['pending_sessions'] ?? 0) > 0 ? 'text-danger' : 'text-muted' ?> mt-1">
                    <?= (int)($todaySummary['pending_sessions'] ?? 0) ?>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 border h-100" style="background: var(--surface-container-low);">
                <span class="text-outline text-uppercase fw-bold" style="font-size:.7rem;">Tỷ lệ đã điểm danh</span>
                <div class="h4 mb-0 fw-extrabold text-info mt-1"><?= (int)($todaySummary['completion_rate'] ?? 0) ?>%</div>
            </div>
        </div>
    </div>

    <!-- Filter chips -->
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3 no-print">
        <span class="text-outline small fw-bold me-1">Bộ lọc ca:</span>
        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 py-1 extra-small fw-bold today-filter-btn" data-filter="all" onclick="filterTodaySessions('all', this)">Tất cả (<?= $cntToday ?>)</button>
        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 extra-small fw-bold today-filter-btn" data-filter="unrecorded" onclick="filterTodaySessions('unrecorded', this)">Chưa điểm danh (<?= (int)($todaySummary['pending_sessions'] ?? 0) ?>)</button>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 extra-small fw-bold today-filter-btn" data-filter="Ca sáng" onclick="filterTodaySessions('Ca sáng', this)">Ca sáng</button>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 extra-small fw-bold today-filter-btn" data-filter="Ca chiều" onclick="filterTodaySessions('Ca chiều', this)">Ca chiều</button>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 extra-small fw-bold today-filter-btn" data-filter="Ca tối" onclick="filterTodaySessions('Ca tối', this)">Ca tối</button>
    </div>

    <!-- Table Today -->
    <?php if (empty($todaySessions)): ?>
        <p class="text-outline small text-center py-3 mb-0">Hôm nay trung tâm không có ca học nào theo lịch.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="todayAttendanceTable" style="font-size:0.83rem;">
                <thead class="bg-light">
                    <tr class="text-outline text-uppercase" style="font-size:.7rem;">
                        <th>Khung giờ & Phòng</th>
                        <th>Lớp học</th>
                        <th>Giảng viên</th>
                        <th>Sĩ số / Hiện diện</th>
                        <th>Trạng thái điểm danh</th>
                        <th class="text-end" style="width: 80px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($todaySessions as $s): 
                        $sh = $s['shift'] ?? 'Ca sáng';
                        $isRec = $s['is_recorded'] ?? false;
                        $timeStr = substr($s['start_time'], 0, 5) . ' - ' . substr($s['end_time'], 0, 5);
                        $classId = (int)$s['class_id'];
                        $sessionId = (int)$s['session_id'];
                    ?>
                    <tr class="today-session-row" data-shift="<?= e($sh) ?>" data-recorded="<?= $isRec ? '1' : '0' ?>" id="today-session-<?= $sessionId ?>">
                        <td>
                            <div class="fw-bold text-dark"><?= $timeStr ?></div>
                            <div class="text-outline small d-flex align-items-center gap-1">
                                <span class="badge bg-light text-dark border"><?= e($sh) ?></span>
                                <span>Phòng <?= e($s['room'] ?? 'Chưa xếp') ?></span>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-primary-custom"><?= e($s['class_name']) ?></div>
                            <?php if (!empty($s['lesson_title'])): ?>
                                <div class="text-muted extra-small text-truncate" style="max-width:200px;"><?= e($s['lesson_title']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold bg-secondary" style="width:28px;height:28px;font-size:0.7rem;">
                                    <?= mb_strtoupper(mb_substr($s['teacher_name'] ?? 'U', 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark"><?= e($s['teacher_name'] ?? 'Chưa phân công') ?></div>
                                    <?php if (!empty($s['teacher_phone'])): ?>
                                        <div class="text-outline extra-small"><?= e($s['teacher_phone']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if ($isRec): ?>
                                <span class="badge bg-success-subtle text-success-emphasis fw-bold px-2 py-1">
                                    <?= (int)($s['present_count'] ?? 0) ?> / <?= (int)($s['enrolled_count'] ?? 0) ?> có mặt
                                </span>
                                <?php if ((int)($s['late_count'] ?? 0) > 0): ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis fw-bold px-2 py-1"><?= (int)$s['late_count'] ?> muộn</span>
                                <?php endif; ?>
                                <?php if ((int)($s['absent_count'] ?? 0) > 0): ?>
                                    <span class="badge bg-danger-subtle text-danger-emphasis fw-bold px-2 py-1"><?= (int)$s['absent_count'] ?> vắng</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted small">Sĩ số: <strong><?= (int)($s['enrolled_count'] ?? 0) ?></strong> học viên</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $s['status_badge'] ?> rounded-pill px-2.5 py-1 small fw-bold">
                                <?= $s['status_label'] ?>
                            </span>
                        </td>
                        <td class="text-end" onclick="event.stopPropagation();">
                            <div class="dropdown">
                                <button class="btn btn-link text-outline p-1 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác">
                                    <span class="material-symbols-outlined fs-5">settings</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 small fw-semibold py-2" href="<?= url($reportPrefix . '/classes/' . $classId . '?highlight_session=' . $sessionId . '&focus=attendance#session-' . $sessionId) ?>">
                                            <span class="material-symbols-outlined fs-6 text-primary">visibility</span>
                                            <span>Xem buổi học</span>
                                        </a>
                                    </li>
                                    <?php if (!$isRec && !empty($s['teacher_id'])): ?>
                                        <li>
                                            <button type="button" class="dropdown-item d-flex align-items-center gap-2 small fw-semibold py-2 text-danger"
                                                    onclick="sendTeacherReminder(<?= (int)$s['teacher_id'] ?>, 'unrecorded_attendance', 'Nhắc nhở: Điểm danh ca học <?= htmlspecialchars(addslashes($s['class_name'] ?? '')) ?>', 'Ca học lớp <?= htmlspecialchars(addslashes($s['class_name'] ?? '')) ?> hôm nay lúc <?= $timeStr ?> hiện chưa điểm danh. Thầy/Cô vui lòng cập nhật.', '<?= url('teacher/attendance/' . $classId) ?>', this)">
                                                <span class="material-symbols-outlined fs-6 text-danger">campaign</span>
                                                <span>Nhắc giáo viên</span>
                                            </button>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
function filterTodaySessions(type, btn) {
    document.querySelectorAll('.today-filter-btn').forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('btn-outline-secondary');
    });
    btn.classList.remove('btn-outline-secondary');
    btn.classList.add('btn-primary');

    const rows = document.querySelectorAll('.today-session-row');
    rows.forEach(r => {
        if (type === 'all') {
            r.style.display = '';
        } else if (type === 'unrecorded') {
            r.style.display = (r.getAttribute('data-recorded') === '0') ? '' : 'none';
        } else {
            r.style.display = (r.getAttribute('data-shift') === type) ? '' : 'none';
        }
    });
}
</script>

<!-- ============================================================ -->
<!-- 1. GIÁM SÁT ĐIỂM DANH LỊCH SỬ & VI PHẠM -->
<!-- ============================================================ -->
<div class="card-custom p-4 border-0 shadow-sm rounded-4 mb-4" id="attendanceComplianceSection" style="background: var(--surface-container-lowest);">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="material-symbols-outlined text-primary-custom">fact_check</span>
        <h5 class="fw-bold mb-0">Giám sát vi phạm kỷ luật điểm danh</h5>
    </div>
    <p class="text-outline small mb-4">
        Buổi học chưa điểm danh hoặc điểm danh trễ hơn 24 giờ so với giờ kết thúc.
    </p>

    <?php if ($totalAlerts === 0): ?>
        <div class="text-center text-outline py-4">
            <span class="material-symbols-outlined d-block mb-2" style="font-size:2.5rem; opacity:.4;">task_alt</span>
            Không có buổi học vi phạm quy định điểm danh.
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
                            <th class="text-end" style="width: 80px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($notRecorded as $row):
                            $daysOverdue = (int) floor((strtotime('today') - strtotime($row['lesson_date'])) / 86400);
                            $clsId = (int)$row['class_id'];
                            $sesId = (int)($row['session_id'] ?? 0);
                        ?>
                        <tr id="not-rec-row-<?= $sesId ?>">
                            <td class="fw-semibold"><?= e($row['lesson_title']) ?></td>
                            <td><?= e($row['class_name']) ?></td>
                            <td><?= e($row['teacher_name'] ?? '—') ?></td>
                            <td><?= formatDate($row['lesson_date']) ?></td>
                            <td><span class="badge bg-danger-subtle text-danger fw-bold"><?= $daysOverdue ?> ngày</span></td>
                            <td class="text-end" onclick="event.stopPropagation();">
                                <div class="dropdown">
                                    <button class="btn btn-link text-outline p-1 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác">
                                        <span class="material-symbols-outlined fs-5">settings</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2">
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2 small fw-semibold py-2" href="<?= url($reportPrefix . '/classes/' . $clsId . '?highlight_session=' . $sesId . '&focus=attendance#session-' . $sesId) ?>">
                                                <span class="material-symbols-outlined fs-6 text-primary">visibility</span>
                                                <span>Xem buổi học</span>
                                            </a>
                                        </li>
                                        <?php if (!empty($row['teacher_id'])): ?>
                                            <li>
                                                <button type="button" class="dropdown-item d-flex align-items-center gap-2 small fw-semibold py-2 text-danger"
                                                        onclick="sendTeacherReminder(<?= (int)$row['teacher_id'] ?>, 'unrecorded_attendance', 'Nhắc nhở: Điểm danh ca học <?= htmlspecialchars(addslashes($row['class_name'] ?? '')) ?>', 'Ca học lớp <?= htmlspecialchars(addslashes($row['class_name'] ?? '')) ?> ngày <?= formatDate($row['lesson_date']) ?> hiện chưa có thông tin điểm danh. Thầy/Cô vui lòng cập nhật.', '<?= url('teacher/attendance/' . $clsId) ?>', this)">
                                                    <span class="material-symbols-outlined fs-6 text-danger">campaign</span>
                                                    <span>Nhắc giáo viên</span>
                                                </button>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </td>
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
                            <th class="text-end" style="width: 80px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lateRecorded as $row): 
                            $clsId = (int)$row['class_id'];
                            $sesId = (int)($row['session_id'] ?? 0);
                        ?>
                        <tr id="late-rec-row-<?= $sesId ?>">
                            <td class="fw-semibold"><?= e($row['lesson_title']) ?></td>
                            <td><?= e($row['class_name']) ?></td>
                            <td><?= e($row['teacher_name'] ?? '—') ?></td>
                            <td><?= formatDate($row['lesson_date']) ?></td>
                            <td><?= formatDateTime($row['last_recorded_at']) ?></td>
                            <td><span class="badge bg-warning-subtle text-warning-emphasis fw-bold"><?= (int) $row['hours_late'] ?>h</span></td>
                            <td class="text-end" onclick="event.stopPropagation();">
                                <div class="dropdown">
                                    <button class="btn btn-link text-outline p-1 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác">
                                        <span class="material-symbols-outlined fs-5">settings</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2">
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2 small fw-semibold py-2" href="<?= url($reportPrefix . '/classes/' . $clsId . '?highlight_session=' . $sesId . '&focus=attendance#session-' . $sesId) ?>">
                                                <span class="material-symbols-outlined fs-6 text-primary">visibility</span>
                                                <span>Xem buổi học</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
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
                <select name="date_preset" id="absenceDatePreset" class="form-select form-select-sm w-auto rounded-pill px-3" style="width: auto; min-width: 140px;" onchange="toggleAbsenceCustomDates(this.value)">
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
<!-- 3. CẢNH BÁO BÀI HỌC CHƯA CẬP NHẬT -->
<!-- ============================================================ -->
<div class="card-custom p-4 border-0 shadow-sm rounded-4 mb-3" id="contentGapsSection" style="background: var(--surface-container-lowest);">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-primary-custom">warning</span>
            <h5 class="fw-bold mb-0">Cảnh báo bài học chưa cập nhật</h5>
        </div>
        <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1 no-print" onclick="exportTableToCSV('contentGapsTable', 'Canh_bao_bai_hoc_chua_cap_nhat.csv')" title="Xuất CSV cảnh báo bài học chưa cập nhật">
            <span class="material-symbols-outlined fs-6">download</span>
            <span class="d-none d-sm-inline">Xuất CSV</span>
        </button>
    </div>
    <p class="text-outline small mb-4">
        Buổi học quá hạn hoặc trong 7 ngày tới chưa có nội dung bài giảng hoặc tài liệu.
    </p>

    <?php if (empty($contentGaps)): ?>
        <div class="text-center text-outline py-4">
            <span class="material-symbols-outlined d-block mb-2" style="font-size:2.5rem; opacity:.4;">task_alt</span>
            Tất cả bài học quá hạn hoặc sắp tới đã được cập nhật đầy đủ.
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
                    <th class="text-end" style="width: 80px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contentGaps as $row):
                    $daysUntil = (int) $row['days_until'];
                    $urgencyClass = $daysUntil <= 1 ? 'bg-danger-subtle text-danger' : ($daysUntil <= 3 ? 'bg-warning-subtle text-warning-emphasis' : 'bg-secondary-subtle text-secondary');
                    $urgencyText  = $daysUntil < 0 ? abs($daysUntil) . ' ngày đã qua' : ($daysUntil === 0 ? 'Hôm nay' : $daysUntil . ' ngày nữa');
                    $clsId = (int)($row['class_id'] ?? 0);
                    $sesId = (int)($row['session_id'] ?? 0);
                ?>
                <tr>
                    <td class="fw-semibold"><?= e($row['lesson_title']) ?></td>
                    <td><?= e($row['class_name']) ?></td>
                    <td><?= e($row['teacher_name'] ?? '—') ?></td>
                    <td><?= formatDate($row['lesson_date']) ?></td>
                    <td><span class="badge <?= $urgencyClass ?> fw-bold"><?= $urgencyText ?></span></td>
                    <td class="text-end" onclick="event.stopPropagation();">
                        <div class="dropdown">
                            <button class="btn btn-link text-outline p-1 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác">
                                <span class="material-symbols-outlined fs-5">settings</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 small fw-semibold py-2" href="<?= url($reportPrefix . '/classes/' . $clsId . '?highlight_session=' . $sesId . '#session-' . $sesId) ?>">
                                        <span class="material-symbols-outlined fs-6 text-primary">visibility</span>
                                        <span>Xem buổi học</span>
                                    </a>
                                </li>
                                <?php if (!empty($row['teacher_id'])): ?>
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center gap-2 small fw-semibold py-2 text-warning"
                                                onclick="sendTeacherReminder(<?= (int)$row['teacher_id'] ?>, 'missing_materials', 'Nhắc nhở: Cập nhật bài học lớp <?= htmlspecialchars(addslashes($row['class_name'] ?? '')) ?>', 'Buổi học <?= htmlspecialchars(addslashes($row['lesson_title'] ?? '')) ?> lớp <?= htmlspecialchars(addslashes($row['class_name'] ?? '')) ?> ngày <?= formatDate($row['lesson_date']) ?> chưa có học liệu.', '<?= url('teacher/lessons/' . $clsId) ?>', this)">
                                            <span class="material-symbols-outlined fs-6 text-warning">edit_note</span>
                                            <span>Nhắc bổ sung bài</span>
                                        </button>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </td>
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
