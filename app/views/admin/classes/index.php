<?php
$classes      = $classes      ?? [];
$stats        = $stats        ?? [];
$courses      = $courses      ?? [];
$keyword      = $keyword      ?? '';
$filterStatus = $filterStatus ?? '';
$courseId     = $courseId     ?? 0;
?>

<!-- Header -->
<div class="d-flex justify-content-end mb-4">
    <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
    <a href="<?= url('admin/classes/create') ?>" class="btn px-4 py-2.5 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2" style="background-color: var(--primary); box-shadow: 0 4px 15px rgba(26,52,100,0.2);">
        <span class="material-symbols-outlined fs-5">add_circle</span> Thêm lớp học
    </a>
    <?php endif; ?>
</div>

<?php
$pendingClassCount = 0;
if (class_exists('ChangeRequestModel')) {
    try {
        $pendingClassCount = (new ChangeRequestModel())->countPending('class');
    } catch (\Throwable $e) {}
}
?>
<?php if ($pendingClassCount > 0): ?>
<div class="alert alert-warning border-0 shadow-sm rounded-4 d-flex align-items-center justify-content-between p-3 mb-4">
    <div class="d-flex align-items-center gap-2">
        <span class="material-symbols-outlined fs-4 text-warning">pending_actions</span>
        <span>Có <strong><?= $pendingClassCount ?></strong> yêu cầu thay đổi Lớp học đang chờ Manager phê duyệt.</span>
    </div>
    <a href="<?= url((($currentUser['role'] ?? '') === ROLE_MANAGER) ? 'manager/change-requests?entity_type=class&status=pending' : 'admin/change-requests?entity_type=class&status=pending') ?>" class="btn btn-sm btn-warning fw-semibold rounded-pill px-3">
        Xem yêu cầu
    </a>
</div>
<?php endif; ?>

<!-- Filter -->
<form method="GET" action="<?= url('admin/classes') ?>" id="filterForm">
    <!-- Quick Filter Pills -->
    <div class="p-3 mb-3 rounded-4 border bg-white d-flex flex-wrap gap-2 align-items-center shadow-xs">
        <?php
        $curClassStatus = (array)($filterStatus ?? []);
        $classStatusOpts = [
            'all'       => 'Tất cả lớp',
            'active'    => 'Đang mở',
            'pending'   => 'Sắp mở',
            'completed' => 'Kết thúc',
            'inactive'  => 'Tạm dừng',
        ];
        foreach ($classStatusOpts as $cKey => $cLbl):
            $isActive = ($cKey === 'all' && empty($curClassStatus)) || in_array($cKey, $curClassStatus);
            $targetUrl = ($cKey === 'all')
                ? url('admin/classes?' . http_build_query(array_diff_key($_GET, ['status' => ''])))
                : url('admin/classes?' . http_build_query(array_merge($_GET, ['status' => [$cKey], 'page' => 1])));
        ?>
            <a href="<?= e($targetUrl) ?>" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>" style="font-size:0.8rem;">
                <?= e($cLbl) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="p-4 mb-4 rounded-4" style="background:var(--surface-container-low);">
        <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-md-center">
            <div class="d-flex flex-column flex-md-row gap-2 flex-grow-1" style="max-width: 600px;">
                <!-- Search -->
                <div class="position-relative flex-grow-1">
                    <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3"
                          style="color:var(--outline);font-size:1.1rem;pointer-events:none;">search</span>
                    <input type="text" name="q" value="<?= e($keyword) ?>"
                           class="form-control rounded-pill border-0 fw-medium w-100"
                           style="background:white;padding:10px 16px 10px 44px;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);"
                           placeholder="Tìm tên lớp, giáo viên, khóa học...">
                </div>

                <!-- Filter Toggle Button -->
                <?php 
                    $hasFilters = (!empty($filterStatus) || !empty($room) || !empty($schedule) || !empty($capacity));
                ?>
                <button class="btn rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 flex-shrink-0"
                        type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?= $hasFilters ? 'true' : 'false' ?>"
                        style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                    <span class="material-symbols-outlined" style="font-size:1rem;">filter_list</span>
                    Lọc
                    <?php 
                        $filterCount = count((array)($filterStatus ?? [])) + (!empty($room) ? 1 : 0) + (!empty($schedule) ? 1 : 0) + (!empty($capacity) ? 1 : 0);
                        if ($filterCount > 0) echo "<span class='badge bg-primary rounded-circle ms-1'>{$filterCount}</span>";
                    ?>
                </button>

                <button class="btn btn-toggle-columns rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 flex-shrink-0"
                        type="button" id="toggleAllColumnsBtn"
                        style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                    <span class="material-symbols-outlined" style="font-size:1rem;">view_column</span>
                    Hiển thị tất cả cột
                </button>
            </div>

            <!-- Sort -->
            <div class="d-flex align-items-center flex-shrink-0">
                <input type="hidden" name="sort" id="hSort" value="<?= e($sort) ?>">
                <div class="dropdown">
                    <button class="btn rounded-pill fw-bold dropdown-toggle px-3 py-2 d-flex align-items-center gap-1"
                            type="button" data-bs-toggle="dropdown"
                            style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                        <span class="material-symbols-outlined" style="font-size:1rem;">sort</span>
                        <?php
                        $sortMap = ['newest'=>'Mới nhất','oldest'=>'Cũ nhất','name_asc'=>'Tên A–Z','name_desc'=>'Tên Z–A'];
                        echo $sortMap[$sort ?? 'newest'] ?? 'Mới nhất';
                        ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-4 p-2 mt-2" style="min-width:160px;">
                        <?php foreach($sortMap as $k => $v): ?>
                            <li><a class="dropdown-item rounded-3 mb-1 <?= ($sort??'newest')===$k?'active':'' ?>" href="javascript:void(0)" onclick="document.getElementById('hSort').value='<?= e($k) ?>'; document.getElementById('filterForm').submit();"><?= e($v) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Filter Collapse Panel -->
        <div class="collapse <?= $hasFilters ? 'show' : '' ?> mt-3" id="filterCollapse">
            <div class="card card-body border-0 shadow-sm rounded-4" style="background:var(--surface-container-lowest);">
                <div class="row g-4">
                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Trạng thái</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả trạng thái">
                                    <?php 
                                    $selected = (array)($filterStatus ?? []);
                                    $labels = ['active' => 'Đang mở', 'inactive' => 'Tạm dừng', 'completed' => 'Kết thúc'];
                                    $selectedNames = [];
                                    foreach ($selected as $s) {
                                        if (isset($labels[$s])) $selectedNames[] = $labels[$s];
                                    }
                                    if (empty($selectedNames)) {
                                        echo '<span class="text-muted">Tất cả trạng thái</span>';
                                    } elseif (count($selectedNames) === 1) {
                                        echo e($selectedNames[0]);
                                    } else {
                                        echo 'Đã chọn (' . count($selectedNames) . ')';
                                    }
                                    ?>
                                </span>
                                <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                            </button>
                            <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                                <div class="d-flex flex-column gap-2">
                                    <?php 
                                    foreach ($labels as $val => $lbl):
                                        $isChecked = in_array($val, (array)($filterStatus ?? [])); ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="status[]" value="<?= e($val) ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= e($lbl) ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Giáo viên</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả giáo viên">
                                    <?php 
                                    $selectedT = (array)($teacherIds ?? []);
                                    $tNames = [];
                                    $tDict = [];
                                    foreach ($teachers as $t) {
                                        $tDict[$t['id']] = $t['full_name'];
                                    }
                                    foreach ($selectedT as $tid) {
                                        if ($tid === 'empty') $tNames[] = 'Trống (Chưa PC)';
                                        elseif (isset($tDict[$tid])) $tNames[] = $tDict[$tid];
                                    }
                                    if (empty($tNames)) echo '<span class="text-muted">Tất cả giáo viên</span>';
                                    elseif (count($tNames) === 1) echo e($tNames[0]);
                                    else echo 'Đã chọn (' . count($tNames) . ')';
                                    ?>
                                </span>
                                <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                            </button>
                            <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                                <div class="d-flex flex-column gap-2">
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="teacher_ids[]" value="empty" <?= in_array('empty', $selectedT) ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span class="fw-bold">Trống (Chưa phân công)</span>
                                    </label>
                                    <hr class="my-1">
                                    <?php foreach ($teachers as $t):
                                        $isChecked = in_array((string)$t['id'], $selectedT); ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="teacher_ids[]" value="<?= (int)$t['id'] ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= e($t['full_name']) ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Phòng học</h6>
                        <div class="input-group">
                            <div class="input-group-text bg-white border-end-0">
                                <input class="form-check-input mt-0" type="checkbox" name="room_enabled" <?= isset($_GET['room_enabled']) || !empty($room) ? 'checked' : '' ?> onchange="document.getElementById('room_input').disabled = !this.checked; if(!this.checked) document.getElementById('room_input').value = '';">
                            </div>
                            <input type="text" id="room_input" name="room" class="form-control px-3 border-start-0" value="<?= $room === 'empty' ? '' : e($room ?? '') ?>" placeholder="VD: Phòng 101" style="font-size:0.85rem;" <?= !(isset($_GET['room_enabled']) || !empty($room)) ? 'disabled' : '' ?>>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Lịch học</h6>
                        <div class="input-group">
                            <div class="input-group-text bg-white border-end-0">
                                <input class="form-check-input mt-0" type="checkbox" name="schedule_enabled" <?= isset($_GET['schedule_enabled']) || !empty($schedule) ? 'checked' : '' ?> onchange="document.getElementById('schedule_input').disabled = !this.checked; if(!this.checked) document.getElementById('schedule_input').value = '';">
                            </div>
                            <input type="text" id="schedule_input" name="schedule" class="form-control px-3 border-start-0" value="<?= $schedule === 'empty' ? '' : e($schedule ?? '') ?>" placeholder="VD: Thứ 2,4,6" style="font-size:0.85rem;" <?= !(isset($_GET['schedule_enabled']) || !empty($schedule)) ? 'disabled' : '' ?>>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Sĩ số hiện tại (≤)</h6>
                        <div>
                            <input type="number" name="capacity" class="form-control rounded-3 px-3" min="1" step="1" value="<?= $capacity > 0 ? e($capacity) : '' ?>" placeholder="Số học viên tối đa" style="font-size:0.85rem;">
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <?php if ($hasFilters): ?>
                        <a href="<?= url('admin/classes') ?>" class="btn btn-outline-danger rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Xóa lọc</a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Áp dụng</button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Table -->
<div class="card-custom p-0 overflow-hidden border-0 mb-5">
    <div class="table-responsive">
        <table class="table mb-0 align-middle" style="border-collapse:collapse;">
            <thead class="bg-surface-container">
                <tr>
                    <th class="py-4 fw-black text-uppercase" style="padding-left:1.5rem;padding-right:0.875rem;font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);border-bottom:1px solid var(--outline-variant);white-space:nowrap;">STT</th>
                    <th class="column-extra py-4 fw-black text-uppercase" style="padding-left:1.5rem;padding-right:0.875rem;font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);border-bottom:1px solid var(--outline-variant);white-space:nowrap;">ID</th>
                    <th class="py-4 fw-black text-uppercase" style="padding-left:0.875rem;padding-right:0.875rem;font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);border-bottom:1px solid var(--outline-variant);white-space:nowrap;">Lớp học</th>
                    <th class="py-4 fw-black text-uppercase" style="padding-left:0.875rem;padding-right:0.875rem;font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);border-bottom:1px solid var(--outline-variant);white-space:nowrap;">Khóa học</th>
                    <th class="py-4 fw-black text-uppercase" style="padding-left:0.875rem;padding-right:0.875rem;font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);border-bottom:1px solid var(--outline-variant);white-space:nowrap;">Giáo viên</th>
                    <th class="py-4 fw-black text-uppercase" style="padding-left:0.875rem;padding-right:0.875rem;font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);border-bottom:1px solid var(--outline-variant);white-space:nowrap;">Phòng / Lịch học</th>
                    <th class="py-4 fw-black text-uppercase" style="padding-left:0.875rem;padding-right:0.875rem;font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);border-bottom:1px solid var(--outline-variant);white-space:nowrap;">Sĩ số</th>
                    <th class="py-4 fw-black text-uppercase" style="padding-left:0.875rem;padding-right:0.875rem;font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);border-bottom:1px solid var(--outline-variant);white-space:nowrap;">Tiến độ</th>
                    <th class="column-extra py-4 fw-black text-uppercase" style="padding-left:0.875rem;padding-right:0.875rem;font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);border-bottom:1px solid var(--outline-variant);white-space:nowrap;">Số bài học</th>
                    <th class="py-4 fw-black text-uppercase text-center" style="padding-left:0.875rem;padding-right:0.875rem;font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);border-bottom:1px solid var(--outline-variant);white-space:nowrap;">Trạng thái</th>
                    <th class="py-4 fw-black text-uppercase column-extra" style="padding-left:0.875rem;padding-right:0.875rem;font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);border-bottom:1px solid var(--outline-variant);white-space:nowrap;">Ngày tạo</th>
                    <th class="py-4 fw-black text-uppercase column-extra" style="padding-left:0.875rem;padding-right:0.875rem;font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);border-bottom:1px solid var(--outline-variant);white-space:nowrap;">Cập nhật</th>
                    <th class="py-4 fw-black text-uppercase text-end" style="padding-left:0.875rem;padding-right:1.5rem;font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);border-bottom:1px solid var(--outline-variant);white-space:nowrap;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $stt = isset($page, $limit) ? ($page - 1) * $limit + 1 : (isset($stt) ? $stt : 1); ?>
            <?php if (!empty($classes)): ?>
                <?php foreach ($classes as $c):
                    $st  = $c['status'] ?? 'active';
                    $max = (int)($c['max_students'] ?? 1);
                    $cur = (int)($c['student_count'] ?? 0);
                    $pct = $max > 0 ? min(100, round($cur/$max*100)) : 0;
                    $full= $pct >= 100;
                    [$stBg,$stColor,$stText] = match($st) {
                        'active'    => ['var(--secondary-container)','var(--on-secondary-container)','Active'],
                        'inactive'  => ['var(--tertiary-container)','var(--on-tertiary-container)','Paused'],
                        'completed' => ['var(--surface-container-high)','var(--outline)','Finished'],
                        default     => ['var(--surface-container-high)','var(--outline)',$st],
                    };
                    $tName  = $c['teacher_name'] ?? '';
                    $tWords = explode(' ', trim($tName));
                    $tInit  = $tName ? (count($tWords)>=2 ? mb_strtoupper(mb_substr($tWords[0],0,1).mb_substr(end($tWords),0,1)) : mb_strtoupper(mb_substr($tName,0,2))) : '?';
                    $tColors= ['#16538E','#1565C0','#D4A800','#7B1FA2','#0277BD'];
                    $tBg    = $tName ? $tColors[crc32($tName)%count($tColors)] : '#aaa';
                ?>
                <tr style="border-bottom:1px solid var(--surface-container-high);transition:background .15s;"
                    onmouseover="this.style.background='var(--surface-container)'"
                    onmouseout="this.style.background=''">

                    <td class="py-4 fw-bold" style="padding-left:1.5rem;color:var(--outline);font-size:0.82rem;">
                            <span class="fw-bold text-outline"><?= $stt++ ?></span>
                        </td>
                        <td class="column-extra py-4 fw-bold" style="padding-left:1.5rem;color:var(--outline);font-size:0.82rem;">
                        LV-<?= str_pad($c['id'],4,'0',STR_PAD_LEFT) ?>
                    </td>

                    <td class="px-3 py-4">
                        <div class="d-flex align-items-center gap-2">
                            <img src="<?= class_image($c['image'] ?? null) ?>" alt="<?= e($c['name']) ?>" class="rounded-3 flex-shrink-0 object-fit-cover shadow-sm" style="width:42px;height:42px;border:1px solid var(--outline-variant);" loading="lazy">
                            <div>
                                <a href="<?= url('admin/classes/'.$c['id']) ?>"
                                   class="fw-bold d-block text-decoration-none mb-0"
                                   style="color:var(--on-surface);font-size:0.9rem;transition:color .15s;"
                                   onmouseover="this.style.color='var(--primary)'"
                                   onmouseout="this.style.color='var(--on-surface)'">
                                    <?= e($c['name']) ?>
                                </a>
                            </div>
                        </div>
                    </td>

                    <td class="px-3 py-4">
                        <span class="fw-medium" style="font-size:0.875rem;color:var(--on-surface-variant);">
                            <?= e($c['course_name'] ?? '—') ?>
                        </span>
                    </td>

                    <td class="px-3 py-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                                 style="width:32px;height:32px;background:<?= $tBg ?>;font-size:0.68rem;"><?= $tInit ?></div>
                            <span class="fw-semibold" style="font-size:0.875rem;color:var(--on-surface);">
                                <?= $tName ? e($tName) : '<span style="color:var(--outline);font-size:0.82rem;">Chưa phân công</span>' ?>
                            </span>
                        </div>
                    </td>

                    <td class="px-3 py-4">
                        <p class="mb-0 fw-medium" style="font-size:0.875rem;"><?= $c['room'] ? e($c['room']) : '<span style="color:var(--outline)">—</span>' ?></p>
                        <?php if (!empty($c['schedule'])): ?>
                        <p class="mb-0" style="font-size:0.75rem;color:var(--outline);"><?= e($c['schedule']) ?></p>
                        <?php endif; ?>
                    </td>

                    <td class="px-3 py-4">
                        <span class="fw-bold" style="font-size:0.875rem; color:var(--on-surface);"><?= $cur ?>/<?= $max ?></span>
                    </td>

                    <td class="px-3 py-4">
                        <?php
                        $progressTotal = max(1, (int)($c['total_sessions'] ?? 0));
                        $progressTaught = (int)($c['taught_sessions'] ?? 0);
                        $progressPct = $progressTotal > 0 ? min(100, (int) round(($progressTaught / $progressTotal) * 100)) : 0;
                        ?>
                        <div class="small text-outline mb-1"><?= $progressTaught ?>/<?= $progressTotal ?> buổi</div>
                        <div class="progress" style="height:8px;border-radius:999px;background:var(--surface-container-high);">
                            <div class="progress-bar rounded-pill" style="width:<?= $progressPct ?>%;background:<?= $progressPct >= 80 ? '#2E7D32' : ($progressPct >= 50 ? '#FFB300' : 'var(--primary)') ?>;transition:width .3s ease;"></div>
                        </div>
                        <div class="small fw-bold mt-1 text-primary"><?= $progressPct ?>%</div>
                    </td>

                    <td class="px-3 py-4 column-extra">
                        <span class="fw-semibold" style="font-size:0.875rem;color:var(--on-surface);">
                            <?= (int)($c['lesson_count'] ?? 0) ?> bài
                        </span>
                    </td>

                    <td class="px-3 py-4 text-center">
                        <span class="badge rounded-pill fw-bold text-uppercase"
                              style="background:<?= $stBg ?>;color:<?= $stColor ?>;font-size:0.65rem;padding:5px 12px;letter-spacing:0.06em;">
                            <?= $stText ?>
                        </span>
                    </td>

                    <td class="px-3 py-4 column-extra">
                        <span class="fw-medium" style="font-size:0.875rem;color:var(--on-surface);">
                            <?= !empty($c['created_at']) ? formatDateTime($c['created_at']) : '—' ?>
                        </span>
                    </td>

                    <td class="px-3 py-4 column-extra">
                        <span class="fw-medium" style="font-size:0.875rem;color:var(--on-surface);">
                            <?= !empty($c['updated_at']) ? formatDateTime($c['updated_at']) : '—' ?>
                        </span>
                    </td>

                    <td class="py-4 text-end" style="padding-right:1.5rem;">
                        <div class="dropdown">
                            <button class="btn btn-link text-outline p-2 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Cài đặt">
                                <span class="material-symbols-outlined fs-5">settings</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2">
                                <li><a class="dropdown-item d-flex align-items-center gap-2" href="<?= url('admin/classes/'.(int)$c['id']) ?>"><span class="material-symbols-outlined" style="font-size: 1.1rem;">visibility</span> Xem</a></li>
                                <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                                <li><a class="dropdown-item d-flex align-items-center gap-2" href="<?= url('admin/classes/edit/'.(int)$c['id']) ?>"><span class="material-symbols-outlined" style="font-size: 1.1rem;">edit</span> Sửa</a></li>
                                <?php if ($cur === 0): ?>
                                <li>
                                    <form action="<?= url('admin/classes/delete/'.(int)$c['id']) ?>" method="POST" class="d-inline form-del w-100" data-name="<?= e($c['name']) ?>" data-count="<?= (int)$cur ?>">
                                        <?= csrfField() ?>
                                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger w-100 text-start border-0 bg-transparent"><span class="material-symbols-outlined" style="font-size: 1.1rem;">delete</span> Xóa</button>
                                    </form>
                                </li>
                                <?php endif; ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="100" class=" text-center py-5">
                        <span class="material-symbols-outlined d-block mb-2" style="font-size:3rem;color:var(--outline-variant);">class</span>
                        <p class="fw-bold mb-1">Chưa có lớp học nào</p>
                        <p class="fw-medium mb-3" style="font-size:0.875rem;color:var(--outline);">
                            <?= ($keyword||$filterStatus) ? 'Không tìm thấy kết quả phù hợp.' : 'Bắt đầu bằng cách tạo lớp học đầu tiên.' ?>
                        </p>
                        <?php if (!$keyword && !$filterStatus && (($currentUser['role'] ?? '') !== ROLE_MANAGER)): ?>
                        <a href="<?= url('admin/classes/create') ?>"
                           class="btn rounded-pill fw-bold px-4 py-2 text-white"
                           style="background:var(--primary);border:none;">
                            <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">add</span>Tạo lớp học
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2"
         style="border-top:1px solid var(--surface-container-high);background:var(--surface-container-low);">
        <p class="mb-0 fw-bold" style="font-size:0.75rem;color:var(--outline);">
            Hiển thị <strong><?= count($classes ?? []) ?></strong> / <strong><?= $total ?? 0 ?></strong> lớp học
        </p>

        <?php if (($totalPages ?? 1) > 1): ?>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1">
                <!-- Prev -->
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/classes?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_left</span>
                    </a>
                </li>

                <!-- Pages -->
                <?php
                $totalP = $totalPages ?? 1;
                $curP   = $page ?? 1;
                $start  = max(1, $curP - 2);
                $end    = min($totalP, $curP + 2);
                if ($start > 1): ?>
                <li class="page-item">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-transparent text-outline" style="width:32px;height:32px;"
                       href="<?= url('admin/classes?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a>
                </li>
                <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <?php endif; ?>

                <?php for ($p = $start; $p <= $end; $p++): ?>
                <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === $curP ? 'bg-primary-custom text-white shadow-sm' : 'bg-transparent text-outline' ?>"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/classes?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>

                <?php if ($end < $totalP): ?>
                <?php if ($end < $totalP - 1): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <li class="page-item">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-transparent text-outline" style="width:32px;height:32px;"
                       href="<?= url('admin/classes?' . http_build_query(array_merge($_GET, ['page' => $totalP]))) ?>"><?= $totalP ?></a>
                </li>
                <?php endif; ?>

                <!-- Next -->
                <li class="page-item <?= ($page ?? 1) >= ($totalPages ?? 1) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/classes?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_right</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php else: ?>
        <a href="<?= url('admin/classes/create') ?>"
           class="btn btn-sm rounded-pill fw-bold d-inline-flex align-items-center gap-1"
           style="background:var(--primary-container);color:var(--on-primary-container);border:none;font-size:0.78rem;">
            <span class="material-symbols-outlined" style="font-size:0.9rem;">add</span>Thêm lớp mới
        </a>
        <?php endif; ?>
    </div>
</div>




<script>
document.querySelectorAll('.form-del').forEach(f => {
    f.addEventListener('submit', e => {
        e.preventDefault();
        const count = parseInt(f.dataset.count || 0);
        if (count > 0) {
            alert('Không thể xóa lớp "' + f.dataset.name + '" vì đang có ' + count + ' học viên.');
            return;
        }
        if (confirm('Xóa lớp "' + f.dataset.name + '"?\nHành động này không thể hoàn tác.')) {
            f.submit();
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const items = document.querySelectorAll('.filter-checkbox-item');
    items.forEach(item => {
        item.addEventListener('change', function() {
            const textSpan = this.closest('.dropdown').querySelector('.filter-dropdown-text');
            const checked = this.closest('.dropdown-menu').querySelectorAll('input:checked');
            
            if (checked.length === 0) {
                const mutedSpan = document.createElement('span');
                mutedSpan.className = 'text-muted';
                mutedSpan.textContent = textSpan.dataset.default || '';
                textSpan.replaceChildren(mutedSpan);
            } else if (checked.length === 1) {
                let lbl = checked[0].nextElementSibling.textContent.trim();
                textSpan.textContent = lbl;
            } else {
                textSpan.textContent = 'Đã chọn (' + checked.length + ')';
            }
        });
    });
});
</script>