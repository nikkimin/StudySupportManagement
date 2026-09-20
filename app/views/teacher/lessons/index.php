<?php 
$statusLabel = ['upcoming' => 'Sắp dạy', 'taught' => 'Đã dạy', 'cancelled' => 'Đã hủy'];
$statusStyle = [
    'upcoming'  => ['bg' => '#E3F2FD', 'dot' => '#1565C0', 'txt' => '#1565C0', 'icon' => 'schedule',     'gradient' => 'linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%)'],
    'taught'    => ['bg' => '#E8F5E9', 'dot' => '#2E7D32', 'txt' => '#2E7D32', 'icon' => 'check_circle', 'gradient' => 'linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%)'],
    'cancelled' => ['bg' => '#FFEBEE', 'dot' => '#C62828', 'txt' => '#C62828', 'icon' => 'cancel',       'gradient' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)'],
];

// Ảnh minh họa mặc định theo trạng thái (dùng gradient thay vì ảnh thật)
$statusIllustration = [
    'upcoming'  => ['icon' => 'auto_stories', 'bg' => 'linear-gradient(135deg, #16538E 0%, #1698DC 100%)'],
    'taught'    => ['icon' => 'task_alt',      'bg' => 'linear-gradient(135deg, #F49819 0%, #D9800A 100%)'],
    'cancelled' => ['icon' => 'event_busy',    'bg' => 'linear-gradient(135deg, #ba1a1a 0%, #ff8a80 100%)'],
];

$lessons   ??= [];
$myClasses ??= [];
?>

<style>
    /* ===== Banner Header ===== */
    .lesson-banner { 
        background: linear-gradient(135deg, #16538E 0%, #1698DC 50%, #0d1c38 100%);
        border-radius: 12px;
        padding: 36px 40px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
    }
    .lesson-banner::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -5%;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(155,211,44,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    .lesson-banner::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: 20%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%);
        border-radius: 50%;
    }
    .lesson-banner h2 { color: #fff; font-size: 1.8rem; font-weight: 800; letter-spacing: -0.5px; }
    .lesson-banner p { color: rgba(255,255,255,0.7); font-size: 0.9rem; }
    .lesson-banner .btn-create {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.25);
        color: #fff;
        font-weight: 700;
        border-radius: 50px;
        padding: 10px 24px;
        transition: all 0.3s;
        text-decoration: none;
    }
    .lesson-banner .btn-create:hover {
        background: rgba(255,255,255,0.25);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    /* ===== Filter Pills ===== */
    .filter-pills { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 24px; }
    .filter-pill {
        padding: 8px 18px;
        border-radius: 50px;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.25s;
        border: 1.5px solid var(--outline-variant);
        color: var(--on-surface-variant);
        background: var(--surface-container-lowest);
    }
    .filter-pill:hover { border-color: var(--primary); color: var(--primary); transform: translateY(-1px); }
    .filter-pill.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
        box-shadow: 0 4px 12px rgba(26,52,100,0.25);
    }

    /* ===== Lesson Cards ===== */
    .lesson-card {
        background: var(--surface-container-lowest);
        border-radius: 10px;
        border: 1px solid rgba(195,201,176,0.2);
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .lesson-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(26,52,100,0.1);
        border-color: rgba(26,52,100,0.15);
    }

    /* Thumbnail / Illustration area */
    .lesson-card-thumb {
        height: 140px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .lesson-card-thumb .thumb-icon {
        font-size: 3.5rem;
        color: rgba(255,255,255,0.85);
        z-index: 2;
    }
    .lesson-card-thumb .order-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        background: rgba(0,0,0,0.3);
        backdrop-filter: blur(8px);
        color: white;
        font-weight: 800;
        font-size: 0.7rem;
        padding: 4px 12px;
        border-radius: 50px;
        z-index: 3;
    }
    .lesson-card-thumb .status-badge-float {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 3;
    }

    /* Card body */
    .lesson-card-body {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .lesson-card-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--on-surface);
        margin-bottom: 8px;
        line-height: 1.4;
        display: -webkit-box;
        line-clamp: 2;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .lesson-card-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s;
    }
    .lesson-card-title a:hover { color: var(--primary); }

    /* Meta chips */
    .meta-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
    .meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 600;
        background: var(--surface-container-low);
        color: var(--outline);
    }
    .meta-chip .material-symbols-outlined { font-size: 0.8rem; }
    .meta-chip.chip-primary { background: rgba(26,52,100,0.08); color: var(--primary); }
    .meta-chip.chip-success { background: rgba(46,125,50,0.08); color: #2E7D32; }

    /* Content preview */
    .lesson-card-preview {
        font-size: 0.8rem;
        color: var(--outline);
        line-height: 1.5;
        display: -webkit-box;
        line-clamp: 2;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 14px;
        flex: 1;
    }

    /* Action buttons row */
    .lesson-card-actions {
        display: flex;
        gap: 6px;
        padding-top: 14px;
        border-top: 1px solid var(--surface-container-high);
        margin-top: auto;
    }
    .lesson-card-actions .btn-action {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 8px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        border: none;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-view {
        background: var(--surface-container-low);
        color: var(--on-surface);
    }
    .btn-view:hover { background: var(--primary-container); color: var(--on-primary-container); }
    .btn-attend {
        background: var(--secondary-container);
        color: var(--on-secondary-container);
    }
    .btn-attend:hover { filter: brightness(0.95); }
    .btn-edit {
        background: var(--surface-container-high);
        color: var(--on-surface);
    }
    .btn-edit:hover { background: var(--primary-container); color: var(--on-primary-container); }
    .btn-del {
        background: #FFEBEE;
        color: #C62828;
        flex: 0 0 auto;
        padding: 8px 12px;
    }
    .btn-del:hover { background: #FFCDD2; }

    /* Status badge (floating) */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.68rem;
        font-weight: 700;
        backdrop-filter: blur(8px);
    }
    .status-badge .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }

    /* Stats bar */
    .stats-bar {
        display: flex;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .stat-card {
        background: var(--surface-container-lowest);
        border: 1px solid rgba(195,201,176,0.2);
        border-radius: 8px;
        padding: 16px 20px;
        flex: 1;
        min-width: 140px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: all 0.2s;
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.04); }
    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .stat-value { font-size: 1.4rem; font-weight: 800; color: var(--on-surface); line-height: 1; }
    .stat-label { font-size: 0.7rem; font-weight: 600; color: var(--outline); text-transform: uppercase; letter-spacing: 0.03em; }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: var(--surface-container-lowest);
        border-radius: 12px;
        border: 2px dashed var(--outline-variant);
    }
    .empty-state-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--surface-container-low);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    @media (max-width: 768px) {
        .lesson-banner { padding: 24px 20px; border-radius: 8px; }
        .lesson-banner h2 { font-size: 1.4rem; }
        .stats-bar { gap: 10px; }
        .stat-card { padding: 12px 14px; }
    }
</style>

<?php
    $totalLessons  = count($lessons);
    $upcomingCount = count(array_filter($lessons, fn($l) => ($l['status'] ?? '') === 'upcoming'));
    $taughtCount   = count(array_filter($lessons, fn($l) => ($l['status'] ?? '') === 'taught'));
    $cancelledCount = count(array_filter($lessons, fn($l) => ($l['status'] ?? '') === 'cancelled'));
    $curStatusArr = (array)($_GET['status'] ?? []);
    $lessonsBaseUrl = url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons');
    $quickLessonOpts = [
        'all'       => 'Tất cả bài học',
        'upcoming'  => 'Sắp dạy',
        'taught'    => 'Đã dạy',
        'cancelled' => 'Đã hủy',
    ];
?>

<!-- Quick Filter Pills -->
<div class="d-flex flex-wrap gap-2 align-items-center mb-3">
    <?php foreach ($quickLessonOpts as $qKey => $qLbl):
        $isActive = ($qKey === 'all' && empty($curStatusArr)) || (count($curStatusArr) === 1 && in_array($qKey, $curStatusArr));
        $targetUrl = ($qKey === 'all')
            ? $lessonsBaseUrl . '?' . http_build_query(array_diff_key($_GET, ['status' => '']))
            : $lessonsBaseUrl . '?' . http_build_query(array_merge($_GET, ['status' => [$qKey], 'page' => 1]));
    ?>
        <a href="<?= $targetUrl ?>" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary bg-white' ?>" style="font-size:0.8rem;">
            <?= $qLbl ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- ===== Filter ===== -->
<form method="GET" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons') ?>" class="card card-body border-0 shadow-sm rounded-4 mb-4" style="background:var(--surface-container-lowest);">
    <div class="d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center mb-3">
        <div class="position-relative flex-grow-1" style="max-width:500px;">
            <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3 text-muted" style="font-size:1.1rem;pointer-events:none;">search</span>
            <input type="text" name="search" class="form-control rounded-pill border-0 ps-5 pe-3 py-2" placeholder="Tìm kiếm tiêu đề bài học, tên lớp..." value="<?= e($search ?? '') ?>" style="background:var(--surface-container-low);font-size:0.875rem;">
        </div>
        <div class="d-flex align-items-center gap-2">
            <?php 
                $hasFilters = (!empty($_GET['class_ids']) || !empty($_GET['status']) || !empty($search));
                $filterCount = count((array)($_GET['class_ids'] ?? [])) + count((array)($_GET['status'] ?? [])) + (!empty($search) ? 1 : 0);
            ?>
            <button class="btn rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1"
                    type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?= $hasFilters ? 'true' : 'false' ?>"
                    style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                <span class="material-symbols-outlined" style="font-size:1rem;">filter_list</span>
                Nâng cao
                <?php if ($filterCount > 0) echo "<span class='badge bg-primary rounded-circle ms-1'>{$filterCount}</span>"; ?>
            </button>
            <?php if ($hasFilters): ?>
                <a href="<?= $lessonsBaseUrl ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 fw-semibold">Xóa lọc</a>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-bold">Tìm</button>
        </div>
    </div>
    
    <div class="collapse <?= $hasFilters ? 'show' : '' ?>" id="filterCollapse">
        <div class="row g-4">
            <div class="col-12 col-md-6">
                <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Lớp học</h6>
                <div class="dropdown">
                    <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                            type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                            style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                        <span class="text-truncate filter-dropdown-text" data-default="Tất cả lớp">
                            <?php 
                            $selectedClasses = (array)($_GET['class_ids'] ?? []);
                            $selectedClassNames = [];
                            $classMap = [];
                            foreach ($myClasses as $cls) {
                                $classMap[$cls['id']] = $cls['name'];
                            }
                            foreach ($selectedClasses as $sc) {
                                if ($sc === 'empty') $selectedClassNames[] = 'Trống (Không có)';
                                elseif (isset($classMap[$sc])) $selectedClassNames[] = $classMap[$sc];
                            }
                            if (empty($selectedClassNames)) {
                                echo '<span class="text-muted">Tất cả lớp</span>';
                            } elseif (count($selectedClassNames) === 1) {
                                echo e($selectedClassNames[0]);
                            } else {
                                echo 'Đã chọn (' . count($selectedClassNames) . ')';
                            }
                            ?>
                        </span>
                        <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                    </button>
                    <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                        <div class="d-flex flex-column gap-2">
                            <?php 
                            $allClasses = $classMap;
                            $allClasses['empty'] = 'Trống (Không có)';
                            foreach ($allClasses as $val => $lbl):
                                $isChecked = in_array((string)$val, (array)($_GET['class_ids'] ?? [])); ?>
                            <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                <input type="checkbox" name="class_ids[]" value="<?= e($val) ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                <span><?= e($lbl) ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-md-6">
                <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Trạng thái</h6>
                <div class="dropdown">
                    <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                            type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                            style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                        <span class="text-truncate filter-dropdown-text" data-default="Tất cả trạng thái">
                            <?php 
                            $selected = (array)($_GET['status'] ?? []);
                            $labels = ['upcoming' => 'Sắp dạy', 'taught' => 'Đã dạy', 'cancelled' => 'Đã hủy'];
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
                            <?php foreach ($labels as $val => $lbl):
                                $isChecked = in_array($val, (array)($_GET['status'] ?? [])); ?>
                            <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                <input type="checkbox" name="status[]" value="<?= e($val) ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                <span><?= e($lbl) ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <?php if ($hasFilters): ?>
                <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons') ?>" class="btn btn-outline-danger rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Xóa lọc</a>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Áp dụng</button>
        </div>
    </div>
</form>

<?php if (currentRole() !== ROLE_MANAGER): ?>
<div class="d-flex flex-column flex-md-row justify-content-end align-items-md-center gap-3 mb-4">
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons/create') ?>" class="btn rounded-pill text-white d-inline-flex align-items-center gap-2 px-3 py-2 fw-semibold" style="background:var(--primary);border:none;box-shadow:0 4px 12px rgba(26,52,100,0.15);font-size:0.9rem;">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">add_circle</span> Tạo bài học mới
    </a>
</div>
<?php endif; ?>

<?php if (!empty($lessons)): ?>

<!-- ===== Lesson Cards Grid ===== -->
<div class="row g-4">
    <?php foreach ($lessons as $i => $l):
        $st = $l['status'] ?? 'upcoming';
        $ss = $statusStyle[$st] ?? $statusStyle['upcoming'];
        $ill = $statusIllustration[$st] ?? $statusIllustration['upcoming'];
    ?>
    <div class="col-12 col-md-6 col-xl-4">
        <div class="lesson-card">
            <!-- Thumbnail -->
            <div class="lesson-card-thumb" style="background:<?= $ill['bg'] ?>;">
                <span class="material-symbols-outlined thumb-icon"><?= $ill['icon'] ?></span>
                <!-- Order number -->
                <span class="order-badge">Buổi <?= $l['order_num'] ?? $i+1 ?></span>
                <!-- Status badge -->
                <div class="status-badge-float">
                    <span class="status-badge" style="background:rgba(255,255,255,0.9);color:<?= $ss['txt'] ?>;">
                        <span class="status-dot" style="background:<?= $ss['dot'] ?>;"></span>
                        <?= $statusLabel[$st] ?>
                    </span>
                </div>
            </div>

            <!-- Body -->
            <div class="lesson-card-body">
                <h5 class="lesson-card-title">
                    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons/' . (int)$l['id']) ?>"><?= e($l['title']) ?></a>
                </h5>

                <!-- Meta chips -->
                <div class="meta-chips">
                    <?php if (!empty($l['lesson_date'])): ?>
                    <span class="meta-chip">
                        <span class="material-symbols-outlined">calendar_today</span>
                        <?= date('d/m/Y', strtotime($l['lesson_date'])) ?>
                    </span>
                    <?php endif; ?>

                    <?php foreach (($l['display_classes'] ?? [[
                        'class_name' => $l['class_name'] ?? null,
                        'lesson_date' => $l['lesson_date'] ?? null,
                        'class_session_start' => $l['class_session_start'] ?? null,
                        'class_session_end' => $l['class_session_end'] ?? null,
                    ]]) as $displayClass): ?>
                    <?php if (!empty($displayClass['class_name'])): ?>
                    <span class="meta-chip">
                        <span class="material-symbols-outlined">school</span>
                        <?= e($displayClass['class_name']) ?>
                        <?php if (!empty($displayClass['lesson_date'])): ?>
                            - <?= date('d/m/Y', strtotime($displayClass['lesson_date'])) ?>
                        <?php endif; ?>
                        <?php if (!empty($displayClass['class_session_start'])): ?>
                            (<?= e(substr($displayClass['class_session_start'], 0, 5)) ?><?php if (!empty($displayClass['class_session_end'])): ?> - <?= e(substr($displayClass['class_session_end'], 0, 5)) ?><?php endif; ?>)
                        <?php endif; ?>
                    </span>
                    <?php endif; ?>
                    <?php endforeach; ?>

                    <?php if (!empty($l['material_count'])): ?>
                    <span class="meta-chip chip-primary">
                        <span class="material-symbols-outlined">attach_file</span>
                        <?= (int)$l['material_count'] ?> file
                    </span>
                    <?php endif; ?>

                    <?php if (!empty($l['attendance_count'])): ?>
                    <span class="meta-chip chip-success">
                        <span class="material-symbols-outlined">how_to_reg</span>
                        <?= (int)$l['attendance_count'] ?> ĐD
                    </span>
                    <?php endif; ?>
                </div>

                <!-- Content preview -->
                <?php if (!empty($l['content'])): ?>
                <p class="lesson-card-preview"><?= e(mb_strimwidth(strip_tags(html_entity_decode(html_entity_decode($l['content'], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8')), 0, 150, '...')) ?></p>
                <?php else: ?>
                <p class="lesson-card-preview" style="font-style:italic;opacity:0.6;">Chưa có nội dung mô tả...</p>
                <?php endif; ?>

                <!-- Actions -->
                <div class="lesson-card-actions">
                    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons/' . (int)$l['id']) ?>" class="btn-action btn-view" title="Xem chi tiết">
                        <span class="material-symbols-outlined" style="font-size:0.9rem;">visibility</span> Xem
                    </a>

                    <?php if (currentRole() !== ROLE_MANAGER): ?>
                    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons/edit/' . (int)$l['id']) ?>" class="btn-action btn-edit" title="Sửa">
                        <span class="material-symbols-outlined" style="font-size:0.9rem;">edit</span>
                    </a>
                    <form action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons/delete/' . (int)$l['id']) ?>" method="POST"
                          class="d-inline form-delete-lesson" data-title="<?= e($l['title']) ?>">
                        <?= csrfField() ?>
                        <button type="submit" class="btn-action btn-del" title="Xóa">
                            <span class="material-symbols-outlined" style="font-size:0.9rem;">delete</span>
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Phân trang bài học -->
<?php if (($totalPages ?? 1) > 1): ?>
<div class="mt-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
    <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
        Hiển thị <span class="fw-bold"><?= count($lessons) ?></span> / <span class="fw-bold"><?= $total ?? count($lessons) ?></span> bài học
    </p>
    <nav>
        <ul class="pagination pagination-sm mb-0 gap-1 align-items-center">
            <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                <a class="page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center" style="width:32px;height:32px;"
                   href="<?= $lessonsBaseUrl . '?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1])) ?>">
                    <span class="material-symbols-outlined fs-6">chevron_left</span>
                </a>
            </li>
            <?php
            $totalP = $totalPages ?? 1;
            $curP   = $page ?? 1;
            $start  = max(1, $curP - 2);
            $end    = min($totalP, $curP + 2);
            if ($start > 1): ?>
                <li class="page-item"><a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-white shadow-xs text-outline" style="width:32px;height:32px;" href="<?= $lessonsBaseUrl . '?' . http_build_query(array_merge($_GET, ['page' => 1])) ?>">1</a></li>
                <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
            <?php endif; ?>
            <?php for ($p = $start; $p <= $end; $p++): ?>
                <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === $curP ? 'text-white' : 'bg-white shadow-xs text-outline' ?>" style="width:32px;height:32px;<?= $p === $curP ? 'background-color:var(--primary);' : '' ?>" href="<?= $lessonsBaseUrl . '?' . http_build_query(array_merge($_GET, ['page' => $p])) ?>">
                        <?= $p ?>
                    </a>
                </li>
            <?php endfor; ?>
            <?php if ($end < $totalP): ?>
                <?php if ($end < $totalP - 1): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <li class="page-item"><a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-white shadow-xs text-outline" style="width:32px;height:32px;" href="<?= $lessonsBaseUrl . '?' . http_build_query(array_merge($_GET, ['page' => $totalP])) ?>"><?= $totalP ?></a></li>
            <?php endif; ?>
            <li class="page-item <?= ($page ?? 1) >= $totalP ? 'disabled' : '' ?>">
                <a class="page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center" style="width:32px;height:32px;"
                   href="<?= $lessonsBaseUrl . '?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1])) ?>">
                    <span class="material-symbols-outlined fs-6">chevron_right</span>
                </a>
            </li>
        </ul>
    </nav>
</div>
<?php endif; ?>

<?php else: ?>

<!-- ===== Empty State ===== -->
<div class="empty-state">
    <div class="empty-state-icon">
        <span class="material-symbols-outlined" style="font-size:2.5rem;color:var(--outline-variant);">menu_book</span>
    </div>
    <h5 class="fw-bold mb-2" style="color:var(--on-surface);">Chưa có bài học nào</h5>
    <p class="text-outline fw-medium mb-4" style="font-size:0.9rem;max-width:400px;margin:0 auto;">
        Chưa có bài học nào được tìm thấy. Hãy bắt đầu tạo bài học đầu tiên!
    </p>
    <?php if (currentRole() !== ROLE_MANAGER): ?>
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons/create') ?>"
       class="btn px-4 py-3 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2"
       style="background:var(--primary);border:none;box-shadow:0 4px 15px rgba(26,52,100,0.2);">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">add_circle</span> Tạo bài học đầu tiên
    </a>
    <?php endif; ?>
</div>

<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.form-delete-lesson').forEach(f => {
        f.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!confirm(`Xóa bài học "${this.dataset.title}"?\nTài liệu đính kèm cũng sẽ bị xóa.`)) return;
            this.submit();
        });
    });

    const items = document.querySelectorAll('.filter-checkbox-item');
    items.forEach(item => {
        item.addEventListener('change', function() {
            const textSpan = this.closest('.dropdown').querySelector('.filter-dropdown-text');
            const checked = this.closest('.dropdown-menu').querySelectorAll('input:checked');
            
            if (checked.length === 0) {
                const span = document.createElement('span');
                span.className = 'text-muted';
                span.textContent = textSpan.dataset.default || '';
                textSpan.replaceChildren(span);
            } else if (checked.length === 1) {
                textSpan.textContent = checked[0].nextElementSibling.textContent;
            } else {
                textSpan.textContent = 'Đã chọn (' + checked.length + ')';
            }
        });
    });
});
</script>