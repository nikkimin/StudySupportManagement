<?php
$class    = $class    ?? [];
$students = $students ?? [];
$lessons  = $lessons  ?? [];

$levelLabel  = ['beginner'=>'Sơ cấp','intermediate'=>'Trung cấp','advanced'=>'Nâng cao'];
$statusLabel = ['upcoming'=>'Sắp dạy','taught'=>'Đã dạy','cancelled'=>'Đã hủy'];
$statusStyle = [
    'upcoming'  => ['#E3F2FD','#1565C0'],
    'taught'    => ['var(--secondary-container)','var(--on-secondary-container)'],
    'cancelled' => ['var(--error-container)','#93000a'],
];
$totalStudents = count($students);
$taughtLessons = count(array_filter($lessons, fn($l) => ($l['status']??'')  === 'taught')); //đếm số bài học đã dạy bằng cách lọc mảng $lessons để chỉ lấy những bài học có trạng thái là 'taught' và sau đó đếm số phần tử trong mảng kết quả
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

.lesson-detail-container {
    min-height: 520px;
}
@media (min-width: 768px) {
    .lessons-split-row {
        min-height: 560px;
    }
}

.hover-primary:hover {
    color: var(--primary) !important;
}

/* ─── Modern Subtabs Styling (No Jumps) ─── */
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
</style>

<!-- Breadcrumb + Header --> 
<div class="d-flex justify-content-between align-items-center gap-3 mb-4 flex-wrap">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <h2 class="fw-black mb-0" style="font-size:1.8rem;letter-spacing:-0.02em;color:var(--primary);">
            <?= e($class['name']) ?>
        </h2>
        <?php if (!empty($class['missing_lesson_date'])): ?>
        <div class="alert alert-danger py-1 px-3 mb-0 fw-bold d-flex align-items-center gap-1" style="font-size:0.75rem; border-radius: 50px; border:none; background:#FFEBEE; color:#C62828;">
            <span class="material-symbols-outlined" style="font-size:1rem;">warning</span>
            Cảnh báo: Chưa cập nhật bài học cho ngày <?= date('d/m/Y', strtotime($class['missing_lesson_date'])) ?>
        </div>
        <?php endif; ?>
    </div>
    <button class="btn btn-outline-secondary btn-sm rounded-pill fw-bold px-3 d-flex align-items-center gap-1"
            id="toggle-info-btn"
            onclick="toggleInfoCol()"
            style="border-color: var(--outline-variant); color: var(--on-surface-variant); font-size: 0.75rem;">
        <span class="material-symbols-outlined" style="font-size:1rem;" id="toggle-info-icon">info</span>
        <span id="toggle-info-text">Xem thông tin lớp</span>
    </button>
</div>



<div class="row g-4">

    <!-- CỘT TRÁI: Thông tin lớp -->
    <div class="col-12 col-lg-4" id="class-info-col" style="display: none;">
        <div class="card-custom border-0 mb-4">

            <h6 class="fw-black text-uppercase mb-3" style="font-size:0.7rem;letter-spacing:0.1em;color:var(--outline);">
                Thông tin lớp
            </h6>
            <?php
            $infos = [
                ['meeting_room',   'Phòng học',  $class['room']     ?? 'Chưa xếp phòng'],
                ['calendar_month', 'Lịch học',   $class['schedule'] ?? 'Chưa có lịch'],
                ['person',         'Giáo viên',  $class['teacher_name'] ?? 'Chưa phân công'],
                ['group',          'Sĩ số', $totalStudents . ' / ' . ($class['max_students']??0) . ' học viên'],
            ];
            foreach ($infos as [$icon,$label,$val]):
            ?>
            <div class="d-flex align-items-start gap-3 mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:34px;height:34px;background:var(--primary-container);">
                    <span class="material-symbols-outlined" style="font-size:0.95rem;color:var(--on-primary-container);"><?= $icon ?></span>
                </div>
                <div>
                    <div class="fw-bold text-uppercase" style="font-size:0.62rem;letter-spacing:0.08em;color:var(--outline);"><?= $label ?></div>
                    <div class="fw-medium" style="font-size:0.875rem;"><?= e($val) ?></div>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- Thanh tiến độ bài học -->
            <?php
            $totSess = $class['total_sessions'] ?? 0;
            $tauSess = $class['taught_sessions'] ?? 0;
            $progPct = $totSess > 0 ? min(100, round($tauSess / $totSess * 100)) : 0;
            ?>
            <div class="mt-3 pt-3" style="border-top:1px solid var(--surface-container-high);">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-bold" style="font-size:0.72rem;color:var(--outline);">Tiến độ buổi học đã dạy</span>
                    <span class="fw-bold" style="font-size:0.72rem;color:var(--primary);"><?= $progPct ?>% • <?= $tauSess ?>/<?= $totSess ?> buổi</span>
                </div>
                <div class="rounded-pill overflow-hidden" style="height:6px;background:var(--surface-container);">
                    <div style="width:<?= $progPct ?>%;height:100%;background:var(--primary);border-radius:999px;"></div>
                </div>
            </div>
        </div>


    </div>

    <!-- CỘT PHẢI: Tabs học viên + bài học -->
    <div class="col-12 col-lg-12" id="class-content-col">

        <!-- Tab nav -->
        <ul class="nav nav-pills lesson-nav-pills mb-3 gap-2 p-1 rounded-pill bg-light d-inline-flex border" id="classTab">
            <li class="nav-item">
                <button class="nav-link active fw-bold rounded-pill px-4"
                        id="btn-tab-students"
                        onclick="showTab('students',this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">group</span>
                    Học viên <span class="badge bg-secondary rounded-pill ms-1"><?= $totalStudents ?></span>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold rounded-pill px-4"
                        id="btn-tab-lessons"
                        onclick="showTab('lessons',this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">calendar_month</span>
                    Buổi học <span class="badge bg-secondary rounded-pill ms-1"><?= count($lessons) ?></span>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold rounded-pill px-4"
                        id="btn-tab-materials"
                        onclick="showTab('materials',this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">folder</span>
                    Tài liệu giảng dạy <span class="badge bg-secondary rounded-pill ms-1"><?= count($materials ?? []) ?></span>
                </button>
            </li>
        </ul>

        <!-- Tab: Học viên -->
        <div id="tab-students" class="card-custom p-0 overflow-hidden border-0">
            <?php if (!empty($students)): ?>
            <div class="table-responsive">
                <table class="table mb-0 align-middle" style="border-collapse:collapse;">
                    <thead style="background:rgba(237,240,222,0.5);">
                        <tr>
                            <th class="px-4 py-3 fw-black text-uppercase" style="font-size:0.65rem;letter-spacing:0.1em;color:var(--outline);border-bottom:1px solid var(--outline-variant);">#</th>
                            <th class="px-3 py-3 fw-black text-uppercase" style="font-size:0.65rem;letter-spacing:0.1em;color:var(--outline);border-bottom:1px solid var(--outline-variant);">Học viên</th>
                            <th class="px-3 py-3 fw-black text-uppercase" style="font-size:0.65rem;letter-spacing:0.1em;color:var(--outline);border-bottom:1px solid var(--outline-variant);">Liên hệ</th>
                            <th class="px-3 py-3 fw-black text-uppercase" style="font-size:0.65rem;letter-spacing:0.1em;color:var(--outline);border-bottom:1px solid var(--outline-variant);">Ngày vào lớp</th>
                            <th class="px-3 py-3 fw-black text-uppercase" style="font-size:0.65rem;letter-spacing:0.1em;color:var(--outline);border-bottom:1px solid var(--outline-variant);">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($students as $i => $s):
                        $colors = ['#16538E','#1698DC','#F49819','#20A4F3','#0d1c38'];
                        $bg     = $colors[crc32($s['full_name']??'') % count($colors)];
                        $init   = mb_strtoupper(mb_substr($s['full_name']??'U', 0, 1));
                        $es = $s['enrollment_status'] ?? 'active';
                        [$esBg,$esTxt] = match($es) {
                            'active'    => ['var(--secondary-container)','var(--on-secondary-container)'],
                            'cancelled' => ['var(--error-container)','#93000a'],
                            default     => ['var(--surface-container-high)','var(--outline)'],
                        };
                    ?>
                    <tr style="border-bottom:1px solid var(--surface-container-high);">
                        <td class="px-4 py-3 fw-bold" style="color:var(--outline);font-size:0.82rem;"><?= $i+1 ?></td>
                        <td class="px-3 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                                     style="width:34px;height:34px;background:<?= $bg ?>;font-size:0.72rem;"><?= $init ?></div>
                                <div>
                                    <div class="fw-bold" style="font-size:0.875rem;"><?= e($s['full_name']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-3">
                            <div class="fw-medium" style="font-size:0.82rem;"><?= e($s['email'] ?? '') ?></div>
                            <?php if (!empty($s['phone'])): ?>
                            <div class="fw-medium" style="font-size:0.75rem;color:var(--outline);"><?= e($s['phone']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-3 fw-medium" style="font-size:0.82rem;color:var(--outline);">
                            <?= !empty($s['enrolled_at']) ? date('d/m/Y', strtotime($s['enrolled_at'])) : '—' ?>
                        </td>
                        <td class="px-3 py-3">
                            <span class="badge rounded-pill fw-bold"
                                  style="background:<?= $esBg ?>;color:<?= $esTxt ?>;font-size:0.65rem;padding:4px 10px;">
                                <?= $es === 'active' ? 'Đang học' : 'Đã hủy' ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2" style="font-size:3rem;color:var(--outline-variant);">group_off</span>
                <p class="fw-bold mb-0">Chưa có học viên nào trong lớp.</p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Tab: Buổi học -->
        <div id="tab-lessons" class="card-custom p-0 overflow-hidden border-0" style="display:none;">
            <?php if (!empty($lessons)): ?>
            <div class="row g-0">
                <!-- Cột trái: Danh sách buổi học -->
                <div class="col-12 col-md-4 border-end" style="max-height: 600px; overflow-y: auto; border-color: var(--outline-variant)!important;">
                    <div class="list-group list-group-flush">
                        <?php foreach ($lessons as $i => $l):
                            $rawStatus = !empty($l['lesson_status']) ? $l['lesson_status'] : ($l['session_status'] ?? 'upcoming');
                            $lst = ($rawStatus === 'completed') ? 'taught' : $rawStatus;
                            if (!in_array($lst, ['upcoming', 'taught', 'cancelled'])) {
                                $lst = 'upcoming';
                            }
                            [$lsBg,$lsClr] = $statusStyle[$lst] ?? $statusStyle['upcoming'];
                            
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
                                    <div class="fw-bold text-truncate" style="font-size:0.8rem;">Buổi <?= $orderNum ?></div>
                                    <div class="text-outline text-truncate font-monospace" style="font-size: 0.72rem; font-weight: 500;" id="sidebar-title-<?= $l['id'] ?>">
                                        <?= $hasRealLesson ? e($displayTitle) : ($lst === 'cancelled' ? 'Đã hủy' : 'Chưa cập nhật bài học') ?>
                                    </div>
                                    <?php if (!empty($sessionDate)): ?>
                                        <div class="text-outline small d-flex align-items-center gap-1" style="font-size: 0.72rem; margin-top: 2px;">
                                            <span class="material-symbols-outlined" style="font-size: 0.8rem;">calendar_today</span>
                                            <?= date('d/m/Y', strtotime($sessionDate)) ?><?= !empty($l['start_time']) ? ' · ' . substr($l['start_time'], 0, 5) : '' ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <span class="badge rounded-pill flex-shrink-0" id="sidebar-badge-<?= $l['id'] ?>" style="background:<?= $lsBg ?>; color:<?= $lsClr ?>; font-size:0.6rem; padding:4px 8px;">
                                    <?= $statusLabel[$lst] ?? $lst ?>
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Cột phải: Giao diện con (Điểm danh, Bài học, Bài tập) -->
                <div class="col-12 col-md-8 d-flex flex-column bg-white">
                    <?php 
                    $currentSubTab = $_GET['subtab'] ?? 'attendance';
                    if (!in_array($currentSubTab, ['attendance', 'lesson', 'quizzes'])) {
                        $currentSubTab = 'attendance';
                    }
                    foreach ($lessons as $i => $l):
                        $rawStatus = !empty($l['lesson_status']) ? $l['lesson_status'] : ($l['session_status'] ?? 'upcoming');
                        $lst = ($rawStatus === 'completed') ? 'taught' : $rawStatus;
                        if (!in_array($lst, ['upcoming', 'taught', 'cancelled'])) {
                            $lst = 'upcoming';
                        }
                        [$lsBg,$lsClr] = $statusStyle[$lst] ?? $statusStyle['upcoming'];
                        $curLessonRecords = $attendanceMap[(int)($l['lesson_id'] ?? 0)] ?? [];
                        $isRecorded = $recordedLessons[(int)($l['lesson_id'] ?? 0)] ?? false;
                        $displayTitle = !empty($l['lesson_title']) ? $l['lesson_title'] : (!empty($l['title']) ? $l['title'] : '');
                        $hasRealLesson = ClassSessionModel::hasValidLesson($displayTitle, $l['lesson_content'] ?? '');
                        $sessionDate = !empty($l['session_date']) ? $l['session_date'] : ($l['lesson_date'] ?? '');
                        $startTime   = $l['start_time'] ?? '';
                        $endTime     = $l['end_time'] ?? '';
                        $orderNum = $l['order_num'] ?? ($i + 1);
                        $attCheck = ClassSessionModel::canTakeAttendance($sessionDate, $startTime);
                        $userRole = currentRole();
                        $isAttendanceLocked = ClassSessionModel::isAttendanceLocked($sessionDate, $userRole);
                        $canTakeAttendance = $attCheck['allowed'] && !$isAttendanceLocked;
                    ?>
                        <div class="lesson-pane p-4" id="lesson-pane-<?= $l['id'] ?>" style="display: none; height: 100%; overflow-y: auto;">
                            <!-- Header bài học -->
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3 pb-3 border-bottom" style="border-color: var(--outline-variant)!important;">
                                <div>
                                    <h5 class="fw-bolder mb-1">Buổi <?= $orderNum ?><span id="pane-title-<?= $l['id'] ?>"><?= $hasRealLesson ? (': ' . e($displayTitle)) : '' ?></span></h5>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="text-outline small">
                                            <?= !empty($sessionDate) ? date('d/m/Y', strtotime($sessionDate)) : 'Chưa xếp ngày' ?>
                                             <?= !empty($startTime) ? ' (' . substr($startTime, 0, 5) . (!empty($endTime) ? ' - ' . substr($endTime, 0, 5) : '') . ')' : '' ?>
                                        </span>
                                        <span class="text-outline small">·</span>
                                        <span class="text-outline small">Trạng thái:</span>
                                        <span class="badge rounded-pill fw-bold" id="pane-badge-<?= $l['id'] ?>" style="background:<?= $lsBg ?>;color:<?= $lsClr ?>;font-size:0.65rem;padding:3px 8px;">
                                            <?= $statusLabel[$lst] ?? $lst ?>
                                        </span>
                                        <?php if ($isAttendanceLocked): ?>
                                            <span class="badge rounded-pill fw-bold" style="background:#FFEBEE;color:#C62828;font-size:0.65rem;padding:3px 8px;border:1px solid #FFCDD2;">
                                                <i class="fa-solid fa-lock me-1"></i>Đã khóa (Quá 7 ngày)
                                            </span>
                                        <?php elseif (!$canTakeAttendance): ?>
                                            <span class="badge rounded-pill fw-bold" style="background:#FFF3E0;color:#E65100;font-size:0.65rem;padding:3px 8px;border:1px solid #FFE0B2;">
                                                <i class="fa-solid fa-lock me-1"></i>Chưa đến giờ điểm danh
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <div class="d-flex align-items-center gap-1 px-3 py-1.5 rounded-pill border shadow-sm" style="background: <?= $lsBg ?>; color: <?= $lsClr ?>; font-size: 0.75rem; font-weight: 700;" title="Trạng thái tự động theo lịch học hoặc do Admin cập nhật">
                                        <span class="material-symbols-outlined" style="font-size: 1rem;">
                                            <?= $lst === 'cancelled' ? 'cancel' : ($lst === 'taught' ? 'check_circle' : 'schedule') ?>
                                        </span>
                                        <span><?= $lst === 'cancelled' ? 'Đã hủy bởi Admin' : ($lst === 'taught' ? 'Đã dạy (Hệ thống)' : 'Sắp dạy') ?></span>
                                    </div>
                                    <a href="<?= url('teacher/attendance/' . $class['id'] . '/report') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-bold d-flex align-items-center gap-1" style="font-size: 0.75rem; border-color: var(--outline-variant); color: var(--primary);">
                                        <span class="material-symbols-outlined" style="font-size: 0.9rem;">analytics</span>
                                        Báo cáo chuyên cần
                                    </a>
                                </div>
                            </div>

                            <!-- Sub-tabs navigation -->
                            <ul class="nav nav-tabs mb-4 border-bottom" role="tablist" style="border-color: var(--outline-variant) !important; gap: 4px;">
                                <li class="nav-item">
                                    <button type="button" class="nav-link subtab-btn subtab-btn-<?= $l['id'] ?> <?= $currentSubTab === 'attendance' ? 'active' : '' ?>" 
                                            data-tab="attendance"
                                            onclick="showSubTab(<?= $l['id'] ?>, 'attendance', this)">
                                        <span class="d-inline-flex align-items-center gap-1">
                                            <span>Điểm danh</span>
                                            <?php if (!$canTakeAttendance): ?>
                                                <span class="material-symbols-outlined" style="font-size:0.95rem;color:#E65100;">lock</span>
                                            <?php endif; ?>
                                        </span>
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link subtab-btn subtab-btn-<?= $l['id'] ?> <?= $currentSubTab === 'lesson' ? 'active' : '' ?>" 
                                            data-tab="lesson"
                                            onclick="showSubTab(<?= $l['id'] ?>, 'lesson', this)">
                                        <span>Nội dung bài học</span>
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link subtab-btn subtab-btn-<?= $l['id'] ?> <?= $currentSubTab === 'quizzes' ? 'active' : '' ?>" 
                                            data-tab="quizzes"
                                            onclick="showSubTab(<?= $l['id'] ?>, 'quizzes', this)">
                                        <span>Bài tập</span>
                                    </button>
                                </li>
                            </ul>

                            <!-- Form lưu điểm danh + bài giảng -->
                            <form action="<?= url('teacher/attendance/save') ?>" method="POST" id="form-attendance-<?= $l['id'] ?>" class="m-0">
                                <?= csrfField() ?>
                                <input type="hidden" name="class_id" value="<?= $class['id'] ?>">
                                <input type="hidden" name="lesson_id" value="<?= $l['lesson_id'] ?? 0 ?>">
                                <input type="hidden" name="class_session_id" value="<?= $l['id'] ?>">
                                <input type="hidden" name="session_status" id="form-session-status-<?= $l['id'] ?>" value="<?= $lst ?>">
                                <input type="hidden" name="redirect_to" id="redirect-to-<?= $l['id'] ?>" value="teacher/classes/<?= $class['id'] ?>?tab=lessons&lesson_id=<?= $l['id'] ?>&subtab=<?= $currentSubTab ?>">

                                <!-- PANE 1: Điểm danh -->
                                <div id="subtab-attendance-<?= $l['id'] ?>" class="subtab-content-<?= $l['id'] ?>" <?= $currentSubTab === 'attendance' ? '' : 'style="display: none;"' ?>>
                                    <?php if ($isAttendanceLocked): ?>
                                        <div class="alert border-0 rounded-3 p-3 mb-3 d-flex align-items-center gap-3" style="background: #FFEBEE; color: #C62828; border: 1px solid #FFCDD2 !important;">
                                            <span class="material-symbols-outlined fs-2 text-danger flex-shrink-0">lock</span>
                                            <div>
                                                <div class="fw-bold mb-1" style="font-size: 0.88rem;">Điểm danh đã bị khóa (Quy tắc cuốn chiếu 7 ngày)</div>
                                                <div class="small" style="font-size: 0.8rem; line-height: 1.4;">
                                                    Buổi học này đã diễn ra quá 7 ngày trước (<?= !empty($sessionDate) ? date('d/m/Y', strtotime($sessionDate)) : '' ?>). Giáo viên không được phép thay đổi điểm danh để bảo đảm tính minh bạch dữ liệu.
                                                    <br><span class="text-muted">Vui lòng liên hệ Admin hoặc Manager nếu cần mở khóa điều chỉnh kèm lý do giải trình.</span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php elseif (!$canTakeAttendance): ?>
                                        <div class="alert border-0 rounded-3 p-3 mb-3 d-flex align-items-center gap-3" style="background: #FFF8E1; color: #8C5800; border: 1px solid #FFE082 !important;">
                                            <span class="material-symbols-outlined fs-2 text-warning flex-shrink-0">lock_clock</span>
                                            <div>
                                                <div class="fw-bold mb-1" style="font-size: 0.88rem;">Chưa đến giờ điểm danh buổi học</div>
                                                <div class="small" style="font-size: 0.8rem; line-height: 1.4;">
                                                    <?= e($attCheck['message']) ?>
                                                    <br><span class="text-muted">Hệ thống chỉ cho phép ghi nhận và lưu kết quả điểm danh khi đến đúng thời gian buổi học diễn ra.</span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="small text-outline">Danh sách điểm danh học viên</span>
                                        <div class="d-flex gap-2">
                                            <?php if ($canTakeAttendance): ?>
                                                <button type="button" onclick="markAllInPane(<?= $l['id'] ?>, 'present')" class="btn btn-sm fw-bold rounded-pill" style="background:#E8F5E9;color:#2E7D32;font-size:0.7rem;border:none;padding:4px 10px;">✓ Có mặt hết</button>
                                                <button type="button" onclick="markAllInPane(<?= $l['id'] ?>, 'absent')" class="btn btn-sm fw-bold rounded-pill" style="background:#FFEBEE;color:#C62828;font-size:0.7rem;border:none;padding:4px 10px;">✗ Vắng hết</button>
                                            <?php else: ?>
                                                <span class="badge rounded-pill bg-light text-muted border px-2 py-1" style="font-size:0.7rem;">
                                                    <i class="fa-solid fa-lock me-1"></i> Khóa điểm danh nhanh
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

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
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-2 px-3 mb-3 rounded-3 border bg-light shadow-xs">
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
                                                <span class="badge <?= $attRate >= 80 ? 'bg-success' : ($attRate >= 60 ? 'bg-warning text-dark' : 'bg-danger') ?> rounded-pill px-3 py-1 fw-bold" style="font-size:0.75rem;">
                                                    Chuyên cần: <?= $attRate ?>%
                                                </span>
                                            </div>
                                        </div>

                                        <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
                                            <table class="table table-sm align-middle mb-0" style="font-size: 0.8rem;">
                                                <thead class="sticky-top bg-white">
                                                    <tr class="border-bottom" style="border-color: var(--outline-variant)!important;">
                                                        <th class="py-2 text-outline text-uppercase" style="font-size:0.65rem;">Học viên</th>
                                                        <th class="py-2 text-outline text-uppercase text-center">Trạng thái</th>
                                                        <th class="py-2 text-outline text-uppercase">Ghi chú</th>
                                                        <th class="py-2 text-outline text-uppercase text-center">Hoàn thành</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($students as $s):
                                                        $existing = $curLessonRecords[$s['id']] ?? null;
                                                        $curStatus = $existing['status'] ?? 'present';
                                                        $statusColors = ['present' => '#2E7D32', 'late' => '#E65100', 'absent' => '#C62828'];
                                                        $statusBgs = ['present' => '#E8F5E9', 'late' => '#FFF3E0', 'absent' => '#FFEBEE'];
                                                    ?>
                                                        <tr class="student-row-<?= $l['id'] ?> align-middle" id="row-<?= $l['id'] ?>-<?= $s['id'] ?>" style="border-bottom: 1px solid var(--surface-container-high);">
                                                            <td class="py-2">
                                                                <div class="fw-bold"><?= e($s['full_name']) ?></div>
                                                                <div class="text-outline" style="font-size: 0.7rem;"><?= e($s['email']) ?></div>
                                                            </td>
                                                            <td class="py-2">
                                                                <div class="d-flex gap-1 justify-content-center">
                                                                    <?php foreach (['present' => 'Có mặt', 'late' => 'Muộn', 'absent' => 'Vắng'] as $val => $lbl): 
                                                                        $isActiveStatus = $curStatus === $val;
                                                                        $btnBorder = $isActiveStatus ? $statusColors[$val] : 'var(--outline-variant)';
                                                                        $btnBg = $isActiveStatus ? $statusBgs[$val] : 'transparent';
                                                                        $btnColor = $isActiveStatus ? $statusColors[$val] : 'var(--outline)';
                                                                    ?>
                                                                        <label class="status-btn-<?= $l['id'] ?>-<?= $s['id'] ?> d-flex align-items-center justify-content-center fw-bold rounded-pill px-2 py-1"
                                                                               style="font-size:0.65rem; <?= $canTakeAttendance ? 'cursor:pointer;' : 'cursor:not-allowed; opacity:0.65;' ?> min-width: 52px; border: 1.5px solid <?= $btnBorder ?>; background: <?= $btnBg ?>; color: <?= $btnColor ?>; transition: all 0.15s; margin-bottom: 0;">
                                                                            <input type="radio" name="status[<?= $s['id'] ?>]" value="<?= $val ?>"
                                                                                   <?= $isActiveStatus ? 'checked' : '' ?>
                                                                                   <?= !$canTakeAttendance ? 'disabled' : '' ?>
                                                                                   class="d-none status-radio-<?= $l['id'] ?>"
                                                                                   data-color="<?= $statusColors[$val] ?>"
                                                                                   data-bg="<?= $statusBgs[$val] ?>"
                                                                                   data-student="<?= $s['id'] ?>"
                                                                                   onchange="updateStatusBtnInPane(<?= $l['id'] ?>, this)">
                                                                            <?= $lbl ?>
                                                                        </label>
                                                                    <?php endforeach; ?>
                                                                </div>
                                                            </td>
                                                            <td class="py-2">
                                                                <select name="note[<?= $s['id'] ?>]" class="form-select form-select-sm" <?= !$canTakeAttendance ? 'disabled style="font-size: 0.75rem; padding: 2px 6px; cursor:not-allowed;"' : 'style="font-size: 0.75rem; padding: 2px 6px;"' ?>>
                                                                    <option value="" <?= empty($existing['note']) ? 'selected' : '' ?>>-- Ghi chú --</option>
                                                                    <?php
                                                                    $fixedNotes = ['Có phép', 'Không phép', 'Phụ đạo'];
                                                                    $currentNote = $existing['note'] ?? '';
                                                                    ?>
                                                                    <?php foreach ($fixedNotes as $opt): ?>
                                                                        <option value="<?= $opt ?>" <?= $currentNote === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                                                    <?php endforeach; ?>
                                                                    <?php if (!empty($currentNote) && !in_array($currentNote, $fixedNotes)): ?>
                                                                        <option value="<?= e($currentNote) ?>" selected><?= e($currentNote) ?> (Cũ)</option>
                                                                    <?php endif; ?>
                                                                </select>
                                                            </td>
                                                            <td class="py-2 text-center">
                                                                <input type="checkbox" name="is_completed[<?= $s['id'] ?>]" value="1"
                                                                       <?= !empty($existing['is_completed']) ? 'checked' : '' ?>
                                                                       <?= !$canTakeAttendance ? 'disabled style="width:16px;height:16px;cursor:not-allowed;"' : 'style="width:16px;height:16px;accent-color:var(--primary);"' ?>
                                                                       class="form-check-input">
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center py-4">Lớp chưa có học viên nào.</div>
                                    <?php endif; ?>

                                    <!-- Thanh nút Lưu điểm danh (Nằm bên trong subtab Điểm danh) -->
                                    <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center" style="border-color: var(--outline-variant)!important;">
                                        <span class="small text-outline" id="counts-summary-<?= $l['id'] ?>">0 có mặt / 0 vắng / 0 muộn</span>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if ($isAttendanceLocked): ?>
                                                <button type="button" class="btn btn-secondary fw-bold px-4 py-2" disabled style="font-size: 0.8rem; border-radius: 50px; cursor: not-allowed;">
                                                    <span class="material-symbols-outlined fs-6 align-middle me-1">lock</span>
                                                    Đã khóa điểm danh (Quá 7 ngày)
                                                </button>
                                            <?php elseif ($canTakeAttendance): ?>
                                                <button type="submit" class="btn text-white fw-bold px-4 py-2" style="background:var(--primary); font-size: 0.8rem; border-radius: 50px; box-shadow: 0 4px 12px rgba(26,52,100,0.2);">
                                                    <span class="material-symbols-outlined fs-6 align-middle me-1">save</span>
                                                    Lưu điểm danh & bài học
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-secondary fw-bold px-4 py-2" disabled style="font-size: 0.8rem; border-radius: 50px; cursor: not-allowed;">
                                                    <span class="material-symbols-outlined fs-6 align-middle me-1">lock</span>
                                                    Chưa tới giờ điểm danh
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- PANE 2: Bài học -->
                                <div id="subtab-lesson-<?= $l['id'] ?>" class="subtab-content-<?= $l['id'] ?>" <?= $currentSubTab === 'lesson' ? '' : 'style="display: none;"' ?>>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label fw-bold small mb-1">Tiêu đề bài học <span class="text-danger">*</span></label>
                                            <input type="text" name="lesson_title" class="form-control form-control-sm rounded-2" 
                                                   value="<?= e(!empty($l['lesson_title']) ? $l['lesson_title'] : 'Lesson ' . ($i+1)) ?>" required 
                                                   oninput="document.getElementById('pane-title-<?= $l['id'] ?>').textContent = this.value; document.getElementById('sidebar-title-<?= $l['id'] ?>').textContent = this.value || 'Chưa cập nhật bài học';"
                                                   placeholder="Nhập tiêu đề bài học..." style="font-size:0.8rem;">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bold small mb-1">Link video bài giảng (nếu có)</label>
                                            <input type="url" name="lesson_video_url" class="form-control form-control-sm rounded-2" 
                                                   value="<?= e($l['lesson_video'] ?? '') ?>" 
                                                   placeholder="https://..." style="font-size:0.8rem;">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bold small mb-1">Tóm tắt nội dung bài học</label>
                                            <textarea name="lesson_content" class="form-control form-control-sm rounded-2" rows="3" 
                                                      placeholder="Nội dung tóm tắt..." style="font-size:0.8rem;"><?= e($l['lesson_content'] ?? '') ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Thanh nút Lưu bài học (Nằm bên trong subtab Nội dung bài học) -->
                                    <div class="mt-4 pt-3 border-top d-flex justify-content-end align-items-center" style="border-color: var(--outline-variant)!important;">
                                        <button type="submit" class="btn text-white fw-bold px-4 py-2" style="background:var(--primary); font-size: 0.8rem; border-radius: 50px; box-shadow: 0 4px 12px rgba(26,52,100,0.2);">
                                            <span class="material-symbols-outlined fs-6 align-middle me-1">save</span>
                                            Lưu bài học
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <!-- PANE 3: Bài tập (Quizzes) - Đặt ngoài form điểm danh để tránh lồng form -->
                            <div id="subtab-quizzes-<?= $l['id'] ?>" class="subtab-content-<?= $l['id'] ?>" <?= $currentSubTab === 'quizzes' ? '' : 'style="display: none;"' ?>>
                                <?php 
                                $lessonQuizzes = [];
                                if (!empty($l['lesson_id'])) {
                                    $lessonQuizzes = array_filter($quizzes ?? [], fn($q) => (int)($q['lesson_id'] ?? 0) === (int)$l['lesson_id']);
                                }
                                ?>
                                <!-- Form giao bài tập -->
                                <div class="p-3 bg-light rounded-4 mb-3 border" style="border-color: var(--outline-variant) !important;">
                                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2" style="font-size: 0.85rem; color: var(--on-surface);">
                                        <span class="material-symbols-outlined text-primary fs-5">add_task</span>
                                        <span>Giao bài tập cho buổi học này</span>
                                    </h6>
                                    <form action="<?= url('teacher/classes/' . $class['id'] . '/quizzes/add') ?>" method="POST">
                                        <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>">
                                        <input type="hidden" name="lesson_id" value="<?= $l['lesson_id'] ?? 0 ?>">
                                        <input type="hidden" name="class_session_id" value="<?= $l['id'] ?>">
                                        <input type="hidden" name="redirect_to" value="teacher/classes/<?= $class['id'] ?>?tab=lessons&lesson_id=<?= $l['id'] ?>&subtab=quizzes">
                                        <div class="d-flex flex-column flex-sm-row align-items-stretch gap-2">
                                            <div class="flex-grow-1">
                                                <select name="quiz_id" class="form-select form-select-sm rounded-pill px-3 py-2 fw-medium" required style="font-size:0.8rem; border-color: var(--outline-variant);">
                                                    <option value="">-- Chọn bài tập cần giao --</option>
                                                    <?php 
                                                    $assignedQuizIds = array_column($lessonQuizzes, 'id');
                                                    foreach ($teacherQuizzes ?? [] as $tq): 
                                                        if (in_array($tq['id'], $assignedQuizIds)) continue;
                                                    ?>
                                                        <option value="<?= $tq['id'] ?>">
                                                            <?= e($tq['title']) ?> (<?= $tq['question_count'] ?> câu)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-bold text-nowrap d-inline-flex align-items-center justify-content-center gap-1 shadow-sm" style="font-size:0.8rem;">
                                                <span class="material-symbols-outlined fs-6">assignment_turned_in</span>
                                                <span>Giao bài</span>
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Danh sách bài tập đã giao -->
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold mb-0 text-outline" style="font-size: 0.78rem;">Danh sách bài tập của buổi học này</h6>
                                    <a href="<?= url('teacher/quizzes') ?>" class="small fw-bold text-decoration-none text-primary hover-primary" style="font-size: 0.75rem;">+ Quản lý kho bài tập</a>
                                </div>
                                <div class="d-flex flex-column gap-2" style="max-height: 280px; overflow-y: auto;">
                                    <?php 
                                    $qi = 0;
                                    foreach ($lessonQuizzes as $q): 
                                        $qi++;
                                    ?>
                                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3 border bg-white hover-shadow transition-all" style="border-color: var(--outline-variant) !important;">
                                            <div class="d-flex align-items-center gap-3 overflow-hidden">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                                                     style="width:28px;height:28px;font-size:0.7rem;background:var(--primary);">
                                                    <?= $qi ?>
                                                </div>
                                                <div class="overflow-hidden">
                                                    <div class="fw-bold text-truncate text-dark mb-0" style="font-size:0.82rem;"><?= e($q['title']) ?></div>
                                                    <div class="text-outline small d-flex align-items-center gap-2 flex-wrap" style="font-size:0.72rem;">
                                                        <span><span class="material-symbols-outlined align-middle" style="font-size: 0.85rem;">quiz</span> <?= $q['question_count'] ?> câu</span>
                                                        <?php if (!empty($q['due_date'])): ?>
                                                            <span>· Hạn nộp: <?= date('d/m/Y H:i', strtotime($q['due_date'])) ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-shrink-0 ms-2">
                                                <a href="<?= url('teacher/quizzes/edit/' . $q['id']) ?>"
                                                   class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 fw-medium" style="font-size: 0.7rem;">Sửa</a>
                                                <form action="<?= url('teacher/classes/' . $class['id'] . '/quizzes/remove') ?>" method="POST" class="m-0" onsubmit="return confirm('Bạn có chắc muốn gỡ bài tập này khỏi buổi học?')">
                                                    <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>">
                                                    <input type="hidden" name="quiz_id" value="<?= $q['id'] ?>">
                                                    <input type="hidden" name="lesson_id" value="<?= $l['lesson_id'] ?? 0 ?>">
                                                    <input type="hidden" name="redirect_to" value="teacher/classes/<?= $class['id'] ?>?tab=lessons&lesson_id=<?= $l['id'] ?>&subtab=quizzes">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-medium" style="font-size: 0.7rem;">Gỡ</button>
                                                </form>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <?php if (empty($lessonQuizzes)): ?>
                                        <div class="text-center text-outline py-4 small border rounded-3 bg-light" style="border-color: var(--outline-variant) !important;">
                                            <span class="material-symbols-outlined d-block fs-3 mb-1 opacity-50">assignment_late</span>
                                            Chưa có bài tập nào được giao cho buổi học này.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2" style="font-size:3rem;color:var(--outline-variant);">menu_book</span>
                <p class="fw-bold mb-1">Chưa có buổi học nào.</p>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Tab: Tài liệu giảng dạy -->
        <div id="tab-materials" class="card-custom p-0 overflow-hidden border-0" style="display:none;">
            <?php if (!empty($materials)): ?>
            <div class="d-flex flex-column">
                <?php foreach ($materials as $mat):
                    $icon = "description"; $iconColor = "#E53935";
                    if (str_contains($mat['file_type'], 'pdf')) { $icon = 'picture_as_pdf'; $iconColor = '#d32f2f'; }
                    elseif (str_contains($mat['file_type'], 'word')) { $icon = 'description'; $iconColor = '#1976d2'; }
                    $sizeKB = round(($mat['file_size'] ?? 0) / 1024);
                ?>
                <div class="d-flex align-items-center gap-3 px-4 py-3"
                     style="border-bottom:1px solid var(--surface-container-high);">
                    <span class="material-symbols-outlined" style="color:<?= $iconColor ?>;font-size:1.8rem;flex-shrink:0;"><?= $icon ?></span>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-bold text-truncate" style="font-size:0.875rem;"><?= e($mat['title']) ?></div>
                        <div class="text-outline" style="font-size:0.75rem;"><?= $sizeKB ?> KB</div>
                    </div>
                    <a href="<?= url($mat['file_path']) ?>" target="_blank"
                       class="btn btn-sm rounded-pill fw-bold px-3"
                       style="background:var(--primary-container);color:var(--on-primary-container);border:none;font-size:0.72rem;">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">download</span>
                        Tải xuống
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2" style="font-size:3rem;color:var(--outline-variant);">folder_off</span>
                <p class="fw-bold mb-1">Chưa có tài liệu nào.</p>
            </div>
            <?php endif; ?>
        </div>
        

        
    </div>
</div>

<script>
function showTab(tab, btn) {
    // Ẩn tất cả tab content
    document.querySelectorAll('[id^="tab-"]').forEach(el => el.style.display = 'none');
    // Bỏ active tất cả nav buttons
    document.querySelectorAll('#classTab .nav-link').forEach(b => {
        b.classList.remove('active');
        b.style.background = '';
        b.style.color = '';
    });
    // Hiện tab được chọn
    const tabEl = document.getElementById('tab-' + tab);
    if (tabEl) {
        tabEl.style.display = 'block';
    }
    
    // Tìm button tương ứng nếu không truyền btn trực tiếp
    if (!btn) {
        btn = document.getElementById('btn-tab-' + tab);
    }
    
    if (btn) {
        btn.classList.add('active');
    }
    
    // Cập nhật query parameter mà không load lại trang
    const url = new URL(window.location);
    url.searchParams.set('tab', tab);
    window.history.replaceState({}, '', url);
}

function toggleInfoCol() {
    const infoCol = document.getElementById('class-info-col');
    const contentCol = document.getElementById('class-content-col');
    const icon = document.getElementById('toggle-info-icon');
    const text = document.getElementById('toggle-info-text');
    
    if (!infoCol || !contentCol) return;
    
    if (infoCol.style.display === 'none') {
        infoCol.style.display = 'block';
        contentCol.className = 'col-12 col-lg-8';
        if (icon) icon.textContent = 'visibility_off';
        if (text) text.textContent = 'Ẩn thông tin lớp';
        localStorage.setItem('hideClassInfo', 'false');
    } else {
        infoCol.style.display = 'none';
        contentCol.className = 'col-12 col-lg-12';
        if (icon) icon.textContent = 'info';
        if (text) text.textContent = 'Xem thông tin lớp';
        localStorage.setItem('hideClassInfo', 'true');
    }
}

function selectSession(lessonId) {
    // Ẩn tất cả lesson detail panes
    document.querySelectorAll('.lesson-pane').forEach(el => el.style.display = 'none');
    
    // Hiển thị pane được chọn
    const activePane = document.getElementById('lesson-pane-' + lessonId);
    if (activePane) {
        activePane.style.display = 'block';
    }
    
    // Cập nhật class active cho sidebar
    document.querySelectorAll('.session-list-item').forEach(el => {
        el.classList.remove('active-session');
    });
    const activeItem = document.getElementById('session-item-' + lessonId);
    if (activeItem) {
        activeItem.classList.add('active-session');
    }
    
    // Cập nhật query parameter
    const url = new URL(window.location);
    url.searchParams.set('lesson_id', lessonId);
    const currentSubtab = url.searchParams.get('subtab') || 'attendance';
    window.history.replaceState({}, '', url);
    
    // Đồng bộ subtab hiện tại cho lesson mới
    showSubTab(lessonId, currentSubtab);
    
    // Cập nhật số lượng đếm
    updatePaneCounts(lessonId);
}


function showSubTab(lessonId, tabName, btn) {
    // Ẩn tất cả subtab contents của buổi học này
    document.querySelectorAll('.subtab-content-' + lessonId).forEach(el => el.style.display = 'none');
    
    // Hiện subtab được chọn
    const subTabEl = document.getElementById('subtab-' + tabName + '-' + lessonId);
    if (subTabEl) {
        subTabEl.style.display = 'block';
    }
    
    // Bỏ active tất cả nút subtab của buổi học này
    document.querySelectorAll('.subtab-btn-' + lessonId).forEach(b => {
        b.classList.remove('active');
    });
    
    // Kích hoạt nút hiện tại
    let targetBtn = btn;
    if (!targetBtn) {
        targetBtn = document.querySelector(`.subtab-btn-${lessonId}[data-tab="${tabName}"]`);
    }
    if (targetBtn) {
        targetBtn.classList.add('active');
    }
    
    // Cập nhật query parameter subtab trên URL
    const url = new URL(window.location);
    url.searchParams.set('subtab', tabName);
    window.history.replaceState({}, '', url);

    // Cập nhật giá trị redirect_to trong form nếu có
    const redirectInput = document.getElementById('redirect-to-' + lessonId);
    if (redirectInput && redirectInput.value) {
        try {
            const rUrl = new URL(redirectInput.value, window.location.origin);
            rUrl.searchParams.set('subtab', tabName);
            redirectInput.value = rUrl.pathname.replace(/^\//, '') + rUrl.search;
        } catch (e) {
            // fallback nếu URL tương đối
            if (redirectInput.value.includes('subtab=')) {
                redirectInput.value = redirectInput.value.replace(/subtab=[^&]+/, 'subtab=' + tabName);
            } else {
                redirectInput.value += '&subtab=' + tabName;
            }
        }
    }
}

function updateStatusBtnInPane(lessonId, radio) {
    const studentId = radio.dataset.student;
    const row = document.getElementById('row-' + lessonId + '-' + studentId);
    if (row) {
        row.querySelectorAll('.status-btn-' + lessonId + '-' + studentId).forEach(btn => {
            const r = btn.querySelector('input');
            if (r.checked) {
                btn.style.borderColor = r.dataset.color;
                btn.style.background  = r.dataset.bg;
                btn.style.color       = r.dataset.color;
            } else {
                btn.style.borderColor = 'var(--outline-variant)';
                btn.style.background  = 'transparent';
                btn.style.color       = 'var(--outline)';
            }
        });
    }
    
    updatePaneCounts(lessonId);
}

function markAllInPane(lessonId, status) {
    document.querySelectorAll(`.status-radio-${lessonId}[value="${status}"]`).forEach(r => {
        r.checked = true;
        updateStatusBtnInPane(lessonId, r);
    });
}

function updatePaneCounts(lessonId) {
    const p = document.querySelectorAll(`.status-radio-${lessonId}[value="present"]:checked`).length;
    const a = document.querySelectorAll(`.status-radio-${lessonId}[value="absent"]:checked`).length;
    const l = document.querySelectorAll(`.status-radio-${lessonId}[value="late"]:checked`).length;
    
    const summaryEl = document.getElementById('counts-summary-' + lessonId);
    if (summaryEl) {
        summaryEl.textContent = `${p} có mặt / ${a} vắng / ${l} muộn`;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // 1. Phân tích tham số từ URL
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab') || 'students';
    const activeLessonId = urlParams.get('lesson_id');
    const activeSubtab = urlParams.get('subtab') || 'attendance';
    
    // Hiển thị tab chính
    showTab(activeTab);
    
    // 2. Chọn buổi học mặc định hoặc theo URL
    let defaultLessonBtn = null;
    if (activeLessonId) {
        defaultLessonBtn = document.getElementById('session-item-' + activeLessonId);
    }
    
    if (!defaultLessonBtn) {
        // Mặc định chọn buổi học đầu tiên hoặc buổi học gần nhất chưa dạy
        const items = document.querySelectorAll('.session-list-item');
        if (items.length > 0) {
            defaultLessonBtn = items[0];
            // Ưu tiên chọn buổi học chưa dạy gần nhất
            for (const item of items) {
                if (item.innerHTML.includes('Sắp dạy')) {
                    defaultLessonBtn = item;
                    break;
                }
            }
        }
    }
    
    if (defaultLessonBtn) {
        defaultLessonBtn.click();
        const selId = defaultLessonBtn.id.replace('session-item-', '');
        showSubTab(selId, activeSubtab);
    }
    
    // Cập nhật bộ đếm cho tất cả các buổi học khi load
    document.querySelectorAll('.lesson-pane').forEach(pane => {
        const id = pane.id.replace('lesson-pane-', '');
        updatePaneCounts(id);
    });

    // 3. Khôi phục trạng thái Ẩn/Hiện cột thông tin lớp từ localStorage
    const hideClassInfo = localStorage.getItem('hideClassInfo') === 'true';
    if (hideClassInfo) {
        const infoCol = document.getElementById('class-info-col');
        const contentCol = document.getElementById('class-content-col');
        const icon = document.getElementById('toggle-info-icon');
        const text = document.getElementById('toggle-info-text');
        if (infoCol && contentCol) {
            infoCol.style.display = 'none';
            contentCol.className = 'col-12 col-lg-12';
            if (icon) icon.textContent = 'info';
            if (text) text.textContent = 'Xem thông tin lớp';
        }
    }
});
</script>