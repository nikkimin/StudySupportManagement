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
                ['group',          'Sĩ số', $totalStudents . ' học viên (Tối đa: ' . ($class['max_students']??0) . ')'],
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
                    <span class="fw-bold" style="font-size:0.72rem;color:var(--primary);"><?= $progPct ?>% (<?= $tauSess ?>/<?= $totSess ?> buổi)</span>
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
        <ul class="nav nav-pills mb-3 gap-2" id="classTab">
            <li class="nav-item">
                <button class="nav-link active fw-bold rounded-pill px-4"
                        style="background:var(--primary);color:white;border:none;font-size:0.875rem;"
                        id="btn-tab-students"
                        onclick="showTab('students',this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">group</span>
                    Học viên (<?= $totalStudents ?>)
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold rounded-pill px-4"
                        style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:0.875rem;"
                        id="btn-tab-lessons"
                        onclick="showTab('lessons',this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">calendar_month</span>
                    Buổi học (<?= count($lessons) ?>)
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold rounded-pill px-4"
                        style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:0.875rem;"
                        id="btn-tab-materials"
                        onclick="showTab('materials',this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">folder</span>
                    Tài liệu giảng dạy (<?= count($materials ?? []) ?>)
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
                    <?php foreach ($lessons as $i => $l):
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
                        $canTakeAttendance = $attCheck['allowed'];
                    ?>
                        <div class="lesson-pane p-4" id="lesson-pane-<?= $l['id'] ?>" style="display: none; height: 100%; overflow-y: auto;">
                            <!-- Header bài học -->
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3 pb-3 border-bottom" style="border-color: var(--outline-variant)!important;">
                                <div>
                                    <h5 class="fw-bolder mb-1">Buổi <?= $orderNum ?>: <span id="pane-title-<?= $l['id'] ?>"><?= $hasRealLesson ? e($displayTitle) : ('Lesson ' . $orderNum) ?></span></h5>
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
                                        <?php if (!$canTakeAttendance): ?>
                                            <span class="badge rounded-pill fw-bold" style="background:#FFF3E0;color:#E65100;font-size:0.65rem;padding:3px 8px;border:1px solid #FFE0B2;">
                                                <i class="fa-solid fa-lock me-1"></i>Chưa đến giờ điểm danh
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <div class="d-flex align-items-center gap-1 bg-light px-2 py-1 rounded-pill border shadow-sm">
                                        <label for="select-status-<?= $l['id'] ?>" class="small fw-bold text-muted mb-0" style="font-size:0.75rem;">Cài đặt:</label>
                                        <select class="form-select form-select-sm border-0 bg-transparent fw-bold text-primary session-status-dropdown" 
                                                id="select-status-<?= $l['id'] ?>" 
                                                data-can-attend="<?= $canTakeAttendance ? '1' : '0' ?>"
                                                style="font-size:0.75rem; width:auto; cursor:pointer; box-shadow:none; padding-left: 4px;" 
                                                onchange="onSessionStatusDropdownChange(<?= (int)$class['id'] ?>, <?= (int)$l['id'] ?>, this.value)">
                                            <option value="upcoming" <?= $lst === 'upcoming' ? 'selected' : '' ?>>Sắp dạy</option>
                                            <option value="taught" <?= $lst === 'taught' ? 'selected' : '' ?> <?= (!$canTakeAttendance && $lst !== 'taught') ? 'disabled' : '' ?>>Đã dạy<?= (!$canTakeAttendance && $lst !== 'taught') ? ' (Chưa tới giờ)' : '' ?></option>
                                            <option value="cancelled" <?= $lst === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
                                        </select>
                                        <span id="spinner-status-<?= $l['id'] ?>" class="spinner-border spinner-border-sm text-primary d-none" role="status" style="width: 12px; height: 12px;"></span>
                                    </div>
                                    <a href="<?= url('teacher/attendance/' . $class['id'] . '/report') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-bold d-flex align-items-center gap-1" style="font-size: 0.75rem; border-color: var(--outline-variant); color: var(--primary);">
                                        <span class="material-symbols-outlined" style="font-size: 0.9rem;">analytics</span>
                                        Báo cáo chuyên cần
                                    </a>
                                </div>
                            </div>

                            <!-- Sub-tabs navigation -->
                            <ul class="nav nav-tabs mb-4 border-bottom-0" role="tablist" style="gap: 5px;">
                                <li class="nav-item">
                                    <button class="nav-link subtab-btn-<?= $l['id'] ?> active rounded-top fw-bold" 
                                            onclick="showSubTab(<?= $l['id'] ?>, 'attendance', this)"
                                            style="font-size:0.8rem; border: 1.5px solid var(--outline-variant); border-bottom: none; color: var(--on-surface-variant);">
                                        Điểm danh
                                        <?php if (!$canTakeAttendance): ?>
                                            <span class="material-symbols-outlined align-middle ms-1" style="font-size:0.85rem;color:#E65100;">lock</span>
                                        <?php endif; ?>
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link subtab-btn-<?= $l['id'] ?> rounded-top fw-bold" 
                                            onclick="showSubTab(<?= $l['id'] ?>, 'lesson', this)"
                                            style="font-size:0.8rem; border: 1.5px solid transparent; border-bottom: none; color: var(--outline);">
                                        Nội dung bài học
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link subtab-btn-<?= $l['id'] ?> rounded-top fw-bold" 
                                            onclick="showSubTab(<?= $l['id'] ?>, 'quizzes', this)"
                                            style="font-size:0.8rem; border: 1.5px solid transparent; border-bottom: none; color: var(--outline);">
                                        Bài tập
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
                                <input type="hidden" name="redirect_to" value="teacher/classes/<?= $class['id'] ?>?tab=lessons&lesson_id=<?= $l['id'] ?>">

                                <!-- PANE 1: Điểm danh -->
                                <div id="subtab-attendance-<?= $l['id'] ?>" class="subtab-content-<?= $l['id'] ?>">
                                    <?php if (!$canTakeAttendance): ?>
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

                                    <?php if (!empty($students)): ?>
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
                                </div>

                                <!-- PANE 2: Bài học -->
                                <div id="subtab-lesson-<?= $l['id'] ?>" class="subtab-content-<?= $l['id'] ?>" style="display: none;">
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
                                </div>

                                <!-- Thanh nút Lưu (Dành cho tab Điểm danh và Bài học) -->
                                <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center" id="save-bar-<?= $l['id'] ?>" style="border-color: var(--outline-variant)!important;">
                                    <span class="small text-outline" id="counts-summary-<?= $l['id'] ?>">0 có mặt / 0 vắng / 0 muộn</span>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if ($canTakeAttendance): ?>
                                            <button type="submit" class="btn text-white fw-bold px-4 py-2" style="background:var(--primary); font-size: 0.8rem; border-radius: 50px; box-shadow: 0 4px 12px rgba(26,52,100,0.2);">
                                                <span class="material-symbols-outlined fs-6 align-middle me-1">save</span>
                                                Lưu điểm danh & bài học
                                            </button>
                                        <?php else: ?>
                                            <button type="button" id="btn-save-att-<?= $l['id'] ?>" class="btn btn-secondary fw-bold px-4 py-2" disabled style="font-size: 0.8rem; border-radius: 50px; cursor: not-allowed;">
                                                <span class="material-symbols-outlined fs-6 align-middle me-1">lock</span>
                                                Chưa tới giờ điểm danh
                                            </button>
                                            <button type="submit" id="btn-save-les-<?= $l['id'] ?>" class="btn text-white fw-bold px-4 py-2 d-none" style="background:var(--primary); font-size: 0.8rem; border-radius: 50px; box-shadow: 0 4px 12px rgba(26,52,100,0.2);">
                                                <span class="material-symbols-outlined fs-6 align-middle me-1">save</span>
                                                Lưu bài học
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </form>

                            <!-- PANE 3: Bài tập (Quizzes) - Đặt ngoài form điểm danh để tránh lồng form -->
                            <div id="subtab-quizzes-<?= $l['id'] ?>" class="subtab-content-<?= $l['id'] ?>" style="display: none;">
                                <?php 
                                $lessonQuizzes = [];
                                if (!empty($l['lesson_id'])) {
                                    $lessonQuizzes = array_filter($quizzes ?? [], fn($q) => (int)($q['lesson_id'] ?? 0) === (int)$l['lesson_id']);
                                }
                                ?>
                                <!-- Form giao bài tập -->
                                <div class="p-3 bg-light rounded-3 mb-3 border">
                                    <h6 class="fw-bold mb-2" style="font-size: 0.8rem;"><span class="material-symbols-outlined fs-6 align-middle me-1">add_task</span> Giao bài tập cho buổi học này</h6>
                                    <form action="<?= url('teacher/classes/' . $class['id'] . '/quizzes/add') ?>" method="POST" class="row g-2 align-items-center">
                                        <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>">
                                        <input type="hidden" name="lesson_id" value="<?= $l['lesson_id'] ?? 0 ?>">
                                        <input type="hidden" name="class_session_id" value="<?= $l['id'] ?>">
                                        <input type="hidden" name="redirect_to" value="teacher/classes/<?= $class['id'] ?>?tab=lessons&lesson_id=<?= $l['id'] ?>">
                                        <div class="col-8">
                                            <select name="quiz_id" class="form-select form-select-sm" required style="font-size:0.75rem;">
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
                                        <div class="col-4">
                                            <button type="submit" class="btn text-white fw-bold px-3 py-1 w-100 btn-sm" style="background:var(--primary); font-size:0.75rem;">Giao bài</button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Danh sách bài tập đã giao -->
                                <h6 class="fw-bold mb-2 text-outline" style="font-size: 0.75rem;">Danh sách bài tập của buổi học này</h6>
                                <div class="d-flex flex-column gap-2" style="max-height: 250px; overflow-y: auto;">
                                    <?php 
                                    $qi = 0;
                                    foreach ($lessonQuizzes as $q): 
                                        $qi++;
                                    ?>
                                        <div class="d-flex align-items-center gap-3 p-3 rounded-3 border bg-white">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                                                 style="width:24px;height:24px;font-size:0.65rem;background:var(--primary);">
                                                <?= $qi ?>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <div class="fw-bold text-truncate" style="font-size:0.8rem;"><?= e($q['title']) ?></div>
                                                <div class="text-outline" style="font-size:0.7rem;">
                                                    <?= $q['question_count'] ?> câu hỏi
                                                    <?php if (!empty($q['due_date'])): ?>
                                                        · Hạn: <?= date('d/m/Y H:i', strtotime($q['due_date'])) ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <a href="<?= url('teacher/quizzes/edit/' . $q['id']) ?>"
                                                   class="btn btn-sm btn-outline-secondary px-2 py-1" style="font-size: 0.65rem;">Sửa</a>
                                                <form action="<?= url('teacher/classes/' . $class['id'] . '/quizzes/remove') ?>" method="POST" class="m-0" onsubmit="return confirm('Bạn có chắc muốn gỡ bài tập này?')">
                                                    <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>">
                                                    <input type="hidden" name="quiz_id" value="<?= $q['id'] ?>">
                                                    <input type="hidden" name="lesson_id" value="<?= $l['lesson_id'] ?? 0 ?>">
                                                    <input type="hidden" name="redirect_to" value="teacher/classes/<?= $class['id'] ?>?tab=lessons&lesson_id=<?= $l['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger px-2 py-1 text-white" style="font-size: 0.65rem; background:#c62828;">Gỡ</button>
                                                </form>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <?php if (empty($lessonQuizzes)): ?>
                                        <div class="text-center text-outline py-3 small">Chưa có bài tập nào được giao cho buổi học này.</div>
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
        b.style.background = 'var(--surface-container-high)';
        b.style.color      = 'var(--on-surface)';
    });
    // Hiện tab được chọn
    const tabEl = document.getElementById('tab-' + tab);
    if (tabEl) {
        tabEl.style.display = 'block';
    }
    
    // Tìm button tương ứng nếu không truyền btn trực tiếp (ví dụ khi gọi từ URL check)
    if (!btn) {
        btn = document.getElementById('btn-tab-' + tab);
    }
    
    if (btn) {
        btn.style.background = 'var(--primary)';
        btn.style.color      = 'white';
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
    
    // Bỏ active tất cả các mục trong danh sách cột trái
    document.querySelectorAll('.session-list-item').forEach(el => {
        el.style.background = 'transparent';
    });
    
    // Kích hoạt mục hiện tại
    const activeItem = document.getElementById('session-item-' + lessonId);
    if (activeItem) {
        activeItem.style.background = 'rgba(26, 52, 100, 0.05)';
    }
    
    // Cập nhật query parameter
    const url = new URL(window.location);
    url.searchParams.set('lesson_id', lessonId);
    window.history.replaceState({}, '', url);
    
    // Cập nhật số lượng đếm
    updatePaneCounts(lessonId);
}

function onSessionStatusDropdownChange(classId, sessionId, newStatus) {
    const pane = document.getElementById('lesson-pane-' + sessionId);
    const selectEl = document.getElementById('select-status-' + sessionId);

    if (newStatus === 'taught' && selectEl && selectEl.dataset.canAttend === '0') {
        alert('Chưa tới ngày học hoặc chưa đến giờ dạy buổi học này. Hệ thống chỉ cho phép chuyển sang trạng thái "Đã dạy" khi đến đúng giờ học.');
        selectEl.value = 'upcoming';
        return;
    }

    const titleInput = pane ? pane.querySelector('input[name="lesson_title"]') : null;
    const contentInput = pane ? pane.querySelector('textarea[name="lesson_content"]') : null;
    const lessonTitle = titleInput ? titleInput.value.trim() : '';
    const lessonContent = contentInput ? contentInput.value.trim() : '';
    
    const isPlaceholderTitle = /^Lesson\s+\d+$/i.test(lessonTitle);
    const hasLesson = lessonTitle !== '' && (!isPlaceholderTitle || lessonContent !== '');

    if (newStatus === 'taught' && !hasLesson) {
        alert('Không thể đặt trạng thái "Đã dạy" do buổi học chưa có nội dung bài học. Đã chuyển về "Sắp dạy". Vui lòng cập nhật tiêu đề và tóm tắt nội dung bài học trước khi lưu.');
        if (selectEl) {
            selectEl.value = 'upcoming';
        }
        newStatus = 'upcoming';
    }

    // Đồng bộ vào input hidden của form
    const formStatusInput = document.getElementById('form-session-status-' + sessionId);
    if (formStatusInput) {
        formStatusInput.value = newStatus;
    }

    // Gọi AJAX đồng bộ trạng thái
    const spinner = document.getElementById('spinner-status-' + sessionId);
    if (spinner) spinner.classList.remove('d-none');

    const formData = new FormData();
    formData.append('status', newStatus);
    formData.append('lesson_title', lessonTitle);
    formData.append('lesson_content', lessonContent);

    fetch(`<?= url('teacher/classes/') ?>${classId}/sessions/${sessionId}/status`, {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (spinner) spinner.classList.add('d-none');
        if (data.success) {
            // Cập nhật badge trong header
            const paneBadge = document.getElementById('pane-badge-' + sessionId);
            if (paneBadge) {
                paneBadge.textContent = data.label;
                paneBadge.style.background = data.badge_bg;
                paneBadge.style.color = data.badge_color;
            }

            // Cập nhật badge ở danh sách sidebar trái
            const sidebarBadge = document.getElementById('sidebar-badge-' + sessionId);
            if (sidebarBadge) {
                sidebarBadge.textContent = data.label;
                sidebarBadge.style.background = data.badge_bg;
                sidebarBadge.style.color = data.badge_color;
            }

            // Cập nhật màu vòng tròn ở sidebar trái
            const sidebarCircle = document.getElementById('sidebar-circle-' + sessionId);
            if (sidebarCircle) {
                if (data.status === 'taught' || data.status === 'completed') {
                    sidebarCircle.style.background = 'var(--primary)';
                } else if (data.status === 'cancelled') {
                    sidebarCircle.style.background = '#c62828';
                } else {
                    sidebarCircle.style.background = 'var(--outline)';
                }
            }

            // Đồng bộ lại dropdown nếu server có điều chỉnh (ví dụ ép về upcoming)
            if (selectEl && selectEl.value !== data.status) {
                selectEl.value = data.status;
            }

            if (data.warning) {
                alert(data.warning);
            }
        } else {
            alert(data.message || 'Lỗi khi cập nhật trạng thái.');
            if (selectEl && data.status) {
                selectEl.value = data.status;
            }
        }
    })
    .catch(err => {
        if (spinner) spinner.classList.add('d-none');
        console.error(err);
    });
}

function showSubTab(lessonId, tabName, btn) {
    // Ẩn tất cả subtab contents
    document.querySelectorAll('.subtab-content-' + lessonId).forEach(el => el.style.display = 'none');
    
    // Hiện subtab được chọn
    const subTabEl = document.getElementById('subtab-' + tabName + '-' + lessonId);
    if (subTabEl) {
        subTabEl.style.display = 'block';
    }
    
    // Bỏ active tất cả nút subtab
    document.querySelectorAll('.subtab-btn-' + lessonId).forEach(b => {
        b.style.borderColor = 'transparent';
        b.style.color = 'var(--outline)';
        b.classList.remove('active');
    });
    
    // Kích hoạt nút hiện tại
    if (btn) {
        btn.style.borderColor = 'var(--outline-variant)';
        btn.style.color = 'var(--on-surface-variant)';
        btn.classList.add('active');
    }
    
    // Ẩn thanh nút Lưu khi ở tab Bài tập
    const saveBar = document.getElementById('save-bar-' + lessonId);
    if (saveBar) {
        saveBar.style.display = (tabName === 'quizzes') ? 'none' : 'flex';
    }

    // Điều khiển nút lưu cho ca học chưa tới giờ điểm danh
    const btnSaveAtt = document.getElementById('btn-save-att-' + lessonId);
    const btnSaveLes = document.getElementById('btn-save-les-' + lessonId);
    if (btnSaveAtt && btnSaveLes) {
        if (tabName === 'attendance') {
            btnSaveAtt.classList.remove('d-none');
            btnSaveLes.classList.add('d-none');
        } else if (tabName === 'lesson') {
            btnSaveAtt.classList.add('d-none');
            btnSaveLes.classList.remove('d-none');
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