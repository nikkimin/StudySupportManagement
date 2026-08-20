<?php
/**
 * Teacher - Danh sách bài kiểm tra trắc nghiệm
 * UI redesigned to match lessons/index.php design pattern
 */
$quizzes ??= [];

// Gom danh sách lớp duy nhất từ quizzes (để làm tab filter)
$classMap = [];
foreach ($quizzes as $q) {
    $cid = (int) $q['class_id'];
    if ($cid && !isset($classMap[$cid])) {
        $classMap[$cid] = $q['class_name'];
    }
}
asort($classMap);

// Stats
$totalQuizzes  = count($quizzes);
$activeCount   = count(array_filter($quizzes, fn($q) => !empty($q['is_active'])));
$hiddenCount   = $totalQuizzes - $activeCount;
$totalQuestions = array_sum(array_map(fn($q) => (int)($q['question_count'] ?? 0), $quizzes));
?>

<style>
    /* ===== Banner Header ===== */
    .quiz-banner {
        background: linear-gradient(135deg, #16538E 0%, #1698DC 50%, #0d1c38 100%);
        border-radius: 12px;
        padding: 36px 40px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
    }
    .quiz-banner::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -5%;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(92,107,192,0.2) 0%, transparent 70%);
        border-radius: 50%;
    }
    .quiz-banner::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: 20%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%);
        border-radius: 50%;
    }
    .quiz-banner h2 { color: #fff; font-size: 1.8rem; font-weight: 800; letter-spacing: -0.5px; }
    .quiz-banner p { color: rgba(255,255,255,0.7); font-size: 0.9rem; }
    .quiz-banner .btn-create {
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
    .quiz-banner .btn-create:hover {
        background: rgba(255,255,255,0.25);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }
    .quiz-banner .btn-writing {
        background: rgba(255,82,82,0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,82,82,0.35);
        color: #ff8a80;
        font-weight: 700;
        border-radius: 50px;
        padding: 10px 24px;
        transition: all 0.3s;
        text-decoration: none;
    }
    .quiz-banner .btn-writing:hover {
        background: rgba(255,82,82,0.35);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        color: #fff;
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
        cursor: pointer;
    }
    .filter-pill:hover { border-color: var(--primary); color: var(--primary); transform: translateY(-1px); }
    .filter-pill.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
        box-shadow: 0 4px 12px rgba(26,52,100,0.25);
    }
    .filter-pill .pill-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        height: 20px;
        border-radius: 50px;
        font-size: 0.68rem;
        font-weight: 800;
        margin-left: 6px;
        padding: 0 6px;
    }
    .filter-pill:not(.active) .pill-count { background: var(--surface-container-high); color: var(--outline); }
    .filter-pill.active .pill-count { background: rgba(255,255,255,0.25); color: #fff; }

    /* ===== Quiz Cards ===== */
    .quiz-card {
        background: var(--surface-container-lowest);
        border-radius: 10px;
        border: 1px solid rgba(195,201,176,0.2);
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .quiz-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(26,35,126,0.1);
        border-color: rgba(26,35,126,0.15);
    }

    /* Thumbnail / Illustration area */
    .quiz-card-thumb {
        height: 140px;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .quiz-card-thumb .thumb-icon {
        font-size: 3.5rem;
        color: rgba(255,255,255,0.85);
        z-index: 2;
    }
    .quiz-card-thumb .type-badge {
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
    .quiz-card-thumb .status-badge-float {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 3;
    }

    /* Card body */
    .quiz-card-body {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .quiz-card-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--on-surface);
        margin-bottom: 8px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .quiz-card-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s;
    }
    .quiz-card-title a:hover { color: #1a237e; }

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
    .meta-chip.chip-primary { background: rgba(26,35,126,0.08); color: #1a237e; }
    .meta-chip.chip-warning { background: rgba(230,81,0,0.08); color: #E65100; }
    .meta-chip.chip-danger  { background: rgba(198,40,40,0.08); color: #C62828; }

    /* Stats row within card */
    .quiz-card-stats {
        display: flex;
        gap: 0;
        padding-top: 14px;
        border-top: 1px solid var(--surface-container-high);
        margin-top: auto;
        margin-bottom: 14px;
    }
    .quiz-card-stats .stat-item {
        flex: 1;
        text-align: center;
        padding: 4px 0;
    }
    .quiz-card-stats .stat-item + .stat-item {
        border-left: 1px solid var(--surface-container-high);
    }
    .quiz-card-stats .stat-val { font-size: 1.1rem; font-weight: 800; color: var(--on-surface); line-height: 1; }
    .quiz-card-stats .stat-lbl { font-size: 0.65rem; font-weight: 600; color: var(--outline); text-transform: uppercase; }

    /* Action buttons row */
    .quiz-card-actions {
        display: flex;
        gap: 8px;
        padding-top: 14px;
        border-top: 1px solid var(--surface-container-high);
        margin-top: auto;
    }
    .quiz-card-actions .dropdown,
    .quiz-card-actions .form-delete-quiz {
        flex: 1;
        display: flex;
    }
    .quiz-card-actions .btn-action {
        flex: 1;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        border: none;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-view {
        background: var(--surface-container-low);
        color: var(--on-surface);
    }
    .btn-view:hover, .btn-view[aria-expanded="true"] {
        background: var(--primary-container);
        color: var(--on-primary-container);
    }
    .btn-edit {
        background: var(--surface-container-high);
        color: var(--on-surface);
    }
    .btn-edit:hover, .btn-edit[aria-expanded="true"] {
        background: var(--primary-container);
        color: var(--on-primary-container);
    }
    .btn-del {
        background: #FFEBEE;
        color: #C62828;
    }
    .btn-del:hover { background: #FFCDD2; }

    /* Dropdown menu styling inside card actions */
    .quiz-card-actions .dropdown-menu {
        border-radius: 10px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        border: 1px solid rgba(0,0,0,0.08);
        padding: 6px;
        min-width: 215px;
        z-index: 1050;
    }
    .quiz-card-actions .dropdown-item {
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.82rem;
        padding: 9px 12px;
        transition: all 0.15s;
        color: var(--on-surface);
    }
    .quiz-card-actions .dropdown-item:hover,
    .quiz-card-actions .dropdown-item:focus {
        background-color: var(--surface-container-low);
        color: #16538E;
    }
    .quiz-card-actions .dropdown-item .material-symbols-outlined {
        font-size: 1.1rem;
    }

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
        .quiz-banner { padding: 24px 20px; border-radius: 8px; }
        .quiz-banner h2 { font-size: 1.4rem; }
        .stats-bar { gap: 10px; }
        .stat-card { padding: 12px 14px; }
    }
</style>



<?php if (!empty($quizzes)): ?>

<!-- ===== Filter ===== -->
<form method="GET" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes') ?>" class="card card-body border-0 shadow-sm rounded-4 mb-4" style="background:var(--surface-container-lowest);">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold m-0" style="color:var(--on-surface);">Bộ lọc</h6>
        <?php 
            $hasFilters = (!empty($_GET['class_ids']) || !empty($_GET['status']));
            $filterCount = count((array)($_GET['class_ids'] ?? [])) + count((array)($_GET['status'] ?? []));
        ?>
        <button class="btn rounded-pill fw-bold px-3 py-1 d-flex align-items-center gap-1"
                type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?= $hasFilters ? 'true' : 'false' ?>"
                style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
            <span class="material-symbols-outlined" style="font-size:1rem;">filter_list</span>
            Mở/Đóng
            <?php if ($filterCount > 0) echo "<span class='badge bg-primary rounded-circle ms-1'>{$filterCount}</span>"; ?>
        </button>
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
                            $labels = ['active' => 'Đang mở', 'inactive' => 'Tạm ẩn'];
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
                                <input type="checkbox" name="status[]" value="<?= $val ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                <span><?= $lbl ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <?php if ($hasFilters): ?>
                <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes') ?>" class="btn btn-outline-danger rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Xóa lọc</a>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Áp dụng</button>
        </div>
    </div>
</form>

<div class="d-flex flex-column flex-md-row justify-content-end align-items-md-center gap-3 mb-4">

    <div class="d-flex gap-2 flex-wrap">
        <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/pending-writing') ?>" class="btn rounded-pill d-inline-flex align-items-center gap-2 px-3 py-2 fw-semibold" style="background:rgba(255,82,82,0.1);color:#d32f2f;border:1px solid rgba(255,82,82,0.3);font-size:0.9rem;text-decoration:none;">
            <span class="material-symbols-outlined" style="font-size:1.1rem;">rate_review</span> Chấm bài viết
        </a>
        <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/create') ?>" class="btn rounded-pill text-white d-inline-flex align-items-center gap-2 px-3 py-2 fw-semibold" style="background:var(--primary);border:none;box-shadow:0 4px 12px rgba(26,52,100,0.15);font-size:0.9rem;text-decoration:none;">
            <span class="material-symbols-outlined" style="font-size:1.1rem;">add_circle</span> Tạo bài kiểm tra
        </a>
    </div>
</div>

<!-- Bộ đếm kết quả -->
<p class="text-outline fw-medium mb-3" style="font-size:.82rem;" id="resultCount">
    Hiển thị <strong id="visibleCount"><?= count($quizzes) ?></strong> bài kiểm tra
</p>

<!-- ===== Quiz Cards Grid ===== -->
<div class="row g-4" id="quizGrid">
    <?php foreach ($quizzes as $quiz):
        // Determine quiz type for thumbnail
        $quizType = $quiz['quiz_type'] ?? 'standard';
        $typeConfig = match($quizType) {
            'listening' => ['icon' => 'headphones',    'bg' => 'linear-gradient(135deg, #F49819 0%, #D9800A 100%)', 'label' => 'Nghe'],
            'reading'   => ['icon' => 'auto_stories',  'bg' => 'linear-gradient(135deg, #16538E 0%, #1698DC 100%)', 'label' => 'Đọc'],
            'mixed'     => ['icon' => 'psychology',     'bg' => 'linear-gradient(135deg, #16538E 0%, #20A4F3 100%)', 'label' => 'Tổng hợp'],
            default     => ['icon' => 'quiz',           'bg' => 'linear-gradient(135deg, #16538E 0%, #1698DC 100%)', 'label' => 'Trắc nghiệm'],
        };
        $isExpired = !empty($quiz['due_date']) && strtotime($quiz['due_date']) < time();
    ?>
    <div class="col-12 col-md-6 col-xl-4 quiz-item" data-class-id="<?= (int)$quiz['class_id'] ?>">
        <div class="quiz-card">
            <!-- Thumbnail -->
            <div class="quiz-card-thumb" style="background:<?= $typeConfig['bg'] ?>;">
                <span class="material-symbols-outlined thumb-icon"><?= $typeConfig['icon'] ?></span>
                <!-- Type badge -->
                <span class="type-badge"><?= $typeConfig['label'] ?></span>
                <!-- Status badge -->
                <div class="status-badge-float">
                    <span class="status-badge" style="background:rgba(255,255,255,0.9);color:<?= $quiz['is_active'] ? '#2E7D32' : '#C62828' ?>;">
                        <span class="status-dot" style="background:<?= $quiz['is_active'] ? '#2E7D32' : '#C62828' ?>;"></span>
                        <?= $quiz['is_active'] ? 'Đang mở' : 'Tạm ẩn' ?>
                    </span>
                </div>
            </div>

            <!-- Body -->
            <div class="quiz-card-body">
                <h5 class="quiz-card-title">
                    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}") ?>"><?= e($quiz['title']) ?></a>
                </h5>

                <!-- Meta chips -->
                <div class="meta-chips">
                    <span class="meta-chip">
                        <span class="material-symbols-outlined">school</span>
                        <?= e($quiz['class_name']) ?>
                    </span>

                    <?php if (!empty($quiz['created_at'])): ?>
                    <span class="meta-chip">
                        <span class="material-symbols-outlined">calendar_today</span>
                        <?= date('d/m/Y', strtotime($quiz['created_at'])) ?>
                    </span>
                    <?php endif; ?>

                    <?php if (!empty($quiz['due_date'])): ?>
                    <span class="meta-chip <?= $isExpired ? 'chip-danger' : 'chip-warning' ?>">
                        <span class="material-symbols-outlined">event_busy</span>
                        Hạn: <?= date('d/m/Y', strtotime($quiz['due_date'])) ?>
                    </span>
                    <?php endif; ?>
                </div>

                <!-- Stats row -->
                <div class="quiz-card-stats">
                    <div class="stat-item">
                        <div class="stat-val" style="color:#1a237e;"><?= (int)($quiz['question_count'] ?? 0) ?></div>
                        <div class="stat-lbl">Câu hỏi</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-val"><?= (int)($quiz['duration_minutes'] ?? 0) ?>'</div>
                        <div class="stat-lbl">Phút</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-val"><?= $quiz['pass_score'] ?? 0 ?></div>
                        <div class="stat-lbl">Điểm đạt</div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="quiz-card-actions">
                    <!-- Nút Xem (Dropdown) -->
                    <div class="dropdown">
                        <button type="button" class="btn-action btn-view dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="material-symbols-outlined" style="font-size:0.95rem;">visibility</span> Xem
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}") ?>">
                                    <span class="material-symbols-outlined text-primary">visibility</span>
                                    Xem chi tiết bài quiz
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}/submissions") ?>">
                                    <span class="material-symbols-outlined text-success">assessment</span>
                                    Xem kết quả
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Nút Sửa (Dropdown) -->
                    <div class="dropdown">
                        <button type="button" class="btn-action btn-edit dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="material-symbols-outlined" style="font-size:0.95rem;">edit</span> Sửa
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/edit/{$quiz['id']}") ?>">
                                    <span class="material-symbols-outlined text-warning">edit</span>
                                    Sửa
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/toggle/{$quiz['id']}") ?>" class="m-0">
                                    <button type="submit" class="dropdown-item d-flex align-items-center gap-2 w-100 text-start border-0 bg-transparent" title="<?= $quiz['is_active'] ? 'Tạm ẩn' : 'Kích hoạt' ?>">
                                        <span class="material-symbols-outlined text-info"><?= $quiz['is_active'] ? 'visibility_off' : 'visibility' ?></span>
                                        Ẩn/hiện bài quiz
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>

                    <!-- Nút Xóa -->
                    <form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/delete/{$quiz['id']}") ?>"
                          class="form-delete-quiz" data-title="<?= e($quiz['title']) ?>">
                        <button type="submit" class="btn-action btn-del" title="Xóa">
                            <span class="material-symbols-outlined" style="font-size:0.95rem;">delete</span> Xóa
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Empty state khi filter không có kết quả -->
<div id="emptyFilter" class="empty-state d-none">
    <div class="empty-state-icon">
        <span class="material-symbols-outlined" style="font-size:2.5rem;color:var(--outline-variant);">search_off</span>
    </div>
    <h5 class="fw-bold mb-2" style="color:var(--on-surface);">Không có bài kiểm tra nào</h5>
    <p class="text-outline fw-medium mb-0" style="font-size:0.9rem;max-width:400px;margin:0 auto;">
        Lớp này chưa có bài kiểm tra nào được tạo.
    </p>
</div>

<?php else: ?>

<!-- ===== Empty State ===== -->
<div class="empty-state">
    <div class="empty-state-icon">
        <span class="material-symbols-outlined" style="font-size:2.5rem;color:var(--outline-variant);">quiz</span>
    </div>
    <h5 class="fw-bold mb-2" style="color:var(--on-surface);">Chưa có bài kiểm tra nào</h5>
    <p class="text-outline fw-medium mb-4" style="font-size:0.9rem;max-width:400px;margin:0 auto;">
        Tạo bài kiểm tra trắc nghiệm đầu tiên cho lớp học của bạn.
    </p>
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/create') ?>"
       class="btn px-4 py-3 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2"
       style="background:var(--primary);border:none;box-shadow:0 4px 15px rgba(26,52,100,0.2);">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">add_circle</span> Tạo bài kiểm tra đầu tiên
    </a>
</div>

<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.form-delete-quiz').forEach(f => {
        f.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!confirm(`Xóa bài kiểm tra "${this.dataset.title}"?\nDữ liệu không thể khôi phục!`)) return;
            this.submit();
        });
    });

    const items = document.querySelectorAll('.filter-checkbox-item');
    items.forEach(item => {
        item.addEventListener('change', function() {
            const textSpan = this.closest('.dropdown').querySelector('.filter-dropdown-text');
            const checked = this.closest('.dropdown-menu').querySelectorAll('input:checked');
            
            if (checked.length === 0) {
                textSpan.innerHTML = '<span class="text-muted">' + textSpan.dataset.default + '</span>';
            } else if (checked.length === 1) {
                textSpan.textContent = checked[0].nextElementSibling.textContent;
            } else {
                textSpan.textContent = 'Đã chọn (' + checked.length + ')';
            }
        });
    });
});
</script>
