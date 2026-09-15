<?php
/**
 * Student - Bản đồ & Lộ trình học tập theo từng khóa học
 * @var array $coursesPaths
 * @var array $pathData
 */
$coursesPaths    = $coursesPaths ?? (!empty($pathData) ? [$pathData] : []);
$attendanceLog   = $attendanceLog ?? [];
$attendanceStats = $attendanceStats ?? ['total' => 0, 'present' => 0, 'absent' => 0, 'late' => 0, 'pct' => 100];
?>

<style>
.main-view-tab {
    padding: 10px 22px;
    border-radius: 50px;
    font-weight: 700;
    font-size: .85rem;
    border: none;
    cursor: pointer;
    transition: all .2s;
    color: var(--on-surface-variant);
    background: transparent;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}
.main-view-tab.active {
    background: var(--surface-container-lowest);
    color: var(--primary);
    box-shadow: 0 2px 8px rgba(25,29,18,.08);
}
.main-view-tab:hover:not(.active) {
    color: var(--primary);
}

.lp-course-tab {
    padding: 10px 20px;
    border-radius: 50px;
    font-weight: 700;
    font-size: .85rem;
    border: none;
    cursor: pointer;
    transition: all .2s;
    color: var(--on-surface-variant);
    background: transparent;
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}
.lp-course-tab.active {
    background: var(--surface-container-lowest);
    color: var(--primary);
    box-shadow: 0 2px 8px rgba(25,29,18,.08);
}
.lp-course-tab:hover:not(.active) {
    color: var(--primary);
}
.lp-tab-pane {
    display: none;
}
.lp-tab-pane.active {
    display: block;
}
.timeline-card {
    transition: all 0.25s ease;
    border: 1px solid var(--outline-variant);
    background: var(--surface-container-lowest);
    border-radius: 12px;
}
.timeline-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(25, 29, 18, 0.08);
    border-color: var(--primary) !important;
}
.timeline-card .timeline-card-arrow {
    transition: transform 0.2s ease, color 0.2s ease;
}
.timeline-card:hover .timeline-card-arrow {
    transform: translateX(4px);
    color: var(--primary) !important;
}
.timeline-stem {
    position: absolute;
    left: -33px;
    top: 0;
    bottom: -24px;
    width: 2px;
    background: var(--outline-variant);
}
.timeline-item:last-child .timeline-stem {
    display: none;
}
.timeline-marker-dot {
    width: 26px;
    height: 26px;
    left: -46px;
    top: 4px;
    box-shadow: 0 0 0 4px var(--surface-container-lowest);
    z-index: 2;
}
</style>

<!-- ══════════════════════════════════════════
     0. UNIFIED TAB NAVIGATION (HỒ SƠ HỌC TẬP)
══════════════════════════════════════════ -->
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 no-print">
    <div class="d-flex align-items-center gap-2">
        <a href="<?= url('student/reports/analytics') ?>" class="btn btn-outline-secondary rounded-pill px-3.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" style="font-size: 0.88rem;">
            <span class="material-symbols-outlined fs-6">radar</span>
            <span>Năng lực 4 kỹ năng</span>
        </a>
        <a href="<?= url('student/reports/learning-path') ?>" class="btn btn-primary rounded-pill px-3.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" style="font-size: 0.88rem;">
            <span class="material-symbols-outlined fs-6">route</span>
            <span>Lộ trình &amp; Chuyên cần</span>
        </a>
        <a href="<?= url('student/grades') ?>" class="btn btn-outline-secondary rounded-pill px-3.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" style="font-size: 0.88rem;">
            <span class="material-symbols-outlined fs-6">military_tech</span>
            <span>Bảng điểm chi tiết</span>
        </a>
    </div>
    <div>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary fw-bold rounded-pill px-3 py-1.5 shadow-xs d-inline-flex align-items-center gap-1">
            <span class="material-symbols-outlined fs-6">print</span>
            <span>In / Xuất PDF</span>
        </button>
    </div>
</div>

<!-- Header -->
<div class="card-custom p-4 mb-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h4 class="fw-bolder mb-1 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary" style="font-size: 1.8rem;">route</span>
                Lộ trình học tập & Chuyên cần
            </h4>
            <p class="text-outline mb-0 small">
                Theo dõi tiến độ từng buổi học, lộ trình khóa học và lịch sử điểm danh chuyên cần
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill px-3 py-2 fw-bold" style="background: var(--primary-container); color: var(--on-primary-container); font-size: 0.8rem;">
                <?= count($coursesPaths) ?> Khóa học đang theo học
            </span>
        </div>
    </div>
</div>

<!-- Main Mode Switcher: Lộ trình & Điểm danh -->
<div class="d-flex gap-2 mb-4 p-1 rounded-pill d-inline-flex flex-wrap" style="background: var(--surface-container-low);">
    <button class="main-view-tab active" id="tabRoadmap" data-bs-target="#paneRoadmap" onclick="switchMainView('roadmap')">
        <span class="material-symbols-outlined" style="font-size: 1.15rem;">route</span> Lộ trình học tập
    </button>
    <button class="main-view-tab" id="tabAttendance" data-bs-target="#paneAttendance" onclick="switchMainView('attendance')">
        <span class="material-symbols-outlined" style="font-size: 1.15rem;">calendar_today</span> Lịch sử Điểm danh & Chuyên cần
        <?php if (!empty($attendanceStats['pct'])): ?>
            <span class="badge rounded-pill ms-1" style="font-size: 0.72rem; background: <?= $attendanceStats['pct'] >= 85 ? '#2E7D32' : ($attendanceStats['pct'] >= 75 ? '#F57C00' : '#C62828') ?>; color: #fff;">
                <?= $attendanceStats['pct'] ?>%
            </span>
        <?php endif; ?>
    </button>
</div>

<!-- VIEW CONTAINER 1: LỘ TRÌNH HỌC TẬP -->
<div id="paneRoadmap">

<?php if (empty($coursesPaths)): ?>
    <div class="card-custom p-5 border-0 shadow-sm rounded-4 text-center" style="background: var(--surface-container-lowest);">
        <span class="material-symbols-outlined text-outline d-block mb-2" style="font-size: 3.5rem;">school</span>
        <h5 class="fw-bold mb-1">Chưa có lộ trình học tập</h5>
        <p class="text-outline mb-3 small">Bạn hiện chưa tham gia lớp học nào đang hoạt động.</p>
        <div>
            <a href="<?= url('student/courses') ?>" class="btn btn-primary rounded-pill fw-bold px-4 py-2">
                Xem danh sách khóa học
            </a>
        </div>
    </div>
<?php else: ?>

    <!-- Course Selector Tabs -->
    <div class="d-flex gap-2 mb-4 p-1 rounded-pill flex-wrap d-inline-flex" style="background: var(--surface-container-low);">
        <?php foreach ($coursesPaths as $idx => $cp): 
            $tabId = 'tab-course-' . ($cp['class_id'] ?: $idx);
            $isActive = ($idx === 0);
        ?>
            <button class="lp-course-tab <?= $isActive ? 'active' : '' ?>" 
                    id="btn-<?= $tabId ?>" 
                    onclick="switchCourseTab('<?= $tabId ?>')">
                <span class="material-symbols-outlined" style="font-size: 1.1rem;">menu_book</span>
                <span><?= e($cp['course_name']) ?></span>
                <span class="badge rounded-pill fw-bold" style="font-size: 0.68rem; background: rgba(22, 83, 142, 0.12); color: var(--primary);">
                    <?= $cp['progress_pct'] ?>%
                </span>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Course Panes -->
    <?php foreach ($coursesPaths as $idx => $cp): 
        $tabId = 'tab-course-' . ($cp['class_id'] ?: $idx);
        $isActive = ($idx === 0);
        $sessions = $cp['sessions'] ?? [];
        $totalSessions = count($sessions);
        $completedCount = $cp['completed'] ?? 0;
        $progressPct = $cp['progress_pct'] ?? 0;
        $classId = (int)($cp['class_id'] ?? 0);
    ?>
    <div id="pane-<?= $tabId ?>" class="lp-tab-pane <?= $isActive ? 'active' : '' ?>">

        <!-- Course Meta Card -->
        <div class="card-custom p-4 mb-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="row align-items-center g-3">
                <div class="col-12 col-md-7">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-primary text-white rounded-pill px-3 py-1 fw-bold" style="font-size: 0.72rem;">
                            <?= e($cp['class_name']) ?>
                        </span>
                        <?php if (!empty($cp['level'])): ?>
                            <span class="badge rounded-pill bg-light text-dark fw-bold border" style="font-size: 0.72rem;">
                                Level: <?= e($cp['level']) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <h5 class="fw-bolder mb-2 text-dark" style="font-size: 1.25rem;">
                        <?= e($cp['course_name']) ?>
                    </h5>
                    <div class="d-flex flex-wrap align-items-center gap-2 text-outline small mt-2">
                        <?php if (!empty($cp['teacher_name'])): ?>
                            <span class="d-inline-flex align-items-center gap-1.5 px-2.5 py-1 rounded-pill" style="background: var(--surface-container-low); max-width: 220px;" title="Giáo viên: <?= e($cp['teacher_name']) ?>">
                                <span class="material-symbols-outlined text-primary fs-6">person</span>
                                <span class="text-truncate">GV: <strong><?= e($cp['teacher_name']) ?></strong></span>
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($cp['room'])): ?>
                            <span class="d-inline-flex align-items-center gap-1.5 px-2.5 py-1 rounded-pill" style="background: var(--surface-container-low); max-width: 160px;" title="Phòng học: <?= e($cp['room']) ?>">
                                <span class="material-symbols-outlined text-secondary fs-6">meeting_room</span>
                                <span class="text-truncate">Phòng: <strong><?= e($cp['room']) ?></strong></span>
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($cp['schedule'])): ?>
                            <span class="d-inline-flex align-items-center gap-1.5 px-2.5 py-1 rounded-pill" style="background: var(--surface-container-low); max-width: 280px;" title="Lịch học: <?= e($cp['schedule']) ?>">
                                <span class="material-symbols-outlined text-tertiary fs-6">calendar_month</span>
                                <span class="text-truncate">Lịch: <strong><?= e($cp['schedule']) ?></strong></span>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Progress Column -->
                <div class="col-12 col-md-5">
                    <div class="p-3 rounded-3" style="background: var(--surface-container-low);">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold small text-on-surface">Tiến độ hoàn thành lộ trình</span>
                            <span class="fw-bolder fs-6" style="color: var(--primary);"><?= $progressPct ?>%</span>
                        </div>
                        <div class="progress rounded-pill mb-2" style="height: 8px; background: rgba(0,0,0,0.06);">
                            <div class="progress-bar rounded-pill" role="progressbar" 
                                 style="width: <?= $progressPct ?>%; background: linear-gradient(90deg, #16538E, #1698DC);" 
                                 aria-valuenow="<?= $progressPct ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between small text-outline" style="font-size: 0.75rem;">
                            <span>Đã hoàn thành: <strong><?= $completedCount ?>/<?= $totalSessions ?> buổi</strong></span>
                            <a href="<?= url('student/courses/' . $classId) ?>" class="text-primary text-decoration-none fw-bold">
                                Chi tiết lớp học ➔
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Roadmap Timeline Card -->
        <div class="card-custom p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h6 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">timeline</span>
                    Chi tiết các buổi học trong lộ trình
                </h6>
                <span class="text-outline small">
                    <span class="material-symbols-outlined align-middle fs-6 me-1">touch_app</span>
                    Ấn vào buổi học để chuyển trực tiếp đến buổi học đó trong lớp
                </span>
            </div>

            <?php if (!empty($sessions)): ?>
                <div class="timeline-container position-relative ps-5 ms-2 pt-2">
                    <?php foreach ($sessions as $i => $s): 
                        $sessId = $s['session_id'] ?? ($s['lesson_id'] ?? ($i + 1));
                        $deepLinkUrl = url('student/courses/' . $classId . '#session-' . $sessId);
                        
                        $st = !empty($s['lesson_status']) ? $s['lesson_status'] : ($s['session_status'] ?? '');
                        $isTaught = ($st === 'taught' || (!empty($s['session_date']) && strtotime($s['session_date']) < time() && $st !== 'cancelled'));
                        $isCancelled = ($st === 'cancelled');
                        
                        if ($isCancelled) {
                            $markerBg = '#C62828';
                            $markerIcon = 'close';
                            $badgeBg = '#FFEBEE';
                            $badgeColor = '#C62828';
                            $badgeText = 'Đã hủy';
                        } elseif ($isTaught) {
                            $markerBg = '#2E7D32';
                            $markerIcon = 'check';
                            $badgeBg = '#E8F5E9';
                            $badgeColor = '#2E7D32';
                            $badgeText = 'Đã học';
                        } else {
                            $markerBg = '#16538E';
                            $markerIcon = 'schedule';
                            $badgeBg = '#E2EFFE';
                            $badgeColor = '#16538E';
                            $badgeText = 'Sắp diễn ra';
                        }

                        $title = !empty($s['lesson_title']) 
                            ? $s['lesson_title'] 
                            : (!empty($s['topic']) ? $s['topic'] : 'Nội dung buổi ' . ($i + 1));
                        $rawContent = $s['lesson_content'] ?? '';
                        $contentSnippet = !empty($rawContent) 
                            ? mb_strimwidth(strip_tags(html_entity_decode(html_entity_decode($rawContent, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8')), 0, 150, '...') 
                            : '';
                    ?>
                    <div class="timeline-item mb-4 position-relative">
                        <!-- Connecting vertical line stem -->
                        <div class="timeline-stem"></div>

                        <!-- Round status marker dot -->
                        <div class="timeline-marker-dot rounded-circle d-flex align-items-center justify-content-center text-white position-absolute" 
                             style="background: <?= $markerBg ?>;">
                            <span class="material-symbols-outlined" style="font-size: 0.95rem; font-weight: bold;"><?= $markerIcon ?></span>
                        </div>

                        <!-- Card content with direct deep-linking -->
                        <div class="timeline-card p-3 p-md-4 cursor-pointer" 
                             style="cursor: pointer;" 
                             onclick="window.location.href='<?= $deepLinkUrl ?>'">
                            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                        <span class="badge rounded-pill fw-bold" style="background: <?= $badgeBg ?>; color: <?= $badgeColor ?>; font-size: 0.72rem; padding: 4px 10px;">
                                            Buổi <?= $i + 1 ?> · <?= $badgeText ?>
                                        </span>
                                        <?php if (!empty($s['session_date'])): ?>
                                            <span class="text-outline small d-inline-flex align-items-center gap-1">
                                                <span class="material-symbols-outlined" style="font-size: 0.9rem;">calendar_month</span>
                                                <?= date('d/m/Y', strtotime($s['session_date'])) ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if (!empty($s['start_time']) && !empty($s['end_time'])): ?>
                                            <span class="text-outline small d-inline-flex align-items-center gap-1">
                                                <span class="material-symbols-outlined" style="font-size: 0.9rem;">schedule</span>
                                                <?= date('H:i', strtotime($s['start_time'])) ?> - <?= date('H:i', strtotime($s['end_time'])) ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if (!empty($s['room'])): ?>
                                            <span class="text-outline small d-inline-flex align-items-center gap-1">
                                                <span class="material-symbols-outlined" style="font-size: 0.9rem;">meeting_room</span>
                                                P. <?= e($s['room']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <h6 class="fw-bolder mb-1 text-dark" style="font-size: 1rem;">
                                        Buổi <?= $i + 1 ?>: <?= e($title) ?>
                                    </h6>

                                    <?php if (!empty($contentSnippet)): ?>
                                        <p class="text-outline mb-0 small mt-1">
                                            <?= e($contentSnippet) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <!-- Indicator icon for clickable card -->
                                <div class="flex-shrink-0 align-self-center pt-2 pt-md-0 d-flex align-items-center">
                                    <span class="timeline-card-arrow material-symbols-outlined fs-5 text-outline">chevron_right</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <span class="material-symbols-outlined text-outline d-block mb-2" style="font-size: 3rem;">route</span>
                    <p class="text-outline mb-0">Chưa có dữ liệu buổi học cho lớp học này.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
    <?php endforeach; ?>

<?php endif; ?>
</div> <!-- /#paneRoadmap -->

<!-- VIEW CONTAINER 2: LỊCH SỬ ĐIỂM DANH & CHUYÊN CẦN -->
<div id="paneAttendance" class="tab-pane-grade rounded-4 overflow-hidden" style="display: none;">
    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center" style="background: var(--surface-container-lowest);">
                <span class="material-symbols-outlined text-primary mb-1" style="font-size: 1.8rem;">verified_user</span>
                <div class="fw-bolder fs-4" style="color: <?= $attendanceStats['pct'] >= 85 ? '#2E7D32' : ($attendanceStats['pct'] >= 75 ? '#F57C00' : '#C62828') ?>;">
                    <?= $attendanceStats['pct'] ?>%
                </div>
                <div class="text-outline small fw-semibold">Tỷ lệ chuyên cần</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center" style="background: var(--surface-container-lowest);">
                <span class="material-symbols-outlined text-secondary mb-1" style="font-size: 1.8rem;">event_available</span>
                <div class="fw-bolder fs-4 text-on-surface"><?= $attendanceStats['total'] ?></div>
                <div class="text-outline small fw-semibold">Tổng ca học ghi nhận</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center" style="background: var(--surface-container-lowest);">
                <span class="material-symbols-outlined text-success mb-1" style="font-size: 1.8rem;">check_circle</span>
                <div class="fw-bolder fs-4 text-success"><?= $attendanceStats['present'] ?></div>
                <div class="text-outline small fw-semibold">Có mặt</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center" style="background: var(--surface-container-lowest);">
                <span class="material-symbols-outlined text-danger mb-1" style="font-size: 1.8rem;">error</span>
                <div class="fw-bolder fs-4 text-danger"><?= $attendanceStats['absent'] + $attendanceStats['late'] ?></div>
                <div class="text-outline small fw-semibold">Vắng / Muộn (<?= $attendanceStats['absent'] ?>V · <?= $attendanceStats['late'] ?>M)</div>
            </div>
        </div>
    </div>

    <!-- Attendance Table Card -->
    <div class="card-custom p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bolder mb-1">Lịch sử điểm danh từng buổi</h5>
                <p class="text-outline mb-0 small">Bảng tổng hợp điểm danh chi tiết theo các ca học đã tham gia</p>
            </div>
        </div>

        <?php if (empty($attendanceLog)): ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined text-outline d-block mb-2" style="font-size: 3rem;">event_busy</span>
                <p class="text-outline fw-medium mb-0">Chưa có dữ liệu điểm danh nào được ghi nhận.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-outline" style="font-size: 0.78rem; letter-spacing: 0.5px; font-weight: 800;">
                            <th class="border-0 pb-3">NGÀY HỌC</th>
                            <th class="border-0 pb-3">LỚP HỌC</th>
                            <th class="border-0 pb-3">NỘI DUNG BÀI HỌC</th>
                            <th class="border-0 pb-3">TRẠNG THÁI</th>
                            <th class="border-0 pb-3">GHI CHÚ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendanceLog as $a): 
                            $attStyle = match($a['status'] ?? '') {
                                'present' => 'background:rgba(46,125,80,.12);color:#2E7D32',
                                'absent'  => 'background:rgba(198,40,40,.12);color:#C62828',
                                'late'    => 'background:rgba(245,124,0,.12);color:#F57C00',
                                default   => 'background:var(--surface-container-high);color:var(--outline)',
                            };
                            $attText = match($a['status'] ?? '') {
                                'present' => 'Có mặt',
                                'absent'  => 'Vắng mặt',
                                'late'    => 'Đi muộn',
                                default   => $a['status'] ?? '—',
                            };
                            $attIcon = match($a['status'] ?? '') {
                                'present' => 'check_circle',
                                'absent'  => 'cancel',
                                'late'    => 'schedule',
                                default   => 'help',
                            };
                        ?>
                        <tr id="att-row-<?= (int)($a['id'] ?? 0) ?>" data-highlight-id="att-<?= (int)($a['id'] ?? 0) ?>" class="clickable-row">
                            <td class="fw-bold" style="font-size: 0.88rem;">
                                <?= !empty($a['lesson_date']) ? date('d/m/Y', strtotime($a['lesson_date'])) : e($a['recorded_at'] ?? '—') ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-light text-dark border px-2 py-1" style="font-size: 0.75rem;">
                                    <?= e($a['class_name'] ?? 'Lớp học') ?>
                                </span>
                            </td>
                            <td style="font-size: 0.85rem; color: var(--on-surface);">
                                <?= e($a['lesson_title'] ?? 'Bài học trên lớp') ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 0.72rem; <?= $attStyle ?>">
                                    <span class="material-symbols-outlined" style="font-size: 0.85rem;"><?= $attIcon ?></span>
                                    <?= $attText ?>
                                </span>
                            </td>
                            <td class="text-outline small">
                                <?= !empty($a['note']) ? e($a['note']) : '—' ?>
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
function switchMainView(view) {
    const tabRoadmap = document.getElementById('tabRoadmap');
    const tabAttendance = document.getElementById('tabAttendance');
    const paneRoadmap = document.getElementById('paneRoadmap');
    const paneAttendance = document.getElementById('paneAttendance');

    if (tabRoadmap) tabRoadmap.classList.toggle('active', view === 'roadmap');
    if (tabAttendance) tabAttendance.classList.toggle('active', view === 'attendance');
    if (paneRoadmap) paneRoadmap.style.display = (view === 'roadmap') ? 'block' : 'none';
    if (paneAttendance) paneAttendance.style.display = (view === 'attendance') ? 'block' : 'none';
}
window.switchMainView = switchMainView;

function switchCourseTab(tabId) {
    document.querySelectorAll('.lp-course-tab').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.lp-tab-pane').forEach(el => el.classList.remove('active'));

    const btn = document.getElementById('btn-' + tabId);
    const pane = document.getElementById('pane-' + tabId);

    if (btn) btn.classList.add('active');
    if (pane) pane.classList.add('active');

    if (history.replaceState) {
        history.replaceState(null, null, '#' + tabId);
    }
}

function handleLearningPathHash() {
    const hash = window.location.hash;
    if (hash === '#paneAttendance' || hash === '#tabAttendance') {
        switchMainView('attendance');
    } else if (hash && hash.startsWith('#tab-course-')) {
        switchMainView('roadmap');
        switchCourseTab(hash.substring(1));
    }
}

document.addEventListener('DOMContentLoaded', function() {
    handleLearningPathHash();
    const urlParams = new URLSearchParams(window.location.search);
    const classId = urlParams.get('class_id');
    if (classId) {
        switchCourseTab('tab-course-' + classId);
    }
});
window.addEventListener('hashchange', handleLearningPathHash);
</script>
