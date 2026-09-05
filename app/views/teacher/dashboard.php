<?php
/** @var array $classes */
/** @var array $todayLessons */
/** @var array $pendingWriting */
/** @var array $pendingAssignments */
/** @var int $pendingWritingCount */
/** @var int $pendingAssignmentCount */
/** @var int $pendingGrading */
/** @var array $attendanceStats */
/** @var array $completionStats */
/** @var array $performance */
/** @var array $atRiskStudents */
/** @var array $filters */

$classes = $classes ?? [];
$todayLessons = $todayLessons ?? [];
$pendingWriting = $pendingWriting ?? [];
$pendingAssignments = $pendingAssignments ?? [];
$pendingWritingCount = $pendingWritingCount ?? count($pendingWriting);
$pendingAssignmentCount = $pendingAssignmentCount ?? 0;
$pendingGrading = $pendingGrading ?? ($pendingWritingCount + $pendingAssignmentCount);
$attendanceStats = $attendanceStats ?? [];
$completionStats = $completionStats ?? [];
$performance = $performance ?? ['sessions_taught' => 0, 'assignments_graded' => 0];
$atRiskStudents = $atRiskStudents ?? [];
$filters = $filters ?? ['date_preset' => '', 'start_date' => '', 'end_date' => ''];
$preset = $filters['date_preset'] ?? '';

// Calculate total managed students
$totalStudents = 0;
foreach ($classes as $c) {
    $totalStudents += (int)($c['student_count'] ?? 0);
}

// Calculate center attendance percentage
$totalAtt = 0;
$presentAtt = 0;
foreach ($attendanceStats as $st) {
    $c = (int)($st['count'] ?? 0);
    $totalAtt += $c;
    if (($st['status'] ?? '') === 'present') {
        $presentAtt += $c;
    }
}
$avgAttRate = $totalAtt > 0 ? round(($presentAtt / $totalAtt) * 100) : 100;
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
                <input type="date" name="start_date" class="form-control form-control-sm rounded-pill px-3" value="<?= e($filters['start_date'] ?? '') ?>">
                <span class="text-outline small">đến</span>
                <input type="date" name="end_date" class="form-control form-control-sm rounded-pill px-3" value="<?= e($filters['end_date'] ?? '') ?>">
            </div>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">Áp dụng</button>
        </div>
    </div>
</form>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl">
        <a href="<?= url('teacher/classes') ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 position-relative border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest); transition: transform .15s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#E3F2FD;">
                        <span class="material-symbols-outlined" style="color:#1565C0;font-size:1.4rem;">school</span>
                    </div>
                    <div>
                        <p class="mb-0 fw-bolder text-dark" style="font-size:1.5rem;line-height:1.2;"><?= count($classes) ?></p>
                        <p class="mb-0 text-outline small">Lớp đang dạy</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <a href="<?= url('teacher/reports/grades') ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 position-relative border-0 shadow-sm rounded-4 clickable-interactive" style="background: var(--surface-container-lowest); transition: transform .15s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#E8F5E9;">
                        <span class="material-symbols-outlined" style="color:#2E7D32;font-size:1.4rem;">groups</span>
                    </div>
                    <div>
                        <p class="mb-0 fw-bolder text-dark" style="font-size:1.5rem;line-height:1.2;"><?= $totalStudents ?></p>
                        <p class="mb-0 text-outline small">Học viên quản lý</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <a href="<?= url('teacher/quizzes/pending-writing') ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 position-relative border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest); transition: transform .15s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center position-relative" style="width:48px;height:48px;background:#FFF3E0;">
                        <span class="material-symbols-outlined" style="color:#E65100;font-size:1.4rem;">rate_review</span>
                        <?php if ($pendingGrading > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <p class="mb-0 fw-bolder text-danger" style="font-size:1.5rem;line-height:1.2;"><?= $pendingGrading ?></p>
                        <p class="mb-0 text-outline small">Bài chờ chấm</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-6 col-xl">
        <a href="<?= url('teacher/reports/attendance') ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 position-relative border-0 shadow-sm rounded-4 clickable-interactive" style="background: var(--surface-container-lowest); transition: transform .15s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#F3E5F5;">
                        <span class="material-symbols-outlined" style="color:#6A1B9A;font-size:1.4rem;">calendar_month</span>
                    </div>
                    <div>
                        <p class="mb-0 fw-bolder text-dark" style="font-size:1.5rem;line-height:1.2;"><?= (int)$performance['sessions_taught'] ?></p>
                        <p class="mb-0 text-outline small">Buổi đã dạy (lọc)</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-6 col-xl">
        <a href="<?= url('teacher/reports/grades') ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 position-relative border-0 shadow-sm rounded-4 clickable-interactive" style="background: var(--surface-container-lowest); transition: transform .15s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#E3F2FD;">
                        <span class="material-symbols-outlined" style="color:#0288D1;font-size:1.4rem;">fact_check</span>
                    </div>
                    <div>
                        <p class="mb-0 fw-bolder text-dark" style="font-size:1.5rem;line-height:1.2;"><?= (int)$performance['assignments_graded'] ?></p>
                        <p class="mb-0 text-outline small">Bài đã chấm (lọc)</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     TIER 1.5: KHO BÀI TẬP & ĐỀ THI (Bento Grid & Skill Distribution)
     ═══════════════════════════════════════════════════════════════════ -->
<div class="card-custom p-4 border-0 shadow-sm rounded-4 mb-4" style="background: var(--surface-container-lowest);">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h2 class="fs-5 fw-bolder mb-1 text-on-surface d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-4">assignment</span>
                Kho Bài tập & Đề thi (Quiz & Exercise Bento)
            </h2>
            <p class="text-outline mb-0 small">Tổng quan tài nguyên đề kiểm tra, trạng thái phát hành và phân bổ kỹ năng ngôn ngữ do bạn phụ trách.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= url('teacher/quizzes/create') ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold small d-inline-flex align-items-center gap-1 shadow-sm">
                <span class="material-symbols-outlined fs-6">add</span>
                <span>Tạo bài mới</span>
            </a>
            <a href="<?= url('teacher/quizzes') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold small d-inline-flex align-items-center gap-1">
                <span>Quản lý kho bài</span>
                <span class="material-symbols-outlined fs-6">arrow_forward</span>
            </a>
        </div>
    </div>

    <!-- 4 Bento Cards -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <a href="<?= url('teacher/quizzes') ?>" class="text-decoration-none">
                <div class="p-3 rounded-3 border-start border-4 border-primary h-100 hover-elevate transition-all" style="background: var(--surface-container-low);">
                    <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Tổng đề thi & Bài tập</span>
                    <div class="h4 mb-0 fw-extrabold text-on-surface mt-1"><?= number_format($quizStats['total'] ?? 0) ?></div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= url('teacher/quizzes?status=active') ?>" class="text-decoration-none">
                <div class="p-3 rounded-3 border-start border-4 border-success h-100 hover-elevate transition-all" style="background: var(--surface-container-low);">
                    <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Đang mở luyện tập</span>
                    <div class="h4 mb-0 fw-extrabold text-success mt-1"><?= number_format($quizStats['active'] ?? 0) ?></div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= url('teacher/quizzes?status=inactive') ?>" class="text-decoration-none">
                <div class="p-3 rounded-3 border-start border-4 border-secondary h-100 hover-elevate transition-all" style="background: var(--surface-container-low);">
                    <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Tạm ẩn / Bản nháp</span>
                    <div class="h4 mb-0 fw-extrabold text-secondary mt-1"><?= number_format($quizStats['hidden'] ?? 0) ?></div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= url('teacher/quizzes') ?>" class="text-decoration-none">
                <div class="p-3 rounded-3 border-start border-4 border-info h-100 hover-elevate transition-all" style="background: var(--surface-container-low);">
                    <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Tổng câu hỏi biên soạn</span>
                    <div class="h4 mb-0 fw-extrabold text-info-emphasis mt-1"><?= number_format($quizStats['questions'] ?? 0) ?></div>
                </div>
            </a>
        </div>
    </div>

    <!-- Skill Breakdown Distribution -->
    <?php 
        $tListening = (int)($quizStats['skills']['listening'] ?? 0);
        $tReading = (int)($quizStats['skills']['reading'] ?? 0);
        $tWriting = (int)($quizStats['skills']['writing'] ?? 0);
        $tTotalSkill = $tListening + $tReading + $tWriting;
        $tListPct = $tTotalSkill > 0 ? round(($tListening / $tTotalSkill) * 100) : 0;
        $tReadPct = $tTotalSkill > 0 ? round(($tReading / $tTotalSkill) * 100) : 0;
        $tWritPct = $tTotalSkill > 0 ? (100 - $tListPct - $tReadPct) : 0;
    ?>
    <div class="p-3 rounded-3" style="background: var(--surface-container-low);">
        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
            <span class="small fw-bold text-outline">Phân bổ kỹ năng trong đề bài:</span>
            <div class="d-flex align-items-center gap-3 small">
                <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-primary rounded-circle p-1"></span> Nghe: <strong><?= $tListening ?></strong> (<?= $tListPct ?>%)</span>
                <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-success rounded-circle p-1"></span> Đọc: <strong><?= $tReading ?></strong> (<?= $tReadPct ?>%)</span>
                <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-warning rounded-circle p-1"></span> Viết: <strong><?= $tWriting ?></strong> (<?= $tWritPct ?>%)</span>
            </div>
        </div>
        <div class="progress" style="height: 7px; border-radius: 6px;">
            <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $tListPct ?>%" title="Listening: <?= $tListPct ?>%"></div>
            <div class="progress-bar bg-success" role="progressbar" style="width: <?= $tReadPct ?>%" title="Reading: <?= $tReadPct ?>%"></div>
            <div class="progress-bar bg-warning" role="progressbar" style="width: <?= $tWritPct ?>%" title="Writing: <?= $tWritPct ?>%"></div>
        </div>
    </div>
</div>
<?php if (!empty($atRiskStudents)): ?>
<div class="card-custom p-4 mb-4 border-0 shadow-sm rounded-4" id="atRiskSection" style="background: linear-gradient(135deg, rgba(254, 242, 242, 0.95), rgba(255, 255, 255, 0.95)); border-left: 4px solid #DC2626 !important;">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-danger fs-4">warning</span>
            <div>
                <h6 class="fw-bolder mb-0 text-danger">Cảnh báo học viên cần quan tâm & hỗ trợ</h6>
                <small class="text-muted">Phát hiện <?= count($atRiskStudents) ?> học viên có tỷ lệ vắng cao hoặc điểm số dưới chuẩn mục tiêu</small>
            </div>
        </div>
        <a href="<?= url('teacher/reports/attendance') ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold">
            Xem báo cáo chuyên cần
        </a>
    </div>
    <div class="row g-2">
        <?php foreach ($atRiskStudents as $st): 
            $studentClassId = $st['class_id'] ?? 0;
            $studentId = $st['id'] ?? ($st['student_id'] ?? 0);
            $attendanceLink = url('teacher/reports/attendance?class_id=' . $studentClassId . '&highlight=' . $studentId . '#att-student-' . $studentId);
        ?>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="p-2 px-3 rounded-3 border border-danger-subtle d-flex align-items-center justify-content-between shadow-xs clickable-interactive"
                 style="background: var(--surface-container-lowest); cursor: pointer;"
                 onclick="window.location.href='<?= $attendanceLink ?>'"
                 title="Xem báo cáo chuyên cần của <?= e($st['full_name']) ?>">
                <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 bg-danger-subtle text-danger fw-bold" style="width:34px;height:34px;font-size:0.85rem;">
                        <?= mb_substr($st['full_name'], 0, 1) ?>
                    </div>
                    <div class="overflow-hidden">
                        <p class="mb-0 fw-bold text-on-surface text-truncate small"><?= e($st['full_name']) ?></p>
                        <p class="mb-0 text-outline extra-small text-truncate" style="font-size:0.75rem;">
                            <?= e($st['class_name']) ?> · <span class="text-danger fw-semibold"><?= e($st['risk_label']) ?></span>
                        </p>
                    </div>
                </div>
                <a href="<?= $attendanceLink ?>" class="btn btn-light btn-sm rounded-circle p-1 ms-2 flex-shrink-0 text-secondary" title="Xem báo cáo chuyên cần">
                    <span class="material-symbols-outlined" style="font-size:1.1rem;">arrow_forward</span>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <!-- Biểu đồ chuyên cần -->
    <div class="col-12 col-md-6">
        <a href="<?= url('teacher/reports/attendance') ?>" class="text-decoration-none text-body d-block h-100">
            <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100 clickable-interactive" style="background: var(--surface-container-lowest);">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2 text-dark">
                        <span class="material-symbols-outlined text-primary-custom">pie_chart</span>
                        Tỷ lệ chuyên cần học viên
                    </h5>
                    <span class="badge bg-success-subtle text-success rounded-pill fw-bold px-3 py-1">
                        Đạt <?= $avgAttRate ?>%
                    </span>
                </div>
                <div style="height: 220px; position: relative;" class="d-flex align-items-center justify-content-center">
                    <canvas id="attendancePieChart" style="max-height: 100%;"></canvas>
                </div>
            </div>
        </a>
    </div>

    <!-- Tỷ lệ hoàn thành bài tập của các lớp -->
    <div class="col-12 col-md-6">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <a href="<?= url('teacher/reports/grades') ?>" class="text-decoration-none text-dark d-flex align-items-center gap-2 hover-elevate">
                    <span class="material-symbols-outlined text-primary-custom">bar_chart</span>
                    <h5 class="fw-bolder mb-0">Tỷ lệ nộp bài của các lớp (%)</h5>
                </a>
                <a href="<?= url('teacher/reports/grades') ?>" class="text-primary-custom text-decoration-none small fw-bold">
                    Chi tiết &rarr;
                </a>
            </div>
            <div style="height: 220px; cursor: pointer;" onclick="window.location.href='<?= url('teacher/reports/grades') ?>'">
                <canvas id="completionBarChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Lịch dạy hôm nay -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">today</span>
                    Lịch dạy hôm nay
                </h5>
                <span class="badge rounded-pill fw-bold px-3 py-2" style="background:var(--surface-container-high);color:var(--on-surface-variant);font-size:0.75rem;">
                    <?= date('d/m/Y') ?>
                </span>
            </div>
            <?php if (!empty($todayLessons)): ?>
                <?php foreach ($todayLessons as $lesson): ?>
                <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 p-3 rounded-3 mb-3 shadow-none border" style="background:var(--surface-container-lowest); border-color: var(--outline-variant) !important;">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-3 d-flex flex-column align-items-center justify-content-center flex-shrink-0 text-white fw-bold shadow-xs"
                             style="width:52px;height:52px;background:var(--primary);font-size:0.72rem;line-height:1.2;">
                            <span style="font-size:0.9rem;"><?= date('H:i', strtotime($lesson['start_time'] ?? '00:00')) ?></span>
                            <span class="extra-small opacity-75" style="font-size:0.65rem;"><?= !empty($lesson['end_time']) ? date('H:i', strtotime($lesson['end_time'])) : '' ?></span>
                        </div>
                        <div>
                            <p class="mb-0 fw-bolder" style="font-size:0.95rem; color:var(--on-surface);"><?= e($lesson['class_name'] ?? 'Lớp học') ?></p>
                            <p class="mb-0 text-outline fw-medium" style="font-size:0.8rem;">
                                <span class="badge bg-light text-dark border me-1"><i class="fa-solid fa-location-dot text-danger me-1"></i><?= e($lesson['room'] ?? 'Chưa xếp phòng') ?></span>
                                <?= e($lesson['lesson_title'] ?? 'Bài học định kỳ') ?>
                            </p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 ms-auto ms-sm-0">
                        <?php if (!empty($lesson['class_id'])): 
                            $attCheckToday = ClassSessionModel::canTakeAttendance(date('Y-m-d'), $lesson['start_time'] ?? null);
                            $canAttendToday = $attCheckToday['allowed'];
                        ?>
                            <?php if ($canAttendToday): ?>
                                <a href="<?= url('teacher/attendance/' . $lesson['class_id'] . (!empty($lesson['session_id']) ? '?lesson_id=' . $lesson['session_id'] : '')) ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold d-flex align-items-center gap-1">
                                    <span class="material-symbols-outlined" style="font-size:1rem;">co_present</span>
                                    Điểm danh
                                </a>
                            <?php else: ?>
                                <button type="button" class="btn btn-sm btn-light border text-muted rounded-pill px-3 fw-bold d-flex align-items-center gap-1" disabled title="<?= e($attCheckToday['message']) ?>" style="cursor: not-allowed; font-size: 0.8rem;">
                                    <span class="material-symbols-outlined" style="font-size:1rem;">lock_clock</span>
                                    Chưa tới giờ
                                </button>
                            <?php endif; ?>
                            <a href="<?= url('teacher/classes/' . $lesson['class_id']) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold" title="Xem lớp">
                                <span class="material-symbols-outlined" style="font-size:1rem;">visibility</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2 text-outline" style="font-size:2.5rem;">event_available</span>
                <p class="fw-medium text-outline mb-0" style="font-size:0.88rem;">Không có ca dạy nào trong hôm nay</p>
                <a href="<?= url('teacher/schedule') ?>" class="btn btn-link btn-sm text-decoration-none mt-1">Xem thời khóa biểu tuần &rarr;</a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- HÀNG ĐỢI BÀI CHỜ CHẤM (PENDING GRADING QUEUE) -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">rate_review</span>
                    Hàng đợi bài chờ chấm
                </h5>
                <?php if ($pendingGrading > 0): ?>
                <span class="badge rounded-pill fw-bold px-3 py-2" style="background:#FFEBEE;color:#C62828;font-size:0.75rem;">
                    <?= $pendingGrading ?> bài chờ
                </span>
                <?php endif; ?>
            </div>

            <?php if (!empty($pendingWriting) || !empty($pendingAssignments)): ?>
                <!-- Danh sách bài Writing chờ chấm -->
                <?php if (!empty($pendingWriting)): ?>
                    <p class="text-outline fw-bold text-uppercase mb-2 extra-small" style="font-size:0.7rem;letter-spacing:0.5px;">
                        <i class="fa-solid fa-pen-nib me-1 text-warning"></i> Bài thi Writing IELTS (<?= count($pendingWriting) ?>)
                    </p>
                    <?php foreach (array_slice($pendingWriting, 0, 3) as $w): ?>
                    <div class="d-flex align-items-center justify-content-between gap-3 p-2 px-3 rounded-3 mb-2 border clickable-row" style="background:var(--surface-container-lowest); border-color: var(--outline-variant) !important; cursor: pointer;" onclick="window.location.href='<?= url('teacher/quizzes/grade-writing/' . ($w['submission_id'] ?? 0)) ?>'">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:34px;height:34px;background:#FFF3E0;color:#E65100;">
                                <span class="material-symbols-outlined" style="font-size:1.1rem;">edit_note</span>
                            </div>
                            <div class="overflow-hidden">
                                <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($w['student_name'] ?? 'Học viên') ?> · <span class="badge bg-warning-subtle text-warning-emphasis">Task <?= $w['task_num'] ?? 1 ?></span></p>
                                <p class="mb-0 text-outline extra-small text-truncate" style="font-size:0.75rem;">
                                    <?= e($w['quiz_title'] ?? '') ?> · <?= !empty($w['submitted_at']) ? date('d/m H:i', strtotime($w['submitted_at'])) : '' ?>
                                </p>
                            </div>
                        </div>
                        <a href="<?= url('teacher/quizzes/grade-writing/' . ($w['submission_id'] ?? 0)) ?>" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-3 flex-shrink-0" style="font-size:0.75rem;" onclick="event.stopPropagation();">
                            Chấm bài
                        </a>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- Danh sách bài tập Assignment chờ chấm -->
                <?php if (!empty($pendingAssignments)): ?>
                    <p class="text-outline fw-bold text-uppercase mt-3 mb-2 extra-small" style="font-size:0.7rem;letter-spacing:0.5px;">
                        <i class="fa-solid fa-file-lines me-1 text-primary"></i> Bài tập về nhà (<?= count($pendingAssignments) ?> bài)
                    </p>
                    <?php foreach (array_slice($pendingAssignments, 0, 3) as $a): ?>
                    <div class="d-flex align-items-center justify-content-between gap-3 p-2 px-3 rounded-3 mb-2 border clickable-row" style="background:var(--surface-container-lowest); border-color: var(--outline-variant) !important; cursor: pointer;" onclick="window.location.href='<?= url('teacher/quizzes/pending-writing') ?>'">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:34px;height:34px;background:#FFEBEE;color:#C62828;">
                                <span class="material-symbols-outlined" style="font-size:1.1rem;">assignment_late</span>
                            </div>
                            <div class="overflow-hidden">
                                <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($a['title'] ?? 'Bài tập') ?></p>
                                <p class="mb-0 text-outline extra-small text-truncate" style="font-size:0.75rem;">
                                    <?= e($a['class_name'] ?? '') ?> · <strong class="text-danger"><?= $a['pending_count'] ?? 0 ?></strong> bài chưa chấm
                                </p>
                            </div>
                        </div>
                        <a href="<?= url('teacher/quizzes/pending-writing') ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold flex-shrink-0" style="font-size:0.75rem;" onclick="event.stopPropagation();">
                            Chấm điểm
                        </a>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if ($pendingWritingCount > 3): ?>
                    <div class="text-center mt-2">
                        <a href="<?= url('teacher/quizzes/pending-writing') ?>" class="small text-primary-custom text-decoration-none fw-bold">
                            Xem tất cả <?= $pendingWritingCount ?> bài writing chờ chấm &rarr;
                        </a>
                    </div>
                <?php endif; ?>

            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2 text-outline" style="font-size:2.5rem;">task_alt</span>
                <p class="fw-medium text-outline mb-0" style="font-size:0.88rem;">Tuyệt vời! Không có bài tập nào đang chờ chấm</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- DANH SÁCH CÁC LỚP PHỤ TRÁCH (MY CLASSES QUICK MATRIX) -->
<div class="card-custom border-0 shadow-sm rounded-4 p-4 mb-4" style="background: var(--surface-container-lowest);">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-primary-custom">local_library</span>
            Lớp học đang phụ trách (<?= count($classes) ?> lớp)
        </h5>
        <a href="<?= url('teacher/classes') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">
            Xem tất cả
        </a>
    </div>

    <div class="row g-3">
        <?php if (!empty($classes)): ?>
            <?php foreach (array_slice($classes, 0, 4) as $cls): ?>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="p-3 rounded-4 border bg-surface-container-low h-100 d-flex flex-column justify-content-between shadow-xs">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge bg-primary-custom fw-bold rounded-pill px-2.5 py-1" style="font-size:0.72rem;">
                                <?= e($cls['course_name'] ?? 'IELTS') ?>
                            </span>
                            <span class="badge bg-success-subtle text-success rounded-pill fw-bold" style="font-size:0.72rem;">
                                Sĩ số: <?= (int)($cls['student_count'] ?? 0) ?>/<?= (int)($cls['max_students'] ?? 20) ?>
                            </span>
                        </div>
                        <a href="<?= url('teacher/classes/' . $cls['id']) ?>" class="text-decoration-none text-dark">
                            <h6 class="fw-bold mb-1 text-truncate hover-elevate" title="<?= e($cls['name']) ?>">
                                <?= e($cls['name']) ?>
                            </h6>
                        </a>
                        <p class="text-outline extra-small mb-3" style="font-size:0.78rem;">
                            <i class="fa-regular fa-clock me-1"></i><?= e($cls['schedule'] ?? 'Chưa xếp lịch') ?>
                        </p>
                    </div>

                    <div class="d-flex align-items-center gap-2 pt-2 border-top">
                        <a href="<?= url('teacher/attendance/' . $cls['id']) ?>" class="btn btn-light btn-sm flex-fill rounded-pill fw-bold text-dark border" style="font-size:0.75rem;">
                            Điểm danh
                        </a>
                        <a href="<?= url('teacher/grades/' . $cls['id']) ?>" class="btn btn-light btn-sm flex-fill rounded-pill fw-bold text-dark border" style="font-size:0.75rem;">
                            Sổ điểm
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-4 text-outline">
                Bạn chưa được phân công lớp học nào.
            </div>
        <?php endif; ?>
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

document.addEventListener('DOMContentLoaded', function() {
    toggleCustomDates(document.getElementById('datePresetSelect').value);

    // 1. Biểu đồ chuyên cần
    const attCanvas = document.getElementById('attendancePieChart');
    if (attCanvas) {
        const stats = <?= json_encode($attendanceStats) ?>;
        const labels = [];
        const values = [];
        const colors = [];
        
        const colorMap = {
            'present': '#2E7D32',
            'absent': '#C62828',
            'late': '#F57C00'
        };
        const labelMap = {
            'present': 'Có mặt',
            'absent': 'Vắng',
            'late': 'Muộn'
        };

        stats.forEach(item => {
            labels.push(labelMap[item.status] || item.status);
            values.push(parseInt(item.count));
            colors.push(colorMap[item.status] || '#888');
        });

        if (values.length === 0) {
            labels.push('Không có dữ liệu');
            values.push(1);
            colors.push('#E8ECFA');
        }

        new Chart(attCanvas, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 14,
                            font: {
                                size: 12,
                                family: "'Plus Jakarta Sans', sans-serif"
                            }
                        }
                    }
                },
                cutout: '65%'
            }
        });
    }

    // 2. Biểu đồ tỷ lệ hoàn thành bài tập các lớp
    const compCanvas = document.getElementById('completionBarChart');
    if (compCanvas) {
        const compData = <?= json_encode($completionStats) ?>;
        const classNames = [];
        const completionRates = [];

        compData.forEach(item => {
            classNames.push(item.class_name);
            const expected = parseInt(item.total_expected) || 0;
            const submitted = parseInt(item.submitted_count) || 0;
            const rate = expected > 0 ? Math.round((submitted / expected) * 100) : 0;
            completionRates.push(rate);
        });

        const styles = getComputedStyle(document.body);
        const primaryColor = styles.getPropertyValue('--primary').trim() || '#16538e';

        new Chart(compCanvas, {
            type: 'bar',
            data: {
                labels: classNames,
                datasets: [{
                    label: 'Tỷ lệ nộp bài (%)',
                    data: completionRates,
                    backgroundColor: '#16538E',
                    borderColor: '#16538E',
                    borderWidth: 1,
                    borderRadius: 6,
                    barPercentage: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                onClick: (evt, elements) => {
                    if (elements && elements.length > 0) {
                        const index = elements[0].index;
                        const classId = compData[index] ? compData[index].class_id : '';
                        if (classId) {
                            window.location.href = `<?= url('teacher/reports/grades') ?>?class_id=${classId}`;
                        } else {
                            window.location.href = `<?= url('teacher/reports/grades') ?>`;
                        }
                    }
                },
                onHover: (event, chartElement) => {
                    if (event && event.native && event.native.target) {
                        event.native.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: value => value + '%',
                            font: {
                                family: "'Plus Jakarta Sans', sans-serif"
                            }
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: "'Plus Jakarta Sans', sans-serif"
                            }
                        }
                    }
                },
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
        const newOnSurface = freshStyles.getPropertyValue('--on-surface').trim() || '#0d1c38';
        const newGrid = freshStyles.getPropertyValue('--outline-variant').trim() || 'rgba(0,0,0,0.06)';
        const newSurfaceLowest = freshStyles.getPropertyValue('--surface-container-lowest').trim() || '#ffffff';

        const chart1 = Chart.getChart(attCanvas);
        if (chart1) {
            if (chart1.data.datasets?.[0]) {
                chart1.data.datasets[0].borderColor = newSurfaceLowest;
            }
            if (chart1.options.plugins?.legend?.labels) {
                chart1.options.plugins.legend.labels.color = newOnSurface;
            }
            chart1.update();
        }
        const chart2 = Chart.getChart(compCanvas);
        if (chart2) {
            if (chart2.options.scales?.y?.ticks) chart2.options.scales.y.ticks.color = newOutline;
            if (chart2.options.scales?.y?.grid) chart2.options.scales.y.grid.color = newGrid;
            if (chart2.options.scales?.x?.ticks) chart2.options.scales.x.ticks.color = newOutline;
            chart2.update();
        }
    });
});
</script>
