<?php
/**
 * Student - Danh sách bài kiểm tra trắc nghiệm
 * UI redesigned to match the premium teacher quiz list layout
 */

// Gom danh sách lớp duy nhất để làm tab filter
$classMap = [];
foreach ($quizzes as $q) {
    $cid = (int) $q['class_id'];
    if ($cid && !isset($classMap[$cid])) {
        $classMap[$cid] = $q['class_name'];
    }
}
asort($classMap);

// Calculate student stats
$totalQuizzes = count($quizzes);
$openCount = 0;
$completedCount = 0;
$expiredCount = 0;

foreach ($quizzes as $q) {
    $canTake = (int)$q['attempt_count'] < (int)$q['max_attempts'];
    $isExpired = !empty($q['due_date']) && strtotime($q['due_date']) < time();
    if ($isExpired) {
        $expiredCount++;
    } elseif (!$canTake) {
        $completedCount++;
    } else {
        $openCount++;
    }
}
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
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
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

    /* ===== Filter Pills ===== */
    .filter-pills { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }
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

    /* ===== Stats bar ===== */
    .stats-bar {
        display: flex;
        gap: 16px;
        margin-bottom: 28px;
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

    /* ===== Search and Filter Bar ===== */
    .filter-bar {
        background: var(--surface-container-lowest);
        border: 1px solid rgba(195,201,176,0.2);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 24px;
    }

    /* ===== Quiz Cards ===== */
    .quiz-card {
        background: var(--surface-container-lowest);
        border-radius: 10px;
        border: 1px solid rgba(195,201,176,0.2);
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .quiz-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(27,94,32,0.1);
        border-color: rgba(27,94,32,0.15);
    }

    /* Thumbnail / Illustration area */
    .quiz-card-thumb {
        height: 140px;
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
        gap: 6px;
        padding-top: 14px;
        border-top: 1px solid var(--surface-container-high);
        margin-top: auto;
    }
    .quiz-card-actions .btn-action {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 16px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 700;
        border: none;
        text-decoration: none;
        transition: all 0.2s;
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

<!-- ===== Banner Header ===== -->
<div class="quiz-banner">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative" style="z-index:2;">
        <div>
            <h2 class="mb-1 text-white">
                <span class="material-symbols-outlined align-middle me-2" style="font-size:1.6rem;">quiz</span>
                Bài tập & Kiểm tra
            </h2>
            <p class="mb-0 text-white-50">Hoàn thành các bài tập được giao để đánh giá và nâng cao năng lực học tập của bạn.</p>
        </div>
    </div>
</div>

<!-- ===== Stats Bar ===== -->
<div class="stats-bar">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(26,52,100,0.1);">
            <span class="material-symbols-outlined" style="color:var(--primary);font-size:1.3rem;">assignment</span>
        </div>
        <div>
            <div class="stat-value"><?= $totalQuizzes ?></div>
            <div class="stat-label">Tổng bài tập</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(230,81,0,0.1);">
            <span class="material-symbols-outlined" style="color:#E65100;font-size:1.3rem;">pending_actions</span>
        </div>
        <div>
            <div class="stat-value"><?= $openCount ?></div>
            <div class="stat-label">Chưa làm</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(46,125,50,0.1);">
            <span class="material-symbols-outlined" style="color:#2E7D32;font-size:1.3rem;">check_circle</span>
        </div>
        <div>
            <div class="stat-value"><?= $completedCount ?></div>
            <div class="stat-label">Đã hoàn thành</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(198,40,40,0.1);">
            <span class="material-symbols-outlined" style="color:#C62828;font-size:1.3rem;">event_busy</span>
        </div>
        <div>
            <div class="stat-value"><?= $expiredCount ?></div>
            <div class="stat-label">Đã hết hạn</div>
        </div>
    </div>
</div>

<?php if (empty($quizzes)): ?>
    <div class="empty-state">
        <div class="empty-state-icon">
            <span class="material-symbols-outlined" style="font-size:2.5rem;color:var(--outline-variant);">quiz</span>
        </div>
        <h5 class="fw-bold mb-2" style="color:var(--on-surface);">Không có bài tập nào</h5>
        <p class="text-outline fw-medium mb-0" style="font-size:0.9rem;max-width:400px;margin:0 auto;">
            Hiện tại giáo viên chưa giao bài tập nào cho lớp học của bạn.
        </p>
    </div>
<?php else: ?>

<!-- ===== Filter Collapse ===== -->
<?php if (count($classMap) > 1): ?>
<div class="mb-4">
    <!-- Filter Toggle Button -->
    <button class="btn rounded-pill fw-bold px-4 py-2 d-flex align-items-center gap-2"
            type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false"
            style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.9rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">filter_list</span>
        Lọc theo lớp
        <span class="badge bg-primary rounded-circle ms-1 d-none" id="filterCountBadge">0</span>
    </button>
    
    <!-- Filter Collapse Panel -->
    <div class="collapse mt-3" id="filterCollapse">
        <div class="card card-body border-0 shadow-sm rounded-4" style="background:var(--surface-container-lowest);">
            <div class="row">
                <div class="col-12 col-md-4">
                    <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Chọn lớp học</h6>
                    <div class="dropdown">
                        <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                            <span class="text-truncate filter-dropdown-text" data-default="Tất cả lớp">
                                <span class="text-muted">Tất cả lớp</span>
                            </span>
                            <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                        </button>
                        <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                            <div class="d-flex flex-column gap-2" id="classFilterCheckboxes">
                                <!-- Option for all classes -->
                                <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                    <input type="checkbox" name="classFilter[]" value="all" class="form-check-input mt-0 filter-class-cb filter-checkbox-item" checked>
                                    <span class="fw-bold">Tất cả lớp</span>
                                    <span class="badge bg-surface-container-high text-outline ms-auto rounded-pill"><?= count($quizzes) ?></span>
                                </label>
                                
                                <?php foreach ($classMap as $cid => $cname):
                                    $cnt = count(array_filter($quizzes, fn($q) => (int)$q['class_id'] === $cid));
                                ?>
                                <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                    <input type="checkbox" name="classFilter[]" value="<?= $cid ?>" class="form-check-input mt-0 filter-class-cb filter-checkbox-item">
                                    <span><?= e($cname) ?></span>
                                    <span class="badge bg-surface-container-high text-outline ms-auto rounded-pill"><?= $cnt ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="button" class="btn btn-outline-danger rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;" onclick="resetClassFilters()">Xóa lọc</button>
                <button type="button" class="btn btn-primary rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;" onclick="applyClassFilters()">Áp dụng</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Bộ đếm kết quả -->
<p class="text-outline fw-medium mb-3" style="font-size:.82rem;" id="resultCount">
    Hiển thị <strong id="visibleCount"><?= count($quizzes) ?></strong> bài tập
</p>



<!-- ===== Quiz Cards Grid ===== -->
<div class="row g-4" id="quizGrid">
    <?php foreach ($quizzes as $quiz):
        $canTake   = (int)$quiz['attempt_count'] < (int)$quiz['max_attempts'];
        $isExpired = $quiz['due_date'] && strtotime($quiz['due_date']) < time();
        $status    = $isExpired ? 'expired' : (!$canTake ? 'done' : 'open');

        // Determine quiz type for thumbnail
        $quizType = $quiz['quiz_type'] ?? 'standard';
        $typeConfig = match($quizType) {
            'listening' => ['icon' => 'headphones',    'bg' => 'linear-gradient(135deg, #F49819 0%, #D9800A 100%)', 'label' => 'Nghe'],
            'reading'   => ['icon' => 'auto_stories',  'bg' => 'linear-gradient(135deg, #16538E 0%, #1698DC 100%)', 'label' => 'Đọc'],
            'mixed'     => ['icon' => 'psychology',     'bg' => 'linear-gradient(135deg, #16538E 0%, #20A4F3 100%)', 'label' => 'Tổng hợp'],
            default     => ['icon' => 'quiz',           'bg' => 'linear-gradient(135deg, #16538E 0%, #1698DC 100%)', 'label' => 'Trắc nghiệm'],
        };
    ?>
    <div class="col-12 col-md-6 col-xl-4 quiz-item"
         data-class-id="<?= (int)$quiz['class_id'] ?>"
         data-status="<?= $status ?>"
         data-title="<?= strtolower(e($quiz['title'])) ?>">
        <div class="quiz-card">
            <!-- Thumbnail -->
            <div class="quiz-card-thumb" style="background:<?= $typeConfig['bg'] ?>;">
                <span class="material-symbols-outlined thumb-icon"><?= $typeConfig['icon'] ?></span>
                <!-- Type badge -->
                <span class="type-badge"><?= $typeConfig['label'] ?></span>
                <!-- Status badge -->
                <div class="status-badge-float">
                    <?php if ($isExpired): ?>
                        <span class="status-badge" style="background:rgba(255,255,255,0.9);color:var(--error);">
                            <span class="status-dot" style="background:var(--error);"></span> Hết hạn
                        </span>
                    <?php elseif (!$canTake): ?>
                        <span class="status-badge" style="background:rgba(255,255,255,0.9);color:var(--secondary);">
                            <span class="status-dot" style="background:var(--secondary);"></span> Đã làm
                        </span>
                    <?php else: ?>
                        <span class="status-badge" style="background:rgba(255,255,255,0.9);color:var(--primary);">
                            <span class="status-dot" style="background:var(--primary);"></span> Chưa làm
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Body -->
            <div class="quiz-card-body">
                <h5 class="quiz-card-title"><?= e($quiz['title']) ?></h5>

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
                        Hạn: <?= date('d/m/Y H:i', strtotime($quiz['due_date'])) ?>
                    </span>
                    <?php endif; ?>
                </div>

                <?php if ($quiz['description']): ?>
                    <p class="mb-3 text-outline text-truncate-2" style="font-size:.82rem;line-height:1.4;"><?= e($quiz['description']) ?></p>
                <?php endif; ?>

                <!-- Stats row -->
                <div class="quiz-card-stats">
                    <div class="stat-item">
                        <div class="stat-val" style="color:var(--primary);"><?= (int)$quiz['question_count'] ?></div>
                        <div class="stat-lbl">Câu hỏi</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-val"><?= (int)($quiz['duration_minutes'] ?? 0) ?></div>
                        <div class="stat-lbl">Phút</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-val"><?= (int)$quiz['attempt_count'] ?>/<?= (int)$quiz['max_attempts'] ?></div>
                        <div class="stat-lbl">Lượt làm</div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="quiz-card-actions">
                    <?php if ($canTake && !$isExpired): ?>
                        <a href="<?= url("student/quizzes/{$quiz['id']}") ?>" class="btn-action w-100 py-2 d-flex align-items-center justify-content-center gap-2"
                           style="background:linear-gradient(45deg, var(--primary) 0%, var(--secondary) 100%);color:white;box-shadow:0 4px 15px rgba(26,52,100,0.25);">
                            <span class="material-symbols-outlined fs-6">play_arrow</span> Làm bài ngay
                        </a>
                    <?php else: ?>
                        <button class="btn-action w-100 py-2 d-flex align-items-center justify-content-center gap-2"
                                style="background:var(--surface-container-high);color:var(--outline);" disabled>
                            <span class="material-symbols-outlined fs-6"><?= $isExpired ? 'event_busy' : 'check_circle' ?></span>
                            <?= $isExpired ? 'Đã hết hạn' : 'Đã hoàn thành' ?>
                        </button>
                    <?php endif; ?>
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
    <h5 class="fw-bold mb-2" style="color:var(--on-surface);">Không tìm thấy bài tập nào</h5>
    <p class="text-outline fw-medium mb-4" style="font-size:0.9rem;max-width:400px;margin:0 auto;">
        Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm để tìm thấy bài tập mong muốn.
    </p>
    <button onclick="resetFilters()" class="btn rounded-pill px-4 py-2 fw-bold"
            style="background:var(--primary-container);color:var(--on-primary-container);font-size:.85rem;">
        <span class="material-symbols-outlined fs-6 align-middle me-1">restart_alt</span> Đặt lại bộ lọc
    </button>
</div>

<?php endif; ?>

<!-- ===== Lịch sử làm bài ===== -->
<?php if (!empty($attempts)): ?>
<div class="mt-5 mb-4">
    <h4 class="fw-bolder mb-1 d-flex align-items-center gap-2" style="font-size:1.3rem;">
        <span class="material-symbols-outlined text-primary-custom">history</span>
        Lịch sử làm bài
    </h4>
    <p class="text-outline mb-0" style="font-size:.85rem;">Xem lại danh sách và chi tiết các bài kiểm tra đã làm trước đây.</p>
</div>

<div class="card-custom p-0 overflow-hidden border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px;">Bài kiểm tra</th>
                    <th class="px-3 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px;">Lớp</th>
                    <th class="px-3 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:0.75rem; letter-spacing:1px;">Điểm</th>
                    <th class="px-3 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:0.75rem; letter-spacing:1px;">Kết quả</th>
                    <th class="px-3 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px;">Thời gian</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder text-end" style="font-size:0.75rem; letter-spacing:1px;">Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($attempts as $a):
                    $passed = $a['score'] !== null && (float)$a['score'] >= (float)$a['pass_score'];
                ?>
                <tr class="hover-row">
                    <td class="px-4 py-3 fw-bold" style="font-size:.9rem;"><?= e($a['quiz_title']) ?></td>
                    <td class="px-3 py-3 text-outline" style="font-size:.85rem;"><?= e($a['class_name']) ?></td>
                    <td class="px-3 py-3 text-center">
                        <span class="fw-bolder" style="font-size:1.1rem;color:<?= $passed ? 'var(--secondary)' : 'var(--error)' ?>;">
                            <?= $a['score'] !== null ? number_format($a['score'], 1) : '--' ?>
                        </span>
                        <span style="font-size:.75rem;color:var(--outline);">/10</span>
                    </td>
                    <td class="px-3 py-3 text-center">
                        <?php if ($a['score'] !== null): ?>
                            <span class="badge rounded-pill px-3 py-1 fw-bold"
                                  style="font-size:.68rem;background:<?= $passed ? 'rgba(76,175,80,.12)' : 'rgba(198,40,40,.12)' ?>;color:<?= $passed ? '#2E7D32' : '#C62828' ?>;">
                                <?= $passed ? 'Đạt' : 'Chưa đạt' ?>
                            </span>
                        <?php else: ?>
                            <span class="badge rounded-pill px-3 py-1 fw-bold" style="font-size:.68rem;background:var(--surface-container-high);color:var(--outline);">
                                Đang làm
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-3 py-3 text-outline" style="font-size:.82rem;">
                        <?= $a['submitted_at'] ? date('d/m/Y H:i', strtotime($a['submitted_at'])) : '--' ?>
                    </td>
                    <td class="px-4 py-3 text-end">
                        <?php if ($a['submitted_at']): ?>
                            <a href="<?= url("student/quizzes/result/{$a['id']}") ?>" class="btn btn-sm rounded-pill px-3 fw-bold text-decoration-none"
                               style="background:rgba(26,52,100,.1);color:var(--primary);font-size:.78rem;transition:all 0.2s;">
                                Xem bài
                            </a>
                        <?php else: ?>
                            <span class="text-outline">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<script>
// Handle "All" checkbox logic
document.querySelectorAll('.filter-class-cb').forEach(cb => {
    cb.addEventListener('change', function() {
        if (this.value === 'all' && this.checked) {
            document.querySelectorAll('.filter-class-cb').forEach(otherCb => {
                if (otherCb.value !== 'all') otherCb.checked = false;
            });
        } else if (this.value !== 'all' && this.checked) {
            document.querySelector('.filter-class-cb[value="all"]').checked = false;
        }
    });
});

function applyClassFilters() {
    const checkedBoxes = Array.from(document.querySelectorAll('.filter-class-cb:checked')).map(cb => cb.value);
    
    // Update badge count
    const badge = document.getElementById('filterCountBadge');
    if (checkedBoxes.length === 0 || checkedBoxes.includes('all')) {
        badge.classList.add('d-none');
        badge.textContent = '0';
    } else {
        badge.classList.remove('d-none');
        badge.textContent = checkedBoxes.length;
    }

    // Filter cards
    const items = document.querySelectorAll('.quiz-item');
    let visible = 0;
    
    items.forEach(item => {
        const itemClassId = item.dataset.classId;
        const match = checkedBoxes.includes('all') || checkedBoxes.includes(itemClassId) || checkedBoxes.length === 0;
        
        item.style.display = match ? '' : 'none';
        if (match) visible++;
    });

    // Update count text
    const countEl = document.getElementById('visibleCount');
    if (countEl) countEl.textContent = visible;

    // Show/hide empty state
    const emptyEl = document.getElementById('emptyFilter');
    const gridEl  = document.getElementById('quizGrid');
    if (emptyEl && gridEl) {
        emptyEl.classList.toggle('d-none', visible > 0);
        gridEl.classList.toggle('d-none', visible === 0);
    }
}

function resetClassFilters() {
    document.querySelectorAll('.filter-class-cb').forEach(cb => {
        cb.checked = (cb.value === 'all');
    });
    applyClassFilters();
}
</script>
