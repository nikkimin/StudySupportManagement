<?php
/**
 * Teacher - Danh sách bài kiểm tra (Bảng dữ liệu v2)
 */
$quizzes ??= [];
$classes ??= [];
$attemptsHistory ??= [];
$baseRole = currentRole() === 'admin' ? 'admin' : (currentRole() === 'manager' ? 'manager' : 'teacher');

$classMap = [];
foreach ($classes as $c) {
    $classMap[$c['id']] = $c['name'];
}

// Thống kê bài kiểm tra
$totalQuizzes    = count($quizzes);
$activeQuizzes   = array_values(array_filter($quizzes, fn($q) => !empty($q['is_active'])));
$archivedQuizzes = array_values(array_filter($quizzes, fn($q) => empty($q['is_active'])));
$activeCount     = count($activeQuizzes);
$hiddenCount     = count($archivedQuizzes);
$totalQuestions  = array_sum(array_map(fn($q) => (int)($q['question_count'] ?? 0), $quizzes));

// Thống kê lịch sử làm bài theo mốc thời gian
$totalAttempts          = count($attemptsHistory);
$officialAttemptsCount  = count(array_filter($attemptsHistory, fn($a) => empty($a['is_practice'])));
$practiceAttemptsCount  = count(array_filter($attemptsHistory, fn($a) => !empty($a['is_practice'])));
$passedAttemptsCount    = count(array_filter($attemptsHistory, fn($a) => $a['score'] !== null && (float)$a['score'] >= (float)$a['pass_score'] && ($a['status'] ?? '') !== 'disqualified'));
$passRate               = $totalAttempts > 0 ? round(($passedAttemptsCount / $totalAttempts) * 100) : 0;

// Trích xuất bộ lọc
$filterCategory = $_GET['category'] ?? ($filters['category'] ?? '');
$filterSkill    = $_GET['skill_type'] ?? ($filters['skill_type'] ?? '');
$filterStatus   = $_GET['status'] ?? ($filters['status'] ?? '');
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

    /* Custom Table styling */
    .table-container {
        background: var(--surface-container-lowest);
        border: 1px solid rgba(195,201,176,0.2);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
    }
    .table-custom th {
        background: var(--surface-container-low);
        color: var(--on-surface-variant);
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px;
        border-bottom: 1.5px solid var(--outline-variant);
    }
    .table-custom td {
        padding: 16px;
        vertical-align: middle;
        border-bottom: 1px solid var(--outline-variant);
        font-size: 0.875rem;
    }
    .table-custom tr:last-child td {
        border-bottom: none;
    }
    .table-custom tr:hover td {
        background: var(--surface-container-low);
    }

    /* Access Code element */
    .access-code-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(22, 152, 220, 0.08);
        border: 1.5px dashed rgba(22, 152, 220, 0.3);
        color: #16538E;
        font-family: monospace;
        font-size: 0.9rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
    }
    .copy-btn {
        border: none;
        background: none;
        padding: 0;
        cursor: pointer;
        color: var(--outline);
        display: inline-flex;
        align-items: center;
        transition: color 0.15s;
    }
    .copy-btn:hover { color: var(--primary); }

    /* Toggle switch styling */
    .status-switch {
        position: relative;
        display: inline-block;
        width: 38px;
        height: 20px;
    }
    .status-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 20px;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 14px;
        width: 14px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    input:checked + .slider {
        background-color: #2E7D32;
    }
    input:checked + .slider:before {
        transform: translateX(18px);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: var(--surface-container-lowest);
        border-radius: 12px;
        border: 2px dashed var(--outline-variant);
    }
</style>

<?php if (currentRole() !== ROLE_MANAGER): ?>
<div class="d-flex justify-content-end align-items-center gap-2 mb-4">
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/pending-writing') ?>" class="btn btn-outline-danger rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" style="font-size: 0.88rem;">
        <span class="material-symbols-outlined fs-5">rate_review</span> Chấm bài viết
    </a>
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/create') ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" style="font-size: 0.88rem;">
        <span class="material-symbols-outlined fs-5">add_circle</span> Tạo bài mới
    </a>
</div>
<?php endif; ?>

<!-- ===== Switch Tabs: Hiện hành / Lịch sử ===== -->
<style>
    .quiz-tab-switch {
        display: inline-flex;
        background: var(--surface-container-low);
        border-radius: 50px;
        padding: 4px;
        margin-bottom: 20px;
        gap: 4px;
    }
    .quiz-tab-btn {
        border: none;
        background: transparent;
        color: var(--on-surface-variant);
        font-weight: 700;
        font-size: 0.85rem;
        padding: 9px 20px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all .2s;
        cursor: pointer;
    }
    .quiz-tab-btn.active {
        background: #16538E;
        background: var(--primary, #16538E);
        color: #fff !important;
        box-shadow: 0 3px 10px rgba(22,83,142,0.25);
    }
    tr.quiz-row-hidden { display: none !important; }

    /* Hiệu ứng nháy sáng dòng học viên / bài làm */
    @keyframes attemptHighlightFlash {
        0% {
            background-color: rgba(244, 152, 25, 0.45);
            box-shadow: 0 0 16px rgba(244, 152, 25, 0.7);
        }
        50% {
            background-color: rgba(244, 152, 25, 0.15);
            box-shadow: 0 0 8px rgba(244, 152, 25, 0.3);
        }
        100% {
            background-color: transparent;
            box-shadow: none;
        }
    }
    .row-highlight-flash {
        animation: attemptHighlightFlash 1.2s ease-in-out 3;
        border-left: 4px solid var(--primary-container, #F49819) !important;
        position: relative;
        z-index: 2;
    }
    .row-highlight-flash td {
        background-color: rgba(244, 152, 25, 0.09) !important;
    }
</style>
<div class="quiz-tab-switch" id="quizTabSwitch">
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes?tab=quizzes') ?>" class="quiz-tab-btn text-decoration-none <?= ($currentTab === 'quizzes') ? 'active' : '' ?>">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">play_circle</span>
        Bài tập &amp; Đề thi hiện hành
        <span class="badge bg-white text-primary rounded-pill ms-1" style="font-size:0.75rem;"><?= $quizzesCount ?? count($quizzes) ?></span>
    </a>
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes?tab=library') ?>" class="quiz-tab-btn text-decoration-none <?= ($currentTab === 'library') ? 'active' : '' ?>">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">menu_book</span>
        Đã chuyển sang Kho tài liệu
        <span class="badge bg-white text-primary rounded-pill ms-1" style="font-size:0.75rem;"><?= $libraryCount ?? 0 ?></span>
    </a>
    <button type="button" class="quiz-tab-btn" data-tab="history">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">history</span>
        Lịch sử đề bài &amp; Kho lưu trữ
        <span class="badge bg-white text-primary rounded-pill ms-1" style="font-size:0.75rem;"><?= $totalAttempts ?></span>
    </button>
</div>

<!-- ========================================== -->
<!-- PANE 1: BÀI TẬP & ĐỀ THI HIỆN HÀNH          -->
<!-- ========================================== -->
<div id="paneCurrentQuizzes">
    <!-- Quick Filter Pills -->
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <?php
        $curSkill = $_GET['skill_type'] ?? '';
        $quizBaseUrl = url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes');
        $quickSkillOpts = [
            ''          => 'Tất cả kỹ năng',
            'listening' => 'Listening (Nghe)',
            'reading'   => 'Reading (Đọc)',
            'writing'   => 'Writing (Viết)',
        ];
        foreach ($quickSkillOpts as $qKey => $qLbl):
            $isActive = ($qKey === '' && empty($curSkill)) || ($curSkill === $qKey);
            $targetUrl = ($qKey === '')
                ? $quizBaseUrl . '?' . http_build_query(array_diff_key($_GET, ['skill_type' => '']))
                : $quizBaseUrl . '?' . http_build_query(array_merge($_GET, ['skill_type' => $qKey, 'page' => 1]));
        ?>
            <a href="<?= $targetUrl ?>" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary bg-white' ?>" style="font-size:0.8rem;">
                <?= $qLbl ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- ===== Filters ===== -->
    <form method="GET" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes') ?>" class="card card-body border-0 shadow-sm rounded-4 mb-4" style="background:var(--surface-container-lowest);">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold m-0" style="color:var(--on-surface);">Bộ lọc tìm kiếm</h6>
            <?php 
                $hasFilters = (!empty($_GET['class_ids']) || !empty($_GET['category']) || !empty($_GET['skill_type']) || !empty($_GET['status']));
                $filterCount = count((array)($_GET['class_ids'] ?? [])) + ($filterCategory ? 1 : 0) + ($filterSkill ? 1 : 0) + ($filterStatus ? 1 : 0);
            ?>
            <button class="btn rounded-pill fw-bold px-3 py-1 d-flex align-items-center gap-1"
                    type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?= $hasFilters ? 'true' : 'false' ?>"
                    style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                <span class="material-symbols-outlined" style="font-size:1rem;">filter_list</span>
                <?= $hasFilters ? 'Thu gọn' : 'Mở rộng bộ lọc' ?>
                <?php if ($filterCount > 0) echo "<span class='badge bg-primary rounded-circle ms-1'>{$filterCount}</span>"; ?>
            </button>
        </div>
        
        <div class="collapse <?= $hasFilters ? 'show' : '' ?>" id="filterCollapse">
            <div class="row g-3">
                <div class="col-12 col-md-3">
                    <label class="form-label fw-bold small text-outline">Lớp học</label>
                    <div class="dropdown">
                        <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                            <span class="text-truncate filter-dropdown-text" data-default="Tất cả lớp">
                                <?php 
                                $selectedClasses = (array)($_GET['class_ids'] ?? []);
                                $selectedClassNames = [];
                                foreach ($selectedClasses as $sc) {
                                    if (isset($classMap[$sc])) $selectedClassNames[] = $classMap[$sc];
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
                        <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                            <div class="d-flex flex-column gap-2">
                                <?php foreach ($classMap as $val => $lbl):
                                    $isChecked = in_array((string)$val, $selectedClasses); ?>
                                <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                    <input type="checkbox" name="class_ids[]" value="<?= e($val) ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                    <span><?= e($lbl) ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label fw-bold small text-outline">Loại bài</label>
                    <select name="category" class="form-select form-control-custom" style="min-height: 38px; font-size:0.85rem;">
                        <option value="">Tất cả loại bài</option>
                        <option value="exercise" <?= ($_GET['category'] ?? '') === 'exercise' ? 'selected' : '' ?>>Bài tập</option>
                        <option value="test" <?= ($_GET['category'] ?? '') === 'test' ? 'selected' : '' ?>>Bài kiểm tra</option>
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label fw-bold small text-outline">Kỹ năng</label>
                    <select name="skill_type" class="form-select form-control-custom" style="min-height: 38px; font-size:0.85rem;">
                        <option value="">Tất cả kỹ năng</option>
                        <option value="listening" <?= ($_GET['skill_type'] ?? '') === 'listening' ? 'selected' : '' ?>>Nghe (Listening)</option>
                        <option value="reading" <?= ($_GET['skill_type'] ?? '') === 'reading' ? 'selected' : '' ?>>Đọc (Reading)</option>
                        <option value="writing" <?= ($_GET['skill_type'] ?? '') === 'writing' ? 'selected' : '' ?>>Viết (Writing)</option>
                    </select>
                </div>
                
                <div class="col-12 col-md-3">
                    <label class="form-label fw-bold small text-outline">Trạng thái</label>
                    <select name="status" class="form-select form-control-custom" style="min-height: 38px; font-size:0.85rem;">
                        <option value="">Tất cả trạng thái</option>
                        <option value="active" <?= ($_GET['status'] ?? '') === 'active' ? 'selected' : '' ?>>Đang mở</option>
                        <option value="inactive" <?= ($_GET['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Tạm ẩn</option>
                    </select>
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                <?php if ($hasFilters): ?>
                    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes') ?>" class="btn btn-outline-danger rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Xóa bộ lọc</a>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Áp dụng</button>
            </div>
        </div>
    </form>

    <?php if (!empty($quizzes)): ?>
        <!-- ===== Quiz Table View ===== -->
        <div class="table-container shadow-sm">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th style="width: 30%">Tiêu đề</th>
                            <th>Loại bài</th>
                            <th>Kỹ năng</th>
                            <th>Mã làm bài</th>
                            <th>Số lượng câu</th>
                            <th>Hạn nộp</th>
                            <th>Trạng thái</th>
                            <th class="text-end pe-4" style="width: 100px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($quizzes as $quiz): 
                            $isTest = ($quiz['category'] ?? '') === 'test';
                            $skill = $quiz['skill_type'] ?? '';
                            $isExpired = !empty($quiz['due_date']) && strtotime($quiz['due_date']) < time();
                        ?>
                        <tr data-active="<?= !empty($quiz['is_active']) ? '1' : '0' ?>">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= quiz_image($quiz['image'] ?? $quiz['document_thumbnail'] ?? null, $skill) ?>"
                                         alt="Quiz Thumbnail"
                                         class="rounded-3 border object-fit-cover flex-shrink-0"
                                         style="width: 54px; height: 38px; background: var(--surface-container-high);"
                                         loading="lazy">
                                    <div>
                                        <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}") ?>" class="fw-bold text-decoration-none text-dark">
                                            <?= e($quiz['title']) ?>
                                        </a>
                                        <?php if (!empty($quiz['document_slug'])): ?>
                                            <div class="mt-1 d-flex align-items-center gap-1">
                                                <a href="<?= url('tai-lieu/' . $quiz['document_slug']) ?>" target="_blank" class="badge rounded-pill text-decoration-none" style="background: rgba(13,110,253,0.1); color: #0d6efd; font-size: 0.68rem; font-weight: 700;">
                                                    <span class="material-symbols-outlined align-middle" style="font-size: 0.8rem;">menu_book</span> Kho tài liệu
                                                </a>
                                                <a href="<?= url('tai-lieu/' . $quiz['document_slug'] . '/lam-bai') ?>" target="_blank" class="badge rounded-pill text-decoration-none" style="background: rgba(46,125,50,0.1); color: #2e7d32; font-size: 0.68rem; font-weight: 700;">
                                                    <span class="material-symbols-outlined align-middle" style="font-size: 0.8rem;">play_arrow</span> Tự luyện
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if ($isTest): ?>
                                    <span class="badge px-3 py-2 rounded-pill bg-danger text-white">Kiểm tra</span>
                                <?php else: ?>
                                    <span class="badge px-3 py-2 rounded-pill bg-success text-white">Bài tập</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($skill === 'listening'): ?>
                                    <span class="badge px-3 py-2 rounded-pill bg-warning text-dark"><span class="material-symbols-outlined align-middle fs-6 me-1">headphones</span>Listening</span>
                                <?php elseif ($skill === 'reading'): ?>
                                    <span class="badge px-3 py-2 rounded-pill bg-primary text-white"><span class="material-symbols-outlined align-middle fs-6 me-1">auto_stories</span>Reading</span>
                                <?php else: ?>
                                    <span class="badge px-3 py-2 rounded-pill bg-secondary text-white"><span class="material-symbols-outlined align-middle fs-6 me-1">edit_note</span>Writing</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($isTest && !empty($quiz['access_code'])): ?>
                                    <div class="access-code-badge">
                                        <span><?= e($quiz['access_code']) ?></span>
                                        <button type="button" class="copy-btn" onclick="copyCode('<?= e($quiz['access_code']) ?>', this)" title="Copy mã">
                                            <span class="material-symbols-outlined" style="font-size:1.1rem;">content_copy</span>
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center fw-bold">
                                <?php if ($skill === 'writing'): ?>
                                    <?= (int)($quiz['writing_task_count'] ?? 1) ?> Tasks
                                <?php else: ?>
                                    <?= (int)($quiz['question_count'] ?? 0) ?> Câu
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($quiz['due_date'])): ?>
                                    <span class="<?= $isExpired ? 'text-danger' : 'text-warning' ?> fw-semibold" style="font-size:0.8rem;">
                                        <?= date('d/m/Y H:i', strtotime($quiz['due_date'])) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">Không giới hạn</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (currentRole() === ROLE_MANAGER): ?>
                                    <span class="badge rounded-pill <?= $quiz['is_active'] ? 'bg-success' : 'bg-secondary' ?>" style="font-size:0.75rem;">
                                        <?= $quiz['is_active'] ? 'Đang mở' : 'Tạm ẩn' ?>
                                    </span>
                                <?php else: ?>
                                <form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/toggle/{$quiz['id']}") ?>" id="toggleForm_<?= $quiz['id'] ?>">
                                    <?= csrfField() ?>
                                    <label class="status-switch">
                                        <input type="checkbox" <?= $quiz['is_active'] ? 'checked' : '' ?> onchange="document.getElementById('toggleForm_<?= $quiz['id'] ?>').submit()">
                                        <span class="slider"></span>
                                    </label>
                                </form>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="dropdown">
                                    <button class="btn btn-link text-outline p-1 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác">
                                        <span class="material-symbols-outlined fs-5">settings</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                                        <li>
                                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}") ?>">
                                                <span class="material-symbols-outlined text-primary fs-5">visibility</span> Xem chi tiết
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}/submissions") ?>">
                                                <span class="material-symbols-outlined text-success fs-5">assessment</span> Sổ điểm kết quả
                                            </a>
                                        </li>
                                        <?php if (!empty($quiz['is_in_library']) || $currentTab === 'library'): ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <?php if (!empty($quiz['document_slug'])): ?>
                                        <li>
                                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2 text-primary" href="<?= url('tai-lieu/' . $quiz['document_slug']) ?>" target="_blank">
                                                <span class="material-symbols-outlined fs-5">menu_book</span> Xem trong Kho tài liệu
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2 text-success" href="<?= url('tai-lieu/' . $quiz['document_slug'] . '/lam-bai') ?>" target="_blank">
                                                <span class="material-symbols-outlined fs-5">play_arrow</span> Làm thử bài tự luyện
                                            </a>
                                        </li>
                                        <?php endif; ?>
                                        <?php if (currentRole() !== ROLE_MANAGER): ?>
                                        <li>
                                            <form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/return-from-document/{$quiz['id']}") ?>" class="m-0">
                                                <?= csrfField() ?>
                                                <button type="submit" class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2 text-warning border-0 bg-transparent w-100 text-start" onclick="return confirm('Bạn có chắc muốn chuyển bài này trở lại menu Bài tập & Đề thi không? Bài sẽ không còn hiển thị ở menu Tài liệu.')">
                                                    <span class="material-symbols-outlined fs-5">keyboard_return</span> Chuyển lại về Đề thi
                                                </button>
                                            </form>
                                        </li>
                                        <?php endif; ?>
                                        <?php elseif (currentRole() !== ROLE_MANAGER): ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button type="button" class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2 text-primary border-0 bg-transparent w-100 text-start" onclick="openPublishModal(<?= $quiz['id'] ?>, <?= htmlspecialchars(json_encode($quiz['title'])) ?>, '<?= e($quiz['skill_type']) ?>', <?= (int)($quiz['duration_minutes'] ?: 60) ?>)">
                                                <span class="material-symbols-outlined fs-5">drive_file_move</span> Chuyển sang Kho tài liệu
                                            </button>
                                        </li>
                                        <?php endif; ?>
                                        <?php if (currentRole() !== ROLE_MANAGER): ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/edit/{$quiz['id']}") ?>">
                                                <span class="material-symbols-outlined text-warning fs-5">edit</span> Chỉnh sửa
                                            </a>
                                        </li>
                                        <li>
                                            <form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/delete/{$quiz['id']}") ?>" class="form-delete-quiz" data-title="<?= e($quiz['title']) ?>">
                                                <?= csrfField() ?>
                                                <button type="submit" class="dropdown-item rounded-3 text-danger d-flex align-items-center gap-2 py-2 w-100 text-start border-0 bg-transparent">
                                                    <span class="material-symbols-outlined fs-5">delete</span> Xóa bài
                                                </button>
                                            </form>
                                        </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- Footer: tổng số + phân trang -->
            <?php if (($totalPages ?? 1) > 1): ?>
            <div class="px-4 py-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" style="background:white;">
                <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
                    Hiển thị <span class="fw-bold"><?= count($quizzes) ?></span> / <span class="fw-bold"><?= $total ?? count($quizzes) ?></span> bài kiểm tra
                </p>
                <nav>
                    <ul class="pagination pagination-sm mb-0 gap-1 align-items-center">
                        <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center" style="width:32px;height:32px;"
                               href="<?= $quizBaseUrl . '?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1])) ?>">
                                <span class="material-symbols-outlined fs-6">chevron_left</span>
                            </a>
                        </li>
                        <?php
                        $totalP = $totalPages ?? 1;
                        $curP   = $page ?? 1;
                        $start  = max(1, $curP - 2);
                        $end    = min($totalP, $curP + 2);
                        if ($start > 1): ?>
                            <li class="page-item"><a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-white shadow-xs text-outline" style="width:32px;height:32px;" href="<?= $quizBaseUrl . '?' . http_build_query(array_merge($_GET, ['page' => 1])) ?>">1</a></li>
                            <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                        <?php endif; ?>
                        <?php for ($p = $start; $p <= $end; $p++): ?>
                            <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                                <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === $curP ? 'text-white' : 'bg-white shadow-xs text-outline' ?>" style="width:32px;height:32px;<?= $p === $curP ? 'background-color:var(--primary);' : '' ?>" href="<?= $quizBaseUrl . '?' . http_build_query(array_merge($_GET, ['page' => $p])) ?>">
                                    <?= $p ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        <?php if ($end < $totalP): ?>
                            <?php if ($end < $totalP - 1): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                            <li class="page-item"><a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-white shadow-xs text-outline" style="width:32px;height:32px;" href="<?= $quizBaseUrl . '?' . http_build_query(array_merge($_GET, ['page' => $totalP])) ?>"><?= $totalP ?></a></li>
                        <?php endif; ?>
                        <li class="page-item <?= ($page ?? 1) >= $totalP ? 'disabled' : '' ?>">
                            <a class="page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center" style="width:32px;height:32px;"
                               href="<?= $quizBaseUrl . '?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1])) ?>">
                                <span class="material-symbols-outlined fs-6">chevron_right</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <!-- ===== Empty State ===== -->
        <div class="empty-state">
            <div class="empty-state-icon">
                <span class="material-symbols-outlined" style="font-size:2.5rem;color:var(--outline-variant);">quiz</span>
            </div>
            <h5 class="fw-bold mb-2" style="color:var(--on-surface);">Chưa có bài kiểm tra nào</h5>
            <p class="text-outline fw-medium mb-4" style="font-size:0.9rem;max-width:400px;margin:0 auto;">
                Tạo bài tập hoặc bài kiểm tra trắc nghiệm đầu tiên cho lớp học của bạn.
            </p>
            <?php if (currentRole() !== ROLE_MANAGER): ?>
            <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/create') ?>"
               class="btn px-4 py-3 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2"
               style="background:var(--primary);border:none;box-shadow:0 4px 15px rgba(26,52,100,0.2);">
                <span class="material-symbols-outlined" style="font-size:1.1rem;">add_circle</span> Tạo bài kiểm tra đầu tiên
            </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ========================================== -->
<!-- PANE 2: LỊCH SỬ ĐỀ BÀI & KHO LƯU TRỮ        -->
<!-- ========================================== -->
<div id="paneHistoryArchive" style="display:none;">
    <!-- Section 1: Lịch sử làm bài theo mốc thời gian -->
    <div class="card card-body border-0 shadow-sm rounded-4 mb-4 p-4" style="background:var(--surface-container-lowest);">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div>
                <h5 class="fw-bold m-0 d-flex align-items-center gap-2" style="color:var(--on-surface);">
                    <span class="material-symbols-outlined text-primary fs-4">timeline</span>
                    Lịch sử làm bài theo mốc thời gian
                </h5>
                <p class="text-muted small mb-0 mt-1">Danh sách tất cả các lượt nộp bài của học sinh được sắp xếp theo trình tự thời gian mới nhất.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold">
                    Tổng <?= $totalAttempts ?> lượt làm bài
                </span>
            </div>
        </div>

        <!-- Thẻ thống kê nhanh -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 border bg-light">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small text-muted fw-semibold">Tổng lượt nộp</span>
                        <span class="material-symbols-outlined text-primary" style="font-size:1.2rem;">history_edu</span>
                    </div>
                    <div class="fs-4 fw-bold text-dark"><?= $totalAttempts ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 border bg-light">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small text-muted fw-semibold">Lượt chính thức</span>
                        <span class="material-symbols-outlined text-success" style="font-size:1.2rem;">verified</span>
                    </div>
                    <div class="fs-4 fw-bold text-success"><?= $officialAttemptsCount ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 border bg-light">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small text-muted fw-semibold">Luyện tập lại</span>
                        <span class="material-symbols-outlined text-warning-emphasis" style="font-size:1.2rem;">replay</span>
                    </div>
                    <div class="fs-4 fw-bold text-warning-emphasis"><?= $practiceAttemptsCount ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-3 border bg-light">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small text-muted fw-semibold">Tỷ lệ đạt chuẩn</span>
                        <span class="material-symbols-outlined text-info" style="font-size:1.2rem;">percent</span>
                    </div>
                    <div class="fs-4 fw-bold text-info"><?= $passRate ?>%</div>
                </div>
            </div>
        </div>

        <?php if (!empty($attemptsHistory)): ?>
            <div class="table-responsive rounded-3 border">
                <table class="table table-hover align-middle mb-0" style="font-size:0.875rem;">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 170px;">Mốc thời gian</th>
                            <th>Học viên</th>
                            <th>Bài kiểm tra &amp; Lớp</th>
                            <th class="text-center" style="width: 130px;">Phân loại</th>
                            <th class="text-center" style="width: 130px;">Điểm số</th>
                            <th class="text-center" style="width: 120px;">Trạng thái</th>
                            <th class="text-end pe-4" style="width: 100px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attemptsHistory as $att): 
                            $isDisq = ($att['status'] ?? '') === 'disqualified';
                            $isPractice = !empty($att['is_practice']);
                            $score = $att['score'] !== null ? (float)$att['score'] : null;
                            $passScore = (float)($att['pass_score'] ?? 5.0);
                            $isPassed = ($score !== null && $score >= $passScore && !$isDisq);
                            $timeStr = $att['submitted_at'] ? date('d/m/Y H:i', strtotime($att['submitted_at'])) : ($att['started_at'] ? date('d/m/Y H:i', strtotime($att['started_at'])) : '—');
                            
                            $skill = strtolower($att['skill_type'] ?? 'reading');
                            $skillBadge = match($skill) {
                                'listening' => ['bg' => 'bg-warning-subtle text-dark border-warning-subtle', 'label' => 'Listening 🎧'],
                                'writing'   => ['bg' => 'bg-secondary-subtle text-secondary-emphasis border-secondary-subtle', 'label' => 'Writing ✍️'],
                                default     => ['bg' => 'bg-primary-subtle text-primary border-primary-subtle', 'label' => 'Reading 📖'],
                            };
                        ?>
                        <tr id="attempt-row-<?= (int)$att['id'] ?>" 
                            data-attempt-id="<?= (int)$att['id'] ?>" 
                            data-student-id="<?= (int)$att['student_id'] ?>"
                            class="attempt-history-row">
                            <td>
                                <div class="d-flex align-items-center gap-1.5 fw-semibold text-dark">
                                    <span class="material-symbols-outlined text-muted" style="font-size:1rem;">calendar_today</span>
                                    <span><?= $timeStr ?></span>
                                </div>
                                <div class="text-muted small ps-4">
                                    <?php if ($att['submitted_at'] && $att['started_at']): ?>
                                        <?php 
                                            $durationMin = max(1, round((strtotime($att['submitted_at']) - strtotime($att['started_at'])) / 60));
                                        ?>
                                        Làm trong: <?= $durationMin ?> phút
                                    <?php elseif (!$att['submitted_at']): ?>
                                        <span class="badge bg-warning text-dark" style="font-size:0.65rem;">Đang làm dở</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <?= renderAvatar($att['student_avatar'] ?? null, $att['student_name'] ?? 'Học viên', 34, '0.75rem', '', 'student') ?>
                                    <div>
                                        <div class="fw-bold text-dark"><?= e($att['student_name']) ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;"><?= e($att['student_email'] ?? '') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark mb-1">
                                    <a href="<?= url($baseRole . "/quizzes/{$att['quiz_id']}") ?>" class="text-decoration-none text-dark hover-primary">
                                        <?= e($att['quiz_title']) ?>
                                    </a>
                                </div>
                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                    <span class="badge rounded-pill border <?= $skillBadge['bg'] ?>" style="font-size: 0.68rem; padding: 2px 7px;">
                                        <?= $skillBadge['label'] ?>
                                    </span>
                                    <?php if (!empty($att['class_name'])): ?>
                                        <span class="badge bg-light text-secondary border rounded-pill" style="font-size: 0.68rem; padding: 2px 7px;">
                                            <?= e($att['class_name']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border rounded-pill" style="font-size: 0.68rem; padding: 2px 7px;">
                                            Tự do / Chung
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if ($isPractice): ?>
                                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 fw-bold" style="font-size:0.72rem;">
                                        🔁 Luyện tập
                                    </span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 fw-bold" style="font-size:0.72rem;">
                                        ✓ Chính thức
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($score !== null): ?>
                                    <div>
                                        <span class="fw-bold fs-6 <?= $isPassed ? 'text-success' : 'text-danger' ?>">
                                            <?= number_format($score, 1) ?>
                                        </span>
                                        <span class="text-secondary small">/9.0</span>
                                    </div>
                                    <?php if (!empty($att['total_questions'])): ?>
                                        <div class="text-muted" style="font-size: 0.72rem;">
                                            <?= (int)($att['correct_count'] ?? 0) ?>/<?= (int)$att['total_questions'] ?> câu
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-1" style="font-size:0.72rem;">
                                        Chờ chấm ✍️
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($isDisq): ?>
                                    <span class="badge bg-danger text-white rounded-pill px-2.5 py-1 fw-bold" style="font-size:0.72rem;" title="<?= e($att['disqualification_reason'] ?? 'Vi phạm quy chế') ?>">
                                        ⚠️ Bị hủy
                                    </span>
                                <?php elseif ($score === null): ?>
                                    <span class="badge bg-warning-subtle text-warning px-2.5 py-1 rounded-pill fw-bold" style="font-size:0.72rem;">
                                        Đang xử lý
                                    </span>
                                <?php elseif ($isPassed): ?>
                                    <span class="badge bg-success-subtle text-success px-2.5 py-1 rounded-pill fw-bold" style="font-size:0.72rem;">
                                        ✓ Đạt
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger px-2.5 py-1 rounded-pill fw-bold" style="font-size:0.72rem;">
                                        ✗ Chưa đạt
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="dropdown">
                                    <button class="btn btn-link text-outline p-1 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác">
                                        <span class="material-symbols-outlined fs-5">settings</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                                        <li>
                                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="<?= url($baseRole . "/quizzes/review/{$att['id']}") ?>">
                                                <span class="material-symbols-outlined text-primary fs-5">visibility</span> Xem chi tiết bài làm
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="<?= url($baseRole . "/quizzes/{$att['quiz_id']}/submissions?student_id=" . (int)$att['student_id'] . "&attempt_id=" . (int)$att['id']) ?>">
                                                <span class="material-symbols-outlined text-success fs-5">format_list_bulleted</span> Mở sổ điểm kết quả
                                            </a>
                                        </li>
                                        <?php if (currentRole() === ROLE_ADMIN): ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="<?= url('admin/quizzes/attempts/' . (int)$att['id'] . '/delete') ?>" class="m-0 form-delete-attempt" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn lịch sử làm bài này của học viên <?= e(addslashes($att['student_name'])) ?>?\nHành động này không thể hoàn tác.');">
                                                <?= csrfField() ?>
                                                <button type="submit" class="dropdown-item rounded-3 text-danger d-flex align-items-center gap-2 py-2 w-100 text-start border-0 bg-transparent">
                                                    <span class="material-symbols-outlined fs-5">delete</span> Xóa vĩnh viễn bài làm
                                                </button>
                                            </form>
                                        </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="card card-body border-0 shadow-none rounded-4 text-center py-5 bg-light">
                <span class="material-symbols-outlined text-muted fs-1 mb-2">history_toggle_off</span>
                <h6 class="fw-bold text-dark">Chưa có lượt làm bài nào</h6>
                <p class="text-secondary small mb-0">Khi học viên nộp bài làm, lịch sử làm bài theo mốc thời gian sẽ được hiển thị chi tiết tại đây.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Section 2: Kho lưu trữ đề bài & Đề tạm ẩn -->
    <div class="card card-body border-0 shadow-sm rounded-4 p-4" style="background:var(--surface-container-lowest);">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div>
                <h5 class="fw-bold m-0 d-flex align-items-center gap-2" style="color:var(--on-surface);">
                    <span class="material-symbols-outlined text-secondary fs-4">inventory_2</span>
                    Kho lưu trữ đề bài &amp; Đề tạm ẩn
                </h5>
                <p class="text-muted small mb-0 mt-1">Danh sách các bài tập và đề kiểm tra đã tạm ẩn hoặc lưu trữ. Bạn có thể bật mở lại hoặc tái sử dụng bất cứ lúc nào.</p>
            </div>
            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2 fw-bold">
                <?= count($archivedQuizzes) ?> đề lưu trữ
            </span>
        </div>

        <?php if (!empty($archivedQuizzes)): ?>
            <div class="table-responsive rounded-3 border">
                <table class="table table-hover align-middle mb-0" style="font-size:0.875rem;">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 32%;">Tiêu đề đề bài</th>
                            <th>Loại bài</th>
                            <th>Kỹ năng</th>
                            <th class="text-center">Số câu</th>
                            <th>Hạn nộp</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-end pe-4" style="width: 100px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($archivedQuizzes as $aq): 
                            $isTest = ($aq['category'] ?? '') === 'test';
                            $skill = $aq['skill_type'] ?? '';
                        ?>
                        <tr>
                            <td>
                                <a href="<?= url($baseRole . "/quizzes/{$aq['id']}") ?>" class="fw-bold text-dark text-decoration-none">
                                    <?= e($aq['title']) ?>
                                </a>
                                <div class="text-muted small">
                                    <?= !empty($aq['class_names']) ? 'Lớp: ' . e($aq['class_names']) : 'Dùng chung' ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($isTest): ?>
                                    <span class="badge px-2.5 py-1 rounded-pill bg-danger text-white" style="font-size:0.7rem;">Kiểm tra</span>
                                <?php else: ?>
                                    <span class="badge px-2.5 py-1 rounded-pill bg-success text-white" style="font-size:0.7rem;">Bài tập</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($skill === 'listening'): ?>
                                    <span class="badge px-2.5 py-1 rounded-pill bg-warning text-dark" style="font-size:0.7rem;">Listening 🎧</span>
                                <?php elseif ($skill === 'reading'): ?>
                                    <span class="badge px-2.5 py-1 rounded-pill bg-primary text-white" style="font-size:0.7rem;">Reading 📖</span>
                                <?php else: ?>
                                    <span class="badge px-2.5 py-1 rounded-pill bg-secondary text-white" style="font-size:0.7rem;">Writing ✍️</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center fw-bold">
                                <?= (int)($aq['question_count'] ?? 0) ?>
                            </td>
                            <td class="small text-muted">
                                <?= !empty($aq['due_date']) ? date('d/m/Y H:i', strtotime($aq['due_date'])) : 'Không giới hạn' ?>
                            </td>
                            <td class="text-center">
                                <?php if (currentRole() === ROLE_MANAGER): ?>
                                    <span class="badge bg-secondary rounded-pill px-2.5 py-1">Tạm ẩn</span>
                                <?php else: ?>
                                    <form method="POST" action="<?= url($baseRole . "/quizzes/toggle/{$aq['id']}") ?>" class="d-inline">
                                        <?= csrfField() ?>
                                        <button type="submit" class="btn btn-xs btn-outline-success rounded-pill px-2.5 py-0.5" style="font-size:0.72rem;" title="Bật mở lại bài kiểm tra này">
                                            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">toggle_on</span> Mở lại
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="dropdown">
                                    <button class="btn btn-link text-outline p-1 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác">
                                        <span class="material-symbols-outlined fs-5">settings</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                                        <li>
                                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="<?= url($baseRole . "/quizzes/{$aq['id']}") ?>">
                                                <span class="material-symbols-outlined text-primary fs-5">visibility</span> Xem chi tiết
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="<?= url($baseRole . "/quizzes/{$aq['id']}/submissions") ?>">
                                                <span class="material-symbols-outlined text-success fs-5">assessment</span> Sổ điểm kết quả
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-4 text-muted small bg-light rounded-3">
                Không có bài kiểm tra nào trong kho lưu trữ.
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Xử lý nút xóa bài
    document.querySelectorAll('.form-delete-quiz').forEach(f => {
        f.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!confirm(`Xóa bài kiểm tra "${this.dataset.title}"?\nTất cả kết quả làm bài của học sinh cũng sẽ bị xóa vĩnh viễn và không thể khôi phục!`)) return;
            this.submit();
        });
    });

    // ===== Switch Tabs: Hiện hành / Lịch sử =====
    const tabSwitch = document.getElementById('quizTabSwitch');
    if (tabSwitch) {
        const tabBtns = tabSwitch.querySelectorAll('.quiz-tab-btn');
        const paneCurrent = document.getElementById('paneCurrentQuizzes');
        const paneHistory = document.getElementById('paneHistoryArchive');

        function applyTab(tab) {
            tabBtns.forEach(b => b.classList.toggle('active', b.dataset.tab === tab));
            if (tab === 'current') {
                if (paneCurrent) paneCurrent.style.display = 'block';
                if (paneHistory) paneHistory.style.display = 'none';
            } else {
                if (paneCurrent) paneCurrent.style.display = 'none';
                if (paneHistory) paneHistory.style.display = 'block';
            }
        }

        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                applyTab(this.dataset.tab);
                try {
                    history.replaceState(null, null, '#' + this.dataset.tab);
                } catch (e) {}
            });
        });

        // Deep-linking handler & highlight
        function handleDeepLinking() {
            const hash = window.location.hash || '';
            const urlParams = new URLSearchParams(window.location.search);
            const targetAttemptId = urlParams.get('attempt_id') || urlParams.get('highlight_attempt');
            const targetStudentId = urlParams.get('student_id');

            let shouldOpenHistory = false;
            let targetAttemptFromHash = null;
            let targetStudentFromHash = null;

            if (hash.startsWith('#history')) {
                shouldOpenHistory = true;
                const matchAttempt = hash.match(/attempt[_-]?(\d+)/i);
                if (matchAttempt) targetAttemptFromHash = matchAttempt[1];
                const matchStudent = hash.match(/student[_-]?(\d+)/i);
                if (matchStudent) targetStudentFromHash = matchStudent[1];
            } else if (hash.startsWith('#attempt-') || hash.startsWith('#attempt_')) {
                shouldOpenHistory = true;
                targetAttemptFromHash = hash.replace(/#attempt[_-]/i, '');
            } else if (hash.startsWith('#student-') || hash.startsWith('#student_')) {
                shouldOpenHistory = true;
                targetStudentFromHash = hash.replace(/#student[_-]/i, '');
            }

            const finalAttemptId = targetAttemptId || targetAttemptFromHash;
            const finalStudentId = targetStudentId || targetStudentFromHash;

            if (shouldOpenHistory || finalAttemptId || finalStudentId) {
                applyTab('history');
            } else {
                applyTab('current');
            }

            // Kích hoạt hiệu ứng nháy sáng dòng học viên / bài làm
            if (finalAttemptId) {
                setTimeout(() => {
                    const row = document.getElementById('attempt-row-' + finalAttemptId) 
                             || document.querySelector(`tr[data-attempt-id="${finalAttemptId}"]`);
                    if (row) {
                        row.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        row.classList.remove('row-highlight-flash');
                        void row.offsetWidth; // Force reflow
                        row.classList.add('row-highlight-flash');
                        setTimeout(() => row.classList.remove('row-highlight-flash'), 4500);
                    }
                }, 200);
            } else if (finalStudentId) {
                setTimeout(() => {
                    const rows = document.querySelectorAll(`tr[data-student-id="${finalStudentId}"]`);
                    if (rows.length > 0) {
                        rows[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                        rows.forEach(r => {
                            r.classList.remove('row-highlight-flash');
                            void r.offsetWidth;
                            r.classList.add('row-highlight-flash');
                            setTimeout(() => r.classList.remove('row-highlight-flash'), 4500);
                        });
                    }
                }, 200);
            }
        }

        handleDeepLinking();
        window.addEventListener('hashchange', handleDeepLinking);
    }

    // Multi-select dropdown label update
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

// Copy access code function
function copyCode(code, btnElement) {
    navigator.clipboard.writeText(code).then(() => {
        const icon = btnElement.querySelector('.material-symbols-outlined');
        icon.textContent = 'check';
        btnElement.style.color = '#2E7D32';
        setTimeout(() => {
            icon.textContent = 'content_copy';
            btnElement.style.color = '';
        }, 1500);
    }).catch(err => {
        console.error('Không thể copy mã: ', err);
    });
}

function openPublishModal(quizId, title, skillType, duration) {
    const modalEl = document.getElementById('publishToDocModal');
    const form = document.getElementById('formPublishToDoc');
    const rolePrefix = '<?= currentRole() === "admin" ? "admin" : "teacher" ?>';
    form.action = '<?= url("") ?>' + '/' + rolePrefix + '/quizzes/publish-to-document/' + encodeURIComponent(quizId);
    document.getElementById('modalQuizTitle').textContent = title;
    document.getElementById('modalDuration').value = duration || 60;
    
    const writingBox = document.getElementById('modalWritingGuideBox');
    if (writingBox) {
        writingBox.classList.toggle('d-none', skillType !== 'writing');
    }
    
    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}
</script>

<!-- Modal Di chuyển sang Kho tài liệu -->
<div class="modal fade" id="publishToDocModal" tabindex="-1" aria-labelledby="publishToDocModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formPublishToDoc" class="modal-content rounded-4 border-0 shadow-lg">
            <?= csrfField() ?>
            <div class="modal-header border-bottom py-3 px-4" style="background: var(--surface-container-low);">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary fs-4">drive_file_move</span>
                    <h5 class="modal-title fw-bold mb-0" id="publishToDocModalLabel">Chuyển sang Kho tài liệu</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-primary d-flex align-items-center gap-2 py-2 px-3 rounded-3 mb-3" style="font-size: 0.85rem;">
                    <span class="material-symbols-outlined fs-5">info</span>
                    <div>Khi chuyển sang Kho tài liệu, bài thi này sẽ <strong>biến mất</strong> khỏi menu Đề thi và hiển thị ở menu <strong>Tài liệu</strong> để học viên tự do luyện tập.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted text-uppercase">Tên bài kiểm tra</label>
                    <div id="modalQuizTitle" class="fw-bold fs-6 text-dark p-2 rounded bg-light border"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Đối tượng được phép truy cập (Loại)</label>
                    <select name="access_type" class="form-select form-control-custom">
                        <option value="public">🌐 Công khai (Tất cả mọi người & Khách vãng lai)</option>
                        <option value="student">🎓 Học viên (Yêu cầu đăng nhập tài khoản học viên)</option>
                        <option value="internal">🔒 Nội bộ (Chỉ giáo viên & Admin trung tâm)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Thời gian làm bài tự luyện (Phút)</label>
                    <input type="number" name="duration_minutes" id="modalDuration" class="form-control form-control-custom" min="5" max="180" value="60">
                    <small class="text-muted">Người làm bài sẽ có đồng hồ đếm ngược theo số phút này.</small>
                </div>

                <div class="mb-3 d-none" id="modalWritingGuideBox">
                    <label class="form-label fw-bold small">Gợi ý & Bài viết mẫu (Band 8.0+)</label>
                    <textarea name="writing_guide" rows="4" class="form-control form-control-custom" placeholder="Nhập gợi ý, tiêu chí chấm và bài mẫu hoàn chỉnh cho bài thi Writing này..."></textarea>
                    <small class="text-success"><i class="fas fa-info-circle me-1"></i>Bài tự luyện Writing không chấm điểm, người học sẽ xem được gợi ý này sau khi nộp bài.</small>
                </div>

                <div class="p-3 rounded-3 bg-light border text-muted small">
                    <i class="fas fa-shield-alt text-primary me-1"></i>
                    Bạn có thể chuyển bài thi này trở lại menu Đề thi bất kỳ lúc nào từ menu Tài liệu hoặc tab "Đã chuyển sang Kho tài liệu".
                </div>
            </div>
            <div class="modal-footer border-top p-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold d-flex align-items-center gap-1">
                    <span class="material-symbols-outlined fs-5">drive_file_move</span> Chuyển sang Kho tài liệu
                </button>
            </div>
        </form>
    </div>
</div>
