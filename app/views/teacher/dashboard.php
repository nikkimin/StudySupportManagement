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
/** @var array $weeklyAttendanceTrend */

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
$weeklyAttendanceTrend = $weeklyAttendanceTrend ?? [];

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

<style>
/* ─── Segmented Pill Filter Controls (Modern SaaS / Capsule UI) ─── */
.dashboard-pill-filter {
    display: inline-flex !important;
    align-items: center !important;
    background: #eef2f6 !important;
    border: 1px solid rgba(0, 0, 0, 0.08) !important;
    border-radius: 50rem !important;
    padding: 3px !important;
    gap: 3px !important;
}
.dashboard-pill-filter .pill-filter-btn {
    border: none !important;
    outline: none !important;
    background: transparent !important;
    color: #475569 !important;
    font-size: 0.76rem !important;
    font-weight: 600 !important;
    padding: 4px 12px !important;
    border-radius: 50rem !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    transition: all 0.18s ease-in-out !important;
    line-height: 1.35 !important;
    min-height: 26px !important;
}
.dashboard-pill-filter .pill-filter-btn:hover {
    color: var(--primary, #16538E) !important;
    background: rgba(22, 83, 142, 0.08) !important;
}
.dashboard-pill-filter .pill-filter-btn.active {
    background: var(--primary, #16538E) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 2px 6px rgba(22, 83, 142, 0.28) !important;
}
[data-theme="dark"] .dashboard-pill-filter {
    background: #1e293b !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
}
[data-theme="dark"] .dashboard-pill-filter .pill-filter-btn {
    color: #94a3b8 !important;
}
[data-theme="dark"] .dashboard-pill-filter .pill-filter-btn:hover {
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.08) !important;
}
[data-theme="dark"] .dashboard-pill-filter .pill-filter-btn.active {
    background: var(--primary, #16538E) !important;
    color: #ffffff !important;
}
</style>

<!-- Top Compact Action Toolbar -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 no-print">
    <div class="d-flex align-items-center gap-2">
        <h4 class="fw-bolder mb-0 text-on-surface">Tổng quan</h4>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap ms-auto">
        <!-- Bộ lọc khoảng thời gian -->
        <div class="d-flex align-items-center gap-1.5 flex-wrap">
            <div class="dashboard-pill-filter shadow-xs" role="group" aria-label="Bộ lọc khoảng thời gian">
                <a href="<?= url('teacher/dashboard') ?>" class="pill-filter-btn <?= empty($preset) ? 'active' : '' ?>">Toàn khóa</a>
                <a href="<?= url('teacher/dashboard?date_preset=today') ?>" class="pill-filter-btn <?= $preset === 'today' ? 'active' : '' ?>">Hôm nay</a>
                <a href="<?= url('teacher/dashboard?date_preset=week') ?>" class="pill-filter-btn <?= $preset === 'week' ? 'active' : '' ?>">Tuần này</a>
                <a href="<?= url('teacher/dashboard?date_preset=month') ?>" class="pill-filter-btn <?= $preset === 'month' ? 'active' : '' ?>">Tháng này</a>
                <a href="<?= url('teacher/dashboard?date_preset=3months') ?>" class="pill-filter-btn <?= $preset === '3months' ? 'active' : '' ?>">3T</a>
            </div>
            <?php if (!empty($preset)): ?>
                <a href="<?= url('teacher/dashboard') ?>" class="btn btn-outline-secondary btn-sm rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;" title="Xem toàn bộ">
                    <span class="material-symbols-outlined fs-6">close</span>
                </a>
            <?php endif; ?>
        </div>

        <a href="<?= url('teacher/schedule') ?>" class="btn btn-sm btn-primary rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1 shadow-xs">
            <span class="material-symbols-outlined fs-6">calendar_month</span>
            <span>Thời khóa biểu</span>
        </a>
    </div>
</div>

<?php
$teacherPeriodLabel = match($preset ?? '') {
    'today' => '/ngày',
    'this_week', 'last_week' => '/tuần',
    'this_quarter' => '/kỳ',
    'this_year' => '/năm',
    default => '/tháng'
};
$totalAttention = count($highAbsentStudents ?? []) + count($lowGradeStudents ?? []);
$cntMissAtt = count($missingAttendanceSessions ?? []);
?>

<!-- Yêu cầu xử lý khẩn cấp từ Ban Quản trị (Admin Reminders) -->
<?php if (!empty($unreadReminders)): ?>
<div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 p-3" id="adminRemindersBanner" style="background: #FEF2F2; border-left: 4px solid #EF4444 !important;">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-danger">campaign</span>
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

<!-- ═══════════════════════════════════════════════════════════════════
     BENTO STATS CARDS (TEACHER V5 - PRIORITIZED & ACTIONABLE)
     ═══════════════════════════════════════════════════════════════════ -->
<div class="row g-3 mb-4" id="teacherUnifiedBentoRow">
    <!-- Bento 1 (Ưu tiên #1): Bài tập chờ chấm -->
    <div class="col-12 col-sm-6 col-xl-3" id="bento-teacher-grading">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('teacher/quizzes/pending-writing') ?>'" title="Bấm để mở Phòng chấm bài Writing">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Bài tập chờ chấm</span>
                    <span class="bento-value mono-num"><?= $pendingGrading ?></span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Bài tập tồn đọng</span>
                    <span class="fw-semibold text-dark"><?= (int)$performance['assignments_graded'] ?> bài đã chấm</span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= min(100, $pendingGrading * 20) ?>%"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-between gap-1 flex-wrap">
                <?php if ($pendingGrading > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-warning border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-teacher-grading', this);" title="Xổ danh sách bài chờ chấm">
                        <span class="bento-status-dot"></span><?= $pendingGrading ?> bài cần chấm <span class="action-arrow">&darr;</span>
                    </button>
                    <?php if (!empty($overdueGradingSubmissions)): ?>
                        <button type="button" class="bento-action-pill pill-action-danger border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-teacher-urgent-grading', this);" title="Xổ danh sách bài viết ưu tiên gấp">
                            <span class="bento-status-dot"></span>Ưu tiên gấp <span class="action-arrow">&darr;</span>
                        </button>
                    <?php endif; ?>
                <?php else: ?>
                    <button type="button" class="bento-action-pill pill-action-primary border-0" onclick="event.stopPropagation(); window.location.href='<?= url('teacher/quizzes/pending-writing') ?>';" title="Mở phòng chấm bài">
                        <span class="bento-status-dot"></span>Vào phòng chấm bài <span class="action-arrow">&rarr;</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bento 2 (Ưu tiên #2): Tiến độ buổi dạy -->
    <div class="col-12 col-sm-6 col-xl-3" id="bento-teacher-sessions">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('teacher/schedule') ?>'" title="Bấm để mở Thời khóa biểu giảng dạy">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Tiến độ buổi dạy</span>
                    <span class="bento-value mono-num"><?= (int)$performance['sessions_taught'] ?></span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Hoàn tất <?= $teacherPeriodLabel ?></span>
                    <span class="fw-semibold text-dark"><?= (int)$performance['sessions_taught'] ?> buổi đã dạy</span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= min(100, ((int)$performance['sessions_taught'] * 5)) ?>%"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-between gap-1 flex-wrap">
                <?php if ($cntMissAtt > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-danger border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-teacher-unrecorded', this);" title="Xổ ca dạy chưa điểm danh">
                        <span class="bento-status-dot"></span><?= $cntMissAtt ?> chưa điểm danh <span class="action-arrow">&darr;</span>
                    </button>
                <?php endif; ?>
                <?php if (!empty($missingLessonSessions)): ?>
                    <button type="button" class="bento-action-pill pill-action-warning border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-teacher-missing-lessons', this);" title="Xổ buổi dạy chưa thêm bài học">
                        <span class="bento-status-dot"></span><?= count($missingLessonSessions) ?> cần thêm bài <span class="action-arrow">&darr;</span>
                    </button>
                <?php endif; ?>
                <?php if ($cntMissAtt === 0 && empty($missingLessonSessions)): ?>
                    <button type="button" class="bento-action-pill pill-action-primary border-0" onclick="event.stopPropagation(); window.location.href='<?= url('teacher/schedule') ?>';" title="Mở thời khóa biểu giảng dạy">
                        <span class="bento-status-dot"></span>Xem thời khóa biểu <span class="action-arrow">&rarr;</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bento 3 (Ưu tiên #3): Học viên quản lý & Đường line mốc chi tiết -->
    <div class="col-12 col-sm-6 col-xl-3" id="bento-teacher-students">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('teacher/reports/attendance#highAbsentSection') ?>'" title="Bấm để mở Báo cáo Chuyên cần & Học viên">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Học viên quản lý</span>
                    <span class="bento-value mono-num"><?= number_format($totalStudents) ?></span>
                </div>
                <div class="bento-desc mb-2">Sĩ số theo dõi <?= $teacherPeriodLabel ?></div>
                <div class="d-flex justify-content-between text-muted extra-small mb-1" style="font-size: 0.72rem;">
                    <span>Chuyên cần lớp</span>
                    <span class="fw-bold" style="color: var(--dashboard-primary);"><?= $avgAttRate ?>% đều đặn</span>
                </div>
                <!-- Biểu đồ đường line có các mốc chuẩn tỷ lệ không bị giãn -->
                <?php
                $trendPoints = $weeklyAttendanceTrend ?? [];
                if (empty($trendPoints)) {
                    $trendPoints = [
                        ['week' => 'T-4', 'rate' => 95, 'total' => 0],
                        ['week' => 'T-3', 'rate' => 92, 'total' => 0],
                        ['week' => 'T-2', 'rate' => 98, 'total' => 0],
                        ['week' => 'T-1', 'rate' => 94, 'total' => 0],
                        ['week' => 'Hiện tại', 'rate' => $avgAttRate, 'total' => 0],
                    ];
                }
                $xCoords = [10, 47, 85, 122, 160];
                $svgPoints = [];
                foreach ($trendPoints as $idx => $tp) {
                    $x = $xCoords[$idx] ?? (10 + $idx * 37);
                    $r = max(50, min(100, (int)$tp['rate']));
                    $y = round(22 - (($r - 50) / 50) * 18);
                    $svgPoints[] = ['x' => $x, 'y' => $y, 'week' => $tp['week'], 'rate' => $tp['rate']];
                }
                $pathD = "M " . $svgPoints[0]['x'] . " " . $svgPoints[0]['y'];
                for ($i = 1; $i < count($svgPoints); $i++) {
                    $prev = $svgPoints[$i - 1];
                    $curr = $svgPoints[$i];
                    $cx = ($prev['x'] + $curr['x']) / 2;
                    $pathD .= " C " . $cx . " " . $prev['y'] . ", " . $cx . " " . $curr['y'] . ", " . $curr['x'] . " " . $curr['y'];
                }
                ?>
                <div class="py-1">
                    <svg viewBox="0 0 170 30" class="w-100" style="max-height: 28px; overflow: visible;">
                        <path d="<?= $pathD ?>" fill="none" stroke="var(--dashboard-primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <?php foreach ($svgPoints as $pt): ?>
                            <circle cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="3.2" fill="#ffffff" stroke="var(--dashboard-primary)" stroke-width="2" style="cursor: pointer;" data-bs-toggle="tooltip" title="<?= e($pt['week']) ?>: <?= (int)$pt['rate'] ?>% chuyên cần"/>
                        <?php endforeach; ?>
                    </svg>
                    <div class="d-flex justify-content-between text-outline extra-small mt-0.5" style="font-size: 0.65rem;">
                        <?php foreach ($trendPoints as $tp): ?>
                            <span title="<?= e($tp['week']) ?>: <?= (int)$tp['rate'] ?>% chuyên cần"><?= e(str_replace('Tuần ', 'T', $tp['week'])) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="bento-footer justify-content-start">
                <?php if ($totalAttention > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-danger border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-teacher-attention', this);" title="Xổ danh sách học viên vắng hoặc điểm kém">
                        <span class="bento-status-dot"></span><?= $totalAttention ?> cần chú ý <span class="action-arrow">&darr;</span>
                    </button>
                <?php else: ?>
                    <button type="button" class="bento-action-pill pill-action-primary border-0" onclick="event.stopPropagation(); window.location.href='<?= url('teacher/reports/attendance') ?>';" title="Mở sổ theo dõi chuyên cần học viên">
                        <span class="bento-status-dot"></span>Theo dõi học viên <span class="action-arrow">&rarr;</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bento 4 (Ưu tiên #4): Lớp phụ trách -->
    <div class="col-12 col-sm-6 col-xl-3" id="bento-teacher-classes">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('teacher/classes') ?>'" title="Bấm để xem danh sách Các lớp phụ trách">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Lớp phụ trách</span>
                    <span class="bento-value mono-num"><?= count($classes) ?></span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Đang giảng dạy <?= $teacherPeriodLabel ?></span>
                    <span class="fw-semibold text-dark"><?= count($classes) ?> lớp</span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= min(100, count($classes) * 25) ?>%"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-start">
                <?php if (!empty($todayLessons)): ?>
                    <button type="button" class="bento-action-pill pill-action-primary border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-teacher-today', this);" title="Xổ thời khóa biểu các ca dạy hôm nay">
                        <span class="bento-status-dot"></span><?= count($todayLessons) ?> ca hôm nay <span class="action-arrow">&darr;</span>
                    </button>
                <?php else: ?>
                    <button type="button" class="bento-action-pill pill-action-primary border-0" onclick="event.stopPropagation(); window.location.href='<?= url('teacher/classes') ?>';" title="Xem danh sách lớp phụ trách">
                        <span class="bento-status-dot"></span>Vào lớp phụ trách <span class="action-arrow">&rarr;</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ═══ BENTO INLINE ACTION DRAWER (NGĂN KÉO XỔ XUỐNG DƯỚI HÀNG BENTO) ═══ -->
<div id="bentoActionDrawer" class="bento-action-drawer collapse mb-4">
    <div class="drawer-card rounded-4 p-3.5 p-md-4">
        <!-- Header của Drawer -->
        <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2.5">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-5">tune</span>
                <span class="drawer-header-title" id="bentoDrawerHeading">Chi tiết xử lý nhanh</span>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 extra-small fw-bold" onclick="closeBentoDrawer()">
                <i class="fa-solid fa-xmark me-1"></i> Thu gọn
            </button>
        </div>

        <!-- Pane 1: Bài viết cần chấm -->
        <div class="drawer-pane d-none" id="drawer-teacher-grading">
            <?php if (!empty($pendingWriting)): ?>
                <div class="row g-2">
                    <?php foreach (array_slice($pendingWriting, 0, 6) as $sub): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-warning fs-5 flex-shrink-0">draw</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($sub['title'] ?? 'Bài viết') ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate"><?= e($sub['student_name'] ?? 'Học viên') ?> · Lớp: <?= e($sub['class_name'] ?? '—') ?></p>
                                </div>
                            </div>
                            <a href="<?= url('teacher/quizzes/grade-writing/' . (int)($sub['id'] ?? 0)) ?>" class="btn btn-sm btn-warning rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Chấm bài
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-end mt-2">
                    <a href="<?= url('teacher/quizzes/pending-writing') ?>" class="small fw-bold text-primary text-decoration-none">
                        Vào phòng chấm tất cả bài &rarr;
                    </a>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Tuyệt vời! Bạn đã chấm hết toàn bộ bài viết của học viên.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 2: Bài viết ưu tiên gấp -->
        <div class="drawer-pane d-none" id="drawer-teacher-urgent-grading">
            <?php if (!empty($overdueGradingSubmissions)): ?>
                <div class="row g-2">
                    <?php foreach (array_slice($overdueGradingSubmissions, 0, 6) as $sub): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2 border-danger-subtle bg-danger-subtle bg-opacity-10">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-danger fs-5 flex-shrink-0">hourglass_bottom</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-danger text-truncate small"><?= e($sub['title'] ?? 'Bài viết gấp') ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate"><?= e($sub['student_name'] ?? 'Học viên') ?> · Nộp: <?= !empty($sub['submitted_at']) ? date('d/m H:i', strtotime($sub['submitted_at'])) : '' ?></p>
                                </div>
                            </div>
                            <a href="<?= url('teacher/quizzes/grade-writing/' . (int)($sub['id'] ?? 0)) ?>" class="btn btn-sm btn-danger rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Chấm gấp
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Không có bài nộp nào bị quá hạn 48 giờ.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 3: Ca dạy chưa điểm danh -->
        <div class="drawer-pane d-none" id="drawer-teacher-unrecorded">
            <?php if (!empty($unrecordedSessions)): ?>
                <div class="row g-2">
                    <?php foreach (array_slice($unrecordedSessions, 0, 6) as $s): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-danger fs-5 flex-shrink-0">event_busy</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($s['class_name'] ?? 'Lớp') ?> - Buổi <?= (int)($s['session_number'] ?? 0) ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate">Ngày: <?= !empty($s['session_date']) ? date('d/m/Y', strtotime($s['session_date'])) : '' ?> · Ca: <?= e($s['start_time'] ?? '') ?></p>
                                </div>
                            </div>
                            <a href="<?= url('teacher/attendance/' . (int)($s['class_id'] ?? 0)) ?>" class="btn btn-sm btn-danger rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Điểm danh
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Bạn đã hoàn tất điểm danh cho toàn bộ ca học.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 4: Buổi dạy chưa thêm bài học -->
        <div class="drawer-pane d-none" id="drawer-teacher-missing-lessons">
            <?php if (!empty($missingLessonSessions)): ?>
                <div class="row g-2">
                    <?php foreach (array_slice($missingLessonSessions, 0, 6) as $ml): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-warning fs-5 flex-shrink-0">note_add</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($ml['class_name'] ?? 'Lớp') ?> - Buổi <?= (int)($ml['session_number'] ?? 0) ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate">Ngày dạy: <?= !empty($ml['session_date']) ? date('d/m/Y', strtotime($ml['session_date'])) : '' ?></p>
                                </div>
                            </div>
                            <a href="<?= url('teacher/classes/' . (int)($ml['class_id'] ?? 0)) ?>" class="btn btn-sm btn-warning rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Thêm bài
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="p-2">
                    <p class="text-muted small mb-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Các buổi dạy sắp tới đã có bài học đầy đủ. Bạn có thể chọn lớp để cập nhật thêm tài liệu mới:</p>
                    <a href="<?= url('teacher/classes') ?>" class="btn btn-sm btn-primary rounded-pill px-3 py-1.5 fw-bold">
                        Quản lý bài học các lớp &rarr;
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pane 5: Học viên cần chú ý -->
        <div class="drawer-pane d-none" id="drawer-teacher-attention">
            <?php 
            $attnList = array_merge($highAbsentStudents, $lowGradeStudents);
            if (!empty($attnList)): 
            ?>
                <div class="row g-2">
                    <?php foreach (array_slice($attnList, 0, 6) as $st): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-danger fs-5 flex-shrink-0">person_alert</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($st['full_name'] ?? $st['name'] ?? 'Học viên') ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate">Lớp: <?= e($st['class_name'] ?? '—') ?> · <?= e($st['reason'] ?? 'Vắng/điểm thấp') ?></p>
                                </div>
                            </div>
                            <a href="<?= url('teacher/reports/attendance#highAbsentSection') ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Chi tiết
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Tất cả học viên đang duy trì chuyên cần và học lực tốt.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 6: Lịch dạy hôm nay -->
        <div class="drawer-pane d-none" id="drawer-teacher-today">
            <?php if (!empty($todayLessons)): ?>
                <div class="row g-2">
                    <?php foreach ($todayLessons as $tl): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-primary fs-5 flex-shrink-0">schedule</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($tl['class_name'] ?? 'Lớp') ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate">Ca: <?= e($tl['start_time'] ?? '') ?> - <?= e($tl['end_time'] ?? '') ?> · Phòng: <?= e($tl['room'] ?? 'Online') ?></p>
                                </div>
                            </div>
                            <a href="<?= url('teacher/schedule') ?>" class="btn btn-sm btn-primary rounded-pill px-2.5 py-1 extra-small fw-bold flex-shrink-0">
                                Vào lớp
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-calendar-check text-success me-1"></i> Hôm nay bạn không có ca giảng dạy nào trên lịch.</p>
            <?php endif; ?>
        </div>
    </div>
</div>





<!-- ═══════════════════════════════════════════════════════════════════
     TIER 4: 2 BIỂU ĐỒ (CHUYÊN CẦN & TỶ LỆ HOÀN THÀNH BÀI TẬP) CÓ BỘ LỌC THỜI GIAN
     ═══════════════════════════════════════════════════════════════════ -->
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <span class="material-symbols-outlined text-primary fs-5">insights</span>
        <h2 class="fs-6 fw-bold mb-0 text-on-surface text-uppercase" style="letter-spacing: 0.05em;">Chỉ số Học vụ Lớp Học</h2>
        <span class="badge bg-surface-container-high text-outline rounded-pill px-2.5 py-1 extra-small fw-bold">
            Kỳ: <?= match($preset ?? '') { 'today' => 'Hôm nay', 'week' => 'Tuần này', 'month' => 'Tháng này', '3months' => '3 tháng qua', '6months' => '6 tháng qua', default => 'Toàn khóa' } ?>
        </span>
    </div>
    <!-- Quick Time Filter Strip cho Biểu đồ dưới Bento -->
    <div class="d-flex align-items-center gap-2">
        <span class="text-muted extra-small d-none d-sm-inline fw-semibold">Khoảng thời gian:</span>
        <div class="dashboard-pill-filter shadow-xs" role="group" aria-label="Khoảng thời gian biểu đồ">
            <a href="<?= url('teacher/dashboard') ?>" class="pill-filter-btn <?= empty($preset) ? 'active' : '' ?>">Toàn khóa</a>
            <a href="<?= url('teacher/dashboard?date_preset=week') ?>" class="pill-filter-btn <?= $preset === 'week' ? 'active' : '' ?>">Tuần</a>
            <a href="<?= url('teacher/dashboard?date_preset=month') ?>" class="pill-filter-btn <?= $preset === 'month' ? 'active' : '' ?>">1T</a>
            <a href="<?= url('teacher/dashboard?date_preset=3months') ?>" class="pill-filter-btn <?= $preset === '3months' ? 'active' : '' ?>">3T</a>
            <a href="<?= url('teacher/dashboard?date_preset=6months') ?>" class="pill-filter-btn <?= $preset === '6months' ? 'active' : '' ?>">6T</a>
        </div>
    </div>
</div>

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
                    <p class="small mb-0 text-outline">Chưa có bài nộp nào được ghi nhận trong các lớp cho khoảng thời gian này.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════
     5. KHO BÀI TẬP & ĐỀ THI (3 KỸ NĂNG: WRITING, READING, LISTENING)
     ═══════════════════════════════════════════════════════════════════ -->
<div class="card-custom border-0 shadow-sm rounded-4 p-4 mb-4" style="background: var(--surface-container-lowest);">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fs-5 fw-bolder mb-1 text-on-surface d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-4">assignment</span>
                Kho Bài tập &amp; Đề thi 3 Kỹ năng
            </h2>
            <p class="text-outline small mb-0">Quản lý bài kiểm tra và luyện tập chuyên sâu theo 3 kỹ năng cốt lõi.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= url('teacher/quizzes/create') ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold small d-inline-flex align-items-center gap-1 shadow-sm">
                <span class="material-symbols-outlined fs-6">add</span>
                <span>Tạo đề mới</span>
            </a>
            <a href="<?= url('teacher/quizzes') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold small d-inline-flex align-items-center gap-1">
                <span>Quản lý tất cả</span>
                <span class="material-symbols-outlined fs-6">arrow_forward</span>
            </a>
        </div>
    </div>

    <!-- 3 Thẻ Kỹ năng Liệt kê rõ ràng -->
    <?php 
        $tListening = (int)($quizStats['skills']['listening'] ?? 0);
        $tReading   = (int)($quizStats['skills']['reading'] ?? 0);
        $tWriting   = (int)($quizStats['skills']['writing'] ?? 0);
        $tTotalSkill = $tListening + $tReading + $tWriting;
        $tListPct = $tTotalSkill > 0 ? round(($tListening / $tTotalSkill) * 100) : 0;
        $tReadPct = $tTotalSkill > 0 ? round(($tReading / $tTotalSkill) * 100) : 0;
        $tWritPct = $tTotalSkill > 0 ? (100 - $tListPct - $tReadPct) : 0;
    ?>
    <div class="row g-3 mb-4">
        <!-- Kỹ năng Viết -->
        <div class="col-12 col-md-4">
            <a href="<?= url('teacher/quizzes?skill_type=writing') ?>" class="text-decoration-none text-body d-block h-100">
                <div class="p-3.5 rounded-4 border h-100 hover-elevate transition-all clickable-interactive" style="background: var(--surface-container-low); border-color: rgba(217, 119, 6, 0.25) !important;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle d-flex align-items-center justify-content-center p-2" style="background: rgba(217, 119, 6, 0.12); color: #d97706;">
                                <span class="material-symbols-outlined fs-5">draw</span>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Kỹ năng Viết</h6>
                                <span class="text-outline extra-small">IELTS Writing Task 1 &amp; 2</span>
                            </div>
                        </div>
                        <span class="badge rounded-pill fw-extrabold px-2.5 py-1" style="background: rgba(217, 119, 6, 0.15); color: #b45309; font-size: 0.75rem;">
                            Writing
                        </span>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between mt-3">
                        <div>
                            <span class="h3 fw-extrabold mb-0 text-dark"><?= $tWriting ?></span>
                            <span class="text-outline small ms-1">đề bài</span>
                        </div>
                        <span class="small fw-bold text-primary d-flex align-items-center gap-0.5">
                            Xem đề <span class="material-symbols-outlined fs-6">chevron_right</span>
                        </span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Kỹ năng Đọc -->
        <div class="col-12 col-md-4">
            <a href="<?= url('teacher/quizzes?skill_type=reading') ?>" class="text-decoration-none text-body d-block h-100">
                <div class="p-3.5 rounded-4 border h-100 hover-elevate transition-all clickable-interactive" style="background: var(--surface-container-low); border-color: rgba(5, 150, 105, 0.25) !important;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle d-flex align-items-center justify-content-center p-2" style="background: rgba(5, 150, 105, 0.12); color: #059669;">
                                <span class="material-symbols-outlined fs-5">menu_book</span>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Kỹ năng Đọc</h6>
                                <span class="text-outline extra-small">IELTS Reading Passages</span>
                            </div>
                        </div>
                        <span class="badge rounded-pill fw-extrabold px-2.5 py-1" style="background: rgba(5, 150, 105, 0.15); color: #047857; font-size: 0.75rem;">
                            Reading
                        </span>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between mt-3">
                        <div>
                            <span class="h3 fw-extrabold mb-0 text-dark"><?= $tReading ?></span>
                            <span class="text-outline small ms-1">đề bài</span>
                        </div>
                        <span class="small fw-bold text-primary d-flex align-items-center gap-0.5">
                            Xem đề <span class="material-symbols-outlined fs-6">chevron_right</span>
                        </span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Kỹ năng Nghe -->
        <div class="col-12 col-md-4">
            <a href="<?= url('teacher/quizzes?skill_type=listening') ?>" class="text-decoration-none text-body d-block h-100">
                <div class="p-3.5 rounded-4 border h-100 hover-elevate transition-all clickable-interactive" style="background: var(--surface-container-low); border-color: rgba(22, 83, 142, 0.25) !important;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle d-flex align-items-center justify-content-center p-2" style="background: rgba(22, 83, 142, 0.12); color: #16538e;">
                                <span class="material-symbols-outlined fs-5">headphones</span>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Kỹ năng Nghe</h6>
                                <span class="text-outline extra-small">IELTS Audio Sections</span>
                            </div>
                        </div>
                        <span class="badge rounded-pill fw-extrabold px-2.5 py-1" style="background: rgba(22, 83, 142, 0.15); color: #16538e; font-size: 0.75rem;">
                            Listening
                        </span>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between mt-3">
                        <div>
                            <span class="h3 fw-extrabold mb-0 text-dark"><?= $tListening ?></span>
                            <span class="text-outline small ms-1">đề bài</span>
                        </div>
                        <span class="small fw-bold text-primary d-flex align-items-center gap-0.5">
                            Xem đề <span class="material-symbols-outlined fs-6">chevron_right</span>
                        </span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Thống kê tổng quan & Tỷ lệ phân bổ kỹ năng -->
    <div class="p-3 rounded-3" style="background: var(--surface-container-low);">
        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="small fw-bold text-outline">Kho đề:</span>
                <span class="badge rounded-pill px-2.5 py-1 border bg-white text-dark small">Tổng đề: <strong><?= number_format($quizStats['total'] ?? 0) ?></strong></span>
                <span class="badge rounded-pill px-2.5 py-1 border border-success-subtle bg-success-subtle text-success small">Đang mở: <strong><?= number_format($quizStats['active'] ?? 0) ?></strong></span>
                <span class="badge rounded-pill px-2.5 py-1 border bg-white text-secondary small">Tạm ẩn: <strong><?= number_format($quizStats['hidden'] ?? 0) ?></strong></span>
                <span class="badge rounded-pill px-2.5 py-1 border border-info-subtle bg-info-subtle text-info-emphasis small">Tổng câu hỏi: <strong><?= number_format($quizStats['questions'] ?? 0) ?></strong></span>
            </div>
            <div class="d-flex align-items-center gap-3 small">
                <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-warning rounded-circle p-1"></span> Viết: <strong><?= $tWriting ?></strong> • <?= $tWritPct ?>%</span>
                <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-success rounded-circle p-1"></span> Đọc: <strong><?= $tReading ?></strong> • <?= $tReadPct ?>%</span>
                <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-primary rounded-circle p-1"></span> Nghe: <strong><?= $tListening ?></strong> • <?= $tListPct ?>%</span>
            </div>
        </div>
        <div class="progress" style="height: 8px; border-radius: 6px;">
            <div class="progress-bar bg-warning" role="progressbar" style="width: <?= $tWritPct ?>%" title="Writing: <?= $tWritPct ?>%"></div>
            <div class="progress-bar bg-success" role="progressbar" style="width: <?= $tReadPct ?>%" title="Reading: <?= $tReadPct ?>%"></div>
            <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $tListPct ?>%" title="Listening: <?= $tListPct ?>%"></div>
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

    // Kích hoạt tooltips cho các điểm mốc trên biểu đồ đường line
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
            new bootstrap.Tooltip(el);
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
