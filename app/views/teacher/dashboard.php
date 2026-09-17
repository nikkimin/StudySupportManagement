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
/** @var array $highAbsentStudents */
/** @var array $lowGradeStudents */
/** @var array $lateAttendanceSessions */
/** @var array $missingLessonSessions */
/** @var array $overdueGradingSubmissions */
/** @var int $totalAlertsCount */
/** @var array $quizStats */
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
$highAbsentStudents = $highAbsentStudents ?? [];
$lowGradeStudents = $lowGradeStudents ?? [];
$attentionStudentsCount = $attentionStudentsCount ?? (count($highAbsentStudents) + count($lowGradeStudents));
$unrecordedSessions = $unrecordedSessions ?? ($lateAttendanceSessions ?? []);
$missingLessonSessions = $missingLessonSessions ?? [];
$overdueGradingSubmissions = $overdueGradingSubmissions ?? [];
$unreadReminders = $unreadReminders ?? [];
$totalAlertsCount = count($missingLessonSessions) + count($unrecordedSessions) + $attentionStudentsCount + count($unreadReminders);
$quizStats = $quizStats ?? ['total' => 0, 'active' => 0, 'hidden' => 0, 'questions' => 0, 'skills' => []];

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

<!-- Quick Week Selector / Compact Header -->
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-4">
    <div>
        <h1 class="fs-4 fw-bolder mb-1 text-on-surface">Bảng Giảng Dạy &amp; Quản Lý Học Vụ</h1>
        <?php
        $vietnameseDays = [
            1 => 'Thứ Hai', 2 => 'Thứ Ba', 3 => 'Thứ Tư',
            4 => 'Thứ Năm', 5 => 'Thứ Sáu', 6 => 'Thứ Bảy', 7 => 'Chủ Nhật'
        ];
        $dayOfWeek = $vietnameseDays[(int)date('N')] ?? 'Hôm nay';
        ?>
        <p class="text-outline mb-0 small">
            Xin chào, <strong class="text-on-surface"><?= e($currentUser['full_name'] ?? 'Giảng viên') ?></strong> • <?= $dayOfWeek ?>, <?= date('d/m/Y') ?>
        </p>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- Compact Week Selector -->
        <form method="GET" action="<?= url('teacher/dashboard') ?>" class="d-flex align-items-center gap-1.5 m-0" id="teacherWeekSelectorForm">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-surface-container-high border-0 rounded-start-pill text-outline px-2.5">
                    <span class="material-symbols-outlined fs-6 text-primary">date_range</span>
                </span>
                <select name="date_preset" id="teacherDatePresetSelect" class="form-select form-select-sm bg-surface-container-high border-0 fw-semibold rounded-end-pill px-2.5" style="max-width: 170px; font-size: 0.8rem;" onchange="this.form.submit()">
                    <option value="" <?= empty($preset) ? 'selected' : '' ?>>Toàn khóa học</option>
                    <option value="today" <?= $preset === 'today' ? 'selected' : '' ?>>Hôm nay</option>
                    <option value="week" <?= $preset === 'week' ? 'selected' : '' ?>>Tuần này (Hiện tại)</option>
                    <option value="month" <?= $preset === 'month' ? 'selected' : '' ?>>Tháng này</option>
                </select>
            </div>
            <?php if (!empty($preset)): ?>
                <a href="<?= url('teacher/dashboard') ?>" class="btn btn-outline-secondary btn-sm rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;" title="Xem toàn bộ">
                    <span class="material-symbols-outlined fs-6">close</span>
                </a>
            <?php endif; ?>
        </form>

        <a href="<?= url('teacher/schedule') ?>" class="btn btn-sm btn-primary rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1 shadow-xs">
            <span class="material-symbols-outlined fs-6">calendar_month</span>
            <span>Thời khóa biểu</span>
        </a>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-2">
        <a href="<?= url('teacher/classes') ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 hover-elevate transition-all" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-outline text-uppercase fw-bold" style="font-size: .68rem; letter-spacing: .05em;">Lớp</div>
                        <h4 class="fw-extrabold mb-0 mt-1 text-primary"><?= count($classes) ?></h4>
                    </div>
                    <span class="material-symbols-outlined fs-5 text-primary">school</span>
                </div>
                <div class="small text-outline">Đang dạy</div>
                <div class="progress mt-2" style="height: 6px; border-radius: 999px;">
                    <div class="progress-bar bg-primary" style="width: <?= min(100, count($classes) * 20) ?>%" title="Số lớp đang dạy: <?= count($classes) ?>" aria-label="Số lớp đang dạy: <?= count($classes) ?>"></div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-12 col-sm-6 col-xl-2">
        <a href="<?= url('teacher/reports/grades') ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 hover-elevate transition-all" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-outline text-uppercase fw-bold" style="font-size: .68rem; letter-spacing: .05em;">Học viên</div>
                        <h4 class="fw-extrabold mb-0 mt-1 text-success"><?= $totalStudents ?></h4>
                    </div>
                    <span class="material-symbols-outlined fs-5 text-success">groups</span>
                </div>
                <div class="small text-outline mb-1">Quản lý</div>
                <svg width="100%" height="28" viewBox="0 0 120 28" fill="none" class="w-100" role="img" aria-label="Tổng học viên đang quản lý: <?= $totalStudents ?>" title="Tổng học viên đang quản lý: <?= $totalStudents ?>">
                    <path d="M2 18Q22 16 35 12T62 15T86 9T118 5" stroke="#2e7d32" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                </svg>
            </div>
        </a>
    </div>

    <div class="col-12 col-sm-6 col-xl-2">
        <a href="<?= url('teacher/quizzes/pending-writing') ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 hover-elevate transition-all" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-outline text-uppercase fw-bold" style="font-size: .68rem; letter-spacing: .05em;">Bài chấm</div>
                        <h4 class="fw-extrabold mb-0 mt-1 text-warning"><?= $pendingGrading ?></h4>
                    </div>
                    <span class="material-symbols-outlined fs-5 text-warning">rate_review</span>
                </div>
                <div class="small text-outline">Chờ xử lý</div>
                <div class="progress mt-2" style="height: 6px; border-radius: 999px;">
                    <div class="progress-bar bg-warning" style="width: <?= min(100, $pendingGrading * 20) ?>%" title="Bài đang chờ chấm: <?= $pendingGrading ?>" aria-label="Bài đang chờ chấm: <?= $pendingGrading ?>"></div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-12 col-sm-6 col-xl-2">
        <a href="<?= url('teacher/reports/attendance') ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 hover-elevate transition-all" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-outline text-uppercase fw-bold" style="font-size: .68rem; letter-spacing: .05em;">Buổi dạy</div>
                        <h4 class="fw-extrabold mb-0 mt-1" style="color: #16538E;"><?= (int)$performance['sessions_taught'] ?></h4>
                    </div>
                    <span class="material-symbols-outlined fs-5" style="color: #16538E;">calendar_month</span>
                </div>
                <div class="small text-outline">Đã dạy</div>
                <div class="d-flex gap-1 align-items-end" style="height: 30px; margin-top: .7rem;" role="img" aria-label="Số buổi đã dạy: <?= (int)$performance['sessions_taught'] ?>" title="Số buổi đã dạy: <?= (int)$performance['sessions_taught'] ?>">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <span class="flex-grow-1 rounded-top" style="height: <?= 10 + (($i + 1) * 4) ?>px; background: #16538E; opacity: <?= 0.35 + ($i * 0.15) ?>;"></span>
                    <?php endfor; ?>
                </div>
            </div>
        </a>
    </div>

    <div class="col-12 col-sm-6 col-xl-2">
        <a href="<?= url('teacher/reports/grades') ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 hover-elevate transition-all" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-outline text-uppercase fw-bold" style="font-size: .68rem; letter-spacing: .05em;">Bài đã chấm</div>
                        <h4 class="fw-extrabold mb-0 mt-1 text-info"><?= (int)$performance['assignments_graded'] ?></h4>
                    </div>
                    <span class="material-symbols-outlined fs-5 text-info">fact_check</span>
                </div>
                <div class="small text-outline">Đã hoàn thành</div>
                <div class="progress mt-2" style="height: 6px; border-radius: 999px;">
                    <div class="progress-bar bg-info" style="width: <?= min(100, ((int)$performance['assignments_graded'] * 10)) ?>%" title="Bài đã chấm: <?= (int)$performance['assignments_graded'] ?>" aria-label="Bài đã chấm: <?= (int)$performance['assignments_graded'] ?>"></div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-12 col-sm-6 col-xl-2">
        <a href="<?= url('teacher/reports/attendance') ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4 hover-elevate transition-all" style="background: var(--surface-container-lowest);">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-outline text-uppercase fw-bold" style="font-size: .68rem; letter-spacing: .05em;">Điểm danh</div>
                        <h4 class="fw-extrabold mb-0 mt-1 text-danger"><?= $avgAttRate ?>%</h4>
                    </div>
                    <span class="material-symbols-outlined fs-5 text-danger">calendar_month</span>
                </div>
                <div class="small text-outline">Chuyên cần</div>
                <div class="progress mt-2" style="height: 6px; border-radius: 999px;">
                    <div class="progress-bar bg-danger" style="width: <?= min(100, $avgAttRate) ?>%" title="Tỷ lệ chuyên cần: <?= $avgAttRate ?>%" aria-label="Tỷ lệ chuyên cần: <?= $avgAttRate ?>%"></div>
                </div>
            </div>
        </a>
    </div>
</div>

<style>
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

<!-- ═══════════════════════════════════════════════════════════════════
     TIER 2: TRUNG TÂM CẢNH BÁO & XỬ LÝ KHẨN CẤP (5 TIÊU CHUẨN HỌC VỤ)
     ═══════════════════════════════════════════════════════════════════ -->
<div class="card-custom border-0 shadow-sm rounded-4 overflow-hidden mb-4" id="teacherAlertCenter" 
     style="background: linear-gradient(135deg, var(--surface-container-lowest) 0%, var(--surface-container-low) 100%); border-left: 5px solid <?= $totalAlertsCount > 0 ? '#DC2626' : '#059669' ?> !important;">
    <div class="p-3 p-md-4">
        <!-- Compact Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 <?= $totalAlertsCount > 0 ? 'bg-danger-subtle text-danger pulse-badge' : 'bg-success-subtle text-success' ?>" style="width: 44px; height: 44px;">
                    <span class="material-symbols-outlined fs-4"><?= $totalAlertsCount > 0 ? 'crisis_alert' : 'task_alt' ?></span>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h5 class="fw-bolder mb-0 text-dark">Trung tâm Cảnh báo & Xử lý Khẩn cấp</h5>
                        <span class="badge <?= $totalAlertsCount > 0 ? 'bg-danger' : 'bg-success' ?> rounded-pill px-3 py-1 small fw-bold">
                            <?= $totalAlertsCount > 0 ? $totalAlertsCount . ' việc cần xử lý ngay' : 'Mọi hoạt động giảng dạy đã tuân thủ tốt' ?>
                        </span>
                    </div>
                    <p class="text-outline small mb-0 mt-1">
                        <?= $totalAlertsCount > 0 
                            ? 'Giám sát 3 hạng mục học vụ cần tuân thủ: Bài học chưa thêm, Chưa điểm danh, Học viên cần chú ý.' 
                            : 'Không có ca học nào bị trễ điểm danh hay chưa thêm bài học, học viên duy trì thành tích tốt!' ?>
                    </p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap flex-shrink-0">
                <?php if ($totalAlertsCount > 0): ?>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1 shadow-xs" 
                            id="btnToggleAlertDetails" onclick="toggleAlertDetails()">
                        <span class="material-symbols-outlined fs-6" id="iconAlertToggle">unfold_more</span>
                        <span id="textAlertToggle">Chi tiết cần xử lý</span>
                    </button>
                <?php endif; ?>
                <a href="<?= url('teacher/reports/attendance') ?>" class="btn btn-light btn-sm rounded-pill px-3 fw-bold border d-inline-flex align-items-center gap-1 text-dark">
                    <span class="material-symbols-outlined fs-6 text-danger">calendar_month</span>
                    <span>Chuyên cần</span>
                </a>
                <a href="<?= url('teacher/reports/grades') ?>" class="btn btn-light btn-sm rounded-pill px-3 fw-bold border d-inline-flex align-items-center gap-1 text-dark">
                    <span class="material-symbols-outlined fs-6 text-primary">military_tech</span>
                    <span>Sổ điểm</span>
                </a>
            </div>
        </div>

        <!-- Yêu cầu xử lý khẩn cấp từ Ban Quản trị (Admin Reminders) -->
        <?php if (!empty($unreadReminders)): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mt-3 mb-0 p-3" id="adminRemindersBanner" style="background: #FEF2F2; border-left: 4px solid #EF4444 !important;">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-danger pulse-badge">campaign</span>
                    <span class="fw-bolder text-danger" style="font-size:0.95rem;">
                        Yêu cầu xử lý khẩn cấp từ Ban Quản trị <span class="badge bg-danger text-white rounded-pill ms-1"><?= count($unreadReminders) ?></span>
                    </span>
                </div>
                <?php if (count($unreadReminders) > 1): ?>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0.5 extra-small fw-bold" onclick="markAllRemindersRead()">
                        Đã xử lý tất cả
                    </button>
                <?php endif; ?>
            </div>
            <div class="d-flex flex-column gap-2" id="remindersList">
                <?php foreach ($unreadReminders as $reminder): ?>
                    <div class="p-2.5 px-3 rounded-3 bg-white border border-danger-subtle d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2 shadow-2xs reminder-item" id="reminder-<?= (int)$reminder['id'] ?>">
                        <div class="d-flex align-items-start gap-2">
                            <span class="material-symbols-outlined text-danger fs-5 mt-0.5">priority_high</span>
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <strong class="text-dark" style="font-size:0.88rem;"><?= e($reminder['title']) ?></strong>
                                    <span class="badge bg-danger-subtle text-danger extra-small rounded-pill"><?= e($reminder['sender_name'] ?? 'Ban Quản trị') ?></span>
                                    <span class="text-muted extra-small"><?= date('H:i d/m', strtotime($reminder['created_at'])) ?></span>
                                </div>
                                <p class="mb-0 text-secondary small mt-0.5" style="font-size:0.8rem;"><?= nl2br(e($reminder['content'])) ?></p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 ms-auto ms-md-0 flex-shrink-0">
                            <?php if (!empty($reminder['link_url'])): ?>
                                <a href="<?= e($reminder['link_url']) ?>" class="btn btn-danger btn-sm rounded-pill px-3 py-1 fw-bold extra-small text-white">
                                    Xử lý ngay <i class="fa-solid fa-arrow-right ms-1"></i>
                                </a>
                            <?php endif; ?>
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-2.5 py-1 extra-small fw-semibold" onclick="markReminderRead(<?= (int)$reminder['id'] ?>)">
                                Đã rõ
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- 3 Focused Alert Cards (Responsive Row acting as Tabs) -->
        <div class="row g-2 mt-3 pt-3 border-top" id="actionCenterCards" style="border-color: rgba(0,0,0,0.06) !important;">

            <!-- 1. Bài học chưa thêm -->
            <?php $cntMissingLesson = count($missingLessonSessions); ?>
            <div class="col-12 col-md-4">
                <div class="action-card-tab p-2.5 px-3 rounded-3 border h-100 <?= $cntMissingLesson > 0 ? 'border-warning-subtle bg-warning-subtle bg-opacity-25 active-card' : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-missing-lessons" data-target-tab="tab-missing-lessons" style="padding: 12px 14px;" onclick="openAlertTab('tab-missing-lessons')">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $cntMissingLesson > 0 ? 'text-warning-emphasis' : 'text-success' ?> fs-4 flex-shrink-0"><?= $cntMissingLesson > 0 ? 'menu_book' : 'check_circle' ?></span>
                            <div class="text-truncate">
                                <div class="fw-bold <?= $cntMissingLesson > 0 ? 'text-warning-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.88rem;">Bài học chưa thêm</div>
                                <div class="<?= $cntMissingLesson > 0 ? 'text-warning-emphasis' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.72rem;">Chưa soạn bài</div>
                            </div>
                        </div>
                        <span class="badge <?= $cntMissingLesson > 0 ? 'bg-warning text-dark' : 'bg-success' ?> rounded-pill fw-bolder px-2.5 py-1 flex-shrink-0"><?= $cntMissingLesson ?></span>
                    </div>
                </div>
            </div>

            <!-- 2. Chưa điểm danh -->
            <?php $cntUnrecorded = count($unrecordedSessions); ?>
            <div class="col-12 col-md-4">
                <div class="action-card-tab p-2.5 px-3 rounded-3 border h-100 <?= $cntUnrecorded > 0 ? 'border-danger-subtle bg-danger-subtle bg-opacity-20' : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-unrecorded" data-target-tab="tab-unrecorded" style="padding: 12px 14px;" onclick="openAlertTab('tab-unrecorded')">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $cntUnrecorded > 0 ? 'text-danger' : 'text-success' ?> fs-4 flex-shrink-0"><?= $cntUnrecorded > 0 ? 'event_busy' : 'check_circle' ?></span>
                            <div class="text-truncate">
                                <div class="fw-bold <?= $cntUnrecorded > 0 ? 'text-danger-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.88rem;">Chưa điểm danh</div>
                                <div class="<?= $cntUnrecorded > 0 ? 'text-danger' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.72rem;">Đã quá giờ bắt đầu</div>
                            </div>
                        </div>
                        <span class="badge <?= $cntUnrecorded > 0 ? 'bg-danger' : 'bg-success' ?> rounded-pill fw-bolder px-2.5 py-1 flex-shrink-0"><?= $cntUnrecorded ?></span>
                    </div>
                </div>
            </div>

            <!-- 3. Học viên cần chú ý -->
            <div class="col-12 col-md-4">
                <div class="action-card-tab p-2.5 px-3 rounded-3 border h-100 <?= $attentionStudentsCount > 0 ? 'border-danger-subtle bg-danger-subtle bg-opacity-20' : 'border-success-subtle bg-success-subtle bg-opacity-10' ?>" 
                     id="card-tab-attention-students" data-target-tab="tab-attention-students" style="padding: 12px 14px;" onclick="openAlertTab('tab-attention-students')">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="material-symbols-outlined <?= $attentionStudentsCount > 0 ? 'text-danger' : 'text-success' ?> fs-4 flex-shrink-0"><?= $attentionStudentsCount > 0 ? 'warning' : 'check_circle' ?></span>
                            <div class="text-truncate">
                                <div class="fw-bold <?= $attentionStudentsCount > 0 ? 'text-danger-emphasis' : 'text-success-emphasis' ?> text-truncate" style="font-size:0.88rem;">Học viên cần chú ý</div>
                                <div class="<?= $attentionStudentsCount > 0 ? 'text-danger' : 'text-muted' ?> extra-small text-truncate" style="font-size:0.72rem;">Dưới chuẩn đào tạo</div>
                            </div>
                        </div>
                        <span class="badge <?= $attentionStudentsCount > 0 ? 'bg-danger' : 'bg-success' ?> rounded-pill fw-bolder px-2.5 py-1 flex-shrink-0"><?= $attentionStudentsCount ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Collapsible Details Section -->
        <?php if ($totalAlertsCount > 0): ?>
        <div class="collapse mt-3 pt-3 border-top" id="alertDetailsCollapse" style="border-color: rgba(0,0,0,0.06) !important;">
            <!-- Tab Content Panes -->
            <div class="tab-content" id="alertTabsContent">
                <!-- 1. Bài học chưa thêm Tab -->
                <div class="tab-pane fade show active" id="tab-missing-lessons" role="tabpanel">
                    <?php if (!empty($missingLessonSessions)): ?>
                        <div class="row g-2">
                            <?php foreach ($missingLessonSessions as $ses): 
                                $lessonUrl = url('teacher/classes/' . $ses['class_id'] . '?tab=lessons&lesson_id=' . $ses['session_id'] . '&subtab=lesson');
                            ?>
                            <div class="col-12 col-md-6">
                                <div class="p-2.5 px-3 rounded-3 border border-warning-subtle d-flex align-items-center justify-content-between shadow-xs" style="background: var(--surface-container-lowest);">
                                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                                        <div class="rounded-3 d-flex flex-column align-items-center justify-content-center flex-shrink-0 bg-warning-subtle text-warning-emphasis fw-bold" style="width:42px;height:42px;font-size:0.7rem;line-height:1.2;">
                                            <span><?= date('d/m', strtotime($ses['session_date'])) ?></span>
                                            <span style="font-size:0.6rem;opacity:0.8;"><?= date('H:i', strtotime($ses['start_time'])) ?></span>
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="mb-0 fw-bold text-on-surface text-truncate small"><?= e($ses['class_name']) ?></p>
                                            <p class="mb-0 text-outline extra-small text-truncate" style="font-size:0.75rem;">
                                                <span class="text-warning-emphasis fw-bold"><i class="fa-solid fa-circle-exclamation me-1"></i>Chưa soạn nội dung bài học</span>
                                            </p>
                                        </div>
                                    </div>
                                    <a href="<?= $lessonUrl ?>" class="btn btn-warning text-dark btn-sm rounded-pill px-3 py-1 extra-small fw-bold ms-2 flex-shrink-0" style="font-size:0.75rem;">
                                        Thêm bài ngay
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Tất cả các ca học đều đã được cập nhật bài học đầy đủ.</p>
                    <?php endif; ?>
                </div>

                <!-- 2. Chưa điểm danh Tab -->
                <div class="tab-pane fade" id="tab-unrecorded" role="tabpanel">
                    <?php if (!empty($unrecordedSessions)): ?>
                        <div class="row g-2">
                            <?php foreach ($unrecordedSessions as $ses): 
                                $attUrl = url('teacher/classes/' . $ses['class_id'] . '?tab=lessons&lesson_id=' . $ses['session_id'] . '&subtab=attendance');
                            ?>
                            <div class="col-12 col-md-6">
                                <div class="p-2.5 px-3 rounded-3 border border-danger-subtle d-flex align-items-center justify-content-between shadow-xs" style="background: var(--surface-container-lowest);">
                                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                                        <div class="rounded-3 d-flex flex-column align-items-center justify-content-center flex-shrink-0 bg-danger-subtle text-danger fw-bold" style="width:42px;height:42px;font-size:0.7rem;line-height:1.2;">
                                            <span><?= date('d/m', strtotime($ses['session_date'])) ?></span>
                                            <span style="font-size:0.6rem;opacity:0.8;"><?= date('H:i', strtotime($ses['start_time'])) ?></span>
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="mb-0 fw-bold text-on-surface text-truncate small"><?= e($ses['class_name']) ?></p>
                                            <p class="mb-0 extra-small text-truncate" style="font-size:0.75rem;">
                                                <span class="badge bg-danger rounded-pill px-2 py-0.5">Chưa điểm danh</span>
                                                <span class="text-muted ms-1">Đã quá giờ bắt đầu ca dạy</span>
                                            </p>
                                        </div>
                                    </div>
                                    <a href="<?= $attUrl ?>" class="btn btn-danger btn-sm rounded-pill px-3 py-1 extra-small fw-bold ms-2 flex-shrink-0" style="font-size:0.75rem;">
                                        Điểm danh ngay
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Tất cả các ca dạy đã qua đều được điểm danh đầy đủ.</p>
                    <?php endif; ?>
                </div>

                <!-- 3. Học viên cần chú ý Tab (Gồm 2 danh sách rõ ràng: Điểm dưới chuẩn & Chuyên cần dưới chuẩn) -->
                <div class="tab-pane fade" id="tab-attention-students" role="tabpanel">
                    <div class="row g-4">
                        <!-- Danh sách 1: Điểm dưới mức đạt chuẩn (< 5.0) -->
                        <div class="col-12 col-xl-6">
                            <div class="p-3 rounded-3 border border-warning-subtle" style="background: var(--surface-container-lowest);">
                                <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined text-warning-emphasis fs-5">trending_down</span>
                                        <span class="fw-bold text-dark small">Học viên có điểm dưới mức đạt chuẩn</span>
                                    </div>
                                    <span class="badge bg-warning text-dark rounded-pill fw-bold"><?= count($lowGradeStudents) ?></span>
                                </div>
                                <?php if (!empty($lowGradeStudents)): ?>
                                    <div class="d-flex flex-column gap-2" style="max-height: 280px; overflow-y: auto;">
                                        <?php foreach ($lowGradeStudents as $st): ?>
                                        <div class="p-2 px-2.5 rounded-2 border d-flex align-items-center justify-content-between bg-light bg-opacity-50">
                                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 bg-warning-subtle text-warning-emphasis fw-bold" style="width:30px;height:30px;font-size:0.75rem;">
                                                    <?= mb_substr($st['full_name'], 0, 1) ?>
                                                </div>
                                                <div class="overflow-hidden">
                                                    <p class="mb-0 fw-bold text-on-surface text-truncate small" style="font-size:0.8rem;"><?= e($st['full_name']) ?></p>
                                                    <p class="mb-0 text-outline extra-small text-truncate" style="font-size:0.7rem;">
                                                        <?= e($st['class_name']) ?> · <span class="text-danger fw-bold"><?= e($st['reason']) ?></span>
                                                    </p>
                                                </div>
                                            </div>
                                            <a href="<?= $st['link'] ?>" class="btn btn-outline-primary btn-sm rounded-pill px-2 py-0.5 extra-small fw-bold ms-2 flex-shrink-0" style="font-size:0.7rem;">
                                                Sổ điểm
                                            </a>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Không có học viên nào bị điểm dưới 5.0.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Danh sách 2: Chuyên cần dưới mức đạt chuẩn (< 80%) -->
                        <div class="col-12 col-xl-6">
                            <div class="p-3 rounded-3 border border-danger-subtle" style="background: var(--surface-container-lowest);">
                                <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined text-danger fs-5">person_off</span>
                                        <span class="fw-bold text-dark small">Học viên có chuyên cần dưới mức đạt chuẩn</span>
                                    </div>
                                    <span class="badge bg-danger rounded-pill fw-bold"><?= count($highAbsentStudents) ?></span>
                                </div>
                                <?php if (!empty($highAbsentStudents)): ?>
                                    <div class="d-flex flex-column gap-2" style="max-height: 280px; overflow-y: auto;">
                                        <?php foreach ($highAbsentStudents as $st): ?>
                                        <div class="p-2 px-2.5 rounded-2 border d-flex align-items-center justify-content-between bg-light bg-opacity-50">
                                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 bg-danger-subtle text-danger fw-bold" style="width:30px;height:30px;font-size:0.75rem;">
                                                    <?= mb_substr($st['full_name'], 0, 1) ?>
                                                </div>
                                                <div class="overflow-hidden">
                                                    <p class="mb-0 fw-bold text-on-surface text-truncate small" style="font-size:0.8rem;"><?= e($st['full_name']) ?></p>
                                                    <p class="mb-0 text-outline extra-small text-truncate" style="font-size:0.7rem;">
                                                        <?= e($st['class_name']) ?> · <span class="text-danger fw-semibold"><?= e($st['reason']) ?></span>
                                                    </p>
                                                </div>
                                            </div>
                                            <a href="<?= $st['link'] ?>" class="btn btn-outline-danger btn-sm rounded-pill px-2 py-0.5 extra-small fw-bold ms-2 flex-shrink-0" style="font-size:0.7rem;">
                                                Chi tiết
                                            </a>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Tất cả học viên đều duy trì chuyên cần tốt (trên 80%).</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     TIER 3: LỊCH DẠY HÔM NAY & HÀNG ĐỢI BÀI CHỜ CHẤM
     ═══════════════════════════════════════════════════════════════════ -->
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
                            $secondsLeft = !empty($lesson['start_time']) ? (strtotime(date('Y-m-d') . ' ' . $lesson['start_time']) - time()) : 0;
                            $hoursLeft = max(1, ceil($secondsLeft / 3600));
                        ?>
                            <?php if ($canAttendToday): ?>
                                <a href="<?= url('teacher/attendance/' . $lesson['class_id'] . (!empty($lesson['session_id']) ? '?lesson_id=' . $lesson['session_id'] : '')) ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold d-flex align-items-center gap-1">
                                    <span class="material-symbols-outlined" style="font-size:1rem;">co_present</span>
                                    Điểm danh
                                </a>
                            <?php else: ?>
                                <span class="badge rounded-pill px-2.5 py-1.5 fw-medium d-inline-flex align-items-center gap-1 border" style="background: var(--surface-container-high); color: var(--on-surface-variant); font-size: 0.75rem;" title="<?= e($attCheckToday['message']) ?>">
                                    <span class="material-symbols-outlined" style="font-size:0.9rem;">schedule</span>
                                    Sắp diễn ra (còn <?= $hoursLeft ?>h)
                                </span>
                            <?php endif; ?>
                            <a href="<?= url('teacher/classes/' . $lesson['class_id']) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold d-flex align-items-center gap-1" title="Xem chi tiết lớp học">
                                <span class="material-symbols-outlined" style="font-size:0.95rem;">visibility</span>
                                <span class="d-none d-sm-inline" style="font-size: 0.8rem;">Xem lớp</span>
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
                        <i class="fa-solid fa-pen-nib me-1 text-warning"></i> Bài thi Writing IELTS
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
                        <i class="fa-solid fa-file-lines me-1 text-primary"></i> Bài tập về nhà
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

<!-- ═══════════════════════════════════════════════════════════════════
     TIER 4: 2 BIỂU ĐỒ (CHUYÊN CẦN & TỶ LỆ HOÀN THÀNH BÀI TẬP)
     ═══════════════════════════════════════════════════════════════════ -->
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
                <?php if ($totalAtt > 0): ?>
                    <div style="height: 220px; position: relative;" class="d-flex align-items-center justify-content-center">
                        <canvas id="attendancePieChart" style="max-height: 100%;"></canvas>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column align-items-center justify-content-center text-center py-4 text-muted" style="height: 220px;">
                        <span class="material-symbols-outlined text-outline mb-2 fs-1">pie_chart</span>
                        <p class="small mb-0 text-outline">Chưa có dữ liệu chuyên cần trong khoảng thời gian này.</p>
                    </div>
                <?php endif; ?>
            </div>
        </a>
    </div>

    <!-- Tỷ lệ hoàn thành bài tập của các lớp -->
    <div class="col-12 col-md-6">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <a href="<?= url('teacher/reports/grades') ?>" class="text-decoration-none text-dark d-flex align-items-center gap-2 hover-elevate">
                    <span class="material-symbols-outlined text-primary-custom">bar_chart</span>
                    <h5 class="fw-bolder mb-0">Tỷ lệ nộp bài của các lớp</h5>
                </a>
                <a href="<?= url('teacher/reports/grades') ?>" class="text-primary-custom text-decoration-none small fw-bold">
                    Chi tiết &rarr;
                </a>
            </div>
            <?php 
            $hasCompletionData = !empty($completionStats) && array_sum(array_column($completionStats, 'submitted_count')) > 0;
            if ($hasCompletionData): 
            ?>
                <div style="height: 220px; cursor: pointer;" onclick="window.location.href='<?= url('teacher/reports/grades') ?>'">
                    <canvas id="completionBarChart"></canvas>
                </div>
            <?php else: ?>
                <div class="d-flex flex-column align-items-center justify-content-center text-center py-4 text-muted" style="height: 220px;">
                    <span class="material-symbols-outlined text-outline mb-2 fs-1">bar_chart</span>
                    <p class="small mb-0 text-outline">Chưa có bài nộp nào được ghi nhận trong các lớp.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     5. KHO BÀI TẬP & ĐỀ THI (4 Bento Mini-Boxes)
     ═══════════════════════════════════════════════════════════════════ -->
<div class="card-custom border-0 shadow-sm rounded-4 p-4 mb-4" style="background: var(--surface-container-lowest);">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fs-5 fw-bolder mb-0 text-on-surface d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-4">assignment</span>
                Kho Bài tập & Đề thi
            </h2>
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

<!-- ═══════════════════════════════════════════════════════════════════
     TIER 6: DANH SÁCH CÁC LỚP PHỤ TRÁCH (MY CLASSES QUICK MATRIX)
     ═══════════════════════════════════════════════════════════════════ -->
<div class="card-custom border-0 shadow-sm rounded-4 p-4 mb-4" style="background: var(--surface-container-lowest);">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-primary-custom">local_library</span>
            Lớp học đang phụ trách
        </h5>
        <a href="<?= url('teacher/classes') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">
            Xem tất cả
        </a>
    </div>

    <div class="row g-3">
        <?php if (!empty($classes)): ?>
            <?php foreach (array_slice($classes, 0, 4) as $cls): ?>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="p-3 rounded-4 border bg-surface-container-low h-100 d-flex flex-column justify-content-between shadow-xs hover-elevate transition-all" 
                     style="cursor: pointer;"
                     onclick="window.location.href='<?= url('teacher/classes/' . $cls['id']) ?>'">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge bg-primary fw-bold rounded-pill px-2.5 py-1" style="font-size:0.72rem;">
                                <?= e($cls['course_name'] ?? 'IELTS') ?>
                            </span>
                            <span class="badge rounded-pill fw-semibold border" style="font-size:0.72rem; background:#f1f5f9; color:#334155;">
                                Sĩ số: <?= (int)($cls['student_count'] ?? 0) ?>/<?= (int)($cls['max_students'] ?? 20) ?>
                            </span>
                        </div>
                        <h6 class="fw-bold mb-1 text-truncate text-on-surface" title="<?= e($cls['name']) ?>">
                            <?= e($cls['name']) ?>
                        </h6>
                        <p class="text-outline extra-small mb-3" style="font-size:0.78rem;">
                            <i class="fa-regular fa-clock me-1"></i><?= e($cls['schedule'] ?? 'Chưa xếp lịch') ?>
                        </p>
                    </div>

                    <div class="pt-2 border-top" onclick="event.stopPropagation();">
                        <a href="<?= url('teacher/classes/' . $cls['id']) ?>" class="btn btn-primary btn-sm w-100 rounded-pill fw-bold shadow-xs d-flex align-items-center justify-content-center gap-1">
                            <span>Vào lớp học</span>
                            <span class="material-symbols-outlined fs-6">arrow_forward</span>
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

function markReminderRead(id) {
    fetch('<?= url('teacher/notifications') ?>/' + id + '/read', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const item = document.getElementById('reminder-' + id);
            if (item) {
                item.style.transition = 'all 0.3s ease';
                item.style.opacity = '0';
                item.style.transform = 'translateX(20px)';
                setTimeout(() => {
                    item.remove();
                    const remaining = document.querySelectorAll('.reminder-item');
                    if (remaining.length === 0) {
                        const banner = document.getElementById('adminRemindersBanner');
                        if (banner) banner.remove();
                    }
                }, 300);
            }
        }
    })
    .catch(err => console.error(err));
}

function markAllRemindersRead() {
    fetch('<?= url('teacher/notifications/read-all') ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const banner = document.getElementById('adminRemindersBanner');
            if (banner) {
                banner.style.transition = 'all 0.3s ease';
                banner.style.opacity = '0';
                setTimeout(() => banner.remove(), 300);
            }
        }
    })
    .catch(err => console.error(err));
}

document.addEventListener('DOMContentLoaded', function() {

    toggleCustomDates(document.getElementById('datePresetSelect').value);

    const collapseEl = document.getElementById('alertDetailsCollapse');
    if (collapseEl) {
        collapseEl.addEventListener('show.bs.collapse', function() {
            updateAlertToggleButton(true);
        });
        collapseEl.addEventListener('hide.bs.collapse', function() {
            updateAlertToggleButton(false);
        });
    }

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
