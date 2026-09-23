<?php
$statusLabel = ['active' => 'Đang mở', 'inactive' => 'Tạm đóng', 'completed' => 'Hoàn thành', 'pending' => 'Chờ mở'];
$statusColor = [
    'active'    => ['dot' => '#2E7D32', 'txt' => '#2E7D32', 'bg' => '#E8F5E9'],
    'inactive'  => ['dot' => '#E65100', 'txt' => '#E65100', 'bg' => '#FFF3E0'],
    'completed' => ['dot' => '#1565C0', 'txt' => '#1565C0', 'bg' => '#E3F2FD'],
    'pending'   => ['dot' => '#6A1B9A', 'txt' => '#6A1B9A', 'bg' => '#F3E5F5'],
];
$sessionStatusLabel = ['upcoming' => 'Sắp dạy', 'taught' => 'Đã dạy', 'cancelled' => 'Đã hủy'];
$sessionStatusStyle = [
    'upcoming'  => ['#E3F2FD', '#1565C0'],
    'taught'    => ['var(--secondary-container)', 'var(--on-secondary-container)'],
    'cancelled' => ['var(--error-container)', '#93000a'],
];
$enrollColors = [
    'active'    => ['bg' => '#E8F5E9', 'txt' => '#2E7D32'],
    'pending'   => ['bg' => '#FFF8E1', 'txt' => '#F57F17'],
    'cancelled' => ['bg' => '#FFEBEE', 'txt' => '#C62828'],
];

$st  = $class['status'] ?? 'active';
$sc  = $statusColor[$st] ?? $statusColor['active'];
$studentCount = count($students ?? []);
$maxStudents  = (int) ($class['max_students'] ?? 30);
$pctFull      = $maxStudents > 0 ? min(100, round($studentCount / $maxStudents * 100)) : 0;

$lessons              = $lessons ?? [];
$materials            = $materials ?? [];
$quizzes              = $quizzes ?? [];
$assignments          = $assignments ?? [];
$courseDuration       = (int)($courseDuration ?? 0);
$activeSessionsCount  = (int)($activeSessionsCount ?? count($lessons));
$isDurationExceeded   = ($courseDuration > 0 && $activeSessionsCount >= $courseDuration);
?>

<style>
/* ─── Modern Tabs & Layout Polish ─── */
.lesson-nav-pills .nav-link {
    border: none;
    background: transparent;
    color: var(--outline);
    font-size: 0.85rem;
    font-weight: 700;
    padding: 8px 18px;
    border-radius: 50px;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
.lesson-nav-pills .nav-link:hover {
    background: rgba(22, 83, 142, 0.08);
    color: var(--primary);
}
.lesson-nav-pills .nav-link.active {
    background: var(--primary) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(22, 83, 142, 0.25);
}

.session-list-item {
    cursor: pointer;
    border-left: 3px solid transparent !important;
    transition: background-color 0.18s ease, border-color 0.18s ease;
}
.session-list-item:hover {
    background: rgba(22, 83, 142, 0.04) !important;
}
.session-list-item.active-session {
    background: rgba(22, 83, 142, 0.08) !important;
    border-left: 3px solid var(--primary) !important;
}

.subtab-btn {
    font-size: 0.82rem;
    font-weight: 700;
    padding: 8px 18px;
    border-radius: 10px 10px 0 0;
    border: 1.5px solid transparent;
    border-bottom: none;
    color: var(--outline);
    background: transparent;
    transition: all 0.15s ease;
    margin-bottom: -1px;
}
.subtab-btn:hover {
    color: var(--on-surface-variant);
    background: rgba(22, 83, 142, 0.04);
}
.subtab-btn.active {
    color: var(--primary) !important;
    background: #ffffff !important;
    border-color: var(--outline-variant) !important;
    border-bottom: 2px solid #ffffff !important;
    box-shadow: 0 -2px 6px rgba(0, 0, 0, 0.02);
}

.hover-row { transition: background-color .15s; }
.hover-row:hover { background-color: rgba(242,245,227,0.5)!important; }

.gantt-timeline {
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.gantt-row {
    display: grid;
    grid-template-columns: 150px minmax(0, 1fr);
    gap: 12px;
    align-items: center;
}
.gantt-meta {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.gantt-track {
    position: relative;
    height: 28px;
    border-radius: 999px;
    background: linear-gradient(90deg, rgba(22, 83, 142, 0.06), rgba(22, 83, 142, 0.02));
    border: 1px solid var(--outline-variant);
    overflow: hidden;
}
.gantt-bar {
    position: absolute;
    inset: 4px auto 4px 4px;
    min-width: 54px;
    border-radius: 999px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 0.72rem;
    font-weight: 700;
    box-shadow: inset 0 0 0 1px rgba(255,255,255,0.3);
}
.gantt-bar.taught { background: linear-gradient(90deg, #2e7d32, #4caf50); }
.gantt-bar.today { background: linear-gradient(90deg, #f9a825, #fdd835); color: #3f2d00; }
.gantt-bar.upcoming { background: linear-gradient(90deg, #1565c0, #42a5f5); }
.gantt-bar.cancelled { background: linear-gradient(90deg, #d32f2f, #ef5350); }
.gantt-bar.makeup { background: linear-gradient(90deg, #7b1fa2, #ab47bc); }
@media (max-width: 767.98px) {
    .gantt-row { grid-template-columns: 1fr; }
    .gantt-track { height: 24px; }
}
</style>

<!-- Breadcrumb + Header -->
<div class="d-flex justify-content-between align-items-center gap-3 mb-4 flex-wrap">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h2 class="fw-bolder text-primary-custom mb-0" style="font-size:1.8rem;letter-spacing:-0.5px;">
                    <?= e($class['name']) ?>
                </h2>
                <span class="badge rounded-pill fw-bold border"
                      style="background:<?= $sc['bg'] ?>;color:<?= $sc['txt'] ?>;border-color:<?= $sc['dot'] ?>20;font-size:0.75rem;padding:5px 14px;">
                    <span class="rounded-circle d-inline-block me-1" style="width:7px;height:7px;background:<?= $sc['dot'] ?>;"></span>
                    <?= $statusLabel[$st] ?? $st ?>
                </span>
                <?php if ($isDurationExceeded): ?>
                    <span class="badge rounded-pill fw-bold" style="background:#FFF3E0;color:#E65100;font-size:0.72rem;padding:5px 12px;border:1px solid #FFE0B2;">
                        <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">info</span>
                        Đã đủ thời lượng: <?= $activeSessionsCount ?>/<?= $courseDuration ?> buổi
                    </span>
                <?php endif; ?>
            </div>
            <p class="text-on-surface-variant fw-medium mb-0 mt-1" style="font-size:0.88rem;">
                <?= e($class['course_name'] ?? 'Chưa rõ khóa học') ?>
                <?php if ($courseDuration > 0): ?>
                · Chuẩn khóa học: <span class="fw-bold text-primary"><?= $courseDuration ?> buổi</span>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-2 fw-bold d-flex align-items-center gap-1"
                id="btn-toggle-info" onclick="toggleInfoColumn()">
            <span class="material-symbols-outlined fs-6" id="toggle-info-icon">info</span>
            <span id="toggle-info-text">Xem thông tin lớp</span>
        </button>

        <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
        <a href="<?= url('admin/classes/edit/' . $class['id']) ?>"
           class="btn btn-sm px-3 py-2 fw-bold rounded-pill d-flex align-items-center gap-2 shadow-sm"
           style="background:var(--surface-container-high);color:var(--on-surface);border:none;">
            <span class="material-symbols-outlined fs-6">edit</span> Sửa lớp
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4">

    <!-- CỘT TRÁI: Thông tin lớp (Mặc định ẩn hoặc toggle được) -->
    <div class="col-12 col-lg-4" id="class-info-col" style="display: none;">
        <!-- Thông tin nhanh -->
        <div class="card-custom p-4 mb-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">
                Thông tin lớp
            </h6>

            <div class="rounded-4 overflow-hidden mb-3 shadow-sm" style="height: 160px; background: var(--surface-container-high);">
                <img src="<?= class_image($class['image'] ?? null) ?>" alt="<?= e($class['name']) ?>" class="w-100 h-100 object-fit-cover">
            </div>

            <div class="d-flex flex-column gap-3">
                <!-- Giáo viên -->
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:36px;height:36px;background:var(--primary-container);flex-shrink:0;">
                        <span class="material-symbols-outlined" style="font-size:1rem;color:var(--primary);">person</span>
                    </div>
                    <div>
                        <p class="mb-0 text-outline fw-medium" style="font-size:0.75rem;">Giáo viên</p>
                        <p class="mb-0 fw-bolder" style="font-size:0.9rem;">
                            <?= !empty($class['teacher_name']) ? e($class['teacher_name']) : '<span class="text-outline fw-normal">Chưa phân công</span>' ?>
                        </p>
                        <?php if (!empty($class['teacher_phone'])): ?>
                        <p class="mb-0 text-outline" style="font-size:0.78rem;"><?= e($class['teacher_phone']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <hr class="my-0" style="border-color:var(--outline-variant);opacity:0.5;">

                <!-- Phòng học -->
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:36px;height:36px;background:var(--primary-container);flex-shrink:0;">
                        <span class="material-symbols-outlined" style="font-size:1rem;color:var(--primary);">meeting_room</span>
                    </div>
                    <div>
                        <p class="mb-0 text-outline fw-medium" style="font-size:0.75rem;">Phòng học</p>
                        <p class="mb-0 fw-bolder" style="font-size:0.9rem;">
                            <?= !empty($class['room']) ? e($class['room']) : '<span class="text-outline fw-normal">Chưa xếp phòng</span>' ?>
                        </p>
                    </div>
                </div>

                <hr class="my-0" style="border-color:var(--outline-variant);opacity:0.5;">

                <!-- Lịch học -->
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:36px;height:36px;background:var(--primary-container);flex-shrink:0;">
                        <span class="material-symbols-outlined" style="font-size:1rem;color:var(--primary);">calendar_month</span>
                    </div>
                    <div>
                        <p class="mb-0 text-outline fw-medium" style="font-size:0.75rem;">Lịch học</p>
                        <p class="mb-0 fw-bolder" style="font-size:0.9rem;">
                            <?= !empty($class['schedule']) ? e($class['schedule']) : '<span class="text-outline fw-normal">Chưa có lịch</span>' ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tiến độ buổi học -->
            <?php
            $totSess = $class['total_sessions'] ?? count($lessons);
            $tauSess = $class['taught_sessions'] ?? 0;
            $progPct = $totSess > 0 ? min(100, round($tauSess / $totSess * 100)) : 0;
            ?>
            <div class="mt-4 pt-3 border-top" style="border-color:var(--outline-variant);opacity:0.9;">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-bold" style="font-size:0.72rem;color:var(--outline);">Tiến độ đã dạy</span>
                    <span class="fw-bold" style="font-size:0.72rem;color:var(--primary);"><?= $progPct ?>% (<?= $tauSess ?>/<?= $totSess ?> buổi)</span>
                </div>
                <div class="rounded-pill overflow-hidden" style="height:6px;background:var(--surface-container);">
                    <div style="width:<?= $progPct ?>%;height:100%;background:var(--primary);border-radius:999px;"></div>
                </div>
            </div>
        </div>

        <!-- Sĩ số -->
        <div class="card-custom p-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">
                Sĩ số
            </h6>
            <div class="d-flex align-items-end gap-2 mb-2">
                <span class="fw-bolder" style="font-size:2rem;line-height:1;color:var(--primary);"><?= $studentCount ?></span>
                <span class="text-outline fw-medium pb-1" style="font-size:0.9rem;">/ <?= $maxStudents ?> học viên</span>
            </div>
            <div class="progress mb-2" style="height:8px;border-radius:2px;background:var(--surface-container-high);">
                <div class="progress-bar" style="width:<?= $pctFull ?>%;background:<?= $pctFull >= 90 ? '#E65100' : 'var(--primary)' ?>;border-radius:2px;transition:width .5s;"></div>
            </div>
            <p class="mb-0 fw-medium" style="font-size:0.78rem;color:<?= $pctFull >= 90 ? '#E65100' : 'var(--on-surface-variant)' ?>;">
                <?php if ($pctFull >= 100): ?>
                    <span class="material-symbols-outlined align-middle" style="font-size:0.9rem;">warning</span> Lớp đã đầy
                <?php elseif ($pctFull >= 90): ?>
                    <span class="material-symbols-outlined align-middle" style="font-size:0.9rem;">warning</span> Gần đủ sĩ số
                <?php else: ?>
                    Còn <?= $maxStudents - $studentCount ?> chỗ trống
                <?php endif; ?>
            </p>
        </div>
    </div>

    <!-- CỘT PHẢI: 5 Tabs quản lý -->
    <div class="col-12 col-lg-12" id="class-content-col">

        <!-- Tab nav -->
        <ul class="nav nav-pills lesson-nav-pills mb-3 gap-2 p-1 rounded-pill bg-light d-inline-flex border" id="classTab">
            <li class="nav-item">
                <button class="nav-link active fw-bold rounded-pill px-4"
                        id="btn-tab-sessions"
                        onclick="showMainTab('sessions', this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">calendar_month</span>
                    Lịch học & Buổi học
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold rounded-pill px-4"
                        id="btn-tab-gantt"
                        onclick="showMainTab('gantt', this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">timeline</span>
                    Lộ trình học tập
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold rounded-pill px-4"
                        id="btn-tab-students"
                        onclick="showMainTab('students', this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">group</span>
                    Học viên <span class="badge bg-secondary rounded-pill ms-1"><?= $studentCount ?></span>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold rounded-pill px-4"
                        id="btn-tab-assignments"
                        onclick="showMainTab('assignments', this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">assignment</span>
                    Bài tập <span class="badge bg-secondary rounded-pill ms-1"><?= count($assignments) ?></span>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold rounded-pill px-4"
                        id="btn-tab-quizzes"
                        onclick="showMainTab('quizzes', this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">quiz</span>
                    Đề thi <span class="badge bg-secondary rounded-pill ms-1"><?= count($quizzes) ?></span>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold rounded-pill px-4"
                        id="btn-tab-materials"
                        onclick="showMainTab('materials', this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">folder</span>
                    Tài liệu <span class="badge bg-secondary rounded-pill ms-1"><?= count($materials) ?></span>
                </button>
            </li>
        </ul>

        <!-- ════════════════════════════════════════════════════════════
             TAB 1: LỊCH HỌC & BUỔI HỌC (SPLIT-PANE)
             ════════════════════════════════════════════════════════════ -->
        <div id="tab-sessions" class="card-custom p-0 overflow-hidden border-0">
            <?php if (!empty($lessons)): ?>
            <div class="row g-0">
                <!-- Cột trái: Danh sách buổi học -->
                <div class="col-12 col-md-4 border-end" style="max-height: 640px; overflow-y: auto; border-color: var(--outline-variant)!important;">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light" style="border-color: var(--outline-variant)!important;">
                        <span class="fw-bold small text-muted text-uppercase" style="letter-spacing: 0.5px;">Danh sách buổi học</span>
                        <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-2.5 py-1 fw-bold d-flex align-items-center gap-1"
                                style="font-size: 0.75rem;" data-bs-toggle="modal" data-bs-target="#addSessionModal">
                            <span class="material-symbols-outlined" style="font-size: 0.9rem;">add</span>
                            Thêm buổi bù
                        </button>
                        <?php endif; ?>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php foreach ($lessons as $i => $l):
                            $rawStatus = !empty($l['lesson_status']) ? $l['lesson_status'] : ($l['session_status'] ?? 'upcoming');
                            $lst = ($rawStatus === 'completed') ? 'taught' : $rawStatus;
                            if (!in_array($lst, ['upcoming', 'taught', 'cancelled'])) {
                                $lst = 'upcoming';
                            }
                            [$lsBg, $lsClr] = $sessionStatusStyle[$lst] ?? $sessionStatusStyle['upcoming'];
                            
                            $displayTitle = !empty($l['lesson_title']) ? $l['lesson_title'] : (!empty($l['title']) ? $l['title'] : '');
                            $hasRealLesson = ClassSessionModel::hasValidLesson($displayTitle, $l['lesson_content'] ?? '');
                            $sessionDate = !empty($l['session_date']) ? $l['session_date'] : ($l['lesson_date'] ?? '');
                            $orderNum = $l['order_num'] ?? ($i + 1);
                        ?>
                            <button type="button" 
                                    class="list-group-item list-group-item-action border-0 px-3 py-3 d-flex align-items-center gap-3 session-list-item"
                                    id="session-item-<?= $l['id'] ?>"
                                    onclick="selectSession(<?= $l['id'] ?>)"
                                    style="border-bottom: 1px solid var(--surface-container-high)!important; transition: all 0.2s;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-black text-white flex-shrink-0"
                                     id="sidebar-circle-<?= $l['id'] ?>"
                                     style="width:28px;height:28px;font-size:0.7rem;background:<?= $lst === 'taught' ? 'var(--primary)' : ($lst === 'cancelled' ? '#c62828' : 'var(--outline)') ?>;">
                                    <?= $orderNum ?>
                                </div>
                                <div class="flex-grow-1 text-start overflow-hidden">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-bold text-truncate" style="font-size:0.82rem; color: var(--on-surface);">
                                            Buổi <?= $orderNum ?><span id="sidebar-title-<?= $l['id'] ?>"><?= $hasRealLesson ? (': ' . e($displayTitle)) : '' ?></span>
                                        </span>
                                    </div>
                                    <div class="text-outline" style="font-size:0.72rem;">
                                        <?= !empty($sessionDate) ? formatDate($sessionDate) : 'Chưa xếp ngày' ?>
                                        <?= !empty($l['start_time']) ? '· ' . substr($l['start_time'], 0, 5) : '' ?>
                                    </div>
                                </div>
                                <span class="badge rounded-pill flex-shrink-0" id="sidebar-badge-<?= $l['id'] ?>" style="background:<?= $lsBg ?>; color:<?= $lsClr ?>; font-size:0.6rem; padding:4px 8px;">
                                    <?= $sessionStatusLabel[$lst] ?? $lst ?>
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Cột phải: Giao diện chi tiết buổi học -->
                <div class="col-12 col-md-8 d-flex flex-column bg-white">
                    <?php 
                    $currentSubTab = $_GET['subtab'] ?? 'attendance';
                    if (!in_array($currentSubTab, ['attendance', 'lesson'])) {
                        $currentSubTab = 'attendance';
                    }
                    foreach ($lessons as $i => $l):
                        $rawStatus = !empty($l['lesson_status']) ? $l['lesson_status'] : ($l['session_status'] ?? 'upcoming');
                        $lst = ($rawStatus === 'completed') ? 'taught' : $rawStatus;
                        if (!in_array($lst, ['upcoming', 'taught', 'cancelled'])) {
                            $lst = 'upcoming';
                        }
                        [$lsBg, $lsClr] = $sessionStatusStyle[$lst] ?? $sessionStatusStyle['upcoming'];
                        $curLessonRecords = $attendanceMap[(int)($l['lesson_id'] ?? 0)] ?? [];
                        $displayTitle = !empty($l['lesson_title']) ? $l['lesson_title'] : (!empty($l['title']) ? $l['title'] : '');
                        $hasRealLesson = ClassSessionModel::hasValidLesson($displayTitle, $l['lesson_content'] ?? '');
                        $sessionDate = !empty($l['session_date']) ? $l['session_date'] : ($l['lesson_date'] ?? '');
                        $startTime   = $l['start_time'] ?? '';
                        $endTime     = $l['end_time'] ?? '';
                        $orderNum    = $l['order_num'] ?? ($i + 1);
                    ?>
                        <div class="lesson-pane p-4" id="lesson-pane-<?= $l['id'] ?>" style="display: none; height: 100%; overflow-y: auto;">
                            <!-- Header buổi học -->
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3 pb-3 border-bottom" style="border-color: var(--outline-variant)!important;">
                                <div>
                                    <h5 class="fw-bolder mb-1">Buổi <?= $orderNum ?><span id="pane-title-<?= $l['id'] ?>"><?= $hasRealLesson ? (': ' . e($displayTitle)) : '' ?></span></h5>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="text-outline small">
                                            <?= !empty($sessionDate) ? formatDate($sessionDate) : 'Chưa xếp ngày' ?>
                                            <?= !empty($startTime) ? ' (' . substr($startTime, 0, 5) . (!empty($endTime) ? ' - ' . substr($endTime, 0, 5) : '') . ')' : '' ?>
                                        </span>
                                        <span class="text-outline small">·</span>
                                        <span class="badge rounded-pill fw-bold" style="background:<?= $lsBg ?>;color:<?= $lsClr ?>;font-size:0.68rem;padding:4px 10px;">
                                            <?= $sessionStatusLabel[$lst] ?? $lst ?>
                                        </span>
                                        <?php if (!empty($l['is_makeup'])): ?>
                                            <span class="badge bg-info text-white rounded-pill small d-flex align-items-center gap-1" title="Buổi học bù">
                                                <span class="material-symbols-outlined" style="font-size:14px">sync</span> Học bù
                                            </span>
                                        <?php endif; ?>
                                        <?php if (!empty($l['session_note'])): ?>
                                            <span class="badge bg-light text-secondary rounded-pill border small" title="<?= e($l['session_note']) ?>">
                                                <?= e($l['session_note']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Nút tác vụ Admin -->
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                                        <?php if ($lst === 'cancelled'): ?>
                                            <!-- Nút khôi phục buổi học -->
                                            <form action="<?= url('admin/classes/' . $class['id'] . '/sessions/' . $l['id'] . '/restore') ?>" method="POST" onsubmit="return confirm('Bạn có chắc muốn khôi phục lại buổi học này? Trạng thái sẽ được hệ thống tính tự động theo lịch.');">
                                                <?= csrfField() ?>
                                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1 shadow-sm" style="font-size:0.75rem;">
                                                    <span class="material-symbols-outlined" style="font-size:0.95rem;">restore</span>
                                                    Khôi phục ca học
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <!-- Nút hủy buổi học -->
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1"
                                                    style="font-size:0.75rem;"
                                                    onclick="openCancelSessionModal(<?= $l['id'] ?>, '<?= $orderNum ?>', '<?= date('d/m/Y', strtotime($sessionDate)) ?>')">
                                                <span class="material-symbols-outlined" style="font-size:0.95rem;">cancel</span>
                                                Hủy ca học
                                            </button>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if ($lst === 'cancelled'): ?>
                                <div class="alert alert-danger py-2 px-3 mb-3 d-flex align-items-start gap-2" style="font-size: 0.8rem; border-radius: 8px;">
                                    <span class="material-symbols-outlined mt-1" style="font-size: 1.1rem;">info</span>
                                    <div>
                                        <strong>Buổi học này đã bị Admin hủy.</strong>
                                        <?= !empty($l['session_note']) ? ' Lý do: ' . e($l['session_note']) : '' ?>
                                        <?php if (!empty($l['makeup_plan'])): ?>
                                            <div class="mt-1 text-success fw-bold d-flex align-items-center gap-1">
                                                <span class="material-symbols-outlined" style="font-size: 1rem;">check_circle</span> Đã xếp lịch học bù
                                            </div>
                                        <?php else: ?>
                                            <div class="mt-1 text-warning fw-bold d-flex align-items-center gap-1" style="color: #d97706 !important;">
                                                <span class="material-symbols-outlined" style="font-size: 1rem;">warning</span> Chưa xếp lịch học bù
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Sub-tabs navigation -->
                            <ul class="nav nav-tabs mb-4 border-bottom" role="tablist" style="border-color: var(--outline-variant) !important; gap: 4px;">
                                <li class="nav-item">
                                    <button class="subtab-btn subtab-btn-<?= $l['id'] ?> <?= $currentSubTab === 'attendance' ? 'active' : '' ?>" 
                                            onclick="showSubTab(<?= $l['id'] ?>, 'attendance', this)"
                                            data-tab="attendance">
                                        <i class="fa-solid fa-clipboard-user me-1 text-primary"></i>Điểm danh
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="subtab-btn subtab-btn-<?= $l['id'] ?> <?= $currentSubTab === 'lesson' ? 'active' : '' ?>" 
                                            onclick="showSubTab(<?= $l['id'] ?>, 'lesson', this)"
                                            data-tab="lesson">
                                        <i class="fa-solid fa-book-open me-1 text-primary"></i>Nội dung bài học
                                    </button>
                                </li>
                            </ul>

                            <!-- SUBTAB 1: Điểm danh -->
                            <div id="subtab-attendance-<?= $l['id'] ?>" class="subtab-content-<?= $l['id'] ?>" <?= $currentSubTab === 'attendance' ? '' : 'style="display: none;"' ?>>
                                <?php if (!empty($students)): 
                                    $totStudents = count($students);
                                    $presentCnt  = 0;
                                    $lateCnt     = 0;
                                    $absentCnt   = 0;
                                    $unrecCnt    = 0;
                                    foreach ($students as $stItem) {
                                        $stStatus = $curLessonRecords[$stItem['id']]['status'] ?? null;
                                        if ($stStatus === 'present') $presentCnt++;
                                        elseif ($stStatus === 'late') $lateCnt++;
                                        elseif ($stStatus === 'absent') $absentCnt++;
                                        else $unrecCnt++;
                                    }
                                    $attRate = $totStudents > 0 ? round(($presentCnt + $lateCnt) / $totStudents * 100, 1) : 0;
                                ?>
                                    <!-- Thanh KPI Chuyên cần tại buổi học -->
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-2.5 px-3 mb-3 rounded-3 border bg-light shadow-xs">
                                        <div class="d-flex align-items-center gap-3 flex-wrap small">
                                            <span class="fw-bold text-dark">Sĩ số: <span class="badge bg-secondary"><?= $totStudents ?></span></span>
                                            <span class="text-success fw-semibold"><i class="fa-solid fa-check-circle me-1"></i>Có mặt: <strong><?= $presentCnt ?></strong></span>
                                            <span class="text-warning-emphasis fw-semibold"><i class="fa-solid fa-clock me-1"></i>Đi muộn: <strong><?= $lateCnt ?></strong></span>
                                            <span class="text-danger fw-semibold"><i class="fa-solid fa-times-circle me-1"></i>Vắng: <strong><?= $absentCnt ?></strong></span>
                                            <?php if ($unrecCnt > 0): ?>
                                                <span class="text-muted"><i class="fa-solid fa-question-circle me-1"></i>Chưa điểm danh: <strong><?= $unrecCnt ?></strong></span>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <span class="badge <?= $attRate >= 80 ? 'bg-success' : ($attRate >= 60 ? 'bg-warning text-dark' : 'bg-danger') ?> rounded-pill px-3 py-1.5 fw-bold">
                                                Chuyên cần: <?= $attRate ?>%
                                            </span>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th class="py-2 text-muted fw-bold">Học viên</th>
                                                    <th class="py-2 text-center text-muted fw-bold">Trạng thái điểm danh</th>
                                                    <th class="py-2 text-muted fw-bold">Ghi chú</th>
                                                    <th class="py-2 text-center text-muted fw-bold">Hoàn thành bài</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($students as $s): 
                                                    $rec = $curLessonRecords[$s['id']] ?? null;
                                                    $recStatus = $rec['status'] ?? null;
                                                    $badge = match($recStatus) {
                                                        'present' => ['bg' => '#E8F5E9', 'clr' => '#2E7D32', 'txt' => 'Có mặt'],
                                                        'late'    => ['bg' => '#FFF3E0', 'clr' => '#E65100', 'txt' => 'Muộn'],
                                                        'absent'  => ['bg' => '#FFEBEE', 'clr' => '#C62828', 'txt' => 'Vắng'],
                                                        default   => ['bg' => '#F5F5F5', 'clr' => '#757575', 'txt' => 'Chưa điểm danh']
                                                    };
                                                ?>
                                                    <tr>
                                                        <td class="py-2">
                                                            <div class="fw-bold"><?= e($s['full_name']) ?></div>
                                                            <div class="text-muted" style="font-size: 0.72rem;"><?= e($s['email']) ?></div>
                                                        </td>
                                                        <td class="py-2 text-center">
                                                            <span class="badge rounded-pill fw-bold" style="background: <?= $badge['bg'] ?>; color: <?= $badge['clr'] ?>; font-size: 0.7rem; padding: 4px 10px;">
                                                                <?= $badge['txt'] ?>
                                                            </span>
                                                        </td>
                                                        <td class="py-2">
                                                            <span class="text-muted small"><?= !empty($rec['note']) ? e($rec['note']) : '—' ?></span>
                                                        </td>
                                                        <td class="py-2 text-center">
                                                            <?php if (!empty($rec['is_completed'])): ?>
                                                                <span class="material-symbols-outlined text-success" style="font-size: 1.1rem;" title="Đã hoàn thành">check_circle</span>
                                                            <?php else: ?>
                                                                <span class="text-muted">—</span>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4 text-muted">Lớp chưa có học viên nào.</div>
                                <?php endif; ?>
                            </div>

                            <!-- SUBTAB 2: Bài học -->
                            <div id="subtab-lesson-<?= $l['id'] ?>" class="subtab-content-<?= $l['id'] ?>" <?= $currentSubTab === 'lesson' ? '' : 'style="display: none;"' ?>>
                                <div class="bg-light p-3 rounded-3 border mb-3">
                                    <div class="mb-3">
                                        <span class="text-muted small fw-bold text-uppercase d-block mb-1">Tiêu đề bài học</span>
                                        <h6 class="fw-bold text-primary mb-0"><?= $hasRealLesson ? e($displayTitle) : 'Chưa cập nhật tiêu đề bài học' ?></h6>
                                    </div>

                                    <?php if (!empty($l['lesson_video'])):
                                        $lessonEmbed = embedUrl($l['lesson_video']);
                                    ?>
                                        <div class="mb-3">
                                            <span class="text-muted small fw-bold text-uppercase d-block mb-1">Video bài giảng</span>
                                            <?php if ($lessonEmbed): ?>
                                                <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow-sm mb-2" style="background:#000;max-width:560px;">
                                                    <iframe src="<?= e($lessonEmbed) ?>" allowfullscreen loading="lazy"
                                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                            style="border:none;"></iframe>
                                                </div>
                                            <?php endif; ?>
                                            <a href="<?= e($l['lesson_video']) ?>" target="_blank" class="text-decoration-none small d-inline-flex align-items-center gap-1 fw-bold text-primary">
                                                <span class="material-symbols-outlined" style="font-size: 0.95rem;">open_in_new</span>
                                                Mở trong tab mới
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <div>
                                        <span class="text-muted small fw-bold text-uppercase d-block mb-1">Tóm tắt nội dung bài học</span>
                                        <div class="p-2.5 bg-white rounded border small text-secondary" style="line-height: 1.6; min-height: 80px;">
                                            <?= !empty($l['lesson_content']) ? nl2br(e($l['lesson_content'])) : '<span class="text-muted fst-italic">Chưa có nội dung tóm tắt cho bài học này.</span>' ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <span class="material-symbols-outlined fs-1 text-muted d-block mb-2">event_busy</span>
                    <h6 class="fw-bold mb-1 text-secondary">Chưa có lịch trình buổi học</h6>
                    <p class="text-muted small mb-3">Khởi tạo ca học đầu tiên để thiết lập kế hoạch giảng dạy.</p>
                    <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                    <button type="button" class="btn btn-primary rounded-pill px-4 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#addSessionModal">
                        <span class="material-symbols-outlined align-middle fs-6 me-1">add</span>
                        Thêm buổi học
                    </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- ════════════════════════════════════════════════════════════
             TAB 2: LỘ TRÌNH HỌC TẬP (GANTT VIEW)
             ════════════════════════════════════════════════════════════ -->
        <div id="tab-gantt" class="card-custom p-4 border-0" style="display: none;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h5 class="fw-bolder text-primary-custom mb-1">Lộ trình học tập (Gantt View)</h5>
                    <p class="mb-0 text-on-surface-variant small">Theo dõi từng buổi học theo tiến độ: đã học, hôm nay, sắp tới, đã hủy và buổi học bù.</p>
                </div>
                <div class="badge rounded-pill fw-bold px-3 py-2" style="background:var(--surface-container-high);color:var(--on-surface-variant);">
                    <?= count($lessons ?? []) ?> buổi
                </div>
            </div>

            <?php if (!empty($lessons)): ?>
                <div class="gantt-timeline">
                    <?php foreach ($lessons as $i => $l):
                        $rawStatus = !empty($l['lesson_status']) ? $l['lesson_status'] : ($l['session_status'] ?? 'upcoming');
                        $timelineStatus = ($rawStatus === 'completed') ? 'taught' : $rawStatus;
                        if (!in_array($timelineStatus, ['upcoming', 'taught', 'cancelled'])) {
                            $timelineStatus = 'upcoming';
                        }
                        if (!empty($l['is_makeup'])) {
                            $timelineStatus = 'makeup';
                        }
                        $sessionDate = !empty($l['session_date']) ? $l['session_date'] : ($l['lesson_date'] ?? '');
                        $statusClass = $timelineStatus;
                        if ($timelineStatus !== 'cancelled' && $timelineStatus !== 'makeup' && !empty($sessionDate) && $sessionDate === date('Y-m-d')) {
                            $statusClass = 'today';
                        }
                        $labelText = match ($timelineStatus) {
                            'taught' => 'Đã học',
                            'today' => 'Hôm nay',
                            'upcoming' => 'Sắp tới',
                            'cancelled' => 'Đã hủy',
                            'makeup' => 'Buổi bù',
                            default => 'Sắp tới',
                        };
                        $tooltip = trim((string) (!empty($l['lesson_title']) ? $l['lesson_title'] : (!empty($l['title']) ? $l['title'] : 'Buổi học')));
                        $tooltip .= !empty($sessionDate) ? ' · ' . date('d/m/Y', strtotime($sessionDate)) : '';
                        if (!empty($l['start_time'])) { $tooltip .= ' · ' . substr($l['start_time'], 0, 5); }
                        if (!empty($l['room'])) { $tooltip .= ' · ' . e($l['room']); }
                    ?>
                        <div class="gantt-row">
                            <div class="gantt-meta">
                                <div class="fw-bold text-on-surface small">Buổi <?= $i + 1 ?></div>
                                <div class="text-on-surface-variant small"><?= !empty($sessionDate) ? date('d/m/Y', strtotime($sessionDate)) : 'Chưa xếp ngày' ?></div>
                            </div>
                            <div class="gantt-track" title="<?= e($tooltip) ?>">
                                <div class="gantt-bar <?= $statusClass ?>" style="width: <?= $timelineStatus === 'cancelled' ? '26%' : ($timelineStatus === 'today' ? '74%' : '100%') ?>;">
                                    <?= $labelText ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <span class="material-symbols-outlined d-block mb-2" style="font-size:3rem;color:var(--outline-variant);">event_note</span>
                    <p class="mb-0 text-on-surface-variant">Chưa có buổi học nào trong lớp.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- ════════════════════════════════════════════════════════════
             TAB 3: DANH SÁCH HỌC VIÊN
             ════════════════════════════════════════════════════════════ -->
        <div id="tab-students" class="card-custom p-0 overflow-hidden border-0" style="display: none;">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center"
                 style="background:var(--surface-container);border-color:var(--outline-variant)!important;">
                <div>
                    <h6 class="fw-bolder mb-0" style="font-size:1rem;">
                        <span class="material-symbols-outlined align-middle fs-5 me-1" style="color:var(--primary);">group</span>
                        Danh sách học viên
                    </h6>
                    <p class="mb-0 text-outline fw-medium" style="font-size:0.78rem;"><?= $studentCount ?> học viên đang theo học</p>
                </div>

                <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                    <?php if ($studentCount < $maxStudents): ?>
                    <button type="button"
                            class="btn btn-primary px-3 py-2 fw-bold rounded-pill d-flex align-items-center gap-2"
                            style="font-size:0.85rem;"
                            data-bs-toggle="modal" data-bs-target="#addStudentModal">
                        <span class="material-symbols-outlined" style="font-size:1rem;">person_add</span>
                        Thêm học viên
                    </button>
                    <?php else: ?>
                    <span class="badge rounded-pill fw-bold px-3 py-2" style="background:#FFEBEE;color:#C62828;font-size:0.78rem;">
                        Lớp đã đủ sĩ số
                    </span>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead style="background:var(--surface-container);">
                        <tr>
                            <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:rgba(195,201,176,0.3);">Học viên</th>
                            <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:rgba(195,201,176,0.3);">Liên hệ</th>
                            <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:rgba(195,201,176,0.3);">Ngày vào lớp</th>
                            <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:rgba(195,201,176,0.3);">Trạng thái</th>
                            <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                            <th class="px-4 py-3 text-end" style="border-color:rgba(195,201,176,0.3);"></th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($students)): ?>
                            <?php foreach ($students as $s):
                                $es = $s['enrollment_status'] ?? 'active';
                                $ec = $enrollColors[$es] ?? $enrollColors['active'];
                            ?>
                            <tr style="border-color:rgba(195,201,176,0.2);" class="hover-row">
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <?php
                                        $colors = ['#4CAF50','#2196F3','#FF9800','#9C27B0','#F44336','#009688'];
                                        $bg = $colors[crc32($s['full_name'] ?? '') % count($colors)];
                                        $initial = mb_strtoupper(mb_substr($s['full_name'] ?? 'U', 0, 1));
                                        ?>
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bolder"
                                             style="width:38px;height:38px;background:<?= $bg ?>;font-size:0.85rem;flex-shrink:0;">
                                            <?= $initial ?>
                                        </div>
                                        <div>
                                            <p class="mb-0 fw-bolder" style="font-size:0.9rem;"><?= e($s['full_name']) ?></p>
                                            <p class="mb-0 text-outline" style="font-size:0.78rem;">#ID-<?= str_pad($s['id'], 4, '0', STR_PAD_LEFT) ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="mb-0 fw-medium" style="font-size:0.82rem;"><?= e($s['email']) ?></p>
                                    <?php if (!empty($s['phone'])): ?>
                                    <p class="mb-0 text-outline" style="font-size:0.78rem;"><?= e($s['phone']) ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="mb-0 fw-medium" style="font-size:0.82rem;">
                                        <?= date('d/m/Y', strtotime($s['enrolled_at'])) ?>
                                    </p>
                                    <p class="mb-0 text-outline" style="font-size:0.75rem;">
                                        <?= date('H:i', strtotime($s['enrolled_at'])) ?>
                                    </p>
                                </td>
                                <td class="px-4 py-3">
                                    <?php
                                    $duration = (int)($s['course_duration'] ?? 0);
                                    $completed = (int)($s['completed_count'] ?? 0);
                                    $isCompleted = ($duration > 0 && $completed >= $duration);
                                    if ($isCompleted):
                                    ?>
                                    <span class="badge rounded-pill fw-bold"
                                          style="background:rgba(40,167,69,0.1);color:#2e7d32;font-size:0.72rem;padding:4px 12px;">
                                        Đã xong
                                    </span>
                                    <?php else: ?>
                                    <span class="badge rounded-pill fw-bold"
                                          style="background:<?= $ec['bg'] ?>;color:<?= $ec['txt'] ?>;font-size:0.72rem;padding:4px 12px;">
                                        <?= ['active' => 'Đang học', 'pending' => 'Chờ duyệt', 'cancelled' => 'Đã hủy'][$es] ?? $es ?>
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                                <td class="px-4 py-3 text-end">
                                    <form action="<?= url('admin/classes/' . $class['id'] . '/students/remove') ?>"
                                          method="POST" class="d-inline form-remove-student"
                                          data-name="<?= e($s['full_name']) ?>">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="enrollment_id" value="<?= $s['enrollment_id'] ?>">
                                        <button type="submit"
                                                class="btn btn-link text-danger p-2 rounded-circle text-decoration-none"
                                                style="background:transparent;" title="Xóa khỏi lớp">
                                            <span class="material-symbols-outlined fs-5">person_remove</span>
                                        </button>
                                    </form>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <span class="material-symbols-outlined fs-1 d-block mb-2 text-outline-variant">group_off</span>
                                    <p class="mb-1 fw-bolder text-on-surface">Chưa có học viên nào</p>
                                    <p class="mb-3 text-outline fw-medium" style="font-size:0.85rem;">Bấm "Thêm học viên" để xếp học viên vào lớp này.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ════════════════════════════════════════════════════════════
             TAB 3: BÀI TẬP (ASSIGNMENTS)
             ════════════════════════════════════════════════════════════ -->
        <div id="tab-assignments" class="card-custom p-0 overflow-hidden border-0" style="display: none;">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                <div>
                    <h6 class="fw-bolder mb-0" style="font-size:1rem;">
                        <span class="material-symbols-outlined align-middle fs-5 me-1 text-primary">assignment</span>
                        Bài tập của lớp
                    </h6>
                    <p class="mb-0 text-muted small"><?= count($assignments) ?> bài tập được giao</p>
                </div>
            </div>
            <?php if (!empty($assignments)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 text-muted small fw-bold text-uppercase">Tiêu đề bài tập</th>
                                <th class="px-4 py-3 text-muted small fw-bold text-uppercase">Hạn nộp</th>
                                <th class="px-4 py-3 text-center text-muted small fw-bold text-uppercase">Số bài nộp</th>
                                <th class="px-4 py-3 text-center text-muted small fw-bold text-uppercase">Chờ chấm</th>
                                <th class="px-4 py-3 text-center text-muted small fw-bold text-uppercase">Điểm tối đa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($assignments as $a): ?>
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="fw-bold"><?= e($a['title']) ?></div>
                                        <?php if (!empty($a['description'])): ?>
                                            <div class="text-muted small text-truncate" style="max-width: 300px;"><?= e($a['description']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3 small text-muted">
                                        <?= !empty($a['due_date']) ? date('d/m/Y H:i', strtotime($a['due_date'])) : 'Không giới hạn' ?>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="badge bg-light text-dark border fw-bold"><?= (int)($a['total_submissions'] ?? 0) ?></span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <?php $pending = (int)($a['pending_grading'] ?? 0); ?>
                                        <span class="badge rounded-pill fw-bold" style="background: <?= $pending > 0 ? '#FFF3E0' : '#E8F5E9' ?>; color: <?= $pending > 0 ? '#E65100' : '#2E7D32' ?>;">
                                            <?= $pending ?> bài
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center fw-bold small text-primary">
                                        <?= number_format((float)($a['max_score'] ?? 10), 1) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <span class="material-symbols-outlined fs-1 text-muted d-block mb-2">assignment_late</span>
                    <p class="fw-bold mb-1">Lớp chưa có bài tập nào.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- ════════════════════════════════════════════════════════════
             TAB 4: ĐỀ THI & BÀI KIỂM TRA (QUIZZES)
             ════════════════════════════════════════════════════════════ -->
        <div id="tab-quizzes" class="card-custom p-0 overflow-hidden border-0" style="display: none;">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                <div>
                    <h6 class="fw-bolder mb-0" style="font-size:1rem;">
                        <span class="material-symbols-outlined align-middle fs-5 me-1 text-primary">quiz</span>
                        Đề thi & Bài kiểm tra
                    </h6>
                    <p class="mb-0 text-muted small"><?= count($quizzes) ?> đề thi liên kết với lớp</p>
                </div>
            </div>
            <?php if (!empty($quizzes)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 text-muted small fw-bold text-uppercase">Tên đề thi</th>
                                <th class="px-4 py-3 text-muted small fw-bold text-uppercase">Kỹ năng / Loại</th>
                                <th class="px-4 py-3 text-center text-muted small fw-bold text-uppercase">Số câu hỏi</th>
                                <th class="px-4 py-3 text-center text-muted small fw-bold text-uppercase">Thời lượng</th>
                                <th class="px-4 py-3 text-center text-muted small fw-bold text-uppercase">Điểm chuẩn</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($quizzes as $q): ?>
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="fw-bold"><?= e($q['title']) ?></div>
                                        <div class="text-muted small">Mã truy cập: <span class="badge bg-light text-secondary border"><?= e($q['access_code'] ?? '—') ?></span></div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="badge rounded-pill fw-bold" style="background:#E3F2FD; color:#1565C0; font-size:0.72rem;">
                                            <?= ucfirst(e($q['skill_type'] ?? 'General')) ?>
                                        </span>
                                        <span class="badge rounded-pill fw-bold bg-light text-muted border" style="font-size:0.7rem;">
                                            <?= ($q['category'] ?? '') === 'test' ? 'Bài thi' : 'Luyện tập' ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center fw-bold small text-muted">
                                        <?= (int)($q['question_count'] ?? 0) ?> câu
                                    </td>
                                    <td class="px-4 py-3 text-center small text-muted">
                                        <?= !empty($q['duration_minutes']) ? ((int)$q['duration_minutes'] . ' phút') : 'Tự do' ?>
                                    </td>
                                    <td class="px-4 py-3 text-center fw-bold small text-primary">
                                        <?= number_format((float)($q['pass_score'] ?? 5.0), 1) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <span class="material-symbols-outlined fs-1 text-muted d-block mb-2">quiz</span>
                    <p class="fw-bold mb-1">Lớp chưa có đề thi hoặc bài kiểm tra nào.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- ════════════════════════════════════════════════════════════
             TAB 5: TÀI LIỆU (MATERIALS)
             ════════════════════════════════════════════════════════════ -->
        <div id="tab-materials" class="card-custom p-0 overflow-hidden border-0" style="display: none;">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                <div>
                    <h6 class="fw-bolder mb-0" style="font-size:1rem;">
                        <span class="material-symbols-outlined align-middle fs-5 me-1 text-primary">folder</span>
                        Tài liệu học tập của lớp
                    </h6>
                    <p class="mb-0 text-muted small"><?= count($materials) ?> tệp đính kèm</p>
                </div>
            </div>
            <?php if (!empty($materials)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 text-muted small fw-bold text-uppercase">Tên tài liệu</th>
                                <th class="px-4 py-3 text-muted small fw-bold text-uppercase">Định dạng</th>
                                <th class="px-4 py-3 text-muted small fw-bold text-uppercase">Dung lượng</th>
                                <th class="px-4 py-3 text-muted small fw-bold text-uppercase">Ngày tải lên</th>
                                <th class="px-4 py-3 text-end text-muted small fw-bold text-uppercase">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($materials as $m): ?>
                                <tr>
                                    <td class="px-4 py-3 fw-bold">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="material-symbols-outlined text-primary" style="font-size: 1.2rem;">description</span>
                                            <span><?= e($m['title']) ?></span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 small text-muted">
                                        <span class="badge bg-light text-secondary border"><?= strtoupper(pathinfo($m['file_path'] ?? '', PATHINFO_EXTENSION) ?: 'FILE') ?></span>
                                    </td>
                                    <td class="px-4 py-3 small text-muted">
                                        <?= !empty($m['file_size']) ? round($m['file_size'] / 1024 / 1024, 2) . ' MB' : '—' ?>
                                    </td>
                                    <td class="px-4 py-3 small text-muted">
                                        <?= !empty($m['created_at']) ? date('d/m/Y H:i', strtotime($m['created_at'])) : '—' ?>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <a href="<?= url($m['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-bold" download>
                                            <span class="material-symbols-outlined align-middle fs-6 me-1">download</span>
                                            Tải xuống
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <span class="material-symbols-outlined fs-1 text-muted d-block mb-2">folder_off</span>
                    <p class="fw-bold mb-1">Chưa có tài liệu nào được tải lên cho lớp này.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- ════════════════════════════════════════════════════════════
     MODAL: THÊM HỌC VIÊN
     ════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:10px;overflow:hidden;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="fw-bolder mb-0">Thêm học viên vào lớp</h5>
                    <p class="text-outline fw-medium mb-0" style="font-size:0.85rem;">
                        <?= (strpos(mb_strtolower($class['name']), 'lớp') === 0 ? '' : 'Lớp ') ?><strong><?= e($class['name']) ?></strong> · Còn <?= $maxStudents - $studentCount ?> chỗ trống
                    </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= url('admin/classes/' . $class['id'] . '/students/add') ?>" method="POST" id="addStudentForm">
                <?= csrfField() ?>
                <div class="modal-body px-4 py-3">
                    <?php if (!empty($availableStudents)): ?>

                    <!-- Thanh chọn tất cả + tìm kiếm -->
                    <div class="d-flex align-items-center justify-content-between mb-2 gap-2">
                        <label class="d-flex align-items-center gap-2 fw-bold" style="font-size:0.85rem;cursor:pointer;">
                            <input type="checkbox" id="selectAll" class="form-check-input mt-0" style="accent-color:var(--primary);">
                            Chọn tất cả (<span id="selectedCount">0</span> đã chọn)
                        </label>
                        <span class="text-outline fw-medium" style="font-size:0.78rem;"><?= count($availableStudents) ?> học viên</span>
                    </div>

                    <div class="position-relative mb-2">
                        <input type="text" id="studentSearch"
                               class="form-control ps-4 pe-4"
                               placeholder="Tìm theo tên hoặc email (có dấu hoặc không dấu)..."
                               style="border-radius:6px;border-color:var(--outline-variant);font-size:0.875rem;"
                               autocomplete="off"
                               oninput="filterStudents(this.value)"
                               onkeyup="filterStudents(this.value)"
                               onkeydown="if(event.key==='Enter'){event.preventDefault();}">
                        <button type="button" id="clearStudentSearch" class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-1 text-muted border-0 p-1" style="display:none;" onclick="clearStudentSearchInput()">
                            <span class="material-symbols-outlined" style="font-size:1.1rem;">close</span>
                        </button>
                    </div>

                    <div id="studentList" style="max-height:300px;overflow-y:auto;border:1px solid var(--outline-variant);border-radius:6px;">
                        <div id="noStudentFound" class="text-center py-4 text-muted" style="display:none;">
                            <span class="material-symbols-outlined fs-2 text-outline-variant d-block mb-1">person_search</span>
                            <p class="small fw-semibold mb-0">Không tìm thấy học viên nào phù hợp</p>
                        </div>
                        <?php foreach ($availableStudents as $s): ?>
                        <?php
                        $colors = ['#4CAF50','#2196F3','#FF9800','#9C27B0','#F44336'];
                        $bg = $colors[crc32($s['full_name'] ?? '') % count($colors)];
                        ?>
                        <label class="d-flex align-items-center gap-3 px-3 py-2 student-option"
                                style="cursor:pointer;border-bottom:0.5px solid var(--outline-variant);transition:background .15s;"
                                data-search="<?= e(mb_strtolower(($s['full_name'] ?? '') . ' ' . ($s['email'] ?? ''), 'UTF-8')) ?>">
                            <input type="checkbox" name="student_ids[]" value="<?= $s['id'] ?>"
                                   class="form-check-input student-checkbox mt-0" style="accent-color:var(--primary);"
                                   onchange="updateCount()">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bolder"
                                 style="width:34px;height:34px;background:<?= $bg ?>;font-size:0.8rem;flex-shrink:0;">
                                <?= mb_strtoupper(mb_substr($s['full_name'], 0, 1)) ?>
                            </div>
                            <div class="flex-grow-1">
                                <p class="mb-0 fw-bolder" style="font-size:0.88rem;"><?= e($s['full_name']) ?></p>
                                <p class="mb-0 text-outline" style="font-size:0.75rem;"><?= e($s['email']) ?></p>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>

                    <?php else: ?>
                    <div class="text-center py-4">
                        <span class="material-symbols-outlined fs-1 text-outline-variant d-block mb-2">group_off</span>
                        <p class="fw-bold mb-1">Không còn học viên để thêm</p>
                        <p class="text-outline fw-medium mb-0" style="font-size:0.85rem;">
                            Tất cả học viên đã có trong lớp hoặc chưa có học viên nào.
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2 gap-2">
                    <button type="button" class="btn fw-bold rounded-pill px-4"
                            style="background:var(--surface-container-high);color:var(--on-surface-variant);border:none;"
                            data-bs-dismiss="modal">Hủy</button>
                    <?php if (!empty($availableStudents)): ?>
                    <button type="submit" id="addBtn"
                            class="btn fw-bold rounded-pill px-4 text-white"
                            style="background:var(--primary);border:none;" disabled>
                        <span class="material-symbols-outlined fs-6 align-middle me-1">person_add</span>
                        Thêm vào lớp
                    </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════════════════════════
     MODAL: THÊM BUỔI HỌC / BUỔI BÙ (ADMIN CONTROL)
     ════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="addSessionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:12px;overflow:hidden;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="fw-bolder mb-1 text-primary">Thêm buổi học / Buổi bù</h5>
                    <p class="text-muted small mb-0">Lớp: <strong><?= e($class['name']) ?></strong> (Hiện có <?= $activeSessionsCount ?> buổi hoạt động)</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= url('admin/classes/' . $class['id'] . '/sessions/add') ?>" method="POST" id="addSessionForm">
                <?= csrfField() ?>
                <div class="modal-body px-4 py-3">
                    <?php if ($isDurationExceeded): ?>
                        <div class="alert alert-warning py-2.5 px-3 mb-3 d-flex align-items-start gap-2" style="font-size: 0.82rem; border-radius: 8px;">
                            <span class="material-symbols-outlined text-warning" style="font-size: 1.2rem;">warning</span>
                            <div>
                                <strong>Lớp đã đạt thời lượng quy định: <?= $activeSessionsCount ?>/<?= $courseDuration ?> buổi.</strong>
                                <div>Theo quy định, vui lòng nhập rõ lý do phát sinh buổi bù hoặc ôn tập để hệ thống ghi nhận nhật ký phê duyệt.</div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Mục đích buổi học <span class="text-danger">*</span></label>
                        <select name="session_purpose" id="sessionPurposeSelect" class="form-select form-select-sm rounded-2" required>
                            <option value="extra">Buổi tăng cường ngoài khóa (Mặc định)</option>
                            <option value="makeup">Học bù cho buổi bị hủy</option>
                        </select>
                    </div>

                    <?php 
                    $cancelledSessions = array_filter($lessons ?? [], fn($l) => ($l['session_status'] ?? '') === 'cancelled' && empty($l['makeup_plan'])); 
                    ?>
                    <div class="mb-3" id="makeupSessionDiv" style="display: none;">
                        <label class="form-label fw-bold small mb-1">Chọn buổi học cần bù <span class="text-danger">*</span></label>
                        <select name="makeup_for_session_id" id="makeupForSessionSelect" class="form-select form-select-sm rounded-2">
                            <option value="">-- Chọn buổi học bị hủy --</option>
                            <?php foreach($cancelledSessions as $cs): ?>
                                <option value="<?= $cs['id'] ?>" data-topic="<?= e($cs['lesson_title'] ?? $cs['session_note'] ?? '') ?>">
                                    Buổi <?= e($cs['order_num'] ?? '?') ?> - <?= date('d/m/Y', strtotime($cs['session_date'])) ?>: <?= e($cs['session_note'] ?? 'Không có ghi chú') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Ngày học <span class="text-danger">*</span></label>
                        <input type="date" name="session_date" class="form-control form-control-sm rounded-2" required value="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small mb-1">Giờ bắt đầu <span class="text-danger">*</span></label>
                            <input type="time" name="start_time" class="form-control form-control-sm rounded-2" required value="08:00">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small mb-1">Giờ kết thúc <span class="text-danger">*</span></label>
                            <input type="time" name="end_time" class="form-control form-control-sm rounded-2" required value="10:00">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Phòng học</label>
                        <input type="text" name="room" class="form-control form-control-sm rounded-2" value="<?= e($class['room'] ?? '') ?>" placeholder="VD: P.201, Online Zoom...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Chủ đề bài học (nếu có)</label>
                        <input type="text" name="topic" id="sessionTopicInput" class="form-control form-control-sm rounded-2" placeholder="VD: Buổi ôn tập tăng cường, Buổi học bù số 1...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">
                            Lý do thêm buổi học <?= $isDurationExceeded ? '<span class="text-danger">* (Bắt buộc do vượt số buổi khóa học)</span>' : '(Tùy chọn)' ?>
                        </label>
                        <textarea name="reason" class="form-control form-control-sm rounded-2" rows="2" 
                                  placeholder="VD: Dạy bù cho buổi nghỉ lễ 30/04, Ôn thi cuối khóa..." 
                                  <?= $isDurationExceeded ? 'required' : '' ?>></textarea>
                    </div>

                    <?php if ($isDurationExceeded): ?>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="confirm_over_duration" value="1" id="confirmOverDuration" required>
                            <label class="form-check-label small fw-bold text-secondary" for="confirmOverDuration">
                                Tôi xác nhận thêm ca học này ngoài số buổi tiêu chuẩn của khóa học.
                            </label>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="modal-footer border-0 px-4 pb-4 pt-2 gap-2">
                    <button type="button" class="btn fw-bold rounded-pill px-4" style="background:var(--surface-container-high);color:var(--on-surface-variant);border:none;" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn fw-bold rounded-pill px-4 text-white btn-primary">
                        <span class="material-symbols-outlined fs-6 align-middle me-1">save</span>
                        Tạo ca học
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const purposeSelect = document.getElementById('sessionPurposeSelect');
    const makeupDiv = document.getElementById('makeupSessionDiv');
    const makeupSelect = document.getElementById('makeupForSessionSelect');
    const topicInput = document.getElementById('sessionTopicInput');

    if (purposeSelect) {
        purposeSelect.addEventListener('change', function() {
            if (this.value === 'makeup') {
                makeupDiv.style.display = 'block';
                makeupSelect.required = true;
            } else {
                makeupDiv.style.display = 'none';
                makeupSelect.required = false;
                makeupSelect.value = '';
            }
        });
    }

    if (makeupSelect) {
        makeupSelect.addEventListener('change', function() {
            if (this.value) {
                const selectedOption = this.options[this.selectedIndex];
                const topic = selectedOption.getAttribute('data-topic');
                if (topic) {
                    topicInput.value = 'Học bù: ' + topic;
                } else {
                    topicInput.value = 'Học bù cho ' + selectedOption.text.trim();
                }
            }
        });
    }
});
</script>

<!-- ════════════════════════════════════════════════════════════
     MODAL: HỦY BUỔI HỌC (ADMIN ONLY)
     ════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="cancelSessionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:12px;overflow:hidden;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="fw-bolder mb-1 text-danger d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined fs-5">warning</span>
                        Xác nhận hủy ca học
                    </h5>
                    <p class="text-muted small mb-0" id="cancelModalSubtext">Bạn đang thực hiện hủy ca học của lớp.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" id="cancelSessionForm">
                <?= csrfField() ?>
                <div class="modal-body px-4 py-3">
                    <p class="small text-secondary mb-3">
                        Sau khi hủy, ca học này sẽ không xuất hiện trong danh sách cần điểm danh và thêm bài của Giáo viên. Giáo viên không thể tự ý hủy buổi học mà chỉ có Quản trị viên mới được phép thực hiện.
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Lý do hủy ca học <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control form-control-sm rounded-2" rows="3" required placeholder="Nhập lý do hủy (VD: Giáo viên nghỉ ốm, Trung tâm nghỉ lễ, Thời tiết xấu, Lớp xin hoãn...)..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2 gap-2">
                    <button type="button" class="btn fw-bold rounded-pill px-4" style="background:var(--surface-container-high);color:var(--on-surface-variant);border:none;" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-danger fw-bold rounded-pill px-4 text-white">
                        <span class="material-symbols-outlined fs-6 align-middle me-1">cancel</span>
                        Xác nhận hủy
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Chuyển tab chính
function showMainTab(tabName, btn) {
    const tabs = ['sessions', 'gantt', 'students', 'assignments', 'quizzes', 'materials'];
    tabs.forEach(t => {
        const el = document.getElementById('tab-' + t);
        if (el) el.style.display = (t === tabName) ? 'block' : 'none';
        
        const b = document.getElementById('btn-tab-' + t);
        if (b) b.classList.remove('active');
    });

    if (btn) {
        btn.classList.add('active');
    } else {
        const activeBtn = document.getElementById('btn-tab-' + tabName);
        if (activeBtn) activeBtn.classList.add('active');
    }

    const url = new URL(window.location);
    url.searchParams.set('tab', tabName);
    window.history.replaceState({}, '', url);
}

// Chuyển buổi học được chọn trong tab Lịch học
function selectSession(sessionId) {
    document.querySelectorAll('.lesson-pane').forEach(p => p.style.display = 'none');
    document.querySelectorAll('.session-list-item').forEach(i => i.classList.remove('active-session'));

    const pane = document.getElementById('lesson-pane-' + sessionId);
    const item = document.getElementById('session-item-' + sessionId);
    if (pane) pane.style.display = 'block';
    if (item) item.classList.add('active-session');

    const url = new URL(window.location);
    url.searchParams.set('lesson_id', sessionId);
    window.history.replaceState({}, '', url);
}

// Chuyển subtab Điểm danh / Bài học
function showSubTab(sessionId, subTabName, btn) {
    document.querySelectorAll('.subtab-content-' + sessionId).forEach(el => el.style.display = 'none');
    document.querySelectorAll('.subtab-btn-' + sessionId).forEach(b => b.classList.remove('active'));

    const content = document.getElementById('subtab-' + subTabName + '-' + sessionId);
    if (content) content.style.display = 'block';
    if (btn) btn.classList.add('active');

    const url = new URL(window.location);
    url.searchParams.set('subtab', subTabName);
    window.history.replaceState({}, '', url);
}

// Mở modal hủy buổi học
function openCancelSessionModal(sessionId, orderNum, dateStr) {
    const form = document.getElementById('cancelSessionForm');
    const subtext = document.getElementById('cancelModalSubtext');
    if (form) {
        form.action = `<?= url('admin/classes/' . $class['id'] . '/sessions/') ?>${sessionId}/cancel`;
    }
    if (subtext) {
        subtext.textContent = `Bạn đang thực hiện hủy Buổi ${orderNum} (ngày ${dateStr}).`;
    }
    const modal = new bootstrap.Modal(document.getElementById('cancelSessionModal'));
    modal.show();
}

// Toggle ẩn/hiện cột thông tin lớp
function toggleInfoColumn() {
    const col = document.getElementById('class-info-col');
    const contentCol = document.getElementById('class-content-col');
    const icon = document.getElementById('toggle-info-icon');
    const text = document.getElementById('toggle-info-text');
    if (col && contentCol) {
        const isHidden = col.style.display === 'none';
        col.style.display = isHidden ? 'block' : 'none';
        contentCol.className = isHidden ? 'col-12 col-lg-8' : 'col-12 col-lg-12';
        if (icon) icon.textContent = isHidden ? 'visibility_off' : 'info';
        if (text) text.textContent = isHidden ? 'Ẩn thông tin lớp' : 'Xem thông tin lớp';
        localStorage.setItem('admin_hideClassInfo', isHidden ? 'false' : 'true');
    }
}

// Khởi chạy khi tải trang
document.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab') || 'sessions';
    const activeLessonId = urlParams.get('lesson_id');
    const activeSubtab = urlParams.get('subtab') || 'attendance';

    showMainTab(activeTab);

    // Chọn buổi học
    let targetItem = null;
    if (activeLessonId) {
        targetItem = document.getElementById('session-item-' + activeLessonId);
    }
    if (!targetItem) {
        const items = document.querySelectorAll('.session-list-item');
        if (items.length > 0) {
            targetItem = items[0];
            for (const it of items) {
                if (it.innerHTML.includes('Sắp dạy')) {
                    targetItem = it;
                    break;
                }
            }
        }
    }

    if (targetItem) {
        targetItem.click();
        const selId = targetItem.id.replace('session-item-', '');
        showSubTab(selId, activeSubtab);
    }

    // Khôi phục trạng thái ẩn thông tin lớp
    const hideClassInfo = localStorage.getItem('admin_hideClassInfo');
    if (hideClassInfo === 'false') {
        toggleInfoColumn();
    }
});

// Xác nhận xóa học viên
document.querySelectorAll('.form-remove-student').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (!confirm(`Xóa "${this.dataset.name}" khỏi lớp?`)) return;
        this.submit();
    });
});

// Hàm bỏ dấu tiếng Việt để tìm kiếm không dấu
function removeVietnameseTones(str) {
    return (str || '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[đĐ]/g, 'd')
        .toLowerCase()
        .trim();
}

// Tìm kiếm trong modal thêm học viên
function filterStudents(q) {
    const rawQ = (q || '').toLowerCase().trim();
    const normQ = removeVietnameseTones(rawQ);
    const clearBtn = document.getElementById('clearStudentSearch');
    if (clearBtn) clearBtn.style.display = rawQ ? 'block' : 'none';

    let visibleCount = 0;
    document.querySelectorAll('.student-option').forEach(el => {
        const rawSearch = (el.dataset.search || '').toLowerCase();
        const normSearch = removeVietnameseTones(rawSearch);
        const match = !rawQ || rawSearch.includes(rawQ) || normSearch.includes(normQ);
        
        if (match) {
            el.classList.remove('d-none');
            el.style.removeProperty('display');
            visibleCount++;
        } else {
            el.classList.add('d-none');
            el.style.setProperty('display', 'none', 'important');
        }
    });

    const noFound = document.getElementById('noStudentFound');
    if (noFound) {
        if (visibleCount === 0) {
            noFound.classList.remove('d-none');
            noFound.style.removeProperty('display');
        } else {
            noFound.classList.add('d-none');
            noFound.style.setProperty('display', 'none', 'important');
        }
    }

    updateCount();
}

function clearStudentSearchInput() {
    const input = document.getElementById('studentSearch');
    if (input) {
        input.value = '';
        input.focus();
    }
    filterStudents('');
}

// Đếm học viên đã chọn
function updateCount() {
    const checked = document.querySelectorAll('.student-checkbox:checked').length;
    const countEl = document.getElementById('selectedCount');
    if (countEl) countEl.textContent = checked;
    const addBtn = document.getElementById('addBtn');
    if (addBtn) addBtn.disabled = checked === 0;

    const visibleOptions = Array.from(document.querySelectorAll('.student-option')).filter(el => !el.classList.contains('d-none') && el.style.display !== 'none');
    const visibleCheckboxes = visibleOptions.map(el => el.querySelector('.student-checkbox')).filter(Boolean);
    const checkedVisible = visibleCheckboxes.filter(cb => cb.checked).length;
    const totalVisible = visibleCheckboxes.length;

    const sa = document.getElementById('selectAll');
    if (sa) {
        sa.indeterminate = checkedVisible > 0 && checkedVisible < totalVisible;
        sa.checked = totalVisible > 0 && checkedVisible === totalVisible;
    }
}

// Gán hàm vào window để gọi an toàn từ mọi sự kiện inline
window.filterStudents = filterStudents;
window.clearStudentSearchInput = clearStudentSearchInput;
window.updateCount = updateCount;

// Chọn tất cả học viên trong modal
document.getElementById('selectAll')?.addEventListener('change', function() {
    document.querySelectorAll('.student-option').forEach(opt => {
        if (!opt.classList.contains('d-none') && opt.style.display !== 'none') {
            const cb = opt.querySelector('.student-checkbox');
            if (cb) cb.checked = this.checked;
        }
    });
    updateCount();
});

// Lắng nghe sự kiện gõ tìm kiếm
document.getElementById('studentSearch')?.addEventListener('input', function() {
    filterStudents(this.value);
});
document.getElementById('studentSearch')?.addEventListener('keyup', function() {
    filterStudents(this.value);
});

// Tự động focus ô tìm kiếm khi mở modal
document.getElementById('addStudentModal')?.addEventListener('shown.bs.modal', function() {
    const searchInput = document.getElementById('studentSearch');
    if (searchInput) {
        searchInput.focus();
    }
});

// Reset modal khi đóng
document.getElementById('addStudentModal')?.addEventListener('hidden.bs.modal', function() {
    document.querySelectorAll('.student-checkbox').forEach(cb => cb.checked = false);
    const sa = document.getElementById('selectAll');
    if (sa) { sa.checked = false; sa.indeterminate = false; }
    const searchInput = document.getElementById('studentSearch');
    if (searchInput) searchInput.value = '';
    filterStudents('');
    updateCount();
});
</script>
