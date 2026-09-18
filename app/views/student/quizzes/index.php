<?php
/**
 * Student - Danh sách bài kiểm tra (v2)
 * @var array $quizzes
 * @var array $attempts
 */
$quizzes    ??= [];
$attempts   ??= [];
$total      ??= count($quizzes);
$page       ??= 1;
$totalPages ??= 1;
$skill      ??= 'all';
$category   ??= 'all';
$search     ??= '';
$allCount   ??= $total;

// Thống kê học viên
$totalQuizzes = count($quizzes);
$openCount = 0;
$completedCount = 0;
$expiredCount = 0;

foreach ($quizzes as $q) {
    $attemptCount = (int)$q['attempt_count'];
    $maxAttempts  = (int)$q['max_attempts'];
    $effectiveMax = $maxAttempts === 0 ? 0 : ($maxAttempts + (int)($q['extra_attempts'] ?? 0));
    $canTake = ($effectiveMax === 0 || $attemptCount < $effectiveMax);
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
    .quiz-banner h2 { color: #fff; font-size: 1.8rem; font-weight: 800; letter-spacing: -0.5px; }
    .quiz-banner p { color: rgba(255,255,255,0.7); font-size: 0.9rem; }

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

    /* ===== Quiz Cards ===== */
    .quiz-card {
        background: var(--surface-container-lowest);
        border-radius: 12px;
        border: 1px solid rgba(195,201,176,0.2);
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .quiz-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(22, 83, 142, 0.1);
        border-color: rgba(22, 83, 142, 0.15);
    }
    .quiz-card-thumb {
        height: 120px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .quiz-card-thumb .thumb-icon {
        font-size: 3rem;
        color: rgba(255,255,255,0.85);
        z-index: 2;
    }
    .quiz-card-thumb .type-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(0,0,0,0.3);
        backdrop-filter: blur(8px);
        color: white;
        font-weight: 800;
        font-size: 0.68rem;
        padding: 3px 10px;
        border-radius: 50px;
        z-index: 3;
    }
    .quiz-card-thumb .category-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 3;
    }
    .quiz-card-body {
        padding: 18px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .quiz-card-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--on-surface);
        margin-bottom: 12px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 2.8rem;
    }
    .meta-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 12px;
    }
    .meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 8px;
        border-radius: 50px;
        font-size: 0.68rem;
        font-weight: 600;
        background: var(--surface-container-low);
        color: var(--outline);
    }
    .meta-chip.chip-warning { background: rgba(230,81,0,0.06); color: #E65100; }
    .meta-chip.chip-danger { background: rgba(198,40,40,0.06); color: #C62828; }

    .quiz-card-stats {
        display: flex;
        align-items: center;
        border-top: 1px solid var(--outline-variant);
        margin-top: auto;
        padding-top: 12px;
        margin-bottom: 12px;
        background: rgba(0,0,0,0.015);
        border-radius: 8px;
    }
    .quiz-card-stats .stat-item {
        flex: 1 1 0;
        text-align: center;
        padding: 4px 6px;
        min-width: 0;
    }
    .quiz-card-stats .stat-item + .stat-item {
        border-left: 1px solid var(--outline-variant);
    }
    .quiz-card-stats .stat-val { font-size: 0.96rem; font-weight: 800; color: var(--on-surface); line-height: 1.2; }
    .quiz-card-stats .stat-lbl { 
        font-size: 0.72rem; 
        font-weight: 600; 
        color: var(--outline); 
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .quiz-card-actions {
        display: flex;
        width: 100%;
    }
    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 50px;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
        white-space: nowrap;
    }
    .btn-take {
        background: var(--primary);
        color: white;
    }
    .btn-take:hover {
        background-color: #114173;
        box-shadow: 0 4px 10px rgba(22,83,142,0.2);
        color: white;
    }
    .btn-result {
        background: var(--surface-container-high);
        color: var(--on-surface-variant);
        border: 1px solid var(--outline-variant);
    }
    .btn-result:hover {
        background: var(--outline-variant);
        color: var(--on-surface);
    }

    /* Access Code Modal custom styles */
    .code-input-box {
        font-family: monospace;
        letter-spacing: 6px;
        font-size: 1.8rem;
        font-weight: 800;
        text-align: center;
        max-width: 200px;
        margin: 0 auto;
    }
</style>

<!-- ═══ Module Header Tabs: Bài tập & Kiểm tra ═══ -->
<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4 pb-2 border-bottom">
    <div>
        <h4 class="fw-bold mb-1" style="color:var(--on-surface);">Bài tập &amp; Kiểm tra</h4>
        <p class="text-muted small mb-0">Theo dõi bài tập về nhà được giao và các bài kiểm tra, thi thử trực tuyến</p>
    </div>
    <div class="d-inline-flex p-1 rounded-pill border" style="background:var(--surface-container-low, #f1f5f9);">
        <a href="<?= url('student/assignments') ?>" class="btn btn-sm rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5 text-secondary border-0">
            <span class="material-symbols-outlined" style="font-size:1.1rem;">assignment</span>
            <span>Bài tập về nhà</span>
        </a>
        <a href="<?= url('student/quizzes') ?>" class="btn btn-sm rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 btn-primary text-white shadow-sm">
            <span class="material-symbols-outlined" style="font-size:1.1rem;">quiz</span>
            <span>Bài kiểm tra &amp; Thi thử</span>
        </a>
    </div>
</div>

<!-- Two-tier Filter Bar -->
<div class="card border-0 rounded-4 shadow-sm mb-4 p-0 overflow-hidden" style="background:var(--surface-container-lowest, #ffffff); border:1px solid rgba(195,201,176,.25)!important;">
    <!-- Quick Filter Pills -->
    <div class="px-4 pt-3 pb-2 border-bottom d-flex flex-wrap gap-2 align-items-center">
        <span class="text-outline small fw-bold me-1"><i class="fas fa-bolt text-warning me-1"></i>Lọc nhanh:</span>
        <a href="?<?= http_build_query(array_merge($_GET, ['skill' => 'all', 'category' => 'all', 'page' => 1])) ?>"
           class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= ($skill === 'all' && $category === 'all') ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>">
            Tất cả
        </a>
        <a href="?<?= http_build_query(array_merge($_GET, ['skill' => 'listening', 'page' => 1])) ?>"
           class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $skill === 'listening' ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>">
            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">headphones</span> Listening
        </a>
        <a href="?<?= http_build_query(array_merge($_GET, ['skill' => 'reading', 'page' => 1])) ?>"
           class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $skill === 'reading' ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>">
            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">auto_stories</span> Reading
        </a>
        <a href="?<?= http_build_query(array_merge($_GET, ['skill' => 'writing', 'page' => 1])) ?>"
           class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $skill === 'writing' ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>">
            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">edit_note</span> Writing
        </a>
        <span class="text-muted mx-1">|</span>
        <a href="?<?= http_build_query(array_merge($_GET, ['category' => 'exercise', 'page' => 1])) ?>"
           class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $category === 'exercise' ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>">
            <i class="fas fa-tasks me-1"></i>Bài tập
        </a>
        <a href="?<?= http_build_query(array_merge($_GET, ['category' => 'test', 'page' => 1])) ?>"
           class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $category === 'test' ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>">
            <i class="fas fa-file-alt me-1"></i>Bài kiểm tra
        </a>
    </div>

    <!-- Search input -->
    <form method="GET" action="<?= url('student/quizzes') ?>" class="px-4 py-3 m-0 bg-light-subtle d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
        <input type="hidden" name="skill" value="<?= e($skill) ?>">
        <input type="hidden" name="category" value="<?= e($category) ?>">
        <div class="position-relative flex-grow-1" style="max-width:500px;">
            <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3 text-muted" style="font-size:1.1rem;pointer-events:none;">search</span>
            <input type="text" name="q" value="<?= e($search) ?>" class="form-control rounded-pill border-0 ps-5 pe-3 py-2" placeholder="Tìm theo tên bài kiểm tra, lớp học..." style="background:white;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
        </div>
        <div class="d-flex gap-2 align-items-center">
            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 py-2 fw-semibold shadow-sm">
                <i class="fas fa-search me-1"></i>Tìm kiếm
            </button>
            <?php if (!empty($search) || $skill !== 'all' || $category !== 'all'): ?>
            <a href="<?= url('student/quizzes') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-2 fw-semibold">
                <i class="fas fa-undo me-1"></i>Xóa lọc
            </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php if (empty($quizzes)): ?>
    <!-- Empty State -->
    <div class="card card-body border-0 shadow-sm rounded-4 text-center py-5">
        <span class="material-symbols-outlined text-muted fs-1 mb-2">assignment_late</span>
        <h5 class="fw-bold text-dark">Chưa có bài tập nào phù hợp</h5>
        <p class="text-secondary small">Thử điều chỉnh bộ lọc hoặc từ khóa tìm kiếm của bạn.</p>
    </div>
<?php else: ?>
    <!-- Quizzes Grid -->
    <div class="row g-4">
        <?php foreach ($quizzes as $quiz):
            $isTest = ($quiz['category'] ?? '') === 'test';
            $skill = $quiz['skill_type'] ?? '';
            $attemptCount = (int)$quiz['attempt_count'];
            $maxAttempts  = (int)$quiz['max_attempts'];
            $extraAttempts = (int)($quiz['extra_attempts'] ?? 0);
            $effectiveMax = $maxAttempts === 0 ? 0 : ($maxAttempts + $extraAttempts);

            $canTake = ($effectiveMax === 0 || $attemptCount < $effectiveMax);
            $isExpired = !empty($quiz['due_date']) && strtotime($quiz['due_date']) < time();

            // Config thumb bg & icon
            $skillConfig = match($skill) {
                'listening' => ['icon' => 'headphones', 'bg' => 'linear-gradient(135deg, #F49819 0%, #D9800A 100%)', 'label' => 'Listening'],
                'reading'   => ['icon' => 'auto_stories', 'bg' => 'linear-gradient(135deg, #16538E 0%, #1698DC 100%)', 'label' => 'Reading'],
                default     => ['icon' => 'edit_note', 'bg' => 'linear-gradient(135deg, #78909C 0%, #455A64 100%)', 'label' => 'Writing'],
            };
        ?>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="quiz-card shadow-sm">
                <!-- Thumbnail -->
                <div class="quiz-card-thumb position-relative" style="height: 140px; background: <?= $skillConfig['bg'] ?>;">
                    <img src="<?= quiz_image($quiz['image'] ?? $quiz['document_thumbnail'] ?? null, $skill) ?>"
                         alt="<?= e($quiz['title']) ?>"
                         class="w-100 h-100 object-fit-cover"
                         loading="lazy">
                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to bottom, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.55) 100%); pointer-events: none;"></div>
                    <span class="type-badge"><?= $skillConfig['label'] ?></span>
                    <div class="category-badge">
                        <?php if ($isTest): ?>
                            <span class="badge bg-danger text-white rounded-pill px-3 py-1 fw-bold" style="font-size:0.65rem;">Kiểm tra</span>
                        <?php else: ?>
                            <span class="badge bg-success text-white rounded-pill px-3 py-1 fw-bold" style="font-size:0.65rem;">Bài tập</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Body -->
                <div class="quiz-card-body">
                    <h5 class="quiz-card-title"><?= e($quiz['title']) ?></h5>

                    <div class="meta-chips">
                        <span class="meta-chip">
                            <span class="material-symbols-outlined" style="font-size: 0.8rem;">school</span>
                            <?= e($quiz['class_name'] ?: 'Dùng chung') ?>
                        </span>
                        <?php if (!empty($quiz['lesson_order_num']) || !empty($quiz['lesson_title'])): ?>
                            <span class="meta-chip" style="background:#e0f2fe;color:#0369a1;border-color:#bae6fd;font-weight:700;">
                                <span class="material-symbols-outlined" style="font-size: 0.8rem;">event_available</span>
                                Buổi <?= $quiz['lesson_order_num'] ?? '—' ?><?= !empty($quiz['lesson_title']) ? ': ' . e($quiz['lesson_title']) : '' ?>
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($quiz['due_date'])): ?>
                            <span class="meta-chip <?= $isExpired ? 'chip-danger' : 'chip-warning' ?>">
                                <span class="material-symbols-outlined" style="font-size: 0.8rem;">event_busy</span>
                                Hạn: <?= date('d/m/Y H:i', strtotime($quiz['due_date'])) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Stats row -->
                    <div class="quiz-card-stats">
                        <div class="stat-item">
                            <div class="stat-val text-primary">
                                <?php if ($skill === 'writing'): ?>
                                    <?= (int)($quiz['writing_task_count'] ?? 1) ?>
                                <?php else: ?>
                                    <?= (int)($quiz['question_count'] ?? 0) ?>
                                <?php endif; ?>
                            </div>
                            <div class="stat-lbl"><?= $skill === 'writing' ? 'Tasks' : 'Câu hỏi' ?></div>
                        </div>
                        <?php if ($isTest): ?>
                            <div class="stat-item">
                                <div class="stat-val"><?= (int)($quiz['duration_minutes'] ?? 0) ?>'</div>
                                <div class="stat-lbl">Thời gian</div>
                            </div>
                        <?php endif; ?>
                        <div class="stat-item">
                            <div class="stat-val"><?= $attemptCount ?> / <?= $maxAttempts === 0 ? 'Tự do' : $effectiveMax ?></div>
                            <div class="stat-lbl" title="<?= $extraAttempts > 0 ? 'Đã được cấp thêm ' . $extraAttempts . ' lượt' : 'Lượt làm bài' ?>">
                                <?= $extraAttempts > 0 ? 'Đã làm (+' . $extraAttempts . ')' : 'Lượt làm' ?>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="quiz-card-actions mt-auto">
                        <?php if ($isExpired): ?>
                            <button class="btn-action btn-result w-100" disabled>
                                <span class="material-symbols-outlined fs-5">event_busy</span> Hết hạn nộp
                            </button>
                        <?php elseif (!$canTake): ?>
                            <!-- Đã hết lượt chính thức: xem kết quả gần nhất + cho luyện tập lại (không tính điểm) -->
                            <?php 
                                $studentAttemptId = null;
                                foreach ($attempts as $att) {
                                    if ((int)$att['quiz_id'] === (int)$quiz['id'] && empty($att['is_practice'])) {
                                        $studentAttemptId = $att['id'];
                                        break;
                                    }
                                }
                            ?>
                            <div class="d-flex flex-column gap-2 w-100">
                                <?php if ($studentAttemptId && $quiz['show_result']): ?>
                                    <a href="<?= url("student/quizzes/result/{$studentAttemptId}") ?>" class="btn-action btn-result w-100">
                                        <span class="material-symbols-outlined fs-5">assessment</span> Xem kết quả
                                    </a>
                                <?php endif; ?>
                                <?php if ($isTest): ?>
                                    <button type="button" class="btn-action btn-take w-100" style="background:#78909C;" onclick="openAccessCodeModal(<?= $quiz['id'] ?>, '<?= e($quiz['title']) ?>')">
                                        <span class="material-symbols-outlined fs-5">refresh</span> Luyện tập lại
                                    </button>
                                <?php else: ?>
                                    <a href="<?= url("student/quizzes/{$quiz['id']}") ?>" class="btn-action btn-take w-100" style="background:#78909C;">
                                        <span class="material-symbols-outlined fs-5">refresh</span> Luyện tập lại
                                    </a>
                                <?php endif; ?>
                                <small class="text-muted text-center" style="font-size:0.7rem;">Đã hết lượt chính thức — điểm luyện tập không tính vào kết quả</small>
                            </div>
                        <?php else: ?>
                            <!-- Làm bài -->
                            <?php if ($isTest): ?>
                                <button type="button" class="btn-action btn-take w-100" onclick="openAccessCodeModal(<?= $quiz['id'] ?>, '<?= e($quiz['title']) ?>')">
                                    <span class="material-symbols-outlined fs-5">key</span> Nhập mã làm bài
                                </button>
                            <?php else: ?>
                                <a href="<?= url("student/quizzes/{$quiz['id']}") ?>" class="btn-action btn-take w-100">
                                    <span class="material-symbols-outlined fs-5">play_arrow</span> Bắt đầu làm bài
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
        <p class="text-muted small mb-0">Hiển thị trang <?= $page ?> / <?= $totalPages ?> (Tổng <?= $total ?> bài kiểm tra)</p>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1 align-items-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;padding:0;" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                        <i class="fas fa-chevron-left" style="font-size:0.75rem;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <?php if ($p == 1 || $p == $totalPages || ($p >= $page - 2 && $p <= $page + 2)): ?>
                    <li class="page-item <?= $p == $page ? 'active' : '' ?>">
                        <a class="page-link rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;padding:0;font-size:0.85rem;" href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"><?= $p ?></a>
                    </li>
                    <?php elseif ($p == $page - 3 || $p == $page + 3): ?>
                    <li class="page-item disabled"><span class="page-link border-0 bg-transparent" style="width:28px;height:34px;line-height:34px;padding:0;text-align:center;">...</span></li>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;padding:0;" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                        <i class="fas fa-chevron-right" style="font-size:0.75rem;"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Access Code Modal -->
<div class="modal fade" id="accessCodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg" style="background:var(--surface-container-lowest);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-danger">lock_open</span> Mở khóa bài kiểm tra
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?= url('student/quizzes/verify-code') ?>">
                <?= csrfField() ?>
                <div class="modal-body py-4 text-center">
                    <p class="small text-secondary mb-3" id="modalQuizTitle">Tên bài kiểm tra</p>
                    
                    <input type="hidden" name="quiz_id" id="modalQuizId">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-outline d-block mb-2">Nhập mã truy cập gồm 5 chữ số</label>
                        <input type="text" name="access_code" id="modalAccessCode" class="form-control code-input-box" maxlength="5" placeholder="00000" required autocomplete="off">
                    </div>
                    
                    <small class="text-muted d-block px-3">Hãy hỏi giáo viên phụ trách để lấy mã làm bài kiểm tra này.</small>
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Mở đề & làm bài</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let codeModalInstance = null;

    function openAccessCodeModal(quizId, title) {
        document.getElementById('modalQuizId').value = quizId;
        document.getElementById('modalQuizTitle').textContent = title;
        document.getElementById('modalAccessCode').value = '';
        
        if (!codeModalInstance) {
            codeModalInstance = new bootstrap.Modal(document.getElementById('accessCodeModal'));
        }
        codeModalInstance.show();

        // Focus input
        setTimeout(() => {
            document.getElementById('modalAccessCode').focus();
        }, 500);
    }
</script>
